@extends('layouts.app', ['title' => 'Kelola Booking - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Admin</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Daftar booking</h1>
    </div>
    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
      <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
          <tr><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Provider</th><th class="px-5 py-3">Layanan</th><th class="px-5 py-3">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($bookings as $booking)
            <tr><td class="px-5 py-4">{{ $booking->customer->name }}</td><td class="px-5 py-4">{{ $booking->provider->business_name }}</td><td class="px-5 py-4 font-semibold">{{ $booking->service->title }}</td><td class="px-5 py-4"><x-status-badge :status="$booking->status" /></td></tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-6">{{ $bookings->links() }}</div>
  </section>
@endsection

