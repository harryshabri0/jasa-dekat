@props(['booking'])

@php
  $steps = [
    'pending' => 'Menunggu',
    'accepted' => 'Diterima',
    'in_progress' => 'Dikerjakan',
    'completed' => 'Selesai',
  ];
  $currentIndex = array_search($booking->status->value, array_keys($steps), true);
  $terminal = in_array($booking->status->value, ['rejected', 'cancelled'], true);
@endphp

<div class="rounded-lg border border-slate-200 bg-white p-5">
  <h3 class="font-bold text-slate-950">Timeline booking</h3>
  <div class="mt-4 grid gap-3 sm:grid-cols-4">
    @foreach($steps as $value => $label)
      @php
        $index = $loop->index;
        $isDone = $currentIndex !== false && $index <= $currentIndex && ! $terminal;
      @endphp
      <div class="rounded-md border p-3 {{ $isDone ? 'border-cyan-200 bg-cyan-50 text-cyan-900' : 'border-slate-200 bg-slate-50 text-slate-500' }}">
        <p class="text-xs font-semibold uppercase tracking-wide">Langkah {{ $index + 1 }}</p>
        <p class="mt-1 font-bold">{{ $label }}</p>
      </div>
    @endforeach
  </div>
  @if($terminal)
    <p class="mt-3 rounded-md bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700">Status akhir: {{ $booking->status->label() }}</p>
  @endif
</div>
