@extends('layouts.app', ['title' => 'CS AI Chat - JasaDekat'])

@section('content')
  <section class="mx-auto grid max-w-7xl gap-6 px-4 py-10 sm:px-6 lg:grid-cols-[320px_1fr] lg:px-8">
    <aside class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
      <div class="flex items-center justify-between">
        <h1 class="font-bold">Sesi chat</h1>
        <a href="{{ route('customer.ai-chat.index', ['new' => 1]) }}" class="rounded-md bg-cyan-600 px-3 py-2 text-sm font-semibold text-white">Baru</a>
      </div>
      @if($sessions->isNotEmpty())
        <form method="POST" action="{{ route('customer.ai-chat.destroy-all') }}" onsubmit="return confirm('Hapus semua riwayat CS AI?')" class="mt-3">
          @csrf
          @method('DELETE')
          <button class="w-full rounded-md border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Hapus semua riwayat</button>
        </form>
      @endif
      <div class="mt-4 space-y-2">
        @forelse($sessions as $session)
          <div class="flex items-center gap-2 rounded-md {{ $activeSession?->id === $session->id ? 'bg-cyan-50' : '' }}">
            <a href="{{ route('customer.ai-chat.index', ['session' => $session->id]) }}" class="min-w-0 flex-1 rounded-md px-3 py-2 text-sm hover:bg-slate-50 {{ $activeSession?->id === $session->id ? 'text-cyan-900' : 'text-slate-700' }}">
              <span class="block truncate">{{ $session->title ?: 'Chat CS AI' }}</span>
            </a>
            <form method="POST" action="{{ route('customer.ai-chat.destroy', $session) }}" onsubmit="return confirm('Hapus sesi chat ini?')" class="pr-2">
              @csrf
              @method('DELETE')
              <button class="rounded-md px-2 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-50" aria-label="Hapus {{ $session->title ?: 'Chat CS AI' }}">Hapus</button>
            </form>
          </div>
        @empty
          <p class="text-sm text-slate-500">Belum ada sesi.</p>
        @endforelse
      </div>
    </aside>

    <div class="space-y-6">
      <form method="POST" action="{{ route('customer.ai-chat.recommend') }}" class="rounded-lg border border-cyan-200 bg-cyan-50 p-5 shadow-sm">
        @csrf
        <input type="hidden" name="session_id" value="{{ $activeSession?->id }}">
        <div class="flex flex-wrap items-start justify-between gap-4">
          <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Wizard rekomendasi</p>
            <h2 class="mt-1 text-xl font-black text-slate-950">Cari kategori yang paling cocok</h2>
          </div>
          <button class="rounded-md bg-cyan-600 px-4 py-2 font-semibold text-white hover:bg-cyan-700">Buat rekomendasi</button>
        </div>
        <div class="mt-4 grid gap-3 md:grid-cols-[1fr_180px_160px_160px]">
          <input name="need" placeholder="Contoh: AC kurang dingin dan bocor" required>
          <select name="city">
            <option value="">Kota tersedia</option>
            @foreach($availableCities as $city)
              <option value="{{ $city }}">{{ $city }}</option>
            @endforeach
          </select>
          <input name="schedule" placeholder="Jadwal, misal besok sore">
          <input name="budget" type="number" placeholder="Budget">
        </div>
      </form>

      <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
      <div class="border-b border-slate-200 p-5">
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">CS AI JasaDekat</p>
        <h2 class="mt-1 text-2xl font-black">Tanya soal platform atau kategori jasa</h2>
      </div>

      <div class="max-h-[560px] space-y-4 overflow-y-auto p-5">
        @if($activeSession)
          @foreach($activeSession->messages as $message)
            <div class="flex {{ $message->role === 'user' ? 'justify-end' : 'justify-start' }}">
              <div class="max-w-[80%] rounded-lg px-4 py-3 {{ $message->role === 'user' ? 'bg-cyan-600 text-white' : 'bg-slate-100 text-slate-800' }}">
                <p class="whitespace-pre-line text-sm">{{ $message->content }}</p>
                @if($message->role === 'assistant' && filled($message->rag_sources))
                  <div class="mt-3 rounded-md bg-white/70 px-3 py-2 text-xs text-slate-600 ring-1 ring-slate-200">
                    <span class="font-semibold">Acuan bantuan:</span>
                    {{ collect($message->rag_sources)->pluck('title')->take(3)->implode(', ') }}
                  </div>
                @endif
              </div>
            </div>
          @endforeach
        @else
          <div class="rounded-lg border border-dashed border-slate-300 p-8 text-center text-slate-600">Mulai percakapan baru dengan CS AI.</div>
        @endif
      </div>

      <form method="POST" action="{{ route('customer.ai-chat.store') }}" class="border-t border-slate-200 p-5">
        @csrf
        <input type="hidden" name="session_id" value="{{ $activeSession?->id }}">
        <div class="grid gap-3 sm:grid-cols-[1fr_auto]">
          <input name="message" placeholder="Contoh: Saya butuh servis AC, pilih kategori apa?" required class="rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
          <button class="rounded-md bg-cyan-600 px-5 py-2.5 font-semibold text-white hover:bg-cyan-700">Kirim</button>
        </div>
      </form>
      </div>
    </div>
  </section>
@endsection
