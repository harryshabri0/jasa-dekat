@extends('layouts.app', ['title' => 'Layanan Provider - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Provider</p>
        <h1 class="mt-2 text-3xl font-black text-slate-950">Kelola layanan</h1>
      </div>
      <a href="{{ route('provider.services.create') }}" class="rounded-md bg-cyan-600 px-4 py-2 font-semibold text-white hover:bg-cyan-700">Tambah layanan</a>
    </div>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
      <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
          <tr><th class="px-5 py-3">Layanan</th><th class="px-5 py-3">Kategori</th><th class="px-5 py-3">Harga</th><th class="px-5 py-3">Status</th><th class="px-5 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($services as $service)
            <tr>
              <td class="px-5 py-4 font-semibold">{{ $service->title }}</td>
              <td class="px-5 py-4">{{ $service->category->name }}</td>
              <td class="px-5 py-4">{{ $service->formattedPrice() }}</td>
              <td class="px-5 py-4">{{ $service->status->label() }}</td>
              <td class="px-5 py-4 text-right">
                <a href="{{ route('provider.services.edit', $service) }}" class="font-semibold text-cyan-700">Edit</a>
                <form method="POST" action="{{ route('provider.services.destroy', $service) }}" class="ml-3 inline">
                  @csrf
                  @method('DELETE')
                  <button class="font-semibold text-rose-700">Nonaktifkan</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-600">Belum ada layanan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-6">{{ $services->links() }}</div>
  </section>
@endsection

