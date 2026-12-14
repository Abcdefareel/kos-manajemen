<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'huni')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @auth
        <div data-app-shell class="min-h-screen md:flex">
            <script>
                try {
                    if (localStorage.getItem('huni_sidebar_collapsed') === '1') {
                        document.currentScript.parentElement.classList.add('sidebar-collapsed');
                    }
                } catch {}
            </script>
            <aside class="app-sidebar fixed inset-x-3 bottom-3 z-30 flex h-16 items-center justify-around rounded-2xl bg-gradient-to-b from-[#164E43] via-[#1A584A] to-[#245746] p-2 text-white shadow-soft transition-[width] duration-200 md:inset-y-4 md:left-4 md:right-auto md:h-auto md:flex-col md:items-stretch md:justify-start md:p-3.5">
                <div class="sidebar-head mb-5 hidden items-center md:flex">
                    <button type="button" data-sidebar-toggle aria-expanded="true" aria-label="Tutup sidebar" title="Buka atau tutup sidebar" class="sidebar-brand sidebar-toggle-btn flex w-full min-w-0 items-center gap-2.5 rounded-xl px-2 py-1.5 text-left transition hover:bg-white/10">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-white/12 text-white ring-1 ring-white/15">
                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V21H3v-10.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 21v-6h6v6"/></svg>
                        </span>
                        <span class="sidebar-label truncate text-xl font-extrabold tracking-tight text-white">huni</span>
                    </button>
                </div>

                <p class="sidebar-label mb-2 hidden px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-periwinkle/65 md:block">Menu</p>

                <nav aria-label="Menu utama" class="flex w-full items-center justify-around md:flex-1 md:flex-col md:items-stretch md:justify-start md:gap-1.5">
                    <a href="{{ route('dashboard') }}" aria-label="Dashboard" title="Dashboard" class="sidebar-item {{ request()->routeIs('dashboard') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }} flex h-11 flex-1 flex-col items-center justify-center gap-0.5 rounded-xl px-2 text-[10px] font-semibold transition md:flex-none md:flex-row md:justify-start md:gap-3 md:px-3.5 md:text-sm">
                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                        <span class="sidebar-label truncate md:text-sm">Dashboard</span>
                    </a>
                    <a href="{{ route('bookings.index') }}" aria-label="Booking" title="Booking" class="sidebar-item {{ request()->routeIs('bookings.*') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }} flex h-11 flex-1 flex-col items-center justify-center gap-0.5 rounded-xl px-2 text-[10px] font-semibold transition md:flex-none md:flex-row md:justify-start md:gap-3 md:px-3.5 md:text-sm">
                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/><path stroke-linecap="round" stroke-linejoin="round" d="m8 15 2.5 2.5L16 12"/></svg>
                        <span class="sidebar-label truncate md:text-sm">Booking</span>
                    </a>
                    <a href="{{ route('rooms.index') }}" aria-label="Kamar" title="Kamar" class="sidebar-item {{ request()->routeIs('rooms.*') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }} flex h-11 flex-1 flex-col items-center justify-center gap-0.5 rounded-xl px-2 text-[10px] font-semibold transition md:flex-none md:flex-row md:justify-start md:gap-3 md:px-3.5 md:text-sm">
                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20V8l9-5 9 5v12M3 14h18M6 20v-3m12 3v-3"/><path stroke-linecap="round" d="M7 11h3v3H7z"/></svg>
                        <span class="sidebar-label truncate md:text-sm">Kamar</span>
                    </a>
                    <a href="{{ route('tenants.index') }}" aria-label="Penyewa" title="Penyewa" class="sidebar-item {{ request()->routeIs('tenants.*') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }} flex h-11 flex-1 flex-col items-center justify-center gap-0.5 rounded-xl px-2 text-[10px] font-semibold transition md:flex-none md:flex-row md:justify-start md:gap-3 md:px-3.5 md:text-sm">
                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 21a6.5 6.5 0 0 1 13 0M16 4.5a4 4 0 0 1 0 7.5m2 3a5.5 5.5 0 0 1 3.5 5"/></svg>
                        <span class="sidebar-label truncate md:text-sm">Penyewa</span>
                    </a>
                </nav>

                <div class="mt-auto hidden border-t border-white/12 pt-3 md:block">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" aria-label="Keluar" title="Keluar" class="sidebar-item flex h-11 w-full items-center gap-3 rounded-xl px-3.5 text-sm font-semibold text-white/85 transition hover:bg-danger/90 hover:text-white">
                            <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 17l5-5-5-5M15 12H4"/></svg>
                            <span class="sidebar-label truncate">Keluar</span>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="app-content min-w-0 flex-1 pb-24 transition-[margin] duration-200 md:pb-0">
                <header class="mx-auto flex max-w-[1500px] flex-wrap items-center gap-4 px-5 py-5 sm:px-8 lg:px-12">
                    <form method="GET" action="{{ route('bookings.index') }}" role="search" class="w-full sm:w-80 md:w-96">
                        <label class="sr-only" for="global-search">Cari booking, penghuni, atau kamar</label>
                        <div class="relative">
                            <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5"/></svg>
                            <input id="global-search" name="search" value="{{ request()->routeIs('bookings.*') ? request('search') : '' }}" placeholder="Cari booking, penghuni, kamar..." class="w-full rounded-xl border border-neutral/60 bg-surface-alt py-2.5 pl-10 pr-4 text-sm text-ink placeholder:text-muted/70 focus:border-primary focus:bg-surface focus:ring-4 focus:ring-pink/50">
                        </div>
                    </form>
                    <div class="ml-auto flex items-center gap-3">
                        @if (auth()->user()->isSuperadmin())
                            <a href="{{ route('superadmin.admins.index') }}" class="rounded-lg bg-surface-alt px-3.5 py-2 text-xs font-bold text-ink hover:bg-periwinkle">Admin</a>
                            <a href="{{ route('superadmin.kos.index') }}" class="rounded-lg bg-surface-alt px-3.5 py-2 text-xs font-bold text-ink hover:bg-periwinkle">Semua kos</a>
                        @endif
                        <span class="hidden text-right sm:block"><span class="block text-sm font-bold text-ink">{{ auth()->user()->name }}</span><span class="block text-xs capitalize text-muted">{{ auth()->user()->role }}</span></span>
                        <span aria-label="Profil {{ auth()->user()->name }}" class="flex size-10 items-center justify-center rounded-xl bg-periwinkle font-extrabold text-indigo">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="md:hidden">
                            @csrf
                            <button type="submit" class="rounded-lg bg-surface-alt px-3.5 py-2 text-xs font-bold text-muted transition hover:bg-pink/20 hover:text-primary-dark">Keluar</button>
                        </form>
                    </div>
                </header>
                <main class="mx-auto max-w-[1500px] px-5 pb-12 sm:px-8 lg:px-12">
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        @hasSection('auth_shell')
            <main class="relative flex h-dvh w-screen items-center justify-center overflow-hidden bg-page px-4 py-4 sm:px-6 sm:py-6">
                @yield('auth_shell')
            </main>
        @else
            <main class="flex min-h-screen items-center justify-center bg-page px-4 py-8 sm:px-6 sm:py-10">
                <div class="w-full max-w-md">
                    <a href="{{ route('login') }}" class="mb-8 block text-center text-2xl font-extrabold tracking-tight text-primary-dark">huni</a>
                    @yield('content')
                </div>
            </main>
        @endif
    @endauth

    <div class="fixed right-4 top-4 z-[60] flex w-[min(24rem,calc(100vw-2rem))] flex-col gap-3">
        @if (session('success'))<x-toast message="{{ session('success') }}" />@endif
        @if (session('error'))<x-toast type="error" message="{{ session('error') }}" />@endif
        @if ($errors->any())
            <x-toast type="error" message="Periksa kembali data yang dimasukkan. {{ $errors->first() }}" />
        @endif
    </div>
    <x-confirm-delete />
</body>
</html>
