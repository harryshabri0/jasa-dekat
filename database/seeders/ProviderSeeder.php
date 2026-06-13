<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\ProviderProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProviderSeeder extends Seeder
{
    public function run(): void
    {
        $providers = [
            ['Teknik Sejuk Depok', 'provider@jasadekat.test', 'Depok', 'Spesialis servis AC rumah dan kantor.'],
            ['Montir Cepat Panggilan', 'montir@jasadekat.test', 'Jakarta Selatan', 'Montir motor panggilan untuk perawatan ringan.'],
            ['Listrik Aman Rumah', 'listrik@jasadekat.test', 'Bekasi', 'Perbaikan listrik rumah dengan pengecekan rapi.'],
            ['Bersih Harian Pro', 'cleaning@jasadekat.test', 'Tangerang', 'Cleaning service harian untuk rumah dan kantor kecil.'],
            ['Kelas Pintar Matematika', 'les@jasadekat.test', 'Depok', 'Guru les matematika SD sampai SMA.'],
            ['Frame Cerita Studio', 'foto@jasadekat.test', 'Jakarta', 'Fotografer event keluarga, kantor, dan UMKM.'],
            ['Logo Lokal Studio', 'desain@jasadekat.test', 'Bandung', 'Desain logo dan identitas visual untuk UMKM.'],
            ['Tukang Rapi Mandiri', 'tukang@jasadekat.test', 'Bogor', 'Pertukangan ringan, ledeng, dan perbaikan rumah.'],
        ];

        foreach ($providers as $index => [$businessName, $email, $city, $description]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $businessName,
                    'password' => Hash::make('password'),
                    'role' => UserRole::Provider,
                    'phone' => '08130000000'.($index + 1),
                    'city' => $city,
                    'address' => 'Area layanan '.$city,
                ]
            );

            ProviderProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'business_name' => $businessName,
                    'description' => $description,
                    'portfolio_note' => 'Berpengalaman menangani kebutuhan customer lokal dengan komunikasi rapi dan estimasi yang transparan.',
                    'city' => $city,
                    'service_areas' => [$city],
                    'address' => 'Area layanan '.$city,
                    'phone' => $user->phone,
                    'operating_hours' => 'Senin-Sabtu, 08.00-18.00',
                    'is_verified' => $index < 6,
                    'is_blocked' => false,
                ]
            );
        }
    }
}
