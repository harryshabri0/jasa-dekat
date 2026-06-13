<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Provider\StoreServiceRequest;
use App\Http\Requests\Provider\UpdateServiceRequest;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\ServiceCategory;
use App\Support\IndonesiaCities;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $provider = $request->user()->providerProfile()->firstOrFail();

        return view('provider.services.index', [
            'services' => $provider->services()->with('category')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('provider.services.create', [
            'categories' => ServiceCategory::orderBy('name')->get(),
            'allCities' => IndonesiaCities::all(),
        ]);
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $provider = $request->user()->providerProfile()->firstOrFail();
        $data = $request->validated();
        unset($data['packages']);

        $data['provider_id'] = $provider->id;
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['supports_emergency'] = $request->boolean('supports_emergency');

        $service = Service::create($data);
        $this->syncPackages($request, $service);
        $this->storeImages($request, $service);

        return redirect()
            ->route('provider.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Request $request, Service $service): View
    {
        $this->authorizeProviderService($request, $service);

        $service->load('packages');

        return view('provider.services.edit', [
            'service' => $service,
            'categories' => ServiceCategory::orderBy('name')->get(),
            'allCities' => IndonesiaCities::all(),
        ]);
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $this->authorizeProviderService($request, $service);

        $data = $request->validated();
        unset($data['packages']);

        $data['supports_emergency'] = $request->boolean('supports_emergency');

        if ($service->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug($data['title'], $service->id);
        }

        $service->update($data);
        $this->syncPackages($request, $service);
        $this->storeImages($request, $service);

        return redirect()
            ->route('provider.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Request $request, Service $service): RedirectResponse
    {
        $this->authorizeProviderService($request, $service);

        $service->update(['status' => 'inactive']);

        return back()->with('success', 'Layanan sudah dinonaktifkan.');
    }

    private function authorizeProviderService(Request $request, Service $service): void
    {
        abort_unless($service->provider_id === $request->user()->providerProfile?->id, 403);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (Service::where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function storeImages(Request $request, Service $service): void
    {
        foreach ($request->file('images', []) as $image) {
            $service->images()->create([
                'image_path' => $image->store('service-images', 'public'),
            ]);
        }
    }

    private function syncPackages(Request $request, Service $service): void
    {
        if (! $request->has('packages')) {
            return;
        }

        $keptIds = [];

        foreach (array_values($request->input('packages', [])) as $index => $packageData) {
            $name = trim((string) ($packageData['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            $package = null;
            $packageId = (int) ($packageData['id'] ?? 0);

            if ($packageId > 0) {
                $package = $service->packages()->whereKey($packageId)->first();
            }

            $payload = [
                'name' => $name,
                'description' => trim((string) ($packageData['description'] ?? '')) ?: null,
                'price' => filled($packageData['price'] ?? null) ? (float) $packageData['price'] : null,
                'price_type' => $packageData['price_type'] ?? 'fixed',
                'is_inspection' => filter_var($packageData['is_inspection'] ?? false, FILTER_VALIDATE_BOOL),
                'keywords' => $this->normalizeKeywords($packageData['keywords'] ?? ''),
                'sort_order' => (int) ($packageData['sort_order'] ?? $index),
                'is_active' => filter_var($packageData['is_active'] ?? true, FILTER_VALIDATE_BOOL),
            ];

            if ($package instanceof ServicePackage) {
                $package->update($payload);
            } else {
                $package = $service->packages()->create($payload);
            }

            $keptIds[] = $package->id;
        }

        $service->packages()
            ->when($keptIds !== [], fn ($query) => $query->whereNotIn('id', $keptIds))
            ->delete();
    }

    /**
     * @return array<int, string>
     */
    private function normalizeKeywords(string $keywords): array
    {
        return collect(explode(',', $keywords))
            ->map(fn (string $keyword): string => trim(Str::lower($keyword)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
