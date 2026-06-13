<?php

namespace Tests\Feature;

use App\Enums\ServiceStatus;
use App\Enums\UserRole;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Support\IndonesiaCities;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class IndonesiaCitiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_provider_city_master_list_contains_indonesia_cities(): void
    {
        $cities = IndonesiaCities::all();

        $this->assertContains('Depok', $cities);
        $this->assertContains('Jakarta Selatan', $cities);
        $this->assertContains('Yogyakarta', $cities);
    }

    public function test_customer_city_list_only_uses_available_active_service_cities(): void
    {
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
            'description' => 'Perbaikan perangkat elektronik rumah.',
        ]);

        $activeProvider = $this->provider('Aktif Depok', 'Depok', false);
        $blockedProvider = $this->provider('Diblokir Bandung', 'Bandung', true);

        $this->service($activeProvider, $category, 'Servis AC Depok', 'Depok', ServiceStatus::Active);
        $this->service($activeProvider, $category, 'Desain Online', 'Online', ServiceStatus::Active);
        $this->service($activeProvider, $category, 'Servis Nonaktif Bekasi', 'Bekasi', ServiceStatus::Inactive);
        $this->service($blockedProvider, $category, 'Servis Bandung', 'Bandung', ServiceStatus::Active);

        $this->assertSame(['Depok'], IndonesiaCities::availableForCustomers());
    }

    private function provider(string $businessName, string $city, bool $isBlocked): ProviderProfile
    {
        $user = User::create([
            'name' => $businessName,
            'email' => Str::slug($businessName).'@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Provider,
            'city' => $city,
        ]);

        return ProviderProfile::create([
            'user_id' => $user->id,
            'business_name' => $businessName,
            'description' => 'Provider test.',
            'city' => $city,
            'is_blocked' => $isBlocked,
        ]);
    }

    private function service(
        ProviderProfile $provider,
        ServiceCategory $category,
        string $title,
        string $locationArea,
        ServiceStatus $status
    ): Service {
        return Service::create([
            'provider_id' => $provider->id,
            'category_id' => $category->id,
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => 'Layanan test.',
            'price_start' => 100000,
            'price_type' => 'start_from',
            'location_area' => $locationArea,
            'status' => $status,
        ]);
    }
}
