@extends('layouts.app', ['title' => 'Booking Masuk - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Provider</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Booking masuk</h1>
    </div>
    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
      <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
          <tr><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Layanan</th><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Status</th><th class="px-5 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($bookings as $booking)
            <tr>
              <td class="px-5 py-4 font-semibold">{{ $booking->customer->name }}</td>
              <td class="px-5 py-4">{{ $booking->service->title }}</td>
              <td class="px-5 py-4">{{ $booking->booking_date->format('d M Y H:i') }}</td>
              <td class="px-5 py-4"><x-status-badge :status="$booking->status" /></td>
              <td class="px-5 py-4 text-right"><a href="{{ route('provider.bookings.show', $booking) }}" class="font-semibold text-cyan-700">Detail</a></td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-600">Belum ada booking.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-6">{{ $bookings->links() }}</div>
  </section>
@endsection

