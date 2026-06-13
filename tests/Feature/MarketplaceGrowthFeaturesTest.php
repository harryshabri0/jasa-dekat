<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\ServiceStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class MarketplaceGrowthFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_booking_message_notifies_provider(): void
    {
        [$customer, $providerUser, $booking] = $this->bookingFixture();

        $this->actingAs($customer)
            ->post(route('customer.bookings.messages.store', $booking), [
                'message' => 'Saya kirim foto masalah AC lewat chat ini.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('booking_messages', [
            'booking_id' => $booking->id,
            'user_id' => $customer->id,
            'message' => 'Saya kirim foto masalah AC lewat chat ini.',
        ]);

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $providerUser->id,
            'title' => 'Pesan baru dari customer',
        ]);
    }

    public function test_customer_complaint_can_be_updated_by_admin(): void
    {
        [$customer,, $booking] = $this->bookingFixture();
        $admin = $this->user('Admin', 'admin@example.test', UserRole::Admin);

        $this->actingAs($customer)
            ->post(route('customer.bookings.complaints.store', $booking), [
                'title' => 'Provider terlambat',
                'description' => 'Provider belum datang dan belum memberi kabar setelah jadwal booking.',
            ])
            ->assertRedirect();

        $complaintId = $booking->complaints()->firstOrFail()->id;

        $this->actingAs($admin)
            ->patch(route('admin.complaints.update', $complaintId), [
                'status' => 'resolved',
                'admin_note' => 'Admin sudah menghubungi provider dan customer.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('booking_complaints', [
            'id' => $complaintId,
            'status' => 'resolved',
            'admin_note' => 'Admin sudah menghubungi provider dan customer.',
        ]);
    }

    public function test_provider_can_approve_customer_reschedule_request(): void
    {
        [$customer, $providerUser, $booking] = $this->bookingFixture();
        $newDate = now()->addDays(3)->setTime(14, 0);

        $this->actingAs($customer)
            ->patch(route('customer.bookings.reschedule', $booking), [
                'reschedule_requested_date' => $newDate->format('Y-m-d H:i:s'),
                'reschedule_note' => 'Bisanya sore.',
            ])
            ->assertRedirect();

        $this->actingAs($providerUser)
            ->patch(route('provider.bookings.reschedule.approve', $booking))
            ->assertRedirect();

        $booking->refresh();

        $this->assertSame('accepted', $booking->reschedule_status);
        $this->assertSame($newDate->format('Y-m-d H:i'), $booking->booking_date->format('Y-m-d H:i'));
    }

    public function test_seo_category_city_page_filters_services(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);

        $providerDepok = $this->provider('Teknik Depok', 'provider-depok@example.test', 'Depok');
        $providerBekasi = $this->provider('Teknik Bekasi', 'provider-bekasi@example.test', 'Bekasi');

        $this->service($providerDepok, $category, 'Servis AC Depok', 'Depok');
        $this->service($providerBekasi, $category, 'Servis AC Bekasi', 'Bekasi');

        $this->get(route('services.seo', ['categorySlug' => 'servis-elektronik', 'citySlug' => 'depok']))
            ->assertOk()
            ->assertSee('Jasa Servis Elektronik di Depok')
            ->assertSee('Servis AC Depok')
            ->assertDontSee('Servis AC Bekasi');
    }

    public function test_seo_recommendation_links_only_show_available_category_city_pairs(): void
    {
        $design = ServiceCategory::create([
            'name' => 'Desain & Digital',
            'slug' => 'desain-digital',
        ]);
        $automotive = ServiceCategory::create([
            'name' => 'Otomotif',
            'slug' => 'otomotif',
        ]);

        $providerBandung = $this->provider('Logo Bandung', 'logo-bandung@example.test', 'Bandung');
        $providerBekasi = $this->provider('Montir Bekasi', 'montir-bekasi@example.test', 'Bekasi');

        $this->service($providerBandung, $design, 'Desain Logo Bandung', 'Bandung');
        $this->service($providerBekasi, $automotive, 'Montir Motor Bekasi', 'Bekasi');

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('Desain &amp; Digital di Bandung', false)
            ->assertSee('Otomotif di Bekasi')
            ->assertDontSee('Desain &amp; Digital di Bekasi', false)
            ->assertDontSee('Otomotif di Bandung');
    }

    public function test_city_options_follow_selected_category(): void
    {
        $design = ServiceCategory::create([
            'name' => 'Desain & Digital',
            'slug' => 'desain-digital',
        ]);
        $automotive = ServiceCategory::create([
            'name' => 'Otomotif',
            'slug' => 'otomotif',
        ]);

        $providerBandung = $this->provider('Logo Bandung Filter', 'logo-bandung-filter@example.test', 'Bandung');
        $providerBekasi = $this->provider('Montir Bekasi Filter', 'montir-bekasi-filter@example.test', 'Bekasi');

        $this->service($providerBandung, $design, 'Desain Logo Bandung Filter', 'Bandung');
        $this->service($providerBekasi, $automotive, 'Montir Motor Bekasi Filter', 'Bekasi');

        $this->get(route('services.index', ['category' => 'desain-digital']))
            ->assertOk()
            ->assertSee('<option value="Bandung"', false)
            ->assertSee('Bekasi - belum tersedia untuk kategori ini');
    }

    public function test_filter_panel_uses_toggle_button_and_auto_submit_fields(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);
        $provider = $this->provider('Teknik Auto Filter', 'teknik-auto-filter@example.test', 'Depok');
        $this->service($provider, $category, 'Servis AC Auto Filter', 'Depok');

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('id="filter-panel-toggle"', false)
            ->assertSee('type="button"', false)
            ->assertSee('data-autosubmit', false)
            ->assertSee('id="service-filter-panel"', false);
    }

    public function test_filter_panel_stays_open_when_advanced_filter_is_active(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);
        $provider = $this->provider('Teknik Open Filter', 'teknik-open-filter@example.test', 'Depok');
        $this->service($provider, $category, 'Servis AC Open Filter', 'Depok');

        $this->get(route('services.index', ['category' => 'servis-elektronik']))
            ->assertOk()
            ->assertSee('aria-expanded="true"', false)
            ->assertDontSee('id="service-filter-panel" class="hidden', false);
    }

    public function test_search_matches_city_and_limits_recommendation_links_to_related_results(): void
    {
        $plumbing = ServiceCategory::create([
            'name' => 'Pertukangan',
            'slug' => 'pertukangan',
        ]);
        $education = ServiceCategory::create([
            'name' => 'Pendidikan',
            'slug' => 'pendidikan',
        ]);

        $providerBogor = $this->provider('Tukang Bogor Search', 'tukang-bogor-search@example.test', 'Bogor');
        $providerDepok = $this->provider('Les Depok Search', 'les-depok-search@example.test', 'Depok');

        $this->service($providerBogor, $plumbing, 'Tukang Ledeng Search', 'Bogor');
        $this->service($providerDepok, $education, 'Guru Les Search', 'Depok');

        $this->get(route('services.index', ['search' => 'bogor']))
            ->assertOk()
            ->assertSee('Tukang Ledeng Search')
            ->assertDontSee('Guru Les Search')
            ->assertSee('Pertukangan di Bogor')
            ->assertDontSee('Pendidikan di Depok');
    }

    public function test_category_options_follow_selected_city(): void
    {
        $design = ServiceCategory::create([
            'name' => 'Desain & Digital',
            'slug' => 'desain-digital',
        ]);
        $automotive = ServiceCategory::create([
            'name' => 'Otomotif',
            'slug' => 'otomotif',
        ]);

        $providerBandung = $this->provider('Logo Bandung City Filter', 'logo-bandung-city-filter@example.test', 'Bandung');
        $providerBekasi = $this->provider('Montir Bekasi City Filter', 'montir-bekasi-city-filter@example.test', 'Bekasi');

        $this->service($providerBandung, $design, 'Desain Logo Bandung City Filter', 'Bandung');
        $this->service($providerBekasi, $automotive, 'Montir Motor Bekasi City Filter', 'Bekasi');

        $this->get(route('services.index', ['city' => 'Bekasi']))
            ->assertOk()
            ->assertSee('<option value="otomotif"', false)
            ->assertSee('Desain &amp; Digital - belum tersedia di kota ini', false);
    }

    public function test_service_suggestions_only_use_available_services(): void
    {
        $plumbing = ServiceCategory::create([
            'name' => 'Pertukangan',
            'slug' => 'pertukangan',
        ]);
        $education = ServiceCategory::create([
            'name' => 'Pendidikan',
            'slug' => 'pendidikan',
        ]);

        $providerBogor = $this->provider('Tukang Suggest Bogor', 'tukang-suggest-bogor@example.test', 'Bogor');
        $providerDepok = $this->provider('Les Suggest Depok', 'les-suggest-depok@example.test', 'Depok');

        $this->service($providerBogor, $plumbing, 'Tukang Pipa Suggest', 'Bogor');
        $this->service($providerDepok, $education, 'Guru Les Suggest', 'Depok');

        $this->getJson(route('services.suggest', ['q' => 'bogor']))
            ->assertOk()
            ->assertJsonFragment(['label' => 'Pertukangan di Bogor'])
            ->assertJsonMissing(['label' => 'Pendidikan di Depok']);
    }

    public function test_customer_can_only_book_when_provider_schedule_is_available(): void
    {
        $customer = $this->user('Schedule Customer', 'schedule-customer@example.test', UserRole::Customer);
        $provider = $this->provider('Provider Jadwal', 'provider-jadwal@example.test', 'Depok');
        $provider->update([
            'availability_schedule' => [
                'monday' => ['enabled' => true, 'start' => '09:00', 'end' => '17:00'],
                'tuesday' => ['enabled' => false, 'start' => '09:00', 'end' => '17:00'],
                'wednesday' => ['enabled' => false, 'start' => '09:00', 'end' => '17:00'],
                'thursday' => ['enabled' => false, 'start' => '09:00', 'end' => '17:00'],
                'friday' => ['enabled' => false, 'start' => '09:00', 'end' => '17:00'],
                'saturday' => ['enabled' => false, 'start' => '09:00', 'end' => '17:00'],
                'sunday' => ['enabled' => false, 'start' => '09:00', 'end' => '17:00'],
            ],
        ]);

        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);
        $service = $this->service($provider, $category, 'Servis Jadwal AC', 'Depok');
        $monday = now()->next('Monday');

        $this->actingAs($customer)
            ->post(route('customer.bookings.store', $service), [
                'booking_date' => $monday->copy()->setTime(20, 0)->format('Y-m-d H:i:s'),
                'address' => 'Jl. Jadwal Aman No. 10, Depok',
                'note' => 'Tes jadwal malam.',
                'estimated_price' => 150000,
            ])
            ->assertSessionHasErrors('booking_date');

        $this->actingAs($customer)
            ->post(route('customer.bookings.store', $service), [
                'booking_date' => $monday->copy()->setTime(10, 0)->format('Y-m-d H:i:s'),
                'address' => 'Jl. Jadwal Aman No. 10, Depok',
                'note' => 'Tes jadwal pagi.',
                'estimated_price' => 150000,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'note' => 'Tes jadwal pagi.',
        ]);
    }

    public function test_review_aspect_ratings_are_saved(): void
    {
        [$customer,, $booking] = $this->bookingFixture();
        $booking->update(['status' => BookingStatus::Completed]);

        $this->actingAs($customer)
            ->post(route('customer.reviews.store', $booking), [
                'rating' => 5,
                'punctuality_rating' => 4,
                'quality_rating' => 5,
                'communication_rating' => 4,
                'value_rating' => 5,
                'comment' => 'Pekerjaan rapi dan komunikatif.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'booking_id' => $booking->id,
            'punctuality_rating' => 4,
            'quality_rating' => 5,
            'communication_rating' => 4,
            'value_rating' => 5,
        ]);
    }

    public function test_notifications_page_can_mark_all_notifications_as_read(): void
    {
        $customer = $this->user('Notif Customer', 'notif-customer@example.test', UserRole::Customer);
        $customer->notifications()->create([
            'title' => 'Booking diterima',
            'body' => 'Provider menerima booking kamu.',
        ]);

        $this->actingAs($customer)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Booking diterima');

        $this->actingAs($customer)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $customer->notifications()->unread()->count());
    }

    private function bookingFixture(): array
    {
        $customer = $this->user('Customer', 'customer-growth@example.test', UserRole::Customer);
        $provider = $this->provider('Teknik Sejuk', 'provider-growth@example.test', 'Depok');

        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);

        $service = $this->service($provider, $category, 'Servis AC Test', 'Depok');

        $booking = Booking::create([
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'service_id' => $service->id,
            'booking_date' => now()->addDay(),
            'address' => 'Jl. Test No. 10, Depok',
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
            'description' => 'Provider test.',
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
            'description' => 'Layanan servis elektronik untuk kebutuhan rumah.',
            'price_start' => 150000,
            'price_type' => 'start_from',
            'location_area' => $city,
            'status' => ServiceStatus::Active,
        ]);
    }
}
