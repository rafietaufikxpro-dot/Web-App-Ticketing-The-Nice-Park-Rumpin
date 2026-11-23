<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Panel Admin — Wisata The Nice Park Rumpin</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo/logo.jpg') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans park-canvas-admin min-h-screen flex flex-col">
        <!-- Admin Forest Navbar -->
        <header class="park-nav-admin text-white sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16 gap-4">
                    <div class="flex items-center gap-6 min-w-0">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                            <img src="{{ asset('images/logo/logo.jpg') }}"
                                 alt="Logo The Nice Park Rumpin"
                                 class="w-9 h-9 rounded-xl object-cover border border-white/25 shadow-sm shrink-0">
                            <div class="leading-tight whitespace-nowrap">
                                <span class="block font-extrabold text-white text-sm">The Nice Park</span>
                                <span class="block text-[11px] text-emerald-300 font-medium">Panel Admin</span>
                            </div>
                        </a>

                        <nav class="hidden lg:flex items-center gap-1">
                            <a href="{{ route('admin.dashboard') }}"
                               class="px-3 py-2 rounded-xl text-[13px] font-semibold whitespace-nowrap transition {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 text-amber-300' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('admin.products.index') }}"
                               class="px-3 py-2 rounded-xl text-[13px] font-semibold whitespace-nowrap transition {{ request()->routeIs('admin.products.*') ? 'bg-white/15 text-amber-300' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                                Produk
                            </a>
                            <a href="{{ route('admin.school-submissions.index') }}"
                               class="px-3 py-2 rounded-xl text-[13px] font-semibold whitespace-nowrap transition {{ request()->routeIs('admin.school-submissions.*') ? 'bg-white/15 text-amber-300' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                                Pengajuan Sekolah
                            </a>
                            <a href="{{ route('admin.orders.index') }}"
                               class="px-3 py-2 rounded-xl text-[13px] font-semibold whitespace-nowrap transition {{ request()->routeIs('admin.orders.*') ? 'bg-white/15 text-amber-300' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                                Pesanan
                            </a>
                            <a href="{{ route('admin.tickets.verify') }}"
                               class="px-3 py-2 rounded-xl text-[13px] font-semibold whitespace-nowrap transition {{ request()->routeIs('admin.tickets.*') ? 'bg-white/15 text-amber-300' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                                Cek Tiket
                            </a>
                            <a href="{{ route('admin.reports.index') }}"
                               class="px-3 py-2 rounded-xl text-[13px] font-semibold whitespace-nowrap transition {{ request()->routeIs('admin.reports.*') ? 'bg-white/15 text-amber-300' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' }}">
                                Laporan
                            </a>
                        </nav>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-emerald-100 hover:text-white px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 whitespace-nowrap transition">
                            Katalog Publik
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                            @csrf
                            <button type="submit" class="text-xs bg-red-600 hover:bg-red-700 text-white font-bold px-3.5 py-2 rounded-xl shadow-sm whitespace-nowrap transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Tablet & Mobile Admin Subnav -->
                <div class="flex lg:hidden overflow-x-auto py-2.5 gap-2 border-t border-white/10 text-xs">
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.dashboard') ? 'bg-amber-400 text-[#163629] font-bold' : 'text-emerald-100 bg-white/5' }}">Dashboard</a>
                    <a href="{{ route('admin.products.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.products.*') ? 'bg-amber-400 text-[#163629] font-bold' : 'text-emerald-100 bg-white/5' }}">Produk</a>
                    <a href="{{ route('admin.school-submissions.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.school-submissions.*') ? 'bg-amber-400 text-[#163629] font-bold' : 'text-emerald-100 bg-white/5' }}">Pengajuan Sekolah</a>
                    <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.orders.*') ? 'bg-amber-400 text-[#163629] font-bold' : 'text-emerald-100 bg-white/5' }}">Pesanan</a>
                    <a href="{{ route('admin.tickets.verify') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.tickets.*') ? 'bg-amber-400 text-[#163629] font-bold' : 'text-emerald-100 bg-white/5' }}">Cek Tiket</a>
                    <a href="{{ route('admin.reports.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('admin.reports.*') ? 'bg-amber-400 text-[#163629] font-bold' : 'text-emerald-100 bg-white/5' }}">Laporan</a>
                </div>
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
                <span>Panel Administrator — <strong class="text-stone-800">Wisata The Nice Park Rumpin</strong></span>
                <span>Login sebagai: <strong class="text-stone-700">{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})</span>
            </div>
        </footer>

        <x-sweet-alert />
        @stack('scripts')
    </body>
</html>
