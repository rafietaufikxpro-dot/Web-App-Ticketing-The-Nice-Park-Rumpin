<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Wisata The Nice Park Rumpin — E-Ticketing &amp; Kunjungan Sekolah</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo/logo.jpg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="font-sans bg-white text-slate-800 min-h-screen flex flex-col">
        @include('layouts.navigation')

        <!-- Page Heading (For inner pages) -->
        @isset($header)
            <header class="bg-slate-50 border-b border-slate-200">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main class="flex-1 w-full">
            {{ $slot }}
        </main>

        <!-- Authentic Multi-Column Theme Park Footer (Ala Taman Safari & Ancol) -->
        <footer class="bg-[#0b2e22] text-emerald-100/80 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                    <!-- Brand -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo/logo.jpg') }}"
                                 alt="Logo The Nice Park Rumpin"
                                 class="w-11 h-11 rounded-xl object-cover border border-white/20 shadow-sm">
                            <div>
                                <span class="block font-extrabold text-white text-base leading-tight">The Nice Park Rumpin</span>
                                <span class="block text-xs text-amber-300 font-semibold">Playland &amp; Mini Zoo</span>
                            </div>
                        </div>
                        <p class="text-xs leading-relaxed text-emerald-100/75">
                            Destinasi rekreasi keluarga, Mini Zoo, Mini Outbound, dan kunjungan edukasi sekolah di Kecamatan Rumpin, Kabupaten Bogor, Jawa Barat.
                        </p>
                    </div>

                    <!-- Eksplorasi -->
                    <div>
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Eksplorasi</h3>
                        <ul class="space-y-2.5 text-xs">
                            <li><a href="{{ route('catalog.index') }}#wahana" class="hover:text-amber-300 transition">Wahana &amp; Fasilitas</a></li>
                            <li><a href="{{ route('catalog.index') }}#tiket" class="hover:text-amber-300 transition">Tiket Masuk Umum</a></li>
                            <li><a href="{{ route('catalog.index') }}#rombongan-sekolah" class="hover:text-amber-300 transition">Paket Kunjungan Sekolah</a></li>
                            @auth
                                <li><a href="{{ route('orders.index') }}" class="hover:text-amber-300 transition">Riwayat Pesanan &amp; E-Ticket</a></li>
                            @endauth
                        </ul>
                    </div>

                    <!-- Informasi Kunjungan -->
                    <div>
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Informasi Kunjungan</h3>
                        <ul class="space-y-2.5 text-xs text-emerald-100/75">
                            <li><strong class="text-white">Jam Buka:</strong> Setiap Hari, 08.00 – 17.00 WIB</li>
                            <li><strong class="text-white">Pembayaran:</strong> Online via Midtrans Sandbox</li>
                            <li><strong class="text-white">E-Ticket:</strong> QR Code terbit otomatis setelah lunas</li>
                            <li><strong class="text-white">Rombongan:</strong> Minimal 20–30 peserta</li>
                        </ul>
                    </div>

                    <!-- Kontak & Sosial Media -->
                    <div>
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Hubungi Kami</h3>
                        <ul class="space-y-2.5 text-xs text-emerald-100/75">
                            <li><strong class="text-white">WhatsApp Reservasi:</strong> 0817-8060-40</li>
                            <li><strong class="text-white">Lokasi:</strong> Kec. Rumpin, Kab. Bogor, Jawa Barat</li>
                            <li>
                                <strong class="text-white">Instagram:</strong>
                                <a href="https://www.instagram.com/theniceparkrumpin/" target="_blank" rel="noopener" class="text-amber-300 hover:underline">@theniceparkrumpin</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center text-xs text-emerald-100/60 gap-2">
                    <p>&copy; {{ date('Y') }} Wisata The Nice Park Rumpin. Seluruh hak cipta dilindungi.</p>
                    <p>Sistem E-Ticketing Resmi — Tiket Umum &amp; Paket Sekolah</p>
                </div>
            </div>
        </footer>

        <x-sweet-alert />
        @stack('scripts')
    </body>
</html>
