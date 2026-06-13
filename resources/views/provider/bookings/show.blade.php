@extends('layouts.app', ['title' => 'Detail Booking Provider - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Booking #{{ $booking->id }}</p>
        <h1 class="mt-2 text-3xl font-black text-slate-950">{{ $booking->service->title }}</h1>
        <p class="mt-2 text-slate-600">{{ $booking->customer->name }}</p>
      </div>
      <x-status-badge :status="$booking->status" />
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.15fr_.85fr]">
      <div class="space-y-6">
        <x-booking-timeline :booking="$booking" />

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
          <h2 class="font-bold text-slate-950">Detail pekerjaan</h2>
          <dl class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-sm text-slate-500">Tanggal</dt><dd class="mt-1 font-semibold">{{ $booking->booking_date->format('d M Y H:i') }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-sm text-slate-500">Estimasi</dt><dd class="mt-1 font-semibold">Rp {{ number_format((float) $booking->estimated_price, 0, ',', '.') }}</dd></div>
            @if($booking->servicePackage)
              <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2"><dt class="text-sm text-slate-500">Paket pekerjaan</dt><dd class="mt-1 font-semibold">{{ $booking->servicePackage->name }} - {{ $booking->servicePackage->formattedPrice() }}</dd></div>
            @endif
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-sm text-slate-500">Tipe / kebutuhan</dt><dd class="mt-1 font-semibold">{{ $booking->item_type ?: '-' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-sm text-slate-500">Detail unit</dt><dd class="mt-1 font-semibold">{{ $booking->item_detail ?: '-' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4"><dt class="text-sm text-slate-500">Jumlah</dt><dd class="mt-1 font-semibold">{{ $booking->quantity ?: 1 }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2"><dt class="text-sm text-slate-500">Alamat</dt><dd class="mt-1 font-semibold">{{ $booking->address }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2"><dt class="text-sm text-slate-500">Kronologi masalah</dt><dd class="mt-1 text-slate-700">{{ $booking->problem_description ?: '-' }}</dd></div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2"><dt class="text-sm text-slate-500">Catatan</dt><dd class="mt-1 text-slate-700">{{ $booking->note ?: '-' }}</dd></div>
          </dl>

          <div class="mt-6 flex flex-wrap gap-3">
            @if($booking->status->value === 'pending')
              <form method="POST" action="{{ route('provider.bookings.accept', $booking) }}">@csrf @method('PATCH')<button class="rounded-md bg-emerald-600 px-4 py-2 font-semibold text-white hover:bg-emerald-700">Terima</button></form>
              <form method="POST" action="{{ route('provider.bookings.reject', $booking) }}">@csrf @method('PATCH')<button class="rounded-md border border-rose-200 px-4 py-2 font-semibold text-rose-700 hover:bg-rose-50">Tolak</button></form>
            @endif
            @if($booking->status->value === 'accepted')
              <form method="POST" action="{{ route('provider.bookings.in-progress', $booking) }}">@csrf @method('PATCH')<button class="rounded-md bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">Mulai pekerjaan</button></form>
            @endif
            @if($booking->status->value === 'in_progress')
              <form method="POST" action="{{ route('provider.bookings.complete', $booking) }}">@csrf @method('PATCH')<button class="rounded-md bg-cyan-600 px-4 py-2 font-semibold text-white hover:bg-cyan-700">Tandai selesai</button></form>
            @endif
          </div>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
          <h2 class="font-bold text-slate-950">Chat booking</h2>
          <div class="mt-4 max-h-80 space-y-3 overflow-y-auto rounded-lg bg-slate-50 p-4">
            @forelse($booking->messages as $message)
              <div class="flex {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[85%] rounded-lg px-4 py-3 {{ $message->user_id === auth()->id() ? 'bg-cyan-600 text-white' : 'bg-white text-slate-800 ring-1 ring-slate-200' }}">
                  <p class="text-sm">{{ $message->message }}</p>
                  <p class="mt-2 text-xs opacity-70">{{ $message->user->name }} - {{ $message->created_at->format('d M H:i') }}</p>
                </div>
              </div>
            @empty
              <p class="text-sm text-slate-600">Belum ada pesan dari customer.</p>
            @endforelse
          </div>
          <form method="POST" action="{{ route('provider.bookings.messages.store', $booking) }}" class="mt-4 grid gap-3 sm:grid-cols-[1fr_auto]">
            @csrf
            <input name="message" placeholder="Tulis pesan ke customer" required>
            <button class="rounded-md bg-cyan-600 px-5 py-2.5 font-semibold text-white hover:bg-cyan-700">Kirim</button>
          </form>
        </div>
      </div>

      <aside class="space-y-6">
        @if($booking->reschedule_status === 'pending')
          <div class="rounded-lg border border-amber-200 bg-amber-50 p-6">
            <h2 class="font-bold text-amber-950">Permintaan ubah jadwal</h2>
            <p class="mt-2 text-sm text-amber-800">Customer meminta jadwal baru: <strong>{{ $booking->reschedule_requested_date?->format('d M Y H:i') }}</strong></p>
            <p class="mt-2 text-sm text-amber-800">{{ $booking->reschedule_note ?: 'Tanpa catatan tambahan.' }}</p>
            <div class="mt-4 flex flex-wrap gap-3">
              <form method="POST" action="{{ route('provider.bookings.reschedule.approve', $booking) }}">@csrf @method('PATCH')<button class="rounded-md bg-emerald-600 px-4 py-2 font-semibold text-white hover:bg-emerald-700">Setujui</button></form>
              <form method="POST" action="{{ route('provider.bookings.reschedule.reject', $booking) }}">@csrf @method('PATCH')<button class="rounded-md border border-rose-200 bg-white px-4 py-2 font-semibold text-rose-700 hover:bg-rose-50">Tolak</button></form>
            </div>
          </div>
        @endif

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
          <h2 class="font-bold text-slate-950">Komplain terkait booking</h2>
          <div class="mt-4 space-y-3">
            @forelse($booking->complaints as $complaint)
              <div class="rounded-md bg-slate-50 p-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                  <p class="font-semibold">{{ $complaint->title }}</p>
                  <span class="rounded-full px-2 py-1 text-xs font-semibold ring-1 {{ $complaint->status->badgeClass() }}">{{ $complaint->status->label() }}</span>
                </div>
                <p class="mt-2 text-slate-600">{{ $complaint->description }}</p>
                @if($complaint->admin_note)
                  <p class="mt-2 text-slate-700"><strong>Catatan admin:</strong> {{ $complaint->admin_note }}</p>
                @endif
              </div>
            @empty
              <p class="text-sm text-slate-600">Belum ada komplain.</p>
            @endforelse
          </div>
        </div>
      </aside>
    </div>
  </section>
@endsection
