@extends('layouts.app', ['title' => 'Detail Booking - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Booking #{{ $booking->id }}</p>
        <h1 class="mt-2 text-3xl font-black text-slate-950">{{ $booking->service->title }}</h1>
        <p class="mt-2 text-slate-600">{{ $booking->provider->business_name }}</p>
      </div>
      <x-status-badge :status="$booking->status" />
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.15fr_.85fr]">
      <div class="space-y-6">
        <x-booking-timeline :booking="$booking" />

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
          <h2 class="font-bold text-slate-950">Detail pekerjaan</h2>
          <dl class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4">
              <dt class="text-sm text-slate-500">Tanggal</dt>
              <dd class="mt-1 font-semibold">{{ $booking->booking_date->format('d M Y H:i') }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
              <dt class="text-sm text-slate-500">Estimasi harga</dt>
              <dd class="mt-1 font-semibold">Rp {{ number_format((float) $booking->estimated_price, 0, ',', '.') }}</dd>
            </div>
            @if($booking->servicePackage)
              <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2">
                <dt class="text-sm text-slate-500">Paket pekerjaan</dt>
                <dd class="mt-1 font-semibold">{{ $booking->servicePackage->name }} - {{ $booking->servicePackage->formattedPrice() }}</dd>
              </div>
            @endif
            <div class="rounded-lg bg-slate-50 p-4">
              <dt class="text-sm text-slate-500">Tipe / kebutuhan</dt>
              <dd class="mt-1 font-semibold">{{ $booking->item_type ?: '-' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
              <dt class="text-sm text-slate-500">Detail unit</dt>
              <dd class="mt-1 font-semibold">{{ $booking->item_detail ?: '-' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
              <dt class="text-sm text-slate-500">Jumlah</dt>
              <dd class="mt-1 font-semibold">{{ $booking->quantity ?: 1 }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2">
              <dt class="text-sm text-slate-500">Alamat</dt>
              <dd class="mt-1 font-semibold">{{ $booking->address }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2">
              <dt class="text-sm text-slate-500">Kronologi masalah</dt>
              <dd class="mt-1 text-slate-700">{{ $booking->problem_description ?: '-' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2">
              <dt class="text-sm text-slate-500">Catatan</dt>
              <dd class="mt-1 text-slate-700">{{ $booking->note ?: '-' }}</dd>
            </div>
          </dl>

          <div class="mt-6 flex flex-wrap gap-3">
            @if($booking->status->value === 'pending')
              <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}">
                @csrf
                @method('PATCH')
                <button class="rounded-md border border-rose-200 px-4 py-2 font-semibold text-rose-700 hover:bg-rose-50">Batalkan</button>
              </form>
            @endif

            @if($booking->canBeReviewedBy(auth()->user()))
              <a href="{{ route('customer.reviews.create', $booking) }}" class="rounded-md bg-cyan-600 px-4 py-2 font-semibold text-white hover:bg-cyan-700">Beri review</a>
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
              <p class="text-sm text-slate-600">Belum ada pesan. Gunakan chat ini untuk koordinasi alamat, foto masalah, atau jam kedatangan.</p>
            @endforelse
          </div>
          <form method="POST" action="{{ route('customer.bookings.messages.store', $booking) }}" class="mt-4 grid gap-3 sm:grid-cols-[1fr_auto]">
            @csrf
            <input name="message" placeholder="Tulis pesan ke provider" required>
            <button class="rounded-md bg-cyan-600 px-5 py-2.5 font-semibold text-white hover:bg-cyan-700">Kirim</button>
          </form>
        </div>
      </div>

      <aside class="space-y-6">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
          <h2 class="font-bold text-slate-950">Ajukan ubah jadwal</h2>
          @if($booking->reschedule_status === 'pending')
            <p class="mt-3 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-800">Menunggu persetujuan provider untuk {{ $booking->reschedule_requested_date?->format('d M Y H:i') }}.</p>
          @elseif($booking->reschedule_status === 'accepted')
            <p class="mt-3 rounded-md bg-emerald-50 px-3 py-2 text-sm text-emerald-800">Jadwal baru sudah disetujui.</p>
          @elseif($booking->reschedule_status === 'rejected')
            <p class="mt-3 rounded-md bg-rose-50 px-3 py-2 text-sm text-rose-800">Permintaan jadwal terakhir ditolak.</p>
          @endif
          <form method="POST" action="{{ route('customer.bookings.reschedule', $booking) }}" class="mt-4 space-y-3">
            @csrf
            @method('PATCH')
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Jadwal baru</span>
              <input name="reschedule_requested_date" type="datetime-local" required class="mt-1">
            </label>
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Catatan</span>
              <textarea name="reschedule_note" rows="3" class="mt-1" placeholder="Contoh: saya baru bisa setelah jam kerja"></textarea>
            </label>
            <button class="rounded-md border border-cyan-200 px-4 py-2 font-semibold text-cyan-700 hover:bg-cyan-50">Kirim permintaan</button>
          </form>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
          <h2 class="font-bold text-slate-950">Laporkan masalah</h2>
          <form method="POST" action="{{ route('customer.bookings.complaints.store', $booking) }}" class="mt-4 space-y-3">
            @csrf
            <input name="title" placeholder="Judul komplain" required>
            <textarea name="description" rows="4" placeholder="Ceritakan masalahnya dengan jelas" required></textarea>
            <button class="rounded-md border border-rose-200 px-4 py-2 font-semibold text-rose-700 hover:bg-rose-50">Kirim komplain</button>
          </form>

          <div class="mt-5 space-y-3">
            @foreach($booking->complaints as $complaint)
              <div class="rounded-md bg-slate-50 p-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                  <p class="font-semibold">{{ $complaint->title }}</p>
                  <span class="rounded-full px-2 py-1 text-xs font-semibold ring-1 {{ $complaint->status->badgeClass() }}">{{ $complaint->status->label() }}</span>
                </div>
                <p class="mt-2 text-slate-600">{{ $complaint->admin_note ?: $complaint->description }}</p>
              </div>
            @endforeach
          </div>
        </div>

        @if($booking->review)
          <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-slate-950">Review kamu</h2>
            <x-rating :value="$booking->review->rating" />
            <div class="mt-3 grid gap-2 text-xs text-slate-600">
              @foreach($booking->review->aspectRatings() as $label => $value)
                @if($value)
                  <div class="rounded-md bg-slate-50 px-3 py-2">
                    <span class="font-semibold text-slate-800">{{ $label }}</span>: {{ $value }}/5
                  </div>
                @endif
              @endforeach
            </div>
            <p class="mt-3 text-slate-700">{{ $booking->review->comment }}</p>
          </div>
        @endif
      </aside>
    </div>
  </section>
@endsection
