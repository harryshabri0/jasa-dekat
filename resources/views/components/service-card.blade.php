@props(['service'])

@php
  $categoryVisual = \App\Support\ServiceVisuals::forCategory($service->category?->name);
  $image = $service->images->first()?->url
    ?? $categoryVisual['src'];
  $imageAlt = $service->images->first()
    ? $service->title
    : $categoryVisual['alt'];
@endphp

@php
  $rating = $service->provider->averageRating();
  $reviewCount = $service->provider->reviews->count();
@endphp

<article class="group motion-reveal hover-lift overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
  <a href="{{ route('services.show', $service) }}" data-analytics-event="service_card_image_click" data-analytics-label="{{ $service->title }}" class="block overflow-hidden">
    <img src="{{ $image }}" alt="{{ $imageAlt }}" loading="lazy" class="image-soft-zoom h-48 w-full object-cover" style="object-position: {{ $categoryVisual['position'] }};">
  </a>
  <div class="space-y-4 p-5">
    <div class="flex items-start justify-between gap-3">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-cyan-700">{{ $service->category->name }}</p>
        <h3 class="mt-1 text-lg font-bold text-slate-950">
          <a href="{{ route('services.show', $service) }}" data-analytics-event="service_card_title_click" data-analytics-label="{{ $service->title }}">{{ $service->title }}</a>
        </h3>
      </div>
      @if($service->provider->is_verified)
        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">Jaminan JD</span>
      @endif
    </div>
    <p class="line-clamp-2 text-sm text-slate-600">{{ $service->description }}</p>
    <div class="grid gap-2 text-sm text-slate-600 sm:grid-cols-2">
      <div class="rounded-md bg-slate-50 px-3 py-2">
        <p class="text-xs text-slate-500">Lokasi</p>
        <p class="font-semibold text-slate-800">{{ $service->location_area ?: $service->provider->city }}</p>
      </div>
      <div class="rounded-md bg-slate-50 px-3 py-2">
        <p class="text-xs text-slate-500">Trust score</p>
        <p class="font-semibold text-slate-800">{{ $service->provider->trustScore() }}/100</p>
      </div>
    </div>
    <div class="flex flex-wrap gap-2 text-xs text-slate-600">
      <span class="rounded-full bg-slate-100 px-2.5 py-1">{{ $service->view_count }} dilihat</span>
      <span class="rounded-full bg-slate-100 px-2.5 py-1">{{ number_format($rating, 1) }}/5 ({{ $reviewCount }})</span>
      @if($service->warrantyLabel())
        <span class="rounded-full bg-emerald-50 px-2.5 py-1 font-semibold text-emerald-700">{{ $service->warrantyLabel() }}</span>
      @endif
      @if($service->emergencyLabel())
        <span class="rounded-full bg-rose-50 px-2.5 py-1 font-semibold text-rose-700">Darurat</span>
      @endif
      @if($service->provider->operating_hours)
        <span class="rounded-full bg-slate-100 px-2.5 py-1">{{ $service->provider->operating_hours }}</span>
      @endif
    </div>
    <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
      <div>
        <p class="text-sm font-semibold text-slate-950">{{ $service->priceRangeLabel() }}</p>
        <p class="text-xs text-slate-500">{{ $service->provider->business_name }}</p>
      </div>
      <a href="{{ route('services.show', $service) }}" data-analytics-event="service_detail_click" data-analytics-label="{{ $service->title }}" class="rounded-md bg-cyan-600 px-3 py-2 text-sm font-semibold text-white hover:bg-cyan-700">Lihat Detail</a>
    </div>
  </div>
</article>
