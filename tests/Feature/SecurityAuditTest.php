<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\ServiceStatus;
use App\Enums\UserRole;
use App\Models\AIChatSession;
use App\Models\Booking;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_private_dashboards(): void
    {
        $this->get(route('customer.dashboard'))->assertRedirect(route('login'));
        $this->get(route('provider.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_public_responses_include_security_headers(): void
    {
        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        $this->assertStringContainsString(
            "frame-ancestors 'self'",
            $response->headers->get('Content-Security-Policy')
        );
        $this->assertStringContainsString(
            'https://www.googletagmanager.com',
            $response->headers->get('Content-Security-Policy')
        );
        $this->assertStringContainsString(
            'https://www.google-analytics.com',
            $response->headers->get('Content-Security-Policy')
        );
    }

    public function test_login_rate_limit_blocks_repeated_failed_attempts(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login'), [
                'email' => 'rate-limit@example.test',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login'), [
            'email' => 'rate-limit@example.test',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_role_middleware_blocks_cross_role_dashboards(): void
    {
        $customer = $this->user('Customer Security', 'customer-security@example.test', UserRole::Customer);
        $provider = $this->provider('Provider Security', 'provider-security@example.test', 'Depok')->user;
        $admin = $this->user('Admin Security', 'admin-security@example.test', UserRole::Admin);

        $this->actingAs($customer)->get(route('provider.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($provider)->get(route('customer.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('customer.dashboard'))->assertForbidden();
    }

    public function test_customer_cannot_access_another_customers_booking(): void
    {
        [$owner,, $booking] = $this->bookingFixture('owner-security@example.test', 'provider-owner-security@example.test');
        $otherCustomer = $this->user('Other Customer', 'other-customer-security@example.test', UserRole::Customer);

        $this->actingAs($otherCustomer)
            ->get(route('customer.bookings.show', $booking))
            ->assertForbidden();

        $this->actingAs($otherCustomer)
            ->post(route('customer.bookings.messages.store', $booking), [
                'message' => 'Pesan ini tidak boleh masuk.',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('booking_messages', [
            'booking_id' => $booking->id,
            'user_id' => $otherCustomer->id,
            'message' => 'Pesan ini tidak boleh masuk.',
        ]);

        $this->assertSame($owner->id, $booking->customer_id);
    }

    public function test_provider_cannot_manage_another_providers_service(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);

        $ownerProvider = $this->provider('Owner Provider', 'owner-provider-security@example.test', 'Depok');
        $otherProvider = $this->provider('Other Provider', 'other-provider-security@example.test', 'Bekasi');
        $service = $this->service($ownerProvider, $category, 'Servis AC Pemilik', 'Depok');

        $this->actingAs($otherProvider->user)
            ->get(route('provider.services.edit', $service))
            ->assertForbidden();

        $this->actingAs($otherProvider->user)
            ->patch(route('provider.services.update', $service), [
                'category_id' => $category->id,
                'title' => 'Judul Diambil Alih',
                'description' => 'Deskripsi layanan yang cukup panjang untuk validasi.',
                'price_start' => 200000,
                'price_type' => 'start_from',
                'location_area' => 'Bekasi',
                'status' => ServiceStatus::Active->value,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'title' => 'Servis AC Pemilik',
        ]);
    }

    public function test_ai_chat_session_id_must_belong_to_authenticated_customer(): void
    {
        $owner = $this->user('AI Owner', 'ai-owner-security@example.test', UserRole::Customer);
        $otherCustomer = $this->user('AI Other', 'ai-other-security@example.test', UserRole::Customer);
        $session = AIChatSession::create([
            'user_id' => $owner->id,
            'title' => 'Sesi milik user lain',
        ]);

        $this->actingAs($otherCustomer)
            ->post(route('customer.ai-chat.store'), [
                'session_id' => $session->id,
                'message' => 'hallo',
            ])
            ->assertSessionHasErrors('session_id');
    }

    public function test_search_payload_does_not_return_unrelated_services(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Pertukangan',
            'slug' => 'pertukangan',
        ]);

        $provider = $this->provider('Tukang Aman', 'tukang-aman-security@example.test', 'Bogor');
        $this->service($provider, $category, 'Tukang Ledeng Aman', 'Bogor');

        $this->get(route('services.index', ['search' => "%' OR 1=1 --"]))
            ->assertOk()
            ->assertDontSee('Tukang Ledeng Aman');
    }

    public function test_service_titles_are_escaped_on_public_index(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Desain & Digital',
            'slug' => 'desain-digital',
        ]);

        $provider = $this->provider('Studio Escape', 'studio-escape-security@example.test', 'Bandung');
        Service::create([
            'provider_id' => $provider->id,
            'category_id' => $category->id,
            'title' => '<script>alert(1)</script>',
            'slug' => 'script-alert-service',
            'description' => 'Layanan desain untuk menguji escaping pada tampilan publik.',
            'price_start' => 150000,
            'price_type' => 'start_from',
            'location_area' => 'Bandung',
            'status' => ServiceStatus::Active,
        ]);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_provider_service_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');

        $category = ServiceCategory::create([
            'name' => 'Otomotif',
            'slug' => 'otomotif',
        ]);
        $provider = $this->provider('Montir Upload', 'montir-upload-security@example.test', 'Bekasi');

        $this->actingAs($provider->user)
            ->post(route('provider.services.store'), [
                'category_id' => $category->id,
                'title' => 'Servis Upload Berbahaya',
                'description' => 'Deskripsi layanan yang cukup panjang untuk melewati validasi minimum.',
                'price_start' => 125000,
                'price_type' => 'start_from',
                'location_area' => 'Bekasi',
                'status' => ServiceStatus::Active->value,
                'images' => [
                    UploadedFile::fake()->create('shell.php', 4, 'application/x-php'),
                ],
            ])
            ->assertSessionHasErrors('images.0');

        $this->assertDatabaseMissing('services', [
            'title' => 'Servis Upload Berbahaya',
        ]);
    }

    private function bookingFixture(string $customerEmail, string $providerEmail): array
    {
        $customer = $this->user('Customer Booking Security', $customerEmail, UserRole::Customer);
        $provider = $this->provider('Provider Booking Security', $providerEmail, 'Depok');

        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);

        $service = $this->service($provider, $category, 'Servis AC Booking Security', 'Depok');

        $booking = Booking::create([
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'service_id' => $service->id,
            'booking_date' => now()->addDay(),
            'address' => 'Jl. Audit Security No. 10, Depok',
            'note' => 'AC kurang dingin.',
            'status' => BookingStatus::Pending,
            'estimated_price' => 150000,
        ]);

        return [$customer, $provider->user, $booking];
    }

    private function user(string $name, string $email, UserRole $role): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }

    private function provider(string $businessName, string $email, string $city): ProviderProfile
    {
        $user = $this->user($businessName, $email, UserRole::Provider);

        return ProviderProfile::create([
            'user_id' => $user->id,
            'business_name' => $businessName,
            'description' => 'Provider untuk audit keamanan.',
            'city' => $city,
            'service_areas' => [$city],
            'is_verified' => true,
        ]);
    }

    private function service(ProviderProfile $provider, ServiceCategory $category, string $title, string $city): Service
    {
        return Service::create([
            'provider_id' => $provider->id,
            'category_id' => $category->id,
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => 'Layanan lokal untuk kebutuhan audit keamanan aplikasi.',
            'price_start' => 150000,
            'price_type' => 'start_from',
            'location_area' => $city,
            'status' => ServiceStatus::Active,
        ]);
    }
}
