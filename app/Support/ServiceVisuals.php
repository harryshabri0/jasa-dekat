<?php

namespace App\Support;

use Illuminate\Support\Str;

class ServiceVisuals
{
    /**
     * @return array{src: string, alt: string, position: string}
     */
    public static function forCategory(?string $categoryName): array
    {
        $category = Str::lower($categoryName ?? '');
        $visuals = [
            'servis elektronik' => [
                'src' => asset('assets/images/categories/servis-elektronik.png'),
                'alt' => 'Remote dan unit AC untuk layanan servis elektronik',
                'position' => '50% 50%',
            ],
            'otomotif' => [
                'src' => asset('assets/images/categories/otomotif.png'),
                'alt' => 'Miniatur mobil dan alat servis untuk layanan otomotif',
                'position' => '50% 50%',
            ],
            'kebersihan' => [
                'src' => asset('assets/images/categories/kebersihan.png'),
                'alt' => 'Peralatan cleaning service untuk rumah',
                'position' => '50% 50%',
            ],
            'rumah tangga' => [
                'src' => asset('assets/images/categories/rumah-tangga.png'),
                'alt' => 'Peralatan rumah tangga dan kebersihan',
                'position' => '50% 50%',
            ],
            'pertukangan' => [
                'src' => asset('assets/images/categories/pertukangan.png'),
                'alt' => 'Kunci dan obeng untuk layanan pertukangan',
                'position' => '50% 50%',
            ],
            'pendidikan' => [
                'src' => asset('assets/images/categories/pendidikan.png'),
                'alt' => 'Notebook dan pensil untuk layanan pendidikan',
                'position' => '50% 50%',
            ],
            'event & dokumentasi' => [
                'src' => asset('assets/images/categories/event-dokumentasi.png'),
                'alt' => 'Kamera untuk dokumentasi acara',
                'position' => '50% 50%',
            ],
            'desain & digital' => [
                'src' => asset('assets/images/categories/desain-digital.png'),
                'alt' => 'Ponsel dan notebook untuk layanan desain digital',
                'position' => '50% 50%',
            ],
        ];

        $visual = $visuals[$category] ?? [
            'src' => asset('assets/images/service-fallback.png'),
            'alt' => 'Peralatan layanan lokal JasaDekat',
            'position' => '50% 50%',
        ];

        return [
            'src' => $visual['src'],
            'alt' => $visual['alt'],
            'position' => $visual['position'],
        ];
    }
}
