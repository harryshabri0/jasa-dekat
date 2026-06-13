<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@jasadekat.test')->firstOrFail();
        $budi = User::where('email', 'budi@jasadekat.test')->firstOrFail();

        $completedService = Service::where('slug', 'servis-ac-depok')->firstOrFail();
        $pendingService = Service::where('slug', 'tukang-listrik-rumah')->firstOrFail();
        $progressService = Service::where('slug', 'cleaning-service-harian')->firstOrFail();

        Booking::updateOrCreate(
            ['customer_id' => $customer->id, 'service_id' => $completedService->id, 'booking_date' => now()->subDays(7)],
            [
                'provider_id' => $completedService->provider_id,
                'address' => 'Jl. Melati No. 8, Depok',
                'note' => 'AC kurang dingin dan perlu dibersihkan.',
                'status' => BookingStatus::Completed,
                'estimated_price' => 150000,
            ]
        );

        Booking::updateOrCreate(
            ['customer_id' => $customer->id, 'service_id' => $pendingService->id, 'booking_date' => now()->addDays(2)],
            [
                'provider_id' => $pendingService->provider_id,
                'address' => 'Jl. Melati No. 8, Depok',
                'note' => 'Stop kontak dapur tidak menyala.',
                'status' => BookingStatus::Pending,
                'estimated_price' => 125000,
            ]
        );

        Booking::updateOrCreate(
            ['customer_id' => $budi->id, 'service_id' => $progressService->id, 'booking_date' => now()->subDay()],
            [
                'provider_id' => $progressService->provider_id,
                'address' => 'Jl. Anggrek No. 14, Bekasi',
                'note' => 'Butuh bersih rumah setelah renovasi ringan.',
                'status' => BookingStatus::InProgress,
                'estimated_price' => 250000,
            ]
        );
    }
}

