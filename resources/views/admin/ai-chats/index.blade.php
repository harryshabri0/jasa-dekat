@extends('layouts.app', ['title' => 'Riwayat AI Chat - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Admin</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Riwayat AI Chat</h1>
    </div>

    <div class="space-y-5">
      @forelse($sessions as $session)
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="font-bold">{{ $session->title ?: 'Chat CS AI' }}</h2>
              <p class="text-sm text-slate-500">{{ $session->user->name }} - {{ $session->created_at->format('d M Y H:i') }}</p>
            </div>
            <span class="text-sm font-semibold text-slate-500">{{ $session->messages->count() }} pesan</span>
          </div>
          <div class="mt-4 space-y-2">
            @foreach($session->messages->take(6) as $message)
              <div class="rounded-md bg-slate-50 px-3 py-2 text-sm">
                <span class="font-semibold">{{ $message->role }}</span>: {{ $message->content }}
                @if($message->provider)
                  <span class="text-slate-400">({{ $message->provider }})</span>
                @endif
                @if($message->rag_sources)
                  <div class="mt-2 text-xs text-slate-500">
                    RAG: {{ collect($message->rag_sources)->pluck('title')->take(3)->implode(', ') }}
                  </div>
                @endif
              </div>
            @endforeach
          </div>
        </article>
      @empty
        <p class="text-slate-600">Belum ada riwayat chat AI.</p>
      @endforelse
    </div>
    <div class="mt-6">{{ $sessions->links() }}</div>
  </section>
@endsection
