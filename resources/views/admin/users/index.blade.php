@extends('layouts.app', ['title' => 'Kelola User - JasaDekat'])

@section('content')
  <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">Admin</p>
      <h1 class="mt-2 text-3xl font-black text-slate-950">Daftar user</h1>
    </div>
    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
      <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
          <tr><th class="px-5 py-3">Nama</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Role</th><th class="px-5 py-3">Kota</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($users as $user)
            <tr><td class="px-5 py-4 font-semibold">{{ $user->name }}</td><td class="px-5 py-4">{{ $user->email }}</td><td class="px-5 py-4">{{ $user->role->label() }}</td><td class="px-5 py-4">{{ $user->city }}</td></tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
  </section>
@endsection

