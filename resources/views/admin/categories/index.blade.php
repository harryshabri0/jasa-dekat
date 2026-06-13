@extends('layouts.app', ['title' => 'Kelola Kategori - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Admin</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Kelola kategori</h1>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="mb-6 grid gap-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[220px_1fr_160px_auto]">
      @csrf
      <input name="name" placeholder="Nama kategori" required class="rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
      <input name="description" placeholder="Deskripsi" class="rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
      <input name="icon" placeholder="Icon text" class="rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
      <button class="rounded-md bg-cyan-600 px-4 py-2 font-semibold text-white">Tambah</button>
    </form>

    <div class="grid gap-4 md:grid-cols-2">
      @foreach($categories as $category)
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
          <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="grid gap-3">
            @csrf
            @method('PUT')
            <input name="name" value="{{ $category->name }}" class="rounded-md border-slate-300 font-semibold focus:border-cyan-600 focus:ring-cyan-600">
            <textarea name="description" rows="2" class="rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">{{ $category->description }}</textarea>
            <input name="icon" value="{{ $category->icon }}" class="rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
            <div class="flex items-center justify-between gap-3">
              <span class="text-sm text-slate-500">{{ $category->services_count }} layanan</span>
              <button class="rounded-md border border-slate-300 px-3 py-2 text-sm font-semibold">Update</button>
            </div>
          </form>
          <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="mt-3">
            @csrf
            @method('DELETE')
            <button class="rounded-md border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700">Hapus</button>
          </form>
        </div>
      @endforeach
    </div>
    <div class="mt-6">{{ $categories->links() }}</div>
  </section>
@endsection
