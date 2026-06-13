@extends('layouts.app', ['title' => 'Dashboard Customer - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Customer</p>
        <h1 class="mt-2 text-3xl font-black text-slate-950">Dashboard</h1>
      </div>
      <a href="{{ route('services.index') }}" class="rounded-md bg-cyan-600 px-4 py-2 font-semibold text-white hover:bg-cyan-700">Cari jasa</a>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Total booking</p>
        <p class="mt-2 text-3xl font-black">{{ $totalBookings }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Menunggu</p>
        <p class="mt-2 text-3xl font-black">{{ $pendingBookings }}</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Selesai</p>
        <p class="mt-2 text-3xl font-black">{{ $completedBookings }}</p>
      </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.2fr_.8fr]">
      <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 p-5">
          <h2 class="font-bold">Booking terbaru</h2>
          <a href="{{ route('customer.bookings.index') }}" class="text-sm font-semibold text-cyan-700">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
          @forelse($recentBookings as $booking)
            <a href="{{ route('customer.bookings.show', $booking) }}" class="flex flex-wrap items-center justify-between gap-3 p-5 hover:bg-slate-50">
              <div>
                <p class="font-semibold">{{ $booking->service->title }}</p>
                <p class="text-sm text-slate-500">{{ $booking->provider->business_name }} - {{ $booking->booking_date->format('d M Y H:i') }}</p>
              </div>
              <x-status-badge :status="$booking->status" />
            </a>
          @empty
            <p class="p-5 text-slate-600">Belum ada booking.</p>
          @endforelse
        </div>
      </div>
      <x-notification-list :notifications="$notifications" />
    </div>
  </section>
@endsection
