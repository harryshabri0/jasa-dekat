@extends('layouts.app', ['title' => 'Edit Layanan - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
    <form method="POST" action="{{ route('provider.services.update', $service) }}" enctype="multipart/form-data" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
      @csrf
      @method('PUT')
      @include('provider.services.partials.form', ['service' => $service])
      <button class="mt-6 rounded-md bg-cyan-600 px-5 py-2.5 font-semibold text-white hover:bg-cyan-700">Update layanan</button>
    </form>
  </section>
@endsection

