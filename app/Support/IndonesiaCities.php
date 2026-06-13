<?php

namespace App\Support;

use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class IndonesiaCities
{
    /**
     * Master city list for provider-facing location inputs.
     *
     * @return array<int, string>
     */
    public static function all(): array
    {
        return [
            'Ambon',
            'Balikpapan',
            'Banda Aceh',
            'Bandar Lampung',
            'Bandung',
            'Banjar',
            'Banjarbaru',
            'Banjarmasin',
            'Batam',
            'Batu',
            'Baubau',
            'Bekasi',
            'Bengkulu',
            'Bima',
            'Binjai',
            'Bitung',
            'Blitar',
            'Bogor',
            'Bontang',
            'Bukittinggi',
            'Cilegon',
            'Cimahi',
            'Cirebon',
            'Denpasar',
            'Depok',
            'Dumai',
            'Gorontalo',
            'Gunungsitoli',
            'Jakarta',
            'Jakarta Barat',
            'Jakarta Pusat',
            'Jakarta Selatan',
            'Jakarta Timur',
            'Jakarta Utara',
            'Jambi',
            'Jayapura',
            'Kediri',
            'Kendari',
            'Kotamobagu',
            'Kupang',
            'Langsa',
            'Lhokseumawe',
            'Lubuklinggau',
            'Madiun',
            'Magelang',
            'Makassar',
            'Malang',
            'Manado',
            'Mataram',
            'Medan',
            'Metro',
            'Mojokerto',
            'Padang',
            'Padang Panjang',
            'Padangsidimpuan',
            'Pagar Alam',
            'Palangka Raya',
            'Palembang',
            'Palopo',
            'Palu',
            'Pangkalpinang',
            'Parepare',
            'Pariaman',
            'Pasuruan',
            'Payakumbuh',
            'Pekalongan',
            'Pekanbaru',
            'Pematangsiantar',
            'Pontianak',
            'Prabumulih',
            'Probolinggo',
            'Sabang',
            'Salatiga',
            'Samarinda',
            'Sawahlunto',
            'Semarang',
            'Serang',
            'Sibolga',
            'Singkawang',
            'Solok',
            'Sorong',
            'Subulussalam',
            'Sukabumi',
            'Sungai Penuh',
            'Surabaya',
            'Surakarta',
            'Tangerang',
            'Tangerang Selatan',
            'Tanjungbalai',
            'Tanjungpinang',
            'Tarakan',
            'Tasikmalaya',
            'Tebing Tinggi',
            'Tegal',
            'Ternate',
            'Tidore Kepulauan',
            'Tomohon',
            'Tual',
            'Yogyakarta',
        ];
    }

    /**
     * Customer-facing city list: only cities with active services from unblocked providers.
     *
     * @return array<int, string>
     */
    public static function availableForCustomers(): array
    {
        $masterCities = collect(self::all());

        $cities = Service::active()
            ->whereHas('provider', fn ($query) => $query->where('is_blocked', false))
            ->with('provider:id,city')
            ->get(['id', 'provider_id', 'location_area'])
            ->flatMap(fn (Service $service): array => [
                $service->location_area,
                $service->provider?->city,
            ])
            ->filter()
            ->map(fn (string $city): string => trim($city))
            ->filter(fn (string $city): bool => $masterCities->contains($city))
            ->unique()
            ->sort()
            ->values();

        return $cities->all();
    }

    public static function isValid(string $city): bool
    {
        return in_array($city, self::all(), true);
    }

    public static function fromSlug(string $slug): ?string
    {
        return collect(self::all())
            ->first(fn (string $city): bool => Str::slug($city) === $slug);
    }
}
