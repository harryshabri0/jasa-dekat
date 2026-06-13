@extends('layouts.app', ['title' => 'Review Provider - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Provider</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Review customer</h1>
      <p class="mt-2 text-slate-600">Rating rata-rata: {{ number_format($averageRating, 1) }}/5</p>
    </div>
    <div class="grid gap-4 md:grid-cols-2">
      @forelse($reviews as $review)
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
          <x-rating :value="$review->rating" />
          <p class="mt-3 text-slate-700">{{ $review->comment }}</p>
          <p class="mt-3 text-sm font-semibold text-slate-500">{{ $review->customer->name }} - {{ $review->booking->service->title }}</p>
        </article>
      @empty
        <p class="text-slate-600">Belum ada review.</p>
      @endforelse
    </div>
    <div class="mt-6">{{ $reviews->links() }}</div>
  </section>
@endsection

