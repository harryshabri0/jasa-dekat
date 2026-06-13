@extends('layouts.app', ['title' => $provider->business_name.' - JasaDekat'])

@section('content')
  <section class="bg-white">
    <div class="w-full px-4 py-10 sm:px-8 lg:px-16">
      <div class="grid gap-8 lg:grid-cols-[.8fr_1.2fr]">
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-6">
          <div class="grid h-28 w-28 place-items-center rounded-lg bg-cyan-600 text-3xl font-black text-white">{{ substr($provider->business_name, 0, 2) }}</div>
          <h1 class="mt-5 text-3xl font-black text-slate-950">{{ $provider->business_name }}</h1>
          <p class="mt-2 text-slate-600">{{ $provider->description }}</p>
          <div class="mt-4 flex flex-wrap gap-2">
            @if($provider->is_verified)
              <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700 ring-1 ring-emerald-200">Jaminan JasaDekat</span>
            @endif
            <x-rating :value="$provider->averageRating()" :count="$provider->reviews->count()" />
            <span class="rounded-full bg-cyan-50 px-3 py-1 text-sm font-semibold text-cyan-700 ring-1 ring-cyan-100">Trust {{ $provider->trustScore() }}/100</span>
          </div>
          <div class="mt-5 grid gap-3 text-sm">
            <div class="rounded-md bg-white p-3 ring-1 ring-slate-200">
              <p class="text-slate-500">Trust score</p>
              <p class="font-semibold">{{ $provider->trustScore() }}/100 - {{ $provider->trustLabel() }}</p>
            </div>
            <div class="rounded-md bg-white p-3 ring-1 ring-slate-200">
              <p class="text-slate-500">Kota utama</p>
              <p class="font-semibold">{{ $provider->city }}</p>
            </div>
            @if($provider->service_areas)
              <div class="rounded-md bg-white p-3 ring-1 ring-slate-200">
                <p class="text-slate-500">Area layanan</p>
                <p class="font-semibold">{{ implode(', ', $provider->service_areas) }}</p>
              </div>
            @endif
            @if($provider->operating_hours)
              <div class="rounded-md bg-white p-3 ring-1 ring-slate-200">
                <p class="text-slate-500">Jam operasional</p>
                <p class="font-semibold">{{ $provider->operating_hours }}</p>
              </div>
            @endif
            @if($provider->availabilityDisplay())
              <div class="rounded-md bg-white p-3 ring-1 ring-slate-200">
                <p class="text-slate-500">Jadwal tersedia</p>
                <div class="mt-2 flex flex-wrap gap-2">
                  @foreach($provider->availabilityDisplay() as $availability)
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $availability }}</span>
                  @endforeach
                </div>
              </div>
            @endif
          </div>
          <div class="mt-5 grid grid-cols-3 gap-3 text-center text-sm">
            <div class="rounded-md bg-white p-3 ring-1 ring-slate-200"><p class="text-xl font-black">{{ $provider->services->count() }}</p><p class="text-slate-500">Layanan</p></div>
            <div class="rounded-md bg-white p-3 ring-1 ring-slate-200"><p class="text-xl font-black">{{ $completedBookings }}</p><p class="text-slate-500">Selesai</p></div>
            <div class="rounded-md bg-white p-3 ring-1 ring-slate-200"><p class="text-xl font-black">{{ $provider->reviews->count() }}</p><p class="text-slate-500">Review</p></div>
          </div>
          @if($provider->portfolio_note)
            <div class="mt-5 rounded-md bg-white p-4 text-sm leading-6 text-slate-700 ring-1 ring-slate-200">
              <p class="font-semibold text-slate-950">Portfolio singkat</p>
              <p class="mt-2">{{ $provider->portfolio_note }}</p>
            </div>
          @endif
        </div>
        <div>
          <h2 class="text-2xl font-black text-slate-950">Layanan dari provider ini</h2>
          <div class="mt-5 grid gap-5 md:grid-cols-2">
            @foreach($provider->services as $service)
              <x-service-card :service="$service" />
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
