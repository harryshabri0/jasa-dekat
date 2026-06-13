@extends('layouts.app', ['title' => 'Daftar - JasaDekat'])

@section('content')
  <section class="grid min-h-[calc(100vh-73px)] bg-slate-50 lg:grid-cols-[0.85fr_1.15fr]">
    <aside class="hidden bg-slate-950 px-10 py-12 text-white lg:block">
      <div class="sticky top-28">
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-200">JasaDekat</p>
        <h1 class="mt-4 max-w-lg text-4xl font-black leading-tight">Mulai cari jasa atau tawarkan layanan lokal.</h1>
        <p class="mt-4 max-w-md leading-8 text-slate-300">Akun customer bisa langsung booking. Akun provider bisa melengkapi profil bisnis dan menambahkan layanan setelah masuk dashboard.</p>
        <div class="mt-8 grid gap-3">
          <div class="rounded-lg bg-white/10 p-4">
            <p class="font-semibold">Customer</p>
            <p class="mt-1 text-sm text-slate-300">Cari jasa, buat booking, dan beri review setelah selesai.</p>
          </div>
          <div class="rounded-lg bg-white/10 p-4">
            <p class="font-semibold">Provider</p>
            <p class="mt-1 text-sm text-slate-300">Kelola profil, layanan, booking masuk, dan review.</p>
          </div>
        </div>
      </div>
    </aside>

    <div class="px-4 py-10 sm:px-8 lg:px-12">
      <div class="mx-auto max-w-3xl">
        <div class="mb-6">
          <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Akun baru</p>
          <h1 class="mt-2 text-3xl font-black text-slate-950">Daftar ke JasaDekat</h1>
          <p class="mt-2 leading-7 text-slate-600">Isi data utama dulu. Detail provider bisa dilengkapi lagi setelah masuk dashboard.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
          @csrf
          <div class="grid gap-5 sm:grid-cols-2">
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Nama</span>
              <input name="name" value="{{ old('name') }}" required autocomplete="name">
            </label>
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Email</span>
              <input name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            </label>
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Role</span>
              <select name="role" id="role-select">
                <option value="customer" @selected(old('role') === 'customer')>Customer</option>
                <option value="provider" @selected(old('role') === 'provider')>Provider</option>
              </select>
            </label>
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Nama Bisnis Provider</span>
              <input name="business_name" value="{{ old('business_name') }}">
              <span class="mt-1 block text-xs text-slate-500">Opsional untuk customer. Provider bisa mengubahnya nanti.</span>
            </label>
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Telepon</span>
              <input name="phone" value="{{ old('phone') }}" autocomplete="tel">
              <span class="mt-1 block text-xs text-slate-500">Nomor HP dipakai untuk koordinasi booking.</span>
            </label>
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Kota</span>
              <select name="city" id="city-select" data-selected="{{ old('city') }}">
                <option value="">Pilih kota</option>
              </select>
              <span id="city-help" class="mt-1 block text-xs text-slate-500">Customer hanya melihat kota yang sudah tersedia layanannya.</span>
            </label>
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Password</span>
              <input name="password" type="password" required autocomplete="new-password">
            </label>
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Konfirmasi Password</span>
              <input name="password_confirmation" type="password" required autocomplete="new-password">
            </label>
          </div>

          <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
            <button class="inline-flex justify-center rounded-md bg-cyan-600 px-5 py-3 font-semibold text-white shadow-sm hover:bg-cyan-700">Mulai Buat Akun</button>
            <a href="{{ route('login') }}" class="inline-flex justify-center rounded-md border border-slate-300 px-5 py-3 font-semibold text-slate-700 hover:bg-slate-50">Sudah punya akun</a>
          </div>
        </form>
      </div>
    </div>
  </section>

  <script>
    const allCities = @json($allCities);
    const availableCities = @json($availableCities);
    const roleSelect = document.getElementById('role-select');
    const citySelect = document.getElementById('city-select');
    const cityHelp = document.getElementById('city-help');
    const selectedCity = citySelect.dataset.selected;

    function renderCityOptions() {
      const isProvider = roleSelect.value === 'provider';
      const cities = isProvider ? allCities : availableCities;
      const placeholder = isProvider ? 'Pilih kota provider' : 'Pilih kota tersedia';

      citySelect.innerHTML = '';
      citySelect.append(new Option(placeholder, ''));

      cities.forEach((city) => {
        const option = new Option(city, city);
        option.selected = selectedCity === city;
        citySelect.append(option);
      });

      cityHelp.textContent = isProvider
        ? 'Provider dapat memilih dari daftar kota Indonesia untuk lokasi bisnis.'
        : 'Customer hanya melihat kota yang sudah memiliki layanan aktif.';
    }

    roleSelect.addEventListener('change', renderCityOptions);
    renderCityOptions();
  </script>
@endsection
