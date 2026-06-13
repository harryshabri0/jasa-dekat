@props(['notifications'])

<div class="rounded-lg border border-slate-200 bg-white shadow-sm">
  <div class="border-b border-slate-200 p-5">
    <h2 class="font-bold">Notifikasi terbaru</h2>
  </div>
  <div class="divide-y divide-slate-100">
    @forelse($notifications as $notification)
      <a href="{{ $notification->action_url ?: '#' }}" class="block p-5 hover:bg-slate-50">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-semibold text-slate-950">{{ $notification->title }}</p>
            <p class="mt-1 text-sm leading-6 text-slate-600">{{ $notification->body }}</p>
          </div>
          @unless($notification->read_at)
            <span class="rounded-full bg-cyan-50 px-2 py-1 text-xs font-semibold text-cyan-700 ring-1 ring-cyan-200">Baru</span>
          @endunless
        </div>
      </a>
    @empty
      <p class="p-5 text-sm text-slate-600">Belum ada notifikasi.</p>
    @endforelse
  </div>
</div>
