@extends('layouts.app', ['title' => $service->title.' - JasaDekat'])

@section('content')
  @php
    $categoryVisual = \App\Support\ServiceVisuals::forCategory($service->category?->name);
    $image = $service->images->first()?->url ?? $categoryVisual['src'];
    $imageAlt = $service->images->first() ? $service->title : $categoryVisual['alt'];
    $activePackages = $service->packages->where('is_active', true)->values();
    $selectedPackageId = old('service_package_id', request('package'));
    $selectedPackage = $activePackages->first(fn ($package) => (string) $package->id === (string) $selectedPackageId);
    $estimatedPrice = old('estimated_price', $selectedPackage?->price ? (int) $selectedPackage->price : (int) $service->price_start);
    $serviceText = \Illuminate\Support\Str::lower($service->title.' '.$service->category->name.' '.$service->description);
    $isAcService = \Illuminate\Support\Str::contains($serviceText, ['ac', 'pendingin']);
    $itemTypeLabel = $isAcService ? 'Tipe AC' : 'Tipe barang / kebutuhan';
    $itemTypePlaceholder = $isAcService ? 'Contoh: AC split, cassette, standing' : 'Contoh: motor matic, rumah 2 lantai, siswa kelas 7';
    $itemDetailLabel = $isAcService ? 'Detail AC' : 'Detail tambahan';
    $itemDetailPlaceholder = $isAcService ? 'Contoh: 1 PK, indoor bocor, outdoor berisik' : 'Contoh: luas area, durasi event, tingkat kelas, kondisi kerusakan';
  @endphp

  <section class="bg-white">
    <div class="grid w-full gap-8 px-4 py-10 sm:px-8 lg:grid-cols-[1.1fr_.9fr] lg:px-16">
      <div>
        <img src="{{ $image }}" alt="{{ $imageAlt }}" class="motion-reveal aspect-[16/10] w-full rounded-lg object-cover shadow-sm" style="object-position: {{ $categoryVisual['position'] }};">
      </div>
      <div class="motion-reveal motion-delay-1">
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">{{ $service->category->name }}</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">{{ $service->title }}</h1>
        <p class="mt-4 text-lg text-slate-600">{{ $service->description }}</p>
        <div class="mt-5 flex flex-wrap gap-3">
          <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700">{{ $service->priceRangeLabel() }}</span>
          <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700">{{ $service->location_area }}</span>
          <x-rating :value="$service->provider->averageRating()" :count="$service->provider->reviews->count()" />
          @if($service->warrantyLabel())
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700 ring-1 ring-emerald-100">{{ $service->warrantyLabel() }}</span>
          @endif
          @if($service->emergencyLabel())
            <span class="rounded-full bg-rose-50 px-3 py-1 text-sm font-semibold text-rose-700 ring-1 ring-rose-100">{{ $service->emergencyLabel() }}</span>
          @endif
        </div>

        <div class="mt-6 grid gap-3 sm:grid-cols-3">
          <div class="hover-lift rounded-lg border border-slate-200 bg-slate-50 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Harga transparan</p>
            <p class="mt-1 font-bold text-slate-950">{{ $service->priceRangeLabel() }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $service->price_note ?: 'Harga akhir menyesuaikan kondisi pekerjaan.' }}</p>
          </div>
          <div class="hover-lift rounded-lg border border-slate-200 bg-slate-50 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Trust score</p>
            <p class="mt-1 font-bold text-slate-950">{{ $service->provider->trustScore() }}/100</p>
            <p class="mt-1 text-xs text-slate-500">{{ $service->provider->trustLabel() }}</p>
          </div>
          <div class="hover-lift rounded-lg border border-slate-200 bg-slate-50 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jaminan JasaDekat</p>
            <p class="mt-1 font-bold text-slate-950">{{ $service->hasJasaDekatGuarantee() ? 'Aktif' : 'Belum aktif' }}</p>
            <p class="mt-1 text-xs text-slate-500">Alur booking, review, komplain, dan bantuan admin tersedia.</p>
          </div>
        </div>

        @if($activePackages->isNotEmpty())
          <div class="mt-8">
            <div class="flex flex-wrap items-end justify-between gap-3">
              <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Pilihan pekerjaan</p>
                <h2 class="mt-1 text-2xl font-black text-slate-950">Paket yang bisa langsung dipesan</h2>
              </div>
              <p class="text-sm text-slate-500">Pilih pengecekan kalau masalahnya belum pasti.</p>
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
              @foreach($activePackages as $package)
                <div class="hover-lift rounded-lg border border-slate-200 bg-slate-50 p-4">
                  <div class="flex items-start justify-between gap-3">
                    <div>
                      <h3 class="font-bold text-slate-950">{{ $package->name }}</h3>
                      <p class="mt-1 text-sm font-semibold text-cyan-700">{{ $package->formattedPrice() }}</p>
                    </div>
                    @if($package->is_inspection)
                      <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-100">Pengecekan</span>
                    @endif
                  </div>
                  @if($package->description)
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $package->description }}</p>
                  @endif
                </div>
              @endforeach
            </div>
          </div>
        @endif

        <div class="motion-reveal mt-8 rounded-lg border border-slate-200 bg-slate-50 p-5">
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="text-sm text-slate-500">Provider</p>
              <h2 class="text-xl font-bold">{{ $service->provider->business_name }}</h2>
              <p class="mt-1 text-sm text-slate-600">{{ $service->provider->city }}</p>
              @if($service->provider->operating_hours)
                <p class="mt-1 text-sm text-slate-600">{{ $service->provider->operating_hours }}</p>
              @endif
            </div>
            @if($service->provider->is_verified)
              <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700 ring-1 ring-emerald-200">Jaminan JD</span>
            @endif
          </div>
          <div class="mt-4 grid gap-3 sm:grid-cols-2">
            <div class="rounded-md bg-white p-3 ring-1 ring-slate-200">
              <p class="text-xs text-slate-500">Trust provider</p>
              <p class="font-semibold">{{ $service->provider->trustScore() }}/100 - {{ $service->provider->trustLabel() }}</p>
            </div>
            <div class="rounded-md bg-white p-3 ring-1 ring-slate-200">
              <p class="text-xs text-slate-500">Proteksi</p>
              <p class="font-semibold">{{ $service->hasJasaDekatGuarantee() ? 'Booking terlacak + bantuan admin' : 'Booking terlacak' }}</p>
            </div>
          </div>
          @if($service->provider->service_areas)
            <p class="mt-4 text-sm text-slate-600">Area layanan: <span class="font-semibold">{{ implode(', ', $service->provider->service_areas) }}</span></p>
          @endif
          @if($service->provider->availabilityDisplay())
            <div class="mt-4">
              <p class="text-sm font-semibold text-slate-700">Jadwal tersedia</p>
              <div class="mt-2 flex flex-wrap gap-2">
                @foreach($service->provider->availabilityDisplay() as $availability)
                  <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-slate-200">{{ $availability }}</span>
                @endforeach
              </div>
            </div>
          @endif
          <a href="{{ route('providers.show', $service->provider) }}" data-analytics-event="provider_profile_click" data-analytics-label="{{ $service->provider->business_name }}" class="mt-4 inline-flex rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-white">Lihat profil provider</a>
        </div>

        @auth
          @if(auth()->user()->role->value === 'customer')
            <form method="POST" action="{{ route('customer.bookings.store', $service) }}" data-analytics-event="booking_submit" data-analytics-label="{{ $service->title }}" class="mt-6 rounded-lg border border-slate-200 p-5">
              @csrf
              <h3 class="font-bold">Booking layanan</h3>
              @if($activePackages->isNotEmpty())
                <div class="mt-4">
                  <p class="text-sm font-semibold text-slate-700">Detail pekerjaan</p>
                  <div class="mt-2 grid gap-3 sm:grid-cols-2">
                    @foreach($activePackages as $package)
                      <label class="block cursor-pointer rounded-lg border border-slate-200 bg-slate-50 p-4 hover:border-cyan-300">
                        <div class="flex items-start gap-3">
                          <input
                            name="service_package_id"
                            type="radio"
                            value="{{ $package->id }}"
                            data-package-price="{{ $package->price ? (int) $package->price : '' }}"
                            @checked((string) $selectedPackageId === (string) $package->id)
                            class="mt-1 h-4 w-4 border-slate-300 text-cyan-600"
                          >
                          <span>
                            <span class="block font-bold text-slate-950">{{ $package->name }}</span>
                            <span class="mt-1 block text-sm font-semibold text-cyan-700">{{ $package->formattedPrice() }}</span>
                            @if($package->description)
                              <span class="mt-1 block text-sm leading-6 text-slate-600">{{ $package->description }}</span>
                            @endif
                          </span>
                        </div>
                      </label>
                    @endforeach
                  </div>
                  @error('service_package_id')
                    <p class="mt-2 text-sm font-semibold text-rose-600">{{ $message }}</p>
                  @enderror
                </div>
              @endif
              <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block">
                  <span class="text-sm font-semibold text-slate-700">Tanggal booking</span>
                  <input name="booking_date" type="datetime-local" required class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
                </label>
                <label class="block">
                  <span class="text-sm font-semibold text-slate-700">Estimasi budget</span>
                  <input id="estimated_price" name="estimated_price" type="number" value="{{ $estimatedPrice }}" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
                </label>
              </div>
              <div class="mt-4 grid gap-4 sm:grid-cols-[1fr_1fr_.45fr]">
                <label class="block">
                  <span class="text-sm font-semibold text-slate-700">{{ $itemTypeLabel }}</span>
                  <input name="item_type" value="{{ old('item_type') }}" placeholder="{{ $itemTypePlaceholder }}" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
                </label>
                <label class="block">
                  <span class="text-sm font-semibold text-slate-700">{{ $itemDetailLabel }}</span>
                  <input name="item_detail" value="{{ old('item_detail') }}" placeholder="{{ $itemDetailPlaceholder }}" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
                </label>
                <label class="block">
                  <span class="text-sm font-semibold text-slate-700">Jumlah</span>
                  <input name="quantity" type="number" min="1" max="50" value="{{ old('quantity', 1) }}" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
                </label>
              </div>
              <label class="mt-4 block">
                <span class="text-sm font-semibold text-slate-700">Kronologi masalah</span>
                <textarea name="problem_description" rows="3" placeholder="Contoh: AC kurang dingin sejak 2 hari, indoor menetes, belum pernah dicuci 6 bulan." class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">{{ old('problem_description') }}</textarea>
              </label>
              <label class="mt-4 block">
                <span class="text-sm font-semibold text-slate-700">Alamat pengerjaan</span>
                <textarea name="address" rows="3" required class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">{{ auth()->user()->address }}</textarea>
              </label>
              <label class="mt-4 block">
                <span class="text-sm font-semibold text-slate-700">Catatan</span>
                <textarea name="note" rows="3" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600"></textarea>
              </label>
              <button class="mt-4 rounded-md bg-cyan-600 px-5 py-2.5 font-semibold text-white hover:bg-cyan-700">Buat booking</button>
            </form>
          @endif
        @else
          <a href="{{ route('login') }}" data-analytics-event="login_for_booking_click" data-analytics-label="{{ $service->title }}" class="mt-6 inline-flex rounded-md bg-cyan-600 px-5 py-2.5 font-semibold text-white hover:bg-cyan-700">Masuk untuk booking</a>
        @endauth
      </div>
    </div>
  </section>

  @if($activePackages->isNotEmpty())
    <script>
      document.querySelectorAll('input[name="service_package_id"]').forEach((input) => {
        input.addEventListener('change', () => {
          const budget = document.getElementById('estimated_price');

          if (budget && input.dataset.packagePrice) {
            budget.value = input.dataset.packagePrice;
          }
        });
      });
    </script>
  @endif

  <section class="w-full px-4 py-10 sm:px-8 lg:px-16">
    <h2 class="text-2xl font-black text-slate-950">Review provider</h2>
    <div class="mt-5 grid gap-4 md:grid-cols-2">
      @forelse($service->provider->reviews as $review)
        <article class="rounded-lg border border-slate-200 bg-white p-5">
          <x-rating :value="$review->rating" />
          <div class="mt-3 grid gap-2 text-xs text-slate-600 sm:grid-cols-2">
            @foreach($review->aspectRatings() as $label => $value)
              @if($value)
                <div class="rounded-md bg-slate-50 px-3 py-2">
                  <span class="font-semibold text-slate-800">{{ $label }}</span>: {{ $value }}/5
                </div>
              @endif
            @endforeach
          </div>
          <p class="mt-3 text-slate-700">{{ $review->comment }}</p>
          <p class="mt-3 text-sm font-semibold text-slate-500">{{ $review->customer->name }}</p>
        </article>
      @empty
        <p class="text-slate-600">Belum ada review.</p>
      @endforelse
    </div>
  </section>
@endsection
