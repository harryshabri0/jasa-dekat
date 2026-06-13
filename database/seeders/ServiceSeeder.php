<?php

namespace Database\Seeders;

use App\Enums\ServiceStatus;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['Teknik Sejuk Depok', 'Servis Elektronik', 'Servis AC Depok', 'Pembersihan, pengecekan freon, dan perbaikan ringan AC rumah.', 125000, 'start_from', 'Depok', 350000, 'Belum termasuk sparepart besar.', 7, true, 60],
            ['Montir Cepat Panggilan', 'Otomotif', 'Montir Motor Panggilan', 'Servis ringan, cek aki, ban, dan mesin untuk motor harian.', 85000, 'start_from', 'Jakarta Selatan', 250000, 'Biaya sparepart dikonfirmasi setelah pengecekan.', 3, true, 45],
            ['Listrik Aman Rumah', 'Rumah Tangga', 'Tukang Listrik Rumah', 'Instalasi stop kontak, lampu, MCB, dan pengecekan kabel rumah.', 100000, 'start_from', 'Bekasi', 300000, 'Harga tergantung titik instalasi dan material.', 7, true, 90],
            ['Bersih Harian Pro', 'Kebersihan', 'Cleaning Service Harian', 'Jasa bersih-bersih rumah, apartemen, dan kantor kecil.', 200000, 'per_day', 'Tangerang', 500000, 'Harga mengikuti luas area dan durasi.', null, false, null],
            ['Kelas Pintar Matematika', 'Pendidikan', 'Guru Les Matematika', 'Les privat matematika dengan pendekatan sabar dan terstruktur.', 75000, 'per_hour', 'Depok', 150000, 'Paket bulanan bisa dinegosiasikan.', null, false, null],
            ['Frame Cerita Studio', 'Event & Dokumentasi', 'Fotografer Event', 'Dokumentasi acara keluarga, komunitas, kantor, dan UMKM.', 750000, 'start_from', 'Jakarta', 2500000, 'Harga mengikuti durasi dan jumlah output foto.', 3, false, null],
            ['Logo Lokal Studio', 'Desain & Digital', 'Desain Logo UMKM', 'Paket desain logo sederhana untuk usaha lokal dan toko online.', 350000, 'fixed', 'Online', 350000, 'Termasuk revisi ringan sesuai paket.', 7, false, null],
            ['Tukang Rapi Mandiri', 'Pertukangan', 'Tukang Ledeng', 'Perbaikan kebocoran, saluran mampet, keran, dan instalasi pipa ringan.', 120000, 'start_from', 'Bogor', 400000, 'Material dan sparepart dihitung terpisah.', 7, true, 75],
        ];

        foreach ($services as [$providerName, $categoryName, $title, $description, $price, $priceType, $area, $priceMax, $priceNote, $warrantyDays, $supportsEmergency, $emergencyResponseMinutes]) {
            $provider = ProviderProfile::where('business_name', $providerName)->firstOrFail();
            $category = ServiceCategory::where('name', $categoryName)->firstOrFail();

            $service = Service::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'provider_id' => $provider->id,
                    'category_id' => $category->id,
                    'title' => $title,
                    'description' => $description,
                    'price_start' => $price,
                    'price_max' => $priceMax,
                    'price_type' => $priceType,
                    'price_note' => $priceNote,
                    'warranty_days' => $warrantyDays,
                    'supports_emergency' => $supportsEmergency,
                    'emergency_response_minutes' => $emergencyResponseMinutes,
                    'location_area' => $area,
                    'status' => ServiceStatus::Active,
                ]
            );

            $this->seedPackages($service, $this->packagesFor($title));
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $packages
     */
    private function seedPackages(Service $service, array $packages): void
    {
        foreach ($packages as $index => $package) {
            $service->packages()->updateOrCreate(
                ['name' => $package['name']],
                [
                    'description' => $package['description'],
                    'price' => $package['price'],
                    'price_type' => $package['price_type'] ?? 'fixed',
                    'is_inspection' => $package['is_inspection'] ?? false,
                    'keywords' => $package['keywords'] ?? [],
                    'sort_order' => $index,
                    'is_active' => true,
                ]
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function packagesFor(string $title): array
    {
        return match ($title) {
            'Servis AC Depok' => [
                [
                    'name' => 'Pengecekan AC',
                    'description' => 'Teknisi mengecek sumber masalah sebelum menentukan tindakan, cocok kalau belum yakin AC perlu dicuci, diisi freon, atau diperbaiki.',
                    'price' => 75000,
                    'price_type' => 'fixed',
                    'is_inspection' => true,
                    'keywords' => ['cek', 'pengecekan', 'belum yakin', 'masalah', 'ac', 'bocor'],
                ],
                [
                    'name' => 'Cuci AC',
                    'description' => 'Pembersihan indoor dan pengecekan ringan untuk AC kotor, bau, atau aliran angin melemah.',
                    'price' => 125000,
                    'price_type' => 'fixed',
                    'keywords' => ['cuci', 'bersih', 'kotor', 'bau', 'debu', 'angin kecil'],
                ],
                [
                    'name' => 'Isi Freon',
                    'description' => 'Pengisian freon setelah pengecekan tekanan untuk AC kurang dingin atau indikasi freon berkurang.',
                    'price' => 250000,
                    'price_type' => 'start_from',
                    'keywords' => ['freon', 'kurang dingin', 'tidak dingin', 'panas', 'isi freon'],
                ],
                [
                    'name' => 'Servis AC Ringan',
                    'description' => 'Perbaikan ringan untuk AC menetes, berisik, error kecil, atau masalah umum pada unit indoor dan outdoor.',
                    'price' => 300000,
                    'price_type' => 'start_from',
                    'keywords' => ['bocor', 'menetes', 'netes', 'berisik', 'error', 'outdoor'],
                ],
            ],
            'Montir Motor Panggilan' => [
                [
                    'name' => 'Pengecekan Motor',
                    'description' => 'Montir mengecek penyebab motor mogok, sulit hidup, atau tarikan berat sebelum tindakan lanjutan.',
                    'price' => 65000,
                    'price_type' => 'fixed',
                    'is_inspection' => true,
                    'keywords' => ['cek', 'mogok', 'susah hidup', 'mesin', 'motor'],
                ],
                [
                    'name' => 'Ganti Oli',
                    'description' => 'Penggantian oli motor harian, belum termasuk harga oli jika customer belum menyiapkan.',
                    'price' => 85000,
                    'price_type' => 'start_from',
                    'keywords' => ['oli', 'ganti oli', 'servis ringan'],
                ],
                [
                    'name' => 'Cek Aki dan Kelistrikan',
                    'description' => 'Pengecekan aki, starter, lampu, dan jalur kelistrikan motor.',
                    'price' => 120000,
                    'price_type' => 'start_from',
                    'keywords' => ['aki', 'starter', 'lampu', 'kelistrikan'],
                ],
                [
                    'name' => 'Ban Bocor atau Kempes',
                    'description' => 'Bantuan ban kempes, tambal ban, atau rekomendasi ganti ban sesuai kondisi.',
                    'price' => 90000,
                    'price_type' => 'start_from',
                    'keywords' => ['ban', 'bocor', 'kempes', 'tambal'],
                ],
            ],
            'Tukang Listrik Rumah' => [
                [
                    'name' => 'Pengecekan Listrik',
                    'description' => 'Pengecekan sumber listrik mati, MCB turun, korslet ringan, atau jalur yang tidak stabil.',
                    'price' => 80000,
                    'price_type' => 'fixed',
                    'is_inspection' => true,
                    'keywords' => ['cek', 'mati', 'mcb', 'korslet', 'listrik'],
                ],
                [
                    'name' => 'Pasang Lampu atau Stop Kontak',
                    'description' => 'Pemasangan titik lampu, stop kontak, atau saklar sederhana.',
                    'price' => 125000,
                    'price_type' => 'start_from',
                    'keywords' => ['lampu', 'stop kontak', 'saklar', 'pasang'],
                ],
                [
                    'name' => 'Perbaikan MCB Ringan',
                    'description' => 'Perbaikan atau penggantian MCB ringan setelah kondisi panel dicek.',
                    'price' => 175000,
                    'price_type' => 'start_from',
                    'keywords' => ['mcb', 'panel', 'turun', 'anjlok'],
                ],
            ],
            'Cleaning Service Harian' => [
                [
                    'name' => 'Survey Area Cleaning',
                    'description' => 'Pengecekan luas area dan kebutuhan kebersihan sebelum menentukan durasi kerja.',
                    'price' => 50000,
                    'price_type' => 'fixed',
                    'is_inspection' => true,
                    'keywords' => ['survey', 'cek', 'luas', 'area'],
                ],
                [
                    'name' => 'Cleaning Harian',
                    'description' => 'Bersih-bersih standar untuk rumah, apartemen, atau kantor kecil.',
                    'price' => 200000,
                    'price_type' => 'per_day',
                    'keywords' => ['cleaning', 'bersih', 'harian', 'rumah'],
                ],
                [
                    'name' => 'Deep Cleaning',
                    'description' => 'Pembersihan lebih detail untuk area yang lama tidak dibersihkan atau setelah renovasi.',
                    'price' => 350000,
                    'price_type' => 'start_from',
                    'keywords' => ['deep cleaning', 'kotor berat', 'renovasi', 'detail'],
                ],
            ],
            'Guru Les Matematika' => [
                [
                    'name' => 'Konsultasi Level Belajar',
                    'description' => 'Guru mengecek kebutuhan siswa, materi yang sulit, dan target belajar.',
                    'price' => 50000,
                    'price_type' => 'fixed',
                    'is_inspection' => true,
                    'keywords' => ['konsultasi', 'level', 'materi', 'sulit'],
                ],
                [
                    'name' => 'Les Privat Per Jam',
                    'description' => 'Sesi belajar matematika privat untuk satu pertemuan.',
                    'price' => 75000,
                    'price_type' => 'per_hour',
                    'keywords' => ['les', 'matematika', 'privat', 'belajar'],
                ],
                [
                    'name' => 'Paket 4 Sesi',
                    'description' => 'Paket belajar bertahap untuk mengejar materi atau persiapan ujian.',
                    'price' => 280000,
                    'price_type' => 'fixed',
                    'keywords' => ['paket', 'ujian', '4 sesi', 'bulanan'],
                ],
            ],
            'Fotografer Event' => [
                [
                    'name' => 'Konsultasi Konsep Event',
                    'description' => 'Diskusi kebutuhan acara, rundown, durasi, dan output dokumentasi.',
                    'price' => 100000,
                    'price_type' => 'fixed',
                    'is_inspection' => true,
                    'keywords' => ['konsultasi', 'konsep', 'rundown', 'event'],
                ],
                [
                    'name' => 'Foto Event 2 Jam',
                    'description' => 'Dokumentasi foto acara pendek untuk keluarga, komunitas, atau UMKM.',
                    'price' => 750000,
                    'price_type' => 'fixed',
                    'keywords' => ['foto', '2 jam', 'event', 'dokumentasi'],
                ],
                [
                    'name' => 'Dokumentasi Half-Day',
                    'description' => 'Dokumentasi acara setengah hari dengan kurasi foto pilihan.',
                    'price' => 1500000,
                    'price_type' => 'fixed',
                    'keywords' => ['half day', 'acara', 'dokumentasi', 'foto'],
                ],
            ],
            'Desain Logo UMKM' => [
                [
                    'name' => 'Konsultasi Brief Logo',
                    'description' => 'Diskusi kebutuhan brand, referensi visual, dan arah desain sebelum pengerjaan.',
                    'price' => 50000,
                    'price_type' => 'fixed',
                    'is_inspection' => true,
                    'keywords' => ['brief', 'konsultasi', 'brand', 'referensi'],
                ],
                [
                    'name' => 'Desain Logo Basic',
                    'description' => 'Pembuatan logo sederhana untuk usaha lokal dengan revisi ringan sesuai paket.',
                    'price' => 350000,
                    'price_type' => 'fixed',
                    'keywords' => ['logo', 'desain', 'umkm', 'basic'],
                ],
                [
                    'name' => 'Logo dan Brand Kit',
                    'description' => 'Logo plus warna, tipografi, dan panduan sederhana untuk kebutuhan promosi.',
                    'price' => 650000,
                    'price_type' => 'fixed',
                    'keywords' => ['brand kit', 'logo', 'warna', 'tipografi'],
                ],
            ],
            'Tukang Ledeng' => [
                [
                    'name' => 'Pengecekan Pipa',
                    'description' => 'Pengecekan sumber kebocoran, saluran mampet, keran rusak, atau tekanan air bermasalah.',
                    'price' => 75000,
                    'price_type' => 'fixed',
                    'is_inspection' => true,
                    'keywords' => ['cek', 'pipa', 'bocor', 'mampet', 'keran'],
                ],
                [
                    'name' => 'Perbaikan Kebocoran',
                    'description' => 'Perbaikan ringan untuk kebocoran pipa, sambungan, atau keran.',
                    'price' => 180000,
                    'price_type' => 'start_from',
                    'keywords' => ['bocor', 'rembes', 'pipa', 'keran'],
                ],
                [
                    'name' => 'Saluran Mampet',
                    'description' => 'Penanganan saluran air mampet ringan sampai sedang.',
                    'price' => 200000,
                    'price_type' => 'start_from',
                    'keywords' => ['mampet', 'saluran', 'air tidak turun', 'sumbat'],
                ],
            ],
            default => [
                [
                    'name' => 'Pengecekan Awal',
                    'description' => 'Provider mengecek kebutuhan sebelum menentukan tindakan pekerjaan.',
                    'price' => 75000,
                    'price_type' => 'fixed',
                    'is_inspection' => true,
                    'keywords' => ['cek', 'pengecekan', 'konsultasi', 'masalah'],
                ],
            ],
        };
    }
}
