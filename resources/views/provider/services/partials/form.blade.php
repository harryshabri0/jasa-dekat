@php
  $storedPackageRows = $service?->packages?->map(fn ($package) => [
    'id' => $package->id,
    'name' => $package->name,
    'description' => $package->description,
    'price' => $package->price ? (int) $package->price : null,
    'price_type' => $package->price_type,
    'is_inspection' => $package->is_inspection,
    'keywords' => implode(', ', $package->keywords ?? []),
    'sort_order' => $package->sort_order,
    'is_active' => $package->is_active,
  ])->values()->all() ?? [];
  $packageRows = old('packages', $storedPackageRows);
  $packageRows = is_array($packageRows) ? array_values($packageRows) : [];

  for ($rowIndex = count($packageRows); $rowIndex < 6; $rowIndex++) {
    $packageRows[] = [
      'id' => null,
      'name' => '',
      'description' => '',
      'price' => null,
      'price_type' => 'fixed',
      'is_inspection' => false,
      'keywords' => '',
      'sort_order' => $rowIndex,
      'is_active' => true,
    ];
  }
@endphp

<p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Layanan</p>
<h1 class="mt-2 text-3xl font-black text-slate-950">{{ $service ? 'Edit layanan' : 'Tambah layanan' }}</h1>

<div class="mt-6 grid gap-5 sm:grid-cols-2">
  <label class="block">
    <span class="text-sm font-semibold text-slate-700">Judul</span>
    <input name="title" value="{{ old('title', $service?->title) }}" required class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
  </label>
  <label class="block">
    <span class="text-sm font-semibold text-slate-700">Kategori</span>
    <select name="category_id" required class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
      @foreach($categories as $category)
        <option value="{{ $category->id }}" @selected((int) old('category_id', $service?->category_id) === $category->id)>{{ $category->name }}</option>
      @endforeach
    </select>
  </label>
  <label class="block">
    <span class="text-sm font-semibold text-slate-700">Harga mulai</span>
    <input name="price_start" type="number" value="{{ old('price_start', $service?->price_start) }}" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
  </label>
  <label class="block">
    <span class="text-sm font-semibold text-slate-700">Harga maksimal estimasi</span>
    <input name="price_max" type="number" value="{{ old('price_max', $service?->price_max) }}" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
  </label>
  <label class="block">
    <span class="text-sm font-semibold text-slate-700">Tipe harga</span>
    <select name="price_type" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
      @foreach(['start_from' => 'Mulai dari', 'fixed' => 'Tetap', 'per_hour' => 'Per jam', 'per_day' => 'Per hari', 'negotiable' => 'Nego'] as $value => $label)
        <option value="{{ $value }}" @selected(old('price_type', $service?->price_type ?? 'start_from') === $value)>{{ $label }}</option>
      @endforeach
    </select>
  </label>
  <label class="block">
    <span class="text-sm font-semibold text-slate-700">Garansi pekerjaan</span>
    <input name="warranty_days" type="number" min="0" max="365" value="{{ old('warranty_days', $service?->warranty_days) }}" placeholder="Contoh: 7" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
  </label>
  <label class="block">
    <span class="text-sm font-semibold text-slate-700">Area layanan</span>
    <select name="location_area" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
      <option value="">Ikuti kota profil provider</option>
      @foreach($allCities as $city)
        <option value="{{ $city }}" @selected(old('location_area', $service?->location_area) === $city)>{{ $city }}</option>
      @endforeach
    </select>
  </label>
  <label class="block">
    <span class="text-sm font-semibold text-slate-700">Respons darurat</span>
    <input name="emergency_response_minutes" type="number" min="15" max="1440" value="{{ old('emergency_response_minutes', $service?->emergency_response_minutes) }}" placeholder="Menit, misal 60" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
  </label>
  <label class="block">
    <span class="text-sm font-semibold text-slate-700">Status</span>
    <select name="status" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
      <option value="active" @selected(old('status', $service?->status->value ?? 'active') === 'active')>Aktif</option>
      <option value="inactive" @selected(old('status', $service?->status->value) === 'inactive')>Nonaktif</option>
    </select>
  </label>
  <label class="flex items-center gap-3 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
    <input name="supports_emergency" type="checkbox" value="1" @checked(old('supports_emergency', $service?->supports_emergency)) class="h-4 w-4 rounded border-slate-300 text-cyan-600">
    <span>
      <span class="block text-sm font-semibold text-slate-700">Aktifkan paket darurat</span>
      <span class="block text-xs text-slate-500">Layanan ini bisa ditampilkan untuk kebutuhan mendesak.</span>
    </span>
  </label>
  <label class="block sm:col-span-2">
    <span class="text-sm font-semibold text-slate-700">Deskripsi</span>
    <textarea name="description" rows="6" required class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">{{ old('description', $service?->description) }}</textarea>
  </label>
  <label class="block sm:col-span-2">
    <span class="text-sm font-semibold text-slate-700">Catatan harga</span>
    <textarea name="price_note" rows="3" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600" placeholder="Contoh: biaya kunjungan belum termasuk sparepart">{{ old('price_note', $service?->price_note) }}</textarea>
  </label>
  <div class="sm:col-span-2">
    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <p class="text-sm font-bold text-slate-950">Paket pekerjaan dan harga detail</p>
          <p class="mt-1 text-sm text-slate-600">Isi opsi pekerjaan yang bisa dipilih customer. Tandai pengecekan kalau paket itu cocok untuk masalah yang belum pasti.</p>
        </div>
        <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">Maksimal 12 paket</span>
      </div>

      <div class="mt-4 space-y-4">
        @foreach($packageRows as $index => $package)
          @php
            $keywords = $package['keywords'] ?? '';
            $keywords = is_array($keywords) ? implode(', ', $keywords) : $keywords;
            $isInspection = (bool) ($package['is_inspection'] ?? false);
            $isActive = array_key_exists('is_active', $package) ? (bool) $package['is_active'] : true;
          @endphp
          <div class="rounded-lg border border-slate-200 bg-white p-4">
            <input type="hidden" name="packages[{{ $index }}][id]" value="{{ $package['id'] ?? '' }}">
            <input type="hidden" name="packages[{{ $index }}][sort_order]" value="{{ $index }}">
            <div class="grid gap-3 sm:grid-cols-[1.1fr_.7fr_.7fr]">
              <label class="block">
                <span class="text-sm font-semibold text-slate-700">Nama paket</span>
                <input name="packages[{{ $index }}][name]" value="{{ $package['name'] ?? '' }}" placeholder="Contoh: Pengecekan AC" class="mt-1">
              </label>
              <label class="block">
                <span class="text-sm font-semibold text-slate-700">Harga</span>
                <input name="packages[{{ $index }}][price]" type="number" min="0" value="{{ $package['price'] ?? '' }}" placeholder="75000" class="mt-1">
              </label>
              <label class="block">
                <span class="text-sm font-semibold text-slate-700">Tipe harga</span>
                <select name="packages[{{ $index }}][price_type]" class="mt-1">
                  @foreach(['fixed' => 'Tetap', 'start_from' => 'Mulai dari', 'per_hour' => 'Per jam', 'per_day' => 'Per hari', 'negotiable' => 'Nego'] as $value => $label)
                    <option value="{{ $value }}" @selected(($package['price_type'] ?? 'fixed') === $value)>{{ $label }}</option>
                  @endforeach
                </select>
              </label>
            </div>

            <div class="mt-3 grid gap-3 sm:grid-cols-2">
              <label class="block">
                <span class="text-sm font-semibold text-slate-700">Kata kunci Smart Match</span>
                <input name="packages[{{ $index }}][keywords]" value="{{ $keywords }}" placeholder="Contoh: bocor, kurang dingin, freon" class="mt-1">
              </label>
              <div class="grid gap-2 sm:grid-cols-2">
                <label class="flex items-center gap-3 rounded-md border border-slate-200 bg-slate-50 px-3 py-2">
                  <input type="hidden" name="packages[{{ $index }}][is_inspection]" value="0">
                  <input name="packages[{{ $index }}][is_inspection]" type="checkbox" value="1" @checked($isInspection) class="h-4 w-4 rounded border-slate-300 text-cyan-600">
                  <span class="text-sm font-semibold text-slate-700">Pengecekan</span>
                </label>
                <label class="flex items-center gap-3 rounded-md border border-slate-200 bg-slate-50 px-3 py-2">
                  <input type="hidden" name="packages[{{ $index }}][is_active]" value="0">
                  <input name="packages[{{ $index }}][is_active]" type="checkbox" value="1" @checked($isActive) class="h-4 w-4 rounded border-slate-300 text-cyan-600">
                  <span class="text-sm font-semibold text-slate-700">Aktif</span>
                </label>
              </div>
            </div>

            <label class="mt-3 block">
              <span class="text-sm font-semibold text-slate-700">Deskripsi paket</span>
              <textarea name="packages[{{ $index }}][description]" rows="2" placeholder="Jelaskan apa saja yang termasuk dalam paket ini." class="mt-1">{{ $package['description'] ?? '' }}</textarea>
            </label>
          </div>
        @endforeach
      </div>
    </div>
  </div>
  <label class="block sm:col-span-2">
    <span class="text-sm font-semibold text-slate-700">Foto layanan</span>
    <input name="images[]" type="file" multiple class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
  </label>
</div>
