@extends('layouts.app', ['title' => 'Profil Provider - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
    <form method="POST" action="{{ route('provider.profile.update') }}" enctype="multipart/form-data" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
      @csrf
      @method('PUT')
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Provider</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Kelola profil</h1>

      <div class="mt-6 grid gap-5 sm:grid-cols-2">
        <label class="block">
          <span class="text-sm font-semibold text-slate-700">Nama bisnis</span>
          <input name="business_name" value="{{ old('business_name', $provider->business_name) }}" required class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
        </label>
        <label class="block">
          <span class="text-sm font-semibold text-slate-700">Kota</span>
          <select name="city" required class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
            <option value="">Pilih kota layanan</option>
            @foreach($allCities as $city)
              <option value="{{ $city }}" @selected(old('city', $provider->city) === $city)>{{ $city }}</option>
            @endforeach
          </select>
        </label>
        <label class="block sm:col-span-2">
          <span class="text-sm font-semibold text-slate-700">Area layanan tambahan</span>
          <select name="service_areas[]" multiple class="mt-1 min-h-36 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
            @foreach($allCities as $city)
              <option value="{{ $city }}" @selected(in_array($city, old('service_areas', $provider->service_areas ?? []), true))>{{ $city }}</option>
            @endforeach
          </select>
          <p class="mt-2 text-sm text-slate-500">Provider boleh memilih beberapa kota/area layanan. Customer tetap hanya melihat kota yang sudah punya layanan aktif.</p>
        </label>
        <label class="block">
          <span class="text-sm font-semibold text-slate-700">Telepon</span>
          <input name="phone" value="{{ old('phone', $provider->phone) }}" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
        </label>
        <label class="block">
          <span class="text-sm font-semibold text-slate-700">Jam operasional</span>
          <input name="operating_hours" value="{{ old('operating_hours', $provider->operating_hours) }}" placeholder="Senin-Sabtu, 08.00-18.00" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
        </label>
        <div class="sm:col-span-2 rounded-lg border border-slate-200 bg-slate-50 p-4">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
              <p class="text-sm font-semibold text-slate-700">Jadwal tersedia</p>
              <p class="mt-1 text-sm text-slate-500">Customer hanya bisa booking pada hari dan jam yang aktif di sini.</p>
            </div>
          </div>
          <div class="mt-4 grid gap-3 md:grid-cols-2">
            @foreach($availabilityDays as $key => $label)
              @php($day = old("availability_schedule.$key", $availabilitySchedule[$key]))
              <div class="rounded-md border border-slate-200 bg-white p-3">
                <label class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                  <input type="hidden" name="availability_schedule[{{ $key }}][enabled]" value="0">
                  <input type="checkbox" name="availability_schedule[{{ $key }}][enabled]" value="1" @checked((bool) ($day['enabled'] ?? false)) class="h-4 w-4 rounded border-slate-300 text-cyan-600">
                  {{ $label }}
                </label>
                <div class="mt-3 grid grid-cols-2 gap-2">
                  <label>
                    <span class="text-xs font-semibold text-slate-500">Mulai</span>
                    <input type="time" name="availability_schedule[{{ $key }}][start]" value="{{ $day['start'] ?? '08:00' }}" class="mt-1">
                  </label>
                  <label>
                    <span class="text-xs font-semibold text-slate-500">Selesai</span>
                    <input type="time" name="availability_schedule[{{ $key }}][end]" value="{{ $day['end'] ?? '17:00' }}" class="mt-1">
                  </label>
                </div>
              </div>
            @endforeach
          </div>
        </div>
        <label class="block">
          <span class="text-sm font-semibold text-slate-700">Foto</span>
          <input name="photo" type="file" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
        </label>
        <label class="block sm:col-span-2">
          <span class="text-sm font-semibold text-slate-700">Alamat</span>
          <textarea name="address" rows="3" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">{{ old('address', $provider->address) }}</textarea>
        </label>
        <label class="block sm:col-span-2">
          <span class="text-sm font-semibold text-slate-700">Deskripsi</span>
          <textarea name="description" rows="5" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">{{ old('description', $provider->description) }}</textarea>
        </label>
        <label class="block sm:col-span-2">
          <span class="text-sm font-semibold text-slate-700">Catatan portfolio / pengalaman</span>
          <textarea name="portfolio_note" rows="4" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600" placeholder="Contoh: sudah menangani 200+ unit AC rumah dan kantor kecil">{{ old('portfolio_note', $provider->portfolio_note) }}</textarea>
        </label>
      </div>
      <button class="mt-6 rounded-md bg-cyan-600 px-5 py-2.5 font-semibold text-white hover:bg-cyan-700">Simpan profil</button>
    </form>
  </section>
@endsection
