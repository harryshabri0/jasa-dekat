@extends('layouts.app', ['title' => 'Beri Review - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
    <form method="POST" action="{{ route('customer.reviews.store', $booking) }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
      @csrf
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Review</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">{{ $booking->service->title }}</h1>
      <p class="mt-2 text-slate-600">{{ $booking->provider->business_name }}</p>

      <label class="mt-6 block">
        <span class="text-sm font-semibold text-slate-700">Rating</span>
        <select name="rating" required class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">
          @for($i = 5; $i >= 1; $i--)
            <option value="{{ $i }}">{{ $i }}/5</option>
          @endfor
        </select>
      </label>
      <div class="mt-4 grid gap-3 sm:grid-cols-2">
        @foreach([
          'punctuality_rating' => 'Ketepatan waktu',
          'quality_rating' => 'Kualitas pekerjaan',
          'communication_rating' => 'Komunikasi',
          'value_rating' => 'Kesesuaian harga',
        ] as $field => $label)
          <label class="block">
            <span class="text-sm font-semibold text-slate-700">{{ $label }}</span>
            <select name="{{ $field }}" required class="mt-1">
              @for($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" @selected((string) old($field, '5') === (string) $i)>{{ $i }}/5</option>
              @endfor
            </select>
          </label>
        @endforeach
      </div>
      <label class="mt-4 block">
        <span class="text-sm font-semibold text-slate-700">Komentar</span>
        <textarea name="comment" rows="5" class="mt-1 w-full rounded-md border-slate-300 focus:border-cyan-600 focus:ring-cyan-600">{{ old('comment') }}</textarea>
      </label>
      <button class="mt-5 rounded-md bg-cyan-600 px-5 py-2.5 font-semibold text-white hover:bg-cyan-700">Simpan review</button>
    </form>
  </section>
@endsection
