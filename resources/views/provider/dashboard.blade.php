@extends('layouts.app', ['title' => 'Dashboard Provider - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Provider</p>
        <h1 class="mt-2 text-3xl font-black text-slate-950">{{ $provider->business_name }}</h1>
      </div>
      <a href="{{ route('provider.services.create') }}" class="rounded-md bg-cyan-600 px-4 py-2 font-semibold text-white hover:bg-cyan-700">Tambah layanan</a>
    </div>

    <div class="grid gap-4 md:grid-cols-4">
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Layanan</p><p class="mt-2 text-3xl font-black">{{ $totalServices }}</p></div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Booking</p><p class="mt-2 text-3xl font-black">{{ $totalBookings }}</p></div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Menunggu</p><p class="mt-2 text-3xl font-black">{{ $pendingBookings }}</p></div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Rating</p><p class="mt-2 text-3xl font-black">{{ number_format($averageRating, 1) }}</p></div>
    </div>

    <div class="mt-4 grid gap-4 md:grid-cols-2">
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Booking selesai</p>
        <p class="mt-2 text-3xl font-black">{{ $completedBookings }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Estimasi pendapatan selesai</p>
        <p class="mt-2 text-3xl font-black">Rp {{ number_format((float) $estimatedRevenue, 0, ',', '.') }}</p>
      </div>
    </div>

    <div class="mt-4 grid gap-4 md:grid-cols-4">
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Dilihat</p>
        <p class="mt-2 text-3xl font-black">{{ $totalServiceViews }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Konversi booking</p>
        <p class="mt-2 text-3xl font-black">{{ number_format($conversionRate, 1) }}%</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Trust score</p>
        <p class="mt-2 text-3xl font-black">{{ $trustScore }}/100</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Komplain aktif</p>
        <p class="mt-2 text-3xl font-black">{{ $openComplaints }}</p>
      </div>
    </div>

    <div class="mt-4 grid gap-4 md:grid-cols-3">
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Booking 30 hari</p>
        <p class="mt-2 text-3xl font-black">{{ $bookingsLast30Days }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Selesai 30 hari</p>
        <p class="mt-2 text-3xl font-black">{{ $completedLast30Days }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Pendapatan 30 hari</p>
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

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.2fr_.8fr]">
      <div class="space-y-6">
        <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
          <div class="flex items-center justify-between border-b border-slate-200 p-5">
            <h2 class="font-bold">Booking terbaru</h2>
            <a href="{{ route('provider.bookings.index') }}" class="text-sm font-semibold text-cyan-700">Lihat semua</a>
          </div>
          <div class="divide-y divide-slate-100">
            @forelse($recentBookings as $booking)
              <a href="{{ route('provider.bookings.show', $booking) }}" class="flex flex-wrap items-center justify-between gap-3 p-5 hover:bg-slate-50">
                <div>
                  <p class="font-semibold">{{ $booking->service->title }}</p>
                  <p class="text-sm text-slate-500">{{ $booking->customer->name }} - {{ $booking->booking_date->format('d M Y H:i') }}</p>
                </div>
                <x-status-badge :status="$booking->status" />
              </a>
            @empty
              <p class="p-5 text-slate-600">Belum ada booking masuk.</p>
            @endforelse
          </div>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
          <div class="border-b border-slate-200 p-5">
            <h2 class="font-bold">Layanan paling aktif</h2>
          </div>
          <div class="divide-y divide-slate-100">
            @forelse($topServices as $service)
              <div class="flex items-center justify-between gap-3 p-5">
                <div>
                  <p class="font-semibold">{{ $service->title }}</p>
                  <p class="text-sm text-slate-500">{{ $service->bookings_count }} booking - {{ $service->view_count }} dilihat</p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold">{{ $service->status->label() }}</span>
              </div>
            @empty
              <p class="p-5 text-slate-600">Belum ada layanan aktif.</p>
            @endforelse
          </div>
        </div>
      </div>
      <x-notification-list :notifications="$notifications" />
    </div>
  </section>
@endsection
