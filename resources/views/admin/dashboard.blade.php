@extends('layouts.app', ['title' => 'Dashboard Admin - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Admin</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Statistik platform</h1>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
      @foreach([
        'Total user' => $totalUsers,
        'Total provider' => $totalProviders,
        'Total layanan' => $totalServices,
        'Total booking' => $totalBookings,
        'Booking hari ini' => $bookingsToday,
        'Total review' => $totalReviews,
        'Komplain aktif' => $openComplaints,
        'Provider belum verified' => $pendingProviders,
        'Provider aktif' => $activeProviders,
      ] as $label => $value)
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
          <p class="text-sm text-slate-500">{{ $label }}</p>
          <p class="mt-2 text-3xl font-black">{{ $value }}</p>
        </div>
      @endforeach
    </div>

    <div class="mt-4 grid gap-4 md:grid-cols-4">
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">User baru 30 hari</p>
        <p class="mt-2 text-3xl font-black">{{ $usersLast30Days }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Booking 30 hari</p>
        <p class="mt-2 text-3xl font-black">{{ $bookingsLast30Days }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Selesai 30 hari</p>
        <p class="mt-2 text-3xl font-black">{{ $completedLast30Days }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Revenue 30 hari</p>
        <p class="mt-2 text-3xl font-black">Rp {{ number_format((float) $revenueLast30Days, 0, ',', '.') }}</p>
      </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.1fr_.9fr]">
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-950">Tren booking 7 hari</h2>
        @php($maxTrend = max(1, $bookingTrend->max('value')))
        <div class="mt-5 grid h-40 grid-cols-7 items-end gap-3">
          @foreach($bookingTrend as $point)
            <div class="flex h-full flex-col justify-end gap-2 text-center">
              <div class="rounded-t-md bg-cyan-600" style="height: {{ max(8, ($point['value'] / $maxTrend) * 100) }}%"></div>
              <span class="text-xs font-semibold text-slate-500">{{ $point['label'] }}</span>
            </div>
          @endforeach
        </div>
      </div>

      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-950">Status booking</h2>
        @php($maxStatus = max(1, $bookingStatusBreakdown->max('value')))
        <div class="mt-4 space-y-3">
          @foreach($bookingStatusBreakdown as $status)
            <div>
              <div class="mb-1 flex items-center justify-between gap-3 text-sm">
                <span class="font-semibold text-slate-700">{{ $status['label'] }}</span>
                <span class="text-slate-500">{{ $status['value'] }}</span>
              </div>
              <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-cyan-600" style="width: {{ ($status['value'] / $maxStatus) * 100 }}%"></div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-3">
      <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-slate-200 bg-white p-5 font-semibold hover:shadow-md">Kelola kategori</a>
      <a href="{{ route('admin.providers.index') }}" class="rounded-lg border border-slate-200 bg-white p-5 font-semibold hover:shadow-md">Verifikasi provider</a>
      <a href="{{ route('admin.complaints.index') }}" class="rounded-lg border border-slate-200 bg-white p-5 font-semibold hover:shadow-md">Tinjau komplain</a>
      <a href="{{ route('admin.ai-chats.index') }}" class="rounded-lg border border-slate-200 bg-white p-5 font-semibold hover:shadow-md">Riwayat AI chat</a>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-950">Provider performa terbaik</h2>
        <div class="mt-4 space-y-3">
          @forelse($topProviders as $provider)
            <div class="rounded-md bg-slate-50 px-3 py-2 text-sm">
              <div class="flex items-center justify-between gap-3">
                <span class="font-semibold">{{ $provider->business_name }}</span>
                <span class="text-slate-600">{{ $provider->completed_bookings_count }} selesai</span>
              </div>
              <p class="mt-1 text-slate-600">Rp {{ number_format((float) $provider->completed_revenue_sum, 0, ',', '.') }} estimasi revenue</p>
            </div>
          @empty
            <p class="text-sm text-slate-600">Belum ada provider dengan booking selesai.</p>
          @endforelse
        </div>
      </div>

      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-950">Kategori paling terisi</h2>
        <div class="mt-4 space-y-3">
          @forelse($topCategories as $category)
            <div class="flex items-center justify-between gap-3 rounded-md bg-slate-50 px-3 py-2 text-sm">
              <span class="font-semibold">{{ $category->name }}</span>
              <span class="text-slate-600">{{ $category->active_services_count }} layanan</span>
            </div>
          @empty
            <p class="text-sm text-slate-600">Belum ada data kategori.</p>
          @endforelse
        </div>
      </div>

      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-950">Kota paling ramai</h2>
        <div class="mt-4 space-y-3">
          @forelse($topCities as $city)
            <div class="flex items-center justify-between gap-3 rounded-md bg-slate-50 px-3 py-2 text-sm">
              <span class="font-semibold">{{ $city->location_area }}</span>
              <span class="text-slate-600">{{ $city->services_count }} layanan</span>
            </div>
          @empty
            <p class="text-sm text-slate-600">Belum ada data kota.</p>
          @endforelse
        </div>
      </div>

      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-950">Layanan paling dilihat</h2>
        <div class="mt-4 space-y-3">
          @forelse($topViewedServices as $service)
            <a href="{{ route('services.show', $service) }}" class="block rounded-md bg-slate-50 px-3 py-2 text-sm hover:bg-slate-100">
              <span class="block font-semibold">{{ $service->title }}</span>
              <span class="text-slate-600">{{ $service->view_count }} dilihat - {{ $service->provider->business_name }}</span>
            </a>
          @empty
            <p class="text-sm text-slate-600">Belum ada layanan dilihat.</p>
          @endforelse
        </div>
      </div>
    </div>
  </section>
@endsection
