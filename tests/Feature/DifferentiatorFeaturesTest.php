<?php

namespace Tests\Feature;

use App\Enums\ServiceStatus;
use App\Enums\UserRole;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class DifferentiatorFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_provider_can_add_warranty_emergency_and_transparent_price_fields(): void
    {
        $provider = $this->provider('Teknik Aman', 'teknik-aman@example.test', 'Bogor');
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);

        $this->actingAs($provider->user)
            ->post(route('provider.services.store'), [
                'category_id' => $category->id,
                'title' => 'Servis AC Bergaransi',
                'description' => 'Layanan servis AC dengan pengecekan kebocoran dan cuci unit.',
                'price_start' => 150000,
                'price_max' => 350000,
                'price_type' => 'start_from',
                'price_note' => 'Belum termasuk penggantian sparepart.',
                'warranty_days' => 7,
                'supports_emergency' => '1',
                'emergency_response_minutes' => 60,
                'location_area' => 'Bogor',
                'status' => ServiceStatus::Active->value,
            ])
            ->assertRedirect(route('provider.services.index'));

        $this->assertDatabaseHas('services', [
            'title' => 'Servis AC Bergaransi',
            'price_max' => 350000,
            'warranty_days' => 7,
            'supports_emergency' => true,
            'emergency_response_minutes' => 60,
        ]);
    }

    public function test_diagnosis_smart_match_recommends_only_available_city_services(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);

        $bogorProvider = $this->provider('AC Bogor Cepat', 'ac-bogor-cepat@example.test', 'Bogor');
        $depokProvider = $this->provider('AC Depok Cepat', 'ac-depok-cepat@example.test', 'Depok');

        $this->service($bogorProvider, $category, 'Servis AC Darurat Bogor', 'Bogor', [
            'supports_emergency' => true,
            'emergency_response_minutes' => 45,
            'warranty_days' => 7,
            'price_max' => 300000,
        ]);
        $this->service($depokProvider, $category, 'Servis AC Darurat Depok', 'Depok');

        $this->get(route('diagnosis.index', [
            'need' => 'AC bocor dan kurang dingin',
            'city' => 'Bogor',
            'urgency' => 'emergency',
            'budget' => 350000,
        ]))
            ->assertOk()
            ->assertSee('Kemungkinan kategori: Servis Elektronik')
            ->assertSee('Servis AC Darurat Bogor')
            ->assertSee('Mendukung paket darurat')
            ->assertDontSee('Servis AC Darurat Depok');
    }

    public function test_diagnosis_does_not_recommend_random_service_for_unclear_need(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Desain & Digital',
            'slug' => 'desain-digital',
        ]);
        $provider = $this->provider('Logo Bandung', 'logo-bandung-unclear@example.test', 'Bandung');

        $this->service($provider, $category, 'Desain Logo UMKM', 'Bandung', [
            'warranty_days' => 7,
        ]);

        $this->get(route('diagnosis.index', [
            'need' => 'gatau mau ngapain',
            'city' => 'Bandung',
            'urgency' => 'today',
        ]))
            ->assertOk()
            ->assertSee('Aku belum bisa mencocokkan layanan di Bandung')
            ->assertDontSee('Desain Logo UMKM');
    }

    public function test_diagnosis_does_not_fallback_to_other_city_when_city_has_no_matching_category(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);
        $design = ServiceCategory::create([
            'name' => 'Desain & Digital',
            'slug' => 'desain-digital',
        ]);
        $provider = $this->provider('Teknik Depok', 'teknik-depok-no-bandung@example.test', 'Depok');
        $bandungProvider = $this->provider('Logo Bandung Tersedia', 'logo-bandung-available@example.test', 'Bandung');

        $this->service($provider, $category, 'Servis AC Depok', 'Depok', [
            'supports_emergency' => true,
            'warranty_days' => 7,
        ]);
        $this->service($bandungProvider, $design, 'Desain Logo Bandung', 'Bandung');

        $this->get(route('diagnosis.index', [
            'need' => 'AC bocor',
            'city' => 'Bandung',
            'urgency' => 'today',
        ]))
            ->assertOk()
            ->assertSee('Belum ada layanan Servis Elektronik yang cocok di Bandung')
            ->assertDontSee('Servis AC Depok');
    }

    public function test_service_filters_can_limit_to_emergency_and_warranty_services(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Pertukangan',
            'slug' => 'pertukangan',
        ]);
        $provider = $this->provider('Tukang Pilihan', 'tukang-pilihan@example.test', 'Bogor');

        $this->service($provider, $category, 'Pipa Darurat Bergaransi', 'Bogor', [
            'supports_emergency' => true,
            'warranty_days' => 14,
        ]);
        $this->service($provider, $category, 'Cat Dinding Normal', 'Bogor', [
            'supports_emergency' => false,
            'warranty_days' => null,
        ]);

        $this->get(route('services.index', [
            'emergency' => 1,
            'warranty' => 1,
        ]))
            ->assertOk()
            ->assertSee('Pipa Darurat Bergaransi')
            ->assertDontSee('Cat Dinding Normal');
    }

    public function test_service_detail_shows_trust_guarantee_price_and_warranty(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);
        $provider = $this->provider('Trust AC', 'trust-ac@example.test', 'Bogor');
        $service = $this->service($provider, $category, 'Servis AC Trust', 'Bogor', [
            'price_start' => 150000,
            'price_max' => 250000,
            'price_note' => 'Harga tergantung tingkat kerusakan.',
            'warranty_days' => 7,
            'supports_emergency' => true,
        ]);

        $this->get(route('services.show', $service))
            ->assertOk()
            ->assertSee('Harga transparan')
            ->assertSee('Rp 150.000 - Rp 250.000')
            ->assertSee('Harga tergantung tingkat kerusakan.')
            ->assertSee('Trust score')
            ->assertSee('Jaminan JasaDekat')
            ->assertSee('Garansi 7 hari');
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
            'description' => 'Provider terverifikasi untuk fitur pembeda.',
            'city' => $city,
            'service_areas' => [$city],
            'phone' => '081234567890',
            'portfolio_note' => 'Sudah menangani banyak pekerjaan lokal.',
            'availability_schedule' => [
                'monday' => ['enabled' => true, 'start' => '08:00', 'end' => '17:00'],
            ],
            'is_verified' => true,
        ]);
    }

    private function service(ProviderProfile $provider, ServiceCategory $category, string $title, string $city, array $overrides = []): Service
    {
        return Service::create(array_merge([
            'provider_id' => $provider->id,
            'category_id' => $category->id,
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => 'Layanan cepat untuk kebutuhan lokal dengan detail yang jelas.',
            'price_start' => 150000,
            'price_type' => 'start_from',
            'location_area' => $city,
            'status' => ServiceStatus::Active,
        ], $overrides));
    }
}
