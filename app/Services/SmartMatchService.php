<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServicePackage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SmartMatchService
{
    private const STOP_WORDS = [
        'aku',
        'ada',
        'atau',
        'buat',
        'butuh',
        'dan',
        'di',
        'dengan',
        'ini',
        'itu',
        'jasa',
        'ke',
        'mau',
        'saya',
        'tolong',
        'untuk',
        'yang',
    ];

    private const VAGUE_WORDS = [
        'apaan',
        'bingung',
        'entah',
        'gatau',
        'gak',
        'ga',
        'ngapain',
        'nggak',
        'tidak',
        'tau',
    ];

    private const CATEGORY_HINTS = [
        'Servis Elektronik' => ['ac', 'kulkas', 'mesin', 'cuci', 'tv', 'elektronik', 'dingin', 'freon', 'bocor', 'netes', 'panas'],
        'Otomotif' => ['mobil', 'motor', 'aki', 'ban', 'mogok', 'oli', 'montir'],
        'Kebersihan' => ['bersih', 'cleaning', 'rumah', 'kamar', 'sofa', 'karpet'],
        'Rumah Tangga' => ['listrik', 'lampu', 'saklar', 'pompa', 'rumah'],
        'Pertukangan' => ['pipa', 'ledeng', 'bocor', 'cat', 'pintu', 'renovasi', 'tukang'],
        'Pendidikan' => ['les', 'guru', 'belajar', 'matematika', 'inggris'],
        'Event & Dokumentasi' => ['foto', 'video', 'dokumentasi', 'event', 'acara'],
        'Desain & Digital' => ['logo', 'desain', 'website', 'banner', 'digital'],
    ];

    /**
     * @return array{
     *     tokens: Collection<int, string>,
     *     category_guess: string|null,
     *     urgency_label: string,
     *     matches: Collection<int, array{service: Service, package: ServicePackage|null, score: int, reasons: array<int, string>}>,
     *     empty_message: string
     * }
     */
    public function diagnose(string $need, ?string $city = null, ?string $urgency = null, ?float $budget = null): array
    {
        $tokens = $this->tokens($need);
        $categoryGuess = $this->guessCategory($tokens);
        $urgency = $urgency ?: 'normal';
        $isVagueNeed = $this->isVagueNeed($need, $tokens, $categoryGuess);

        if ($isVagueNeed) {
            return [
                'tokens' => $tokens,
                'category_guess' => null,
                'urgency_label' => $this->urgencyLabel($urgency),
                'matches' => collect(),
                'empty_message' => $this->vagueMessage($city),
            ];
        }

        $services = Service::active()
            ->with(['category', 'provider.reviews', 'provider.bookings', 'provider.complaints', 'images', 'activePackages'])
            ->whereHas('provider', fn (Builder $query) => $query->where('is_blocked', false))
            ->when(filled($city), function (Builder $query) use ($city): void {
                $query->where(function (Builder $cityQuery) use ($city): void {
                    $cityQuery->where('location_area', $city)
                        ->orWhereHas('provider', fn (Builder $providerQuery) => $providerQuery->where('city', $city));
                });
            })
            ->when($categoryGuess, function (Builder $query) use ($categoryGuess): void {
                $query->where(function (Builder $categoryQuery) use ($categoryGuess): void {
                    $categoryQuery->whereHas('category', fn (Builder $query) => $query->where('name', $categoryGuess))
                        ->orWhere('title', 'like', '%'.$categoryGuess.'%')
                        ->orWhere('description', 'like', '%'.$categoryGuess.'%');
                });
            })
            ->get();

        $matches = $services
            ->map(fn (Service $service): array => $this->score($service, $tokens, $city, $urgency, $budget, $categoryGuess))
            ->filter(fn (array $match): bool => $match['score'] > 0)
            ->sortByDesc('score')
            ->take(8)
            ->values();

        if ($matches->isEmpty() && $categoryGuess && blank($city)) {
            $matches = Service::active()
                ->with(['category', 'provider.reviews', 'provider.bookings', 'provider.complaints', 'images', 'activePackages'])
                ->whereHas('provider', fn (Builder $query) => $query->where('is_blocked', false))
                ->whereHas('category', fn (Builder $query) => $query->where('name', $categoryGuess))
                ->get()
                ->map(fn (Service $service): array => $this->score($service, $tokens, null, $urgency, $budget, $categoryGuess))
                ->sortByDesc('score')
                ->take(5)
                ->values();
        }

        return [
            'tokens' => $tokens,
            'category_guess' => $categoryGuess,
            'urgency_label' => $this->urgencyLabel($urgency),
            'matches' => $matches,
            'empty_message' => $this->emptyMessage($city, $categoryGuess),
        ];
    }

    /**
     * @return Collection<int, string>
     */
    private function tokens(string $need): Collection
    {
        return collect(preg_split('/[^a-z0-9]+/i', Str::lower($need)) ?: [])
            ->map(fn (string $token): string => trim($token))
            ->filter(fn (string $token): bool => strlen($token) >= 3 || $token === 'ac')
            ->reject(fn (string $token): bool => in_array($token, self::STOP_WORDS, true))
            ->reject(fn (string $token): bool => in_array($token, self::VAGUE_WORDS, true))
            ->unique()
            ->values();
    }

    private function guessCategory(Collection $tokens): ?string
    {
        $scores = [];

        foreach (self::CATEGORY_HINTS as $category => $keywords) {
            $scores[$category] = $tokens
                ->filter(fn (string $token): bool => collect($keywords)->contains(fn (string $keyword): bool => Str::contains($token, $keyword) || Str::contains($keyword, $token)))
                ->count();
        }

        arsort($scores);

        $category = array_key_first($scores);

        return $category && $scores[$category] > 0 ? $category : null;
    }

    /**
     * @return array{service: Service, package: ServicePackage|null, score: int, reasons: array<int, string>}
     */
    private function score(Service $service, Collection $tokens, ?string $city, string $urgency, ?float $budget, ?string $categoryGuess): array
    {
        $score = 0;
        $reasons = [];

        if ($categoryGuess && $service->category->name === $categoryGuess) {
            $score += 28;
            $reasons[] = 'Kategori paling dekat: '.$categoryGuess;
        }

        $haystack = Str::lower(implode(' ', [
            $service->title,
            $service->description,
            $service->category->name,
            $service->provider->business_name,
            $service->provider->description,
            $this->packageSearchText($service),
        ]));

        foreach ($tokens as $token) {
            if (Str::contains($haystack, $token)) {
                $score += 8;
                $reasons[] = 'Cocok dengan kata kunci: '.$token;
            }
        }

        if (! $categoryGuess && ! collect($reasons)->contains(fn (string $reason): bool => Str::startsWith($reason, 'Cocok dengan kata kunci:'))) {
            return [
                'service' => $service,
                'package' => null,
                'score' => 0,
                'reasons' => [],
            ];
        }

        $package = $this->suggestPackage($service, $tokens, $categoryGuess);

        if ($package) {
            $score += $package->is_inspection ? 5 : 12;
            $reasons[] = 'Rekomendasi pekerjaan: '.$package->name;

            if ($budget && $package->price && (float) $package->price <= $budget) {
                $score += 8;
                $reasons[] = 'Paket masuk budget';
            }
        }

        if ($city && in_array($city, [$service->location_area, $service->provider->city], true)) {
            $score += 20;
            $reasons[] = 'Tersedia di '.$city;
        }

        if ($budget && $this->fitsBudget($service, $budget)) {
            $score += 10;
            $reasons[] = 'Masuk rentang budget';
        }

        if (in_array($urgency, ['today', 'emergency'], true) && $service->supports_emergency) {
            $score += 18;
            $reasons[] = 'Mendukung paket darurat';
        }

        if ($service->warranty_days) {
            $score += 6;
            $reasons[] = $service->warrantyLabel();
        }

        if ($service->hasJasaDekatGuarantee()) {
            $score += 8;
            $reasons[] = 'Masuk Jaminan JasaDekat';
        }

        $score += (int) floor($service->provider->trustScore() / 8);

        return [
            'service' => $service,
            'package' => $package,
            'score' => $score,
            'reasons' => array_values(array_unique(array_filter($reasons))),
        ];
    }

    private function suggestPackage(Service $service, Collection $tokens, ?string $categoryGuess): ?ServicePackage
    {
        $packages = $this->activePackages($service);

        if ($packages->isEmpty()) {
            return null;
        }

        $rankedPackages = $packages->map(function (ServicePackage $package) use ($tokens): array {
            $score = 0;
            $haystack = Str::lower(implode(' ', [
                $package->name,
                $package->description,
                implode(' ', $package->keywords ?? []),
            ]));

            foreach ($tokens as $token) {
                if (Str::contains($haystack, $token)) {
                    $score += 14;
                }
            }

            if ($package->is_inspection) {
                $score += 1;
            }

            return [
                'package' => $package,
                'score' => $score,
            ];
        });

        $best = $rankedPackages->sortByDesc('score')->first();

        if (($best['score'] ?? 0) > 1) {
            return $best['package'];
        }

        if ($categoryGuess) {
            return $packages->firstWhere('is_inspection', true) ?: $packages->first();
        }

        return null;
    }

    private function packageSearchText(Service $service): string
    {
        return $this->activePackages($service)
            ->map(fn (ServicePackage $package): string => implode(' ', [
                $package->name,
                $package->description,
                implode(' ', $package->keywords ?? []),
            ]))
            ->implode(' ');
    }

    /**
     * @return Collection<int, ServicePackage>
     */
    private function activePackages(Service $service): Collection
    {
        if ($service->relationLoaded('activePackages')) {
            return $service->activePackages;
        }

        if ($service->relationLoaded('packages')) {
            return $service->packages->where('is_active', true)->values();
        }

        return $service->activePackages()->get();
    }

    private function fitsBudget(Service $service, float $budget): bool
    {
        if ($service->price_start && (float) $service->price_start <= $budget) {
            return true;
        }

        return $service->price_max && (float) $service->price_max <= $budget;
    }

    private function urgencyLabel(string $urgency): string
    {
        return match ($urgency) {
            'today' => 'Butuh hari ini',
            'emergency' => 'Darurat',
            default => 'Normal',
        };
    }

    private function emptyMessage(?string $city, ?string $categoryGuess): string
    {
        if ($city && $categoryGuess) {
            return 'Belum ada layanan '.$categoryGuess.' yang cocok di '.$city.'. Coba kota terdekat atau ubah kata kunci.';
        }

        if ($city) {
            return 'Belum ada layanan yang cocok di '.$city.'. Coba kata kunci lain atau kota terdekat.';
        }

        return 'Belum ada layanan yang cocok. Coba jelaskan masalah dengan kata kunci yang lebih spesifik.';
    }

    private function isVagueNeed(string $need, Collection $tokens, ?string $categoryGuess): bool
    {
        if ($categoryGuess) {
            return false;
        }

        $normalized = Str::lower($need);

        if ($tokens->isEmpty()) {
            return true;
        }

        $hasVaguePhrase = Str::contains($normalized, [
            'gatau',
            'ga tau',
            'gak tau',
            'nggak tau',
            'tidak tahu',
            'mau ngapain',
            'harus ngapain',
            'bingung',
        ]);

        return $hasVaguePhrase && $tokens->count() <= 2;
    }

    private function vagueMessage(?string $city): string
    {
        $cityText = $city ? ' di '.$city : '';

        return 'Aku belum bisa mencocokkan layanan'.$cityText.' karena kebutuhannya belum jelas. Coba tulis masalahnya, misalnya "AC bocor", "pipa mampet", "motor mogok", atau "rumah perlu cleaning".';
    }
}
