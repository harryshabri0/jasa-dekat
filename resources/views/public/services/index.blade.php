@extends('layouts.app', ['title' => 'Daftar Jasa - JasaDekat'])

@section('content')
  <section class="w-full px-4 py-10 sm:px-8 lg:px-16">
    <div class="motion-reveal mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Marketplace</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">{{ $heading }}</h1>
    </div>

    @php
      $advancedFiltersOpen = request()->hasAny(['category', 'city', 'min_price', 'max_price', 'rating', 'sort', 'verified', 'emergency', 'warranty']);
    @endphp

    <form id="service-filter-form" method="GET" data-analytics-event="service_filter_submit" class="motion-reveal search-panel mb-8 rounded-lg border border-slate-200 bg-white p-4">
      <div class="grid gap-3 md:grid-cols-[1fr_auto_auto]">
        <div class="relative">
          <input id="service-search-input" name="search" value="{{ request('search') }}" placeholder="Cari nama layanan, kategori, atau kota" autocomplete="off" data-autosubmit data-debounce="650" class="rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
          <div id="service-search-suggestions" class="absolute left-0 right-0 top-[calc(100%+0.35rem)] z-30 hidden overflow-hidden rounded-lg border border-slate-200 bg-white shadow-lg"></div>
        </div>
        <button id="filter-panel-toggle" type="button" aria-expanded="{{ $advancedFiltersOpen ? 'true' : 'false' }}" aria-controls="service-filter-panel" class="rounded-md border border-slate-300 bg-white px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">Filter</button>
        @if(request()->query())
          <a href="{{ route('services.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
        @endif
      </div>

      <div id="service-filter-panel" class="{{ $advancedFiltersOpen ? '' : 'hidden' }} mt-4 grid gap-3 lg:grid-cols-[180px_180px_130px_130px_140px_140px_120px_120px_120px]">
        <select name="category" data-autosubmit class="rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
          <option value="">Kategori tersedia</option>
          @foreach($categories as $category)
            @php($isSelectableCategory = in_array($category->slug, $selectableCategorySlugs, true))
            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug) @disabled(! $isSelectableCategory && request('category') !== $category->slug)>
              {{ $category->name }}{{ $isSelectableCategory ? '' : ' - belum tersedia di kota ini' }}
            </option>
          @endforeach
        </select>
        <select name="city" data-autosubmit class="rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
          <option value="">Kota tersedia</option>
          @foreach($availableCities as $city)
            @php($isSelectableCity = in_array($city, $selectableCities, true))
            <option value="{{ $city }}" @selected(request('city') === $city) @disabled(! $isSelectableCity && request('city') !== $city)>
              {{ $city }}{{ $isSelectableCity ? '' : ' - belum tersedia untuk kategori ini' }}
            </option>
          @endforeach
        </select>
        <input name="min_price" type="number" value="{{ request('min_price') }}" placeholder="Harga min" data-autosubmit data-debounce="700">
        <input name="max_price" type="number" value="{{ request('max_price') }}" placeholder="Harga max" data-autosubmit data-debounce="700">
        <select name="rating" data-autosubmit>
          <option value="">Rating</option>
          @foreach([4.5, 4, 3] as $rating)
            <option value="{{ $rating }}" @selected((string) request('rating') === (string) $rating)>Min {{ $rating }}</option>
          @endforeach
        </select>
        <select name="sort" data-autosubmit>
          <option value="">Terbaru</option>
          <option value="rating" @selected(request('sort') === 'rating')>Rating terbaik</option>
          <option value="price_low" @selected(request('sort') === 'price_low')>Harga rendah</option>
          <option value="price_high" @selected(request('sort') === 'price_high')>Harga tinggi</option>
        </select>
        <label class="flex items-center gap-2 rounded-md border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">
          <input name="verified" type="checkbox" value="1" @checked(request()->boolean('verified')) data-autosubmit class="h-4 w-4 rounded border-slate-300 text-cyan-600">
          Verified
        </label>
        <label class="flex items-center gap-2 rounded-md border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">
          <input name="emergency" type="checkbox" value="1" @checked(request()->boolean('emergency')) data-autosubmit class="h-4 w-4 rounded border-slate-300 text-cyan-600">
          Darurat
        </label>
        <label class="flex items-center gap-2 rounded-md border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">
          <input name="warranty" type="checkbox" value="1" @checked(request()->boolean('warranty')) data-autosubmit class="h-4 w-4 rounded border-slate-300 text-cyan-600">
          Garansi
        </label>
      </div>
    </form>

    @if($seoLinks->isNotEmpty())
      <div class="mb-8 flex flex-wrap gap-2">
        @foreach($seoLinks as $link)
          <a href="{{ $link['url'] }}" data-analytics-event="seo_recommendation_click" data-analytics-label="{{ $link['label'] }}" class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 transition hover:border-cyan-200 hover:bg-cyan-50 hover:text-cyan-700">{{ $link['label'] }}</a>
        @endforeach
      </div>
    @endif

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      @forelse($services as $service)
        <x-service-card :service="$service" />
      @empty
        <div class="rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center text-slate-600 md:col-span-2 lg:col-span-3">Belum ada layanan yang cocok.</div>
      @endforelse
    </div>

    <div class="mt-8">{{ $services->links() }}</div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('service-filter-form');
      const panel = document.getElementById('service-filter-panel');
      const toggle = document.getElementById('filter-panel-toggle');

      if (!form || !panel || !toggle) {
        return;
      }

      toggle.addEventListener('click', () => {
        const isHidden = panel.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
      });

      let submitTimer;
      const submitForm = (delay = 120) => {
        window.clearTimeout(submitTimer);
        submitTimer = window.setTimeout(() => {
          form.querySelectorAll('input, select').forEach((field) => {
            if (field.name && field.type !== 'checkbox' && field.value === '') {
              field.disabled = true;
            }
          });

          form.requestSubmit ? form.requestSubmit() : form.submit();
        }, delay);
      };

      form.querySelectorAll('[data-autosubmit]').forEach((field) => {
        const eventName = field.matches('input[type="text"], input[type="number"], input:not([type])') ? 'input' : 'change';

        field.addEventListener(eventName, () => {
          submitForm(Number(field.dataset.debounce || 120));
        });
      });

      const searchInput = document.getElementById('service-search-input');
      const suggestions = document.getElementById('service-search-suggestions');
      let suggestTimer;

      const hideSuggestions = () => {
        suggestions.classList.add('hidden');
        suggestions.innerHTML = '';
      };

      if (searchInput && suggestions) {
        searchInput.addEventListener('input', () => {
          window.clearTimeout(suggestTimer);

          const query = searchInput.value.trim();
          if (query.length < 2) {
            hideSuggestions();
            return;
          }

          suggestTimer = window.setTimeout(async () => {
            try {
              const response = await fetch(`{{ route('services.suggest') }}?q=${encodeURIComponent(query)}`, {
                headers: { 'Accept': 'application/json' }
              });
              const data = await response.json();

              if (!Array.isArray(data) || data.length === 0) {
                hideSuggestions();
                return;
              }

              suggestions.innerHTML = data.map((item) => `
                <a class="block px-4 py-3 hover:bg-slate-50" href="${item.url}">
                  <span class="block text-xs font-semibold uppercase tracking-wide text-cyan-700">${item.type}</span>
                  <span class="mt-0.5 block text-sm font-semibold text-slate-900">${item.label}</span>
                </a>
              `).join('');
              suggestions.classList.remove('hidden');
            } catch (error) {
              hideSuggestions();
            }
          }, 180);
        });

        document.addEventListener('click', (event) => {
          if (!suggestions.contains(event.target) && event.target !== searchInput) {
            hideSuggestions();
          }
        });
      }
    });
  </script>
@endsection
