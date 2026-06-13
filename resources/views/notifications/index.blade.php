@extends('layouts.app', ['title' => 'Notifikasi - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Notifikasi</p>
        <h1 class="mt-2 text-3xl font-black text-slate-950">Aktivitas terbaru</h1>
      </div>
      <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-white">Tandai semua dibaca</button>
      </form>
    </div>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
      <div class="divide-y divide-slate-100">
        @forelse($notifications as $notification)
          <a href="{{ $notification->action_url ?: '#' }}" class="block p-5 hover:bg-slate-50">
            <div class="flex items-start justify-between gap-3">
              <div>
                <p class="font-semibold text-slate-950">{{ $notification->title }}</p>
                <p class="mt-1 text-sm leading-6 text-slate-600">{{ $notification->body }}</p>
                <p class="mt-2 text-xs text-slate-500">{{ $notification->created_at->format('d M Y H:i') }}</p>
              </div>
              @unless($notification->read_at)
                <span class="rounded-full bg-cyan-50 px-2 py-1 text-xs font-semibold text-cyan-700 ring-1 ring-cyan-200">Baru</span>
              @endunless
            </div>
          </a>
        @empty
          <p class="p-8 text-center text-slate-600">Belum ada notifikasi.</p>
        @endforelse
      </div>
    </div>

    <div class="mt-6">{{ $notifications->links() }}</div>
  </section>
@endsection
