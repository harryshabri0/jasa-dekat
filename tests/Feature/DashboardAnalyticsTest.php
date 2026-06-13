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

class DashboardAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_provider_dashboard_shows_internal_analytics(): void
    {
        $customer = $this->user('Customer Analytics', 'customer-analytics@example.test', UserRole::Customer);
        $provider = $this->provider('Provider Analytics', 'provider-analytics@example.test', 'Depok');
        $category = ServiceCategory::create([
            'name' => 'Servis Elektronik',
            'slug' => 'servis-elektronik',
        ]);
        $service = $this->service($provider, $category, 'Servis AC Analytics', 'Depok');
        $service->update(['view_count' => 12]);

        Booking::create([
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'service_id' => $service->id,
            'booking_date' => now()->addDay(),
            'address' => 'Jl. Analytics No. 10, Depok',
            'status' => BookingStatus::Completed,
            'estimated_price' => 250000,
        ]);

        $this->actingAs($provider->user)
            ->get(route('provider.dashboard'))
            ->assertOk()
            ->assertSee('Konversi booking')
            ->assertSee('Trust score')
            ->assertSee('Tren booking 7 hari')
            ->assertSee('Status booking')
            ->assertSee('Pendapatan 30 hari');
    }

    public function test_admin_dashboard_shows_platform_analytics(): void
    {
        $admin = $this->user('Admin Analytics', 'admin-analytics@example.test', UserRole::Admin);
        $customer = $this->user('Customer Admin Analytics', 'customer-admin-analytics@example.test', UserRole::Customer);
        $provider = $this->provider('Provider Admin Analytics', 'provider-admin-analytics@example.test', 'Bogor');
        $category = ServiceCategory::create([
            'name' => 'Pertukangan',
            'slug' => 'pertukangan',
        ]);
        $service = $this->service($provider, $category, 'Tukang Analytics', 'Bogor');

        Booking::create([
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'service_id' => $service->id,
            'booking_date' => now()->addDay(),
            'address' => 'Jl. Admin Analytics No. 10, Bogor',
            'status' => BookingStatus::Completed,
            'estimated_price' => 180000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Revenue 30 hari')
            ->assertSee('Tren booking 7 hari')
            ->assertSee('Status booking')
            ->assertSee('Provider performa terbaik')
            ->assertSee('Provider Admin Analytics');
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
            'description' => 'Provider untuk analytics dashboard.',
            'city' => $city,
            'service_areas' => [$city],
            'phone' => '081234567890',
            'portfolio_note' => 'Portfolio analytics.',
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
            'description' => 'Layanan analytics untuk pengujian dashboard internal.',
            'price_start' => 150000,
            'price_type' => 'start_from',
            'location_area' => $city,
            'status' => ServiceStatus::Active,
        ]);
    }
}
