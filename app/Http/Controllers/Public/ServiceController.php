<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\IndonesiaCities;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderIndex($request);
    }

    public function suggest(Request $request): JsonResponse
    {
        $search = trim($request->string('q')->toString());

        if (mb_strlen($search) < 2) {
            return response()->json([]);
        }

        $services = Service::active()
            ->with(['category:id,name,slug', 'provider:id,business_name,city,is_blocked'])
            ->whereHas('provider', fn (Builder $query) => $query->where('is_blocked', false))
            ->tap(function (Builder $query) use ($search): void {
                $this->applySearchFilter($query, $search);
            })
            ->take(12)
            ->get();

        $suggestions = collect();

        foreach ($services as $service) {
            $city = $service->location_area ?: $service->provider?->city;

            $suggestions->push([
                'label' => $service->title,
                'type' => 'Layanan',
                'url' => route('services.show', $service),
            ]);

            if ($city) {
                $suggestions->push([
                    'label' => $service->category->name.' di '.$city,
                    'type' => 'Kategori tersedia',
                    'url' => route('services.seo', [
                        'categorySlug' => $service->category->slug,
                        'citySlug' => Str::slug($city),
                    ]),
                ]);

                $suggestions->push([
                    'label' => $city,
                    'type' => 'Kota',
                    'url' => route('services.index', ['city' => $city]),
                ]);
            }
        }

        return response()->json(
            $suggestions
                ->unique(fn (array $item): string => $item['type'].'|'.$item['label'])
                ->take(8)
                ->values()
        );
    }

    public function seo(Request $request, string $categorySlug, string $citySlug): View
    {
        $category = ServiceCategory::where('slug', $categorySlug)->firstOrFail();
        $city = IndonesiaCities::fromSlug($citySlug);

        abort_unless($city, 404);

        $request->merge([
            'category' => $category->slug,
            'city' => $city,
        ]);

        return $this->renderIndex($request, 'Jasa '.$category->name.' di '.$city);
    }

    private function renderIndex(Request $request, ?string $heading = null): View
    {
        $ratingSubquery = '(select coalesce(avg(reviews.rating), 0) from reviews where reviews.provider_id = services.provider_id)';

        $services = Service::active()
            ->with(['category', 'provider.reviews', 'images'])
            ->whereHas('provider', fn ($query) => $query->where('is_blocked', false))
            ->when($request->filled('search'), function ($query) use ($request): void {
                $this->applySearchFilter($query, $request->string('search')->toString());
            })
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $request->string('category')));
            })
            ->when($request->filled('city'), function ($query) use ($request): void {
                $this->applyCityFilter($query, $request->string('city')->toString());
            })
            ->when($request->filled('min_price'), fn ($query) => $query->where('price_start', '>=', (float) $request->input('min_price')))
            ->when($request->filled('max_price'), fn ($query) => $query->where('price_start', '<=', (float) $request->input('max_price')))
            ->when($request->boolean('verified'), fn ($query) => $query->whereHas('provider', fn ($providerQuery) => $providerQuery->where('is_verified', true)))
            ->when($request->boolean('emergency'), fn ($query) => $query->where('supports_emergency', true))
            ->when($request->boolean('warranty'), fn ($query) => $query->whereNotNull('warranty_days')->where('warranty_days', '>', 0))
            ->when($request->filled('rating'), fn ($query) => $query->whereRaw($ratingSubquery.' >= ?', [(float) $request->input('rating')]))
            ->when($request->input('sort') === 'price_low', fn ($query) => $query->orderByRaw('price_start is null')->orderBy('price_start'))
            ->when($request->input('sort') === 'price_high', fn ($query) => $query->orderByDesc('price_start'))
            ->when($request->input('sort') === 'rating', fn ($query) => $query->orderByRaw($ratingSubquery.' desc'))
            ->when(! in_array($request->input('sort'), ['price_low', 'price_high', 'rating'], true), fn ($query) => $query->latest())
            ->paginate(9)
            ->withQueryString();

        $categories = $this->availableCategories();
        $availableCities = $this->availableCities();
        $selectableCategorySlugs = $this->availableCategories($request->string('city')->toString())->pluck('slug')->all();
        $selectableCities = $this->availableCities($request->string('category')->toString());

        return view('public.services.index', [
            'services' => $services,
            'categories' => $categories,
            'availableCities' => $availableCities,
            'selectableCategorySlugs' => $selectableCategorySlugs,
            'selectableCities' => $selectableCities,
            'seoLinks' => $this->availableSeoLinks($request->string('search')->toString()),
            'heading' => $heading ?? 'Daftar jasa lokal',
        ]);
    }

    private function availableCategories(string $city = ''): Collection
    {
        return ServiceCategory::whereHas('services', function (Builder $query) use ($city): void {
            $query->active()
                ->whereHas('provider', fn (Builder $providerQuery) => $providerQuery->where('is_blocked', false));

            if ($city !== '') {
                $this->applyCityFilter($query, $city);
            }
        })
            ->orderBy('name')
            ->get();
    }

    /**
     * @return array<int, string>
     */
    private function availableCities(string $categorySlug = ''): array
    {
        $masterCities = collect(IndonesiaCities::all());

        return Service::active()
            ->with(['category:id,slug', 'provider:id,city'])
            ->whereHas('provider', fn (Builder $query) => $query->where('is_blocked', false))
            ->when($categorySlug !== '', function (Builder $query) use ($categorySlug): void {
                $query->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('slug', $categorySlug));
            })
            ->get(['id', 'category_id', 'provider_id', 'location_area'])
            ->flatMap(fn (Service $service): array => [
                $service->location_area,
                $service->provider?->city,
            ])
            ->filter()
            ->map(fn (string $city): string => trim($city))
            ->filter(fn (string $city): bool => $masterCities->contains($city))
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    private function applyCityFilter(Builder $query, string $city): void
    {
        $query->where(function (Builder $cityQuery) use ($city): void {
            $cityQuery->where('location_area', $city)
                ->orWhereHas('provider', fn (Builder $providerQuery) => $providerQuery->where('city', $city));
        });
    }

    private function applySearchFilter(Builder $query, string $search): void
    {
        $likeSearch = '%'.$search.'%';

        $query->where(function (Builder $searchQuery) use ($likeSearch): void {
            $searchQuery->where('title', 'like', $likeSearch)
                ->orWhere('description', 'like', $likeSearch)
                ->orWhere('location_area', 'like', $likeSearch)
                ->orWhereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('name', 'like', $likeSearch))
                ->orWhereHas('provider', function (Builder $providerQuery) use ($likeSearch): void {
                    $providerQuery->where('business_name', 'like', $likeSearch)
                        ->orWhere('description', 'like', $likeSearch)
                        ->orWhere('city', 'like', $likeSearch)
                        ->orWhere('address', 'like', $likeSearch)
                        ->orWhere('portfolio_note', 'like', $likeSearch)
                        ->orWhere('service_areas', 'like', $likeSearch);
                });
        });
    }

    private function availableSeoLinks(string $search = ''): Collection
    {
        $masterCities = collect(IndonesiaCities::all());

        return Service::active()
            ->with(['category:id,name,slug', 'provider:id,city'])
            ->whereHas('provider', fn ($query) => $query->where('is_blocked', false))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $this->applySearchFilter($query, $search);
            })
            ->get(['id', 'category_id', 'provider_id', 'location_area'])
            ->flatMap(function (Service $service) use ($masterCities): Collection {
                return collect([$service->location_area, $service->provider?->city])
                    ->filter()
                    ->map(fn (string $city): string => trim($city))
                    ->filter(fn (string $city): bool => $masterCities->contains($city))
                    ->map(fn (string $city): array => [
                        'key' => $service->category->slug.'|'.$city,
                        'label' => $service->category->name.' di '.$city,
                        'url' => route('services.seo', [
                            'categorySlug' => $service->category->slug,
                            'citySlug' => Str::slug($city),
                        ]),
                    ]);
            })
            ->unique('key')
            ->sortBy('label')
            ->take(16)
            ->values()
            ->map(fn (array $link): array => [
                'label' => $link['label'],
                'url' => $link['url'],
            ]);
    }

    public function show(Service $service): View
    {
        abort_if($service->provider->is_blocked, 404);

        $service->increment('view_count');

        $service->load([
            'category',
            'provider.user',
            'provider.reviews.customer',
            'images',
            'packages',
        ]);

        return view('public.services.show', [
            'service' => $service,
        ]);
    }
}
