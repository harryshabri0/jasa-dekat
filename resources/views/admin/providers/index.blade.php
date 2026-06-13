@extends('layouts.app', ['title' => 'Kelola Provider - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Admin</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Kelola provider</h1>
    </div>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
      <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
          <tr><th class="px-5 py-3">Provider</th><th class="px-5 py-3">Kota</th><th class="px-5 py-3">Layanan</th><th class="px-5 py-3">Status</th><th class="px-5 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($providers as $provider)
            <tr>
              <td class="px-5 py-4">
                <p class="font-semibold">{{ $provider->business_name }}</p>
                <p class="text-xs text-slate-500">{{ $provider->user->email }}</p>
              </td>
              <td class="px-5 py-4">{{ $provider->city }}</td>
              <td class="px-5 py-4">{{ $provider->services_count }}</td>
              <td class="px-5 py-4">
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $provider->is_verified ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }}">{{ $provider->is_verified ? 'Verified' : 'Belum verified' }}</span>
                @if($provider->is_blocked)
                  <span class="ml-1 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 ring-1 ring-rose-200">Blocked</span>
                @endif
              </td>
              <td class="px-5 py-4 text-right">
                <div class="flex flex-wrap justify-end gap-2">
                  @unless($provider->is_verified)
                    <form method="POST" action="{{ route('admin.providers.verify', $provider) }}">@csrf @method('PATCH')<button class="rounded-md border border-emerald-200 px-3 py-1.5 font-semibold text-emerald-700">Verify</button></form>
                  @endunless
                  @if($provider->is_blocked)
                    <form method="POST" action="{{ route('admin.providers.unblock', $provider) }}">@csrf @method('PATCH')<button class="rounded-md border border-slate-300 px-3 py-1.5 font-semibold">Unblock</button></form>
                  @else
                    <form method="POST" action="{{ route('admin.providers.block', $provider) }}">@csrf @method('PATCH')<button class="rounded-md border border-rose-200 px-3 py-1.5 font-semibold text-rose-700">Block</button></form>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-6">{{ $providers->links() }}</div>
  </section>
@endsection

