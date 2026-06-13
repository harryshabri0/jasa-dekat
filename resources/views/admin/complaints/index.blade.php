@extends('layouts.app', ['title' => 'Komplain Booking - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Admin</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Komplain booking</h1>
    </div>

    <div class="space-y-4">
      @forelse($complaints as $complaint)
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
              <p class="text-sm font-semibold text-cyan-700">Booking #{{ $complaint->booking_id }} - {{ $complaint->booking->service->title }}</p>
              <h2 class="mt-1 text-xl font-bold text-slate-950">{{ $complaint->title }}</h2>
              <p class="mt-2 text-sm text-slate-600">{{ $complaint->customer->name }} melaporkan provider {{ $complaint->provider->business_name }}</p>
            </div>
            <span class="rounded-full px-3 py-1 text-sm font-semibold ring-1 {{ $complaint->status->badgeClass() }}">{{ $complaint->status->label() }}</span>
          </div>

          <p class="mt-4 leading-7 text-slate-700">{{ $complaint->description }}</p>

          <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}" class="mt-5 grid gap-3 md:grid-cols-[180px_1fr_auto] md:items-start">
            @csrf
            @method('PATCH')
            <select name="status">
              @foreach($statuses as $status)
                <option value="{{ $status->value }}" @selected($complaint->status === $status)>{{ $status->label() }}</option>
              @endforeach
            </select>
            <textarea name="admin_note" rows="2" placeholder="Catatan admin untuk customer/provider">{{ old('admin_note', $complaint->admin_note) }}</textarea>
            <button class="rounded-md bg-cyan-600 px-4 py-2.5 font-semibold text-white hover:bg-cyan-700">Simpan</button>
          </form>
        </article>
      @empty
        <div class="rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center text-slate-600">Belum ada komplain.</div>
      @endforelse
    </div>

    <div class="mt-6">{{ $complaints->links() }}</div>
  </section>
@endsection
