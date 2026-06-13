<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="color-scheme" content="light">
  <title>{{ $title ?? 'JasaDekat' }}</title>
  <x-analytics.google-tag />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif']
          },
          colors: {
            brand: {
              50: '#ecfeff',
              100: '#cffafe',
              600: '#0891b2',
              700: '#0e7490',
              900: '#164e63'
            },
            leaf: '#10b981',
            orange-500: '#f97316'
          }
        }
      }
    }
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('assets/css/jasadekat-ui.css') }}">
  <style>
    html {
      font-family: Inter, ui-sans-serif, system-ui, sans-serif;
      text-rendering: optimizeLegibility;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
    select,
    textarea {
      width: 100%;
      border: 1px solid rgb(203 213 225);
      border-radius: 0.375rem;
      background: #ffffff;
      color: rgb(15 23 42);
      padding: 0.625rem 0.75rem;
      line-height: 1.5rem;
      min-height: 2.75rem;
      box-shadow: 0 1px 2px 0 rgb(15 23 42 / 0.04);
    }

    input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
    select:focus,
    textarea:focus {
      border-color: rgb(8 145 178);
      outline: 2px solid rgb(165 243 252);
      outline-offset: 2px;
    }

    button,
    a {
      text-decoration: none;
    }
  </style>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
  <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="flex w-full items-center justify-between px-4 py-3 sm:px-8 lg:px-16">
      <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-cyan-900">
        <span class="grid h-9 w-9 place-items-center rounded-lg bg-cyan-600 text-white">JD</span>
        <span>JasaDekat</span>
      </a>

      <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
        <a class="hover:text-cyan-700" href="{{ route('diagnosis.index') }}">Diagnosa AI</a>
        <a class="hover:text-cyan-700" href="{{ route('services.index') }}">Cari Jasa</a>
        <a class="hover:text-cyan-700" href="{{ route('home') }}#fitur">Fitur</a>
        <a class="hover:text-cyan-700" href="{{ route('home') }}#cara-kerja">Cara Kerja</a>
        <a class="hover:text-cyan-700" href="{{ route('home') }}#faq">FAQ</a>
        @auth
          @if(auth()->user()->role->value === 'customer')
            <a class="hover:text-cyan-700" href="{{ route('customer.bookings.index') }}">Booking Saya</a>
            <a class="hover:text-cyan-700" href="{{ route('customer.ai-chat.index') }}">CS AI</a>
          @elseif(auth()->user()->role->value === 'provider')
            <a class="hover:text-cyan-700" href="{{ route('provider.services.index') }}">Layanan</a>
            <a class="hover:text-cyan-700" href="{{ route('provider.bookings.index') }}">Booking Masuk</a>
          @elseif(auth()->user()->role->value === 'admin')
            <a class="hover:text-cyan-700" href="{{ route('admin.providers.index') }}">Provider</a>
            <a class="hover:text-cyan-700" href="{{ route('admin.complaints.index') }}">Komplain</a>
            <a class="hover:text-cyan-700" href="{{ route('admin.categories.index') }}">Kategori</a>
          @endif
          @php($unreadNotifications = auth()->user()->notifications()->unread()->count())
          <a class="relative hover:text-cyan-700" href="{{ route('notifications.index') }}">
            Notifikasi
            @if($unreadNotifications > 0)
              <span class="ml-1 rounded-full bg-cyan-600 px-2 py-0.5 text-xs font-bold text-white">{{ $unreadNotifications }}</span>
            @endif
          </a>
        @endauth
      </nav>

      <div class="flex items-center gap-2">
        @guest
          <a href="{{ route('login') }}" class="hidden rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 sm:inline-flex">Masuk</a>
          <a href="{{ route('register') }}" class="rounded-md bg-cyan-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-cyan-700">Daftar</a>
        @else
          <a href="{{ route(auth()->user()->role->dashboardRoute()) }}" class="hidden rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 sm:block">Dashboard</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="rounded-md bg-slate-900 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-700">Keluar</button>
          </form>
        @endguest
      </div>
    </div>
  </header>

  <main>
    <x-flash />
    @yield('content')
  </main>
  <script src="{{ asset('assets/js/jasadekat-ui.js') }}" defer></script>
</body>
</html>
