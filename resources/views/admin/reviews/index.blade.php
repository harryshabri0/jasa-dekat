@extends('layouts.app', ['title' => 'Kelola Review - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Admin</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Daftar review</h1>
    </div>
    <div class="grid gap-4 md:grid-cols-2">
      @foreach($reviews as $review)
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
          <x-rating :value="$review->rating" />
          <p class="mt-3 text-slate-700">{{ $review->comment }}</p>
          <p class="mt-3 text-sm text-slate-500">{{ $review->customer->name }} untuk {{ $review->provider->business_name }}</p>
        </article>
      @endforeach
    </div>
    <div class="mt-6">{{ $reviews->links() }}</div>
  </section>
@endsection

