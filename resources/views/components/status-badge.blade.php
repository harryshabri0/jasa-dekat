@props(['status'])

@php
  $label = is_object($status) && method_exists($status, 'label') ? $status->label() : ucfirst((string) $status);
  $class = is_object($status) && method_exists($status, 'badgeClass') ? $status->badgeClass() : 'bg-slate-100 text-slate-700 ring-slate-200';
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $class }}">
  {{ $label }}
</span>

