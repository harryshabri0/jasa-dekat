@props(['value' => 0, 'count' => null])

<span class="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 ring-1 ring-slate-200">
  <span class="text-amber-500">Rating</span>
  <span>{{ number_format((float) $value, 1) }}/5</span>
  @if(! is_null($count))
    <span class="text-slate-400">({{ $count }})</span>
  @endif
</span>

