@extends('layouts.app', ['title' => 'Diagnosa AI - JasaDekat'])

@section('content')
  <section class="w-full bg-white px-4 py-10 sm:px-8 lg:px-16">
    <div class="grid gap-8 lg:grid-cols-[.9fr_1.1fr] lg:items-start">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Diagnosa AI</p>
        <h1 class="mt-2 text-4xl font-black leading-tight text-slate-950">Ceritakan masalahnya, JasaDekat carikan layanan yang tersedia.</h1>
        <p class="mt-4 leading-8 text-slate-600">Smart Match membaca kebutuhan, kota, budget, urgensi, trust score provider, garansi, dan paket darurat. Hasilnya hanya mengambil layanan aktif dari marketplace.</p>

        <div class="mt-6 grid gap-3 sm:grid-cols-3">
          <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <p class="text-sm font-bold text-slate-950">1. Diagnosa</p>
            <p class="mt-1 text-sm text-slate-600">Kategori dan urgensi dipetakan dari masalah.</p>
          </div>
          <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <p class="text-sm font-bold text-slate-950">2. Cocokkan</p>
            <p class="mt-1 text-sm text-slate-600">Provider aktif di kota tersedia diprioritaskan.</p>
          </div>
          <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <p class="text-sm font-bold text-slate-950">3. Booking</p>
            <p class="mt-1 text-sm text-slate-600">Buka detail layanan dan pilih jadwal.</p>
          </div>
        </div>
      </div>

      <form method="GET" action="{{ route('diagnosis.index') }}" data-analytics-event="diagnosis_submit" class="rounded-lg border border-slate-200 bg-slate-50 p-5 shadow-sm">
        <label class="block">
          <span class="text-sm font-semibold text-slate-700">Masalah atau kebutuhan</span>
          <textarea name="need" rows="5" required placeholder="Contoh: AC bocor dan kurang dingin, butuh teknisi hari ini di Bogor" class="mt-1">{{ request('need') }}</textarea>
        </label>

        <div class="mt-4 grid gap-3 sm:grid-cols-3">
          <label>
            <span class="text-sm font-semibold text-slate-700">Kota</span>
            <select name="city" class="mt-1">
              <option value="">Semua kota tersedia</option>
              @foreach($availableCities as $city)
                <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
              @endforeach
            </select>
          </label>
          <label>
            <span class="text-sm font-semibold text-slate-700">Urgensi</span>
            <select name="urgency" class="mt-1">
              <option value="normal" @selected(request('urgency', 'normal') === 'normal')>Normal</option>
              <option value="today" @selected(request('urgency') === 'today')>Butuh hari ini</option>
              <option value="emergency" @selected(request('urgency') === 'emergency')>Darurat</option>
            </select>
          </label>
          <label>
            <span class="text-sm font-semibold text-slate-700">Budget</span>
            <input name="budget" type="number" value="{{ request('budget') }}" placeholder="Opsional" class="mt-1">
          </label>
        </div>

        <button class="mt-5 w-full rounded-md bg-cyan-600 px-5 py-3 font-semibold text-white hover:bg-cyan-700">Lihat Smart Match</button>
      </form>
    </div>
  </section>

  @if($result)
    <section class="w-full px-4 py-10 sm:px-8 lg:px-16">
      <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
          <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Hasil diagnosa</p>
          <h2 class="mt-2 text-3xl font-black text-slate-950">
            {{ $result['category_guess'] ? 'Kemungkinan kategori: '.$result['category_guess'] : 'Smart Match layanan tersedia' }}
          </h2>
          <p class="mt-2 text-slate-600">Urgensi: <span class="font-semibold">{{ $result['urgency_label'] }}</span></p>
        </div>
        <a href="{{ route('services.index', request()->only(['city', 'budget'])) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Lihat Semua Layanan</a>
      </div>

      @if($result['matches']->isNotEmpty())
        <div class="grid gap-6 lg:grid-cols-2">
          @foreach($result['matches'] as $match)
            @php
              $service = $match['service'];
              $package = $match['package'] ?? null;
              $detailUrl = $package
                ? route('services.show', ['service' => $service, 'package' => $package->id])
                : route('services.show', $service);
            @endphp
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
              <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                  <p class="text-xs font-semibold uppercase tracking-wide text-cyan-700">{{ $service->category->name }}</p>
                  <h3 class="mt-1 text-xl font-black text-slate-950">
                    <a href="{{ $detailUrl }}">{{ $service->title }}</a>
                  </h3>
                  <p class="mt-2 text-sm text-slate-600">{{ $service->provider->business_name }} - {{ $service->location_area ?: $service->provider->city }}</p>
                </div>
                <div class="rounded-lg bg-cyan-50 px-3 py-2 text-center ring-1 ring-cyan-100">
                  <p class="text-xs font-semibold text-cyan-700">Skor cocok</p>
                  <p class="text-xl font-black text-cyan-950">{{ $match['score'] }}</p>
                </div>
              </div>

              <p class="mt-4 line-clamp-2 text-sm leading-6 text-slate-600">{{ $service->description }}</p>

              @if($package)
                <div class="mt-4 rounded-lg border border-cyan-100 bg-cyan-50 p-4">
                  <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                      <p class="text-xs font-semibold uppercase tracking-wide text-cyan-700">Rekomendasi pekerjaan</p>
                      <h4 class="mt-1 font-bold text-cyan-950">{{ $package->name }}</h4>
                      @if($package->description)
                        <p class="mt-1 text-sm leading-6 text-cyan-900">{{ $package->description }}</p>
                      @endif
                    </div>
                    <div class="text-right">
                      <p class="text-sm font-black text-cyan-950">{{ $package->formattedPrice() }}</p>
                      @if($package->is_inspection)
                        <span class="mt-2 inline-flex rounded-full bg-white px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-100">Pengecekan</span>
                      @endif
                    </div>
                  </div>
                </div>
              @endif

              <div class="mt-4 grid gap-3 sm:grid-cols-3">
                <div class="rounded-md bg-slate-50 p-3">
                  <p class="text-xs text-slate-500">Harga</p>
                  <p class="mt-1 text-sm font-bold text-slate-900">{{ $service->priceRangeLabel() }}</p>
                </div>
                <div class="rounded-md bg-slate-50 p-3">
                  <p class="text-xs text-slate-500">Trust score</p>
                  <p class="mt-1 text-sm font-bold text-slate-900">{{ $service->provider->trustScore() }}/100</p>
                </div>
                <div class="rounded-md bg-slate-50 p-3">
                  <p class="text-xs text-slate-500">Rating</p>
                  <p class="mt-1 text-sm font-bold text-slate-900">{{ number_format($service->provider->averageRating(), 1) }}/5</p>
                </div>
              </div>

              <div class="mt-4 flex flex-wrap gap-2">
                @foreach($match['reasons'] as $reason)
                  <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $reason }}</span>
                @endforeach
                @if($service->emergencyLabel())
                  <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 ring-1 ring-rose-100">{{ $service->emergencyLabel() }}</span>
                @endif
              </div>

              <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                <p class="text-xs text-slate-500">Hasil Smart Match bukan harga final. Provider tetap mengonfirmasi kondisi pekerjaan.</p>
                <a href="{{ $detailUrl }}" data-analytics-event="diagnosis_result_detail_click" data-analytics-label="{{ $service->title }}" class="rounded-md bg-cyan-600 px-4 py-2 text-sm font-semibold text-white hover:bg-cyan-700">Lihat Detail</a>
              </div>
            </article>
          @endforeach
        </div>
      @else
        <div class="rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center text-slate-600">{{ $result['empty_message'] }}</div>
      @endif
    </section>
  @endif
@endsection
