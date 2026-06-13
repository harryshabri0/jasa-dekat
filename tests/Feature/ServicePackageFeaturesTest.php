<?php

namespace Tests\Feature;

use App\Enums\ServiceStatus;
use App\Enums\UserRole;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class ServicePackageFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_provider_can_save_service_packages_with_keywords_and_inspection_flag(): void
    {
        $provider = $this->provider('Teknik Paket', 'teknik-paket@example.test', 'Depok');
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);

        $this->actingAs($provider->user)
            ->post(route('provider.services.store'), [
                'category_id' => $category->id,
                'title' => 'Servis AC Paket',
                'description' => 'Layanan AC dengan paket pengecekan, cuci, isi freon, dan servis ringan.',
                'price_start' => 75000,
                'price_max' => 350000,
                'price_type' => 'start_from',
                'location_area' => 'Depok',
                'status' => ServiceStatus::Active->value,
                'packages' => [
                    [
                        'name' => 'Pengecekan AC',
                        'description' => 'Cocok untuk customer yang belum yakin sumber masalah AC.',
                        'price' => 75000,
                        'price_type' => 'fixed',
                        'is_inspection' => '1',
                        'keywords' => 'cek, masalah, bocor',
                        'is_active' => '1',
                    ],
                    [
                        'name' => 'Isi Freon',
                        'description' => 'Untuk AC kurang dingin setelah tekanan freon dicek.',
                        'price' => 250000,
                        'price_type' => 'start_from',
                        'keywords' => 'freon, kurang dingin, tidak dingin',
                        'is_active' => '1',
                    ],
                ],
            ])
            ->assertRedirect(route('provider.services.index'));

        $package = ServicePackage::where('name', 'Pengecekan AC')->firstOrFail();

        $this->assertTrue($package->is_inspection);
        $this->assertContains('bocor', $package->keywords);
        $this->assertDatabaseHas('service_packages', [
            'name' => 'Isi Freon',
            'price' => 250000,
            'price_type' => 'start_from',
        ]);
    }

    public function test_diagnosis_recommends_matching_service_package(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);
        $provider = $this->provider('AC Paket Depok', 'ac-paket-depok@example.test', 'Depok');
        $service = $this->service($provider, $category, 'Servis AC Paket Depok', 'Depok');

        $this->packages($service);

        $this->get(route('diagnosis.index', [
            'need' => 'AC kurang dingin',
            'city' => 'Depok',
            'urgency' => 'today',
            'budget' => 300000,
        ]))
            ->assertOk()
            ->assertSee('Rekomendasi pekerjaan')
            ->assertSee('Isi Freon')
            ->assertSee('Paket masuk budget');
    }

    public function test_service_detail_shows_packages_and_can_preselect_recommended_package(): void
    {
        $customer = $this->user('Customer Detail Paket', 'customer-detail-paket@example.test', UserRole::Customer);
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);
        $provider = $this->provider('AC Detail Paket', 'ac-detail-paket@example.test', 'Depok');
        $service = $this->service($provider, $category, 'Servis AC Detail Paket', 'Depok');
        $packages = $this->packages($service);

        $this->actingAs($customer)
            ->get(route('services.show', ['service' => $service, 'package' => $packages['freon']->id]))
            ->assertOk()
            ->assertSee('Paket yang bisa langsung dipesan')
            ->assertSee('Cuci AC')
            ->assertSee('Isi Freon')
            ->assertSee('value="'.$packages['freon']->id.'"', false)
            ->assertSee('checked', false);
    }

    public function test_customer_booking_stores_package_problem_details_and_default_package_price(): void
    {
        $customer = $this->user('Customer Paket', 'customer-paket@example.test', UserRole::Customer);
        $provider = $this->provider('AC Booking Paket', 'ac-booking-paket@example.test', 'Depok');
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);
        $service = $this->service($provider, $category, 'Servis AC Booking Paket', 'Depok');
        $packages = $this->packages($service);

        $this->actingAs($customer)
            ->post(route('customer.bookings.store', $service), [
                'service_package_id' => $packages['freon']->id,
                'booking_date' => now()->addDay()->setTime(10, 0)->format('Y-m-d H:i:s'),
                'address' => 'Jl. Paket AC No. 10, Depok',
                'problem_description' => 'AC kurang dingin sejak dua hari dan indoor mulai menetes.',
                'item_type' => 'AC split',
                'item_detail' => '1 PK, outdoor mudah diakses',
                'quantity' => 2,
                'note' => 'Tolong kabari sebelum datang.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'service_package_id' => $packages['freon']->id,
            'problem_description' => 'AC kurang dingin sejak dua hari dan indoor mulai menetes.',
            'item_type' => 'AC split',
            'item_detail' => '1 PK, outdoor mudah diakses',
            'quantity' => 2,
            'estimated_price' => 250000,
        ]);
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
            'description' => 'Provider test paket layanan.',
            'city' => $city,
            'service_areas' => [$city],
            'phone' => '081234567890',
            'portfolio_note' => 'Sudah menangani banyak pekerjaan lokal.',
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
            'description' => 'Layanan AC untuk cuci, isi freon, pengecekan, dan servis ringan.',
            'price_start' => 75000,
            'price_max' => 350000,
            'price_type' => 'start_from',
            'location_area' => $city,
            'status' => ServiceStatus::Active,
        ]);
    }

    /**
     * @return array{inspection: ServicePackage, wash: ServicePackage, freon: ServicePackage}
     */
    private function packages(Service $service): array
    {
        return [
            'inspection' => $service->packages()->create([
                'name' => 'Pengecekan AC',
                'description' => 'Cocok kalau customer belum yakin AC perlu dicuci, diisi freon, atau diperbaiki.',
                'price' => 75000,
                'price_type' => 'fixed',
                'is_inspection' => true,
                'keywords' => ['cek', 'masalah', 'belum yakin', 'ac bocor'],
                'sort_order' => 0,
                'is_active' => true,
            ]),
            'wash' => $service->packages()->create([
                'name' => 'Cuci AC',
                'description' => 'Pembersihan unit indoor untuk AC kotor, bau, atau angin kecil.',
                'price' => 125000,
                'price_type' => 'fixed',
                'keywords' => ['cuci', 'kotor', 'bau', 'debu'],
                'sort_order' => 1,
                'is_active' => true,
            ]),
            'freon' => $service->packages()->create([
                'name' => 'Isi Freon',
                'description' => 'Pengisian freon untuk AC kurang dingin setelah tekanan dicek.',
                'price' => 250000,
                'price_type' => 'start_from',
                'keywords' => ['freon', 'kurang dingin', 'tidak dingin', 'panas'],
                'sort_order' => 2,
                'is_active' => true,
            ]),
        ];
    }
}
