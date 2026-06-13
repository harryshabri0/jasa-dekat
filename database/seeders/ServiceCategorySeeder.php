<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Servis Elektronik', 'Perbaikan AC, kulkas, mesin cuci, dan perangkat elektronik rumah.', 'zap'],
            ['Otomotif', 'Montir panggilan, servis ringan, dan bantuan kendaraan.', 'car'],
            ['Rumah Tangga', 'Bantuan kebutuhan rumah, ledeng, listrik, dan perawatan harian.', 'home'],
            ['Kebersihan', 'Cleaning service harian, deep clean, dan perawatan ruang.', 'sparkles'],
            ['Pendidikan', 'Guru les privat dan bimbingan belajar lokal.', 'book-open'],
            ['Event & Dokumentasi', 'Fotografer, videografer, dan dokumentasi acara.', 'camera'],
            ['Desain & Digital', 'Desain grafis, logo, konten, dan kebutuhan digital UMKM.', 'palette'],
            ['Pertukangan', 'Tukang ledeng, kayu, cat, dan perbaikan rumah ringan.', 'hammer'],
        ];

        foreach ($categories as [$name, $description, $icon]) {
            ServiceCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                compact('name', 'description', 'icon')
            );
        }
    }
}

