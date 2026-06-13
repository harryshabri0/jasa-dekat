@extends('layouts.app', ['title' => 'JasaDekat - Marketplace Jasa Lokal'])

@section('content')
  <section class="relative overflow-hidden bg-slate-950 text-white">
    <img src="{{ asset('assets/images/jasadekat-hero.png') }}" alt="Customer berjabat tangan dengan penyedia jasa lokal" class="hero-media absolute inset-0 h-full w-full object-cover opacity-45">
    <div class="absolute inset-0 bg-slate-950/60"></div>
    <div class="relative grid min-h-[620px] w-full items-center gap-10 px-4 py-16 sm:px-8 lg:grid-cols-[1.05fr_.95fr] lg:px-16">
      <div class="motion-reveal">
        <p class="text-sm font-bold uppercase tracking-wide text-cyan-200">JasaDekat</p>
        <h1 class="mt-4 max-w-3xl text-4xl font-black leading-tight sm:text-6xl">Cari jasa lokal terpercaya tanpa ribet.</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-200">Temukan servis AC, montir panggilan, tukang listrik, cleaning service, guru les, fotografer, dan jasa lokal lain berdasarkan kategori serta lokasi.</p>
        <div class="mt-8 flex flex-wrap gap-3">
          <a href="{{ route('diagnosis.index') }}" data-analytics-event="hero_diagnosis_click" class="rounded-md bg-cyan-600 px-5 py-3 font-semibold text-white shadow-lg shadow-cyan-950/30 hover:bg-cyan-700">Diagnosa Masalah</a>
          <a href="{{ route('services.index') }}" data-analytics-event="hero_services_click" class="rounded-md border border-white/30 bg-white/10 px-5 py-3 font-semibold text-white hover:bg-white/15">Cari Jasa</a>
          <a href="{{ route('register') }}" data-analytics-event="hero_register_provider_click" class="rounded-md border border-white/30 bg-white/10 px-5 py-3 font-semibold text-white hover:bg-white/15">Daftar Provider</a>
        </div>
        <form action="{{ route('services.index') }}" data-analytics-event="hero_search_submit" class="search-panel mt-8 grid max-w-3xl gap-3 rounded-lg bg-white p-3 sm:grid-cols-[1fr_180px_auto]">
          <input name="search" placeholder="Cari jasa, misal servis AC" class="rounded-md border-slate-300 text-slate-900 focus:border-cyan-600 focus:ring-cyan-600">
          <select name="city" class="rounded-md border-slate-300 text-slate-900 focus:border-cyan-600 focus:ring-cyan-600">
            <option value="">Semua kota tersedia</option>
            @foreach($availableCities as $city)
              <option value="{{ $city }}">{{ $city }}</option>
            @endforeach
          </select>
          <button class="rounded-md bg-cyan-600 px-5 py-2.5 font-semibold text-white hover:bg-cyan-700">Lihat Rekomendasi</button>
        </form>
      </div>

      <div class="grid gap-4 lg:justify-end">
        <div class="motion-reveal motion-delay-2 w-full rounded-lg bg-white p-6 text-slate-900 shadow-2xl lg:max-w-xl">
          <p class="text-sm font-semibold text-cyan-700">Smart Match JasaDekat</p>
          <h2 class="mt-2 text-2xl font-black">Bingung harus pilih siapa?</h2>
          <p class="mt-3 leading-7 text-slate-600">Ceritakan masalahnya, sistem akan mencocokkan layanan aktif berdasarkan kota, budget, urgensi, trust score, garansi, dan paket darurat.</p>
          <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-md bg-slate-50 p-3">
              <p class="text-xs font-semibold text-slate-500">Contoh</p>
              <p class="mt-1 text-sm font-semibold">AC kurang dingin</p>
            </div>
            <div class="rounded-md bg-emerald-50 p-3">
              <p class="text-xs font-semibold text-emerald-700">Saran</p>
              <p class="mt-1 text-sm font-semibold text-emerald-900">Provider tersedia + trust score</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="fitur" class="w-full bg-white px-4 py-14 sm:px-8 lg:px-16">
    <div class="grid gap-8 lg:grid-cols-[.85fr_1.15fr] lg:items-start">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Masalah yang diselesaikan</p>
        <h2 class="mt-2 text-3xl font-black leading-tight text-slate-950">Tidak perlu lagi menebak-nebak dari kontak acak.</h2>
        <p class="mt-4 leading-8 text-slate-600">JasaDekat membantu customer melihat layanan, lokasi, provider, status booking, review, trust score, garansi, dan estimasi harga dalam satu alur yang lebih rapi.</p>
      </div>
      <div class="grid gap-4 md:grid-cols-3">
        <div class="motion-reveal hover-lift rounded-lg border border-slate-200 bg-slate-50 p-5">
          <h3 class="font-bold text-slate-950">Diagnosa AI</h3>
          <p class="mt-2 text-sm leading-6 text-slate-600">User cukup cerita masalah, lalu sistem bantu pilih layanan tersedia.</p>
        </div>
        <div class="motion-reveal motion-delay-1 hover-lift rounded-lg border border-slate-200 bg-slate-50 p-5">
          <h3 class="font-bold text-slate-950">Jaminan JasaDekat</h3>
          <p class="mt-2 text-sm leading-6 text-slate-600">Provider terverifikasi, alur komplain jelas, dan admin bisa membantu.</p>
        </div>
        <div class="motion-reveal motion-delay-2 hover-lift rounded-lg border border-slate-200 bg-slate-50 p-5">
          <h3 class="font-bold text-slate-950">Paket darurat</h3>
          <p class="mt-2 text-sm leading-6 text-slate-600">Filter layanan yang siap untuk kebutuhan mendesak hari ini.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="w-full px-4 py-14 sm:px-8 lg:px-16">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Kategori populer</p>
        <h2 class="mt-2 text-3xl font-black text-slate-950">Mulai dari kebutuhan paling dekat</h2>
      </div>
      <a href="{{ route('services.index') }}" data-analytics-event="category_all_click" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">Lihat Semua Kategori</a>
    </div>
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      @foreach($categories as $category)
        @php($categoryVisual = \App\Support\ServiceVisuals::forCategory($category->name))
        <a href="{{ route('services.index', ['category' => $category->slug]) }}" data-analytics-event="category_card_click" data-analytics-label="{{ $category->name }}" class="group motion-reveal hover-lift overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
          <div class="category-media relative h-28 overflow-hidden">
            <img src="{{ $categoryVisual['src'] }}" alt="{{ $categoryVisual['alt'] }}" loading="lazy" class="image-soft-zoom h-full w-full object-cover" style="object-position: {{ $categoryVisual['position'] }};">
            <div class="absolute bottom-3 left-3 z-10 grid h-10 w-10 place-items-center rounded-md bg-white text-sm font-black text-cyan-700 shadow-sm">{{ strtoupper(substr($category->name, 0, 2)) }}</div>
          </div>
          <div class="p-5">
            <h3 class="font-bold text-slate-950">{{ $category->name }}</h3>
            <p class="mt-2 text-sm text-slate-600">{{ $category->services_count }} layanan tersedia</p>
          </div>
        </a>
      @endforeach
    </div>
  </section>

  <section id="cara-kerja" class="border-y border-slate-200 bg-white">
    <div class="grid w-full gap-8 px-4 py-14 sm:px-8 lg:grid-cols-[.8fr_1.2fr] lg:px-16">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Cara kerja</p>
        <h2 class="mt-2 text-3xl font-black text-slate-950">Booking jasa dalam tiga langkah.</h2>
        <p class="mt-4 leading-8 text-slate-600">Alurnya dibuat singkat agar customer tidak bingung dan provider tetap punya kontrol atas booking masuk.</p>
      </div>
      <div class="grid gap-4 md:grid-cols-3">
        <div class="motion-reveal hover-lift rounded-lg border border-slate-200 p-5">
          <span class="text-sm font-bold text-orange-500">01</span>
          <h3 class="mt-3 font-bold">Cari layanan</h3>
          <p class="mt-2 text-sm leading-6 text-slate-600">Pakai search dan filter untuk menemukan jasa yang sesuai.</p>
        </div>
        <div class="motion-reveal motion-delay-1 hover-lift rounded-lg border border-slate-200 p-5">
          <span class="text-sm font-bold text-orange-500">02</span>
          <h3 class="mt-3 font-bold">Buat booking</h3>
          <p class="mt-2 text-sm leading-6 text-slate-600">Isi tanggal, alamat, catatan, lalu tunggu provider merespons.</p>
        </div>
        <div class="motion-reveal motion-delay-2 hover-lift rounded-lg border border-slate-200 p-5">
          <span class="text-sm font-bold text-orange-500">03</span>
          <h3 class="mt-3 font-bold">Beri review</h3>
          <p class="mt-2 text-sm leading-6 text-slate-600">Review hanya muncul setelah status booking selesai.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="w-full px-4 py-14 sm:px-8 lg:px-16">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Layanan pilihan</p>
        <h2 class="mt-2 text-3xl font-black text-slate-950">Bandingkan jasa yang siap dipesan</h2>
      </div>
      <a href="{{ route('services.index') }}" data-analytics-event="featured_services_click" class="rounded-md bg-cyan-600 px-4 py-2 text-sm font-semibold text-white hover:bg-cyan-700">Cari Jasa Sekarang</a>
    </div>
    <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
      @foreach($services->take(4) as $service)
        <x-service-card :service="$service" />
      @endforeach
    </div>
  </section>

  <section class="w-full bg-slate-900 px-4 py-14 text-white sm:px-8 lg:px-16">
    <div class="grid gap-8 lg:grid-cols-[.75fr_1.25fr]">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-200">Provider terpercaya</p>
        <h2 class="mt-2 text-3xl font-black">Pilih provider yang profilnya jelas.</h2>
        <p class="mt-4 leading-8 text-slate-300">Provider terverifikasi membantu customer merasa lebih yakin sebelum membuat booking.</p>
      </div>
      <div class="grid gap-4 md:grid-cols-2">
        @foreach($providers as $provider)
          <article class="rounded-lg bg-white p-5 text-slate-900">
            <div class="flex items-start justify-between gap-4">
              <div>
                <h3 class="font-bold">{{ $provider->business_name }}</h3>
                <p class="mt-1 text-sm text-slate-600">{{ $provider->city }}</p>
              </div>
              <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">Terverifikasi</span>
            </div>
            <p class="mt-3 line-clamp-2 text-sm leading-6 text-slate-600">{{ $provider->description }}</p>
            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4 text-sm">
              <span class="font-semibold">{{ $provider->services_count }} layanan</span>
              <a href="{{ route('providers.show', $provider) }}" class="font-semibold text-cyan-700">Lihat Profil</a>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <section id="faq" class="w-full px-4 py-14 sm:px-8 lg:px-16">
    <div class="grid gap-8 lg:grid-cols-[.8fr_1.2fr]">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">FAQ</p>
        <h2 class="mt-2 text-3xl font-black text-slate-950">Pertanyaan yang sering muncul</h2>
      </div>
      <div class="space-y-3">
        <details class="rounded-lg border border-slate-200 bg-white p-5">
          <summary class="cursor-pointer font-bold text-slate-950">Apakah harga di layanan sudah pasti?</summary>
          <p class="mt-3 leading-7 text-slate-600">Harga yang tampil adalah harga awal atau estimasi. Detail akhir tetap dikonfirmasi oleh provider sesuai kondisi pekerjaan.</p>
        </details>
        <details class="rounded-lg border border-slate-200 bg-white p-5">
          <summary class="cursor-pointer font-bold text-slate-950">Apa arti provider terverifikasi?</summary>
          <p class="mt-3 leading-7 text-slate-600">Provider terverifikasi berarti profilnya sudah ditinjau admin, namun platform tetap tidak menjamin hasil atau kedatangan provider secara mutlak.</p>
        </details>
        <details class="rounded-lg border border-slate-200 bg-white p-5">
          <summary class="cursor-pointer font-bold text-slate-950">Kapan customer bisa memberi review?</summary>
          <p class="mt-3 leading-7 text-slate-600">Review hanya bisa diberikan setelah provider menandai booking sebagai completed.</p>
        </details>
      </div>
    </div>
  </section>

  <section class="w-full px-4 pb-14 sm:px-8 lg:px-16">
    <div class="grid gap-6 rounded-lg bg-cyan-900 p-8 text-white lg:grid-cols-[1fr_auto] lg:items-center">
      <div>
        <h2 class="text-3xl font-black">Siap menemukan jasa terdekat?</h2>
        <p class="mt-2 text-cyan-100">Cari jasa sekarang atau daftar sebagai provider untuk mulai tampil di marketplace.</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <a href="{{ route('services.index') }}" data-analytics-event="footer_services_click" class="rounded-md bg-white px-5 py-2.5 font-semibold text-cyan-900">Cari Jasa Sekarang</a>
        <a href="{{ route('register') }}" data-analytics-event="footer_register_click" class="rounded-md border border-white/40 px-5 py-2.5 font-semibold text-white">Mulai Buat Akun</a>
      </div>
    </div>
  </section>

  <footer class="border-t border-slate-200 bg-white px-4 py-8 text-sm text-slate-600 sm:px-8 lg:px-16">
    <div class="flex flex-wrap items-center justify-between gap-4">
      <p class="font-semibold text-slate-900">JasaDekat</p>
      <p>Marketplace jasa lokal dengan CS AI multi-provider fallback.</p>
    </div>
  </footer>
@endsection
