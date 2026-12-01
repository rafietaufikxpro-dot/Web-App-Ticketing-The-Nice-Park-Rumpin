<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Panel {{ Auth::user()->roleLabel() }} — Wisata The Nice Park Rumpin</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo/logo.jpg') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans park-canvas-admin min-h-screen flex" x-data="{ sidebarOpen: false }">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen"
             x-transition.opacity
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-stone-900/50 backdrop-blur-xs z-40 lg:hidden"
             style="display: none;"></div>

        <!-- Left Sidebar (Forest Green Theme) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0b3b2c] text-white flex flex-col border-r border-white/10 shadow-xl transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:shrink-0">
            <!-- Brand Header -->
            <div class="h-16 px-5 flex items-center justify-between border-b border-white/10 shrink-0">
                <a href="{{ Auth::user()->defaultHomeRoute() }}" class="flex items-center gap-3 min-w-0">
                    <img src="{{ asset('images/logo/logo.jpg') }}"
                         alt="Logo The Nice Park Rumpin"
                         class="w-9 h-9 rounded-xl object-cover border border-white/25 shadow-sm shrink-0">
                    <div class="leading-tight truncate">
                        <span class="block font-extrabold text-white text-sm truncate">The Nice Park</span>
                        <span class="block text-[11px] text-amber-300 font-semibold truncate">{{ Auth::user()->roleLabel() }}</span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-emerald-200 hover:bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Sidebar Navigation -->
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
                @if(Auth::user()->isAdmin())
                    <div>
                        <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300/70">Utama</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                <span>Dashboard</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300/70">Katalog &amp; Promo</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.products.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.products.*') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" /></svg>
                                <span>Produk Wisata</span>
                            </a>
                            <a href="{{ route('admin.discounts.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.discounts.*') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                <span>Promo &amp; Diskon</span>
                            </a>
                        </div>
                    </div>
                @endif

                <div>
                    <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300/70">Operasional</p>
                    <div class="space-y-1">
                        @if(Auth::user()->hasRole('admin', 'staf_marketing'))
                            <a href="{{ route('admin.school-schedule.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.school-schedule.*') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                <span>Jadwal Sekolah</span>
                            </a>
                            <a href="{{ route('admin.school-submissions.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.school-submissions.*') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                                <span>Pengajuan Sekolah</span>
                            </a>
                            <a href="{{ route('admin.orders.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.orders.*') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                <span>Daftar Pesanan</span>
                            </a>
                        @endif

                        @if(Auth::user()->hasRole('admin', 'petugas_loket'))
                            <a href="{{ route('admin.pos.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.pos.*') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                                <span>Kasir Loket (POS)</span>
                            </a>
                            <a href="{{ route('admin.tickets.verify') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.tickets.*') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                                <span>Cek &amp; Scan Tiket</span>
                            </a>
                        @endif
                    </div>
                </div>

                @if(Auth::user()->isAdmin())
                    <div>
                        <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300/70">Laporan &amp; Tim</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.reports.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.reports.*') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <span>Laporan Penjualan</span>
                            </a>
                            <a href="{{ route('admin.staff.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.staff.*') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <span>Kelola Karyawan</span>
                            </a>
                            <a href="{{ route('admin.activity-logs.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.activity-logs.*') ? 'bg-amber-400 text-[#0b3b2c] font-bold shadow-sm' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>Log Aktivitas</span>
                            </a>
                        </div>
                    </div>
                @endif
            </nav>

            <!-- Sidebar Bottom User Info -->
            <div class="p-4 border-t border-white/10 bg-[#082d21] shrink-0">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-amber-400 text-[#0b3b2c] font-extrabold text-xs inline-flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</div>
                        <div class="text-[11px] text-emerald-200/75 truncate">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Clean Top Bar -->
            <header class="h-16 bg-white border-b border-stone-200 sticky top-0 z-30 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            @click="sidebarOpen = true"
                            class="lg:hidden p-2 rounded-xl text-stone-600 hover:bg-stone-100 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="hidden sm:flex items-center gap-2 text-xs text-stone-500">
                        <span class="font-bold text-[#0b3b2c]">Panel {{ Auth::user()->roleLabel() }}</span>
                        <span>/</span>
                        <span>Wisata The Nice Park Rumpin</span>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-stone-700 hover:text-[#0b3b2c] px-3.5 py-2 rounded-xl bg-stone-100 hover:bg-stone-200/80 border border-stone-200 whitespace-nowrap transition">
                        Katalog Publik
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="text-xs bg-red-600 hover:bg-red-700 text-white font-bold px-3.5 py-2 rounded-xl shadow-sm whitespace-nowrap transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            @isset($header)
                <div class="bg-white border-b border-stone-200/90">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </div>
            @endisset

            <main class="flex-1 py-7 w-full">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>

            <footer class="bg-white border-t border-stone-200 py-4 mt-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-stone-500 flex flex-col sm:flex-row justify-between items-center gap-2">
                    <span>Panel Internal ({{ Auth::user()->roleLabel() }}) — <strong class="text-stone-800">Wisata The Nice Park Rumpin</strong></span>
                    <span>Login sebagai: <strong class="text-stone-700">{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})</span>
                </div>
            </footer>
        </div>

        <x-sweet-alert />
        @stack('scripts')
    </body>
</html>
