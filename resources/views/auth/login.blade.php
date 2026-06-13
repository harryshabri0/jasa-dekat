@extends('layouts.app', ['title' => 'Masuk - JasaDekat'])

@section('content')
  <section class="mx-auto grid min-h-[calc(100vh-73px)] max-w-6xl items-center gap-10 px-4 py-12 sm:px-6 lg:grid-cols-[1fr_420px] lg:px-8">
    <div>
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Marketplace jasa lokal</p>
      <h1 class="mt-3 text-4xl font-black tracking-tight text-slate-950 sm:text-5xl">Masuk untuk lanjut mencari atau mengelola jasa.</h1>
      <p class="mt-4 max-w-xl text-lg leading-8 text-slate-600">Gunakan akun demo untuk mencoba alur customer, provider, dan admin tanpa membuat data baru.</p>
      <div class="mt-6 grid gap-3 text-sm text-slate-700 sm:grid-cols-3">
        <div class="rounded-lg border border-slate-200 bg-white p-3">admin@jasadekat.test</div>
        <div class="rounded-lg border border-slate-200 bg-white p-3">customer@jasadekat.test</div>
        <div class="rounded-lg border border-slate-200 bg-white p-3">provider@jasadekat.test</div>
      </div>
      <p class="mt-3 text-sm text-slate-500">Password demo: <span class="font-semibold">password</span></p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
      @csrf
      <h2 class="text-2xl font-bold text-slate-950">Masuk</h2>
      <div class="mt-6 space-y-4">
        <label class="block">
          <span class="text-sm font-semibold text-slate-700">Email</span>
          <input name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-md border-slate-300 shadow-sm focus:border-cyan-600 focus:ring-cyan-600">
        </label>
        <label class="block">
          <span class="text-sm font-semibold text-slate-700">Password</span>
          <input name="password" type="password" required class="mt-1 w-full rounded-md border-slate-300 shadow-sm focus:border-cyan-600 focus:ring-cyan-600">
        </label>
        <label class="flex items-center gap-2 text-sm text-slate-600">
          <input name="remember" type="checkbox" class="rounded border-slate-300 text-cyan-600 focus:ring-cyan-600">
          Ingat saya
        </label>
      </div>
      <button class="mt-6 w-full rounded-md bg-cyan-600 px-4 py-2.5 font-semibold text-white hover:bg-cyan-700">Masuk ke Dashboard</button>
      <p class="mt-4 text-center text-sm text-slate-600">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-cyan-700">Daftar</a></p>
    </form>
  </section>
@endsection
