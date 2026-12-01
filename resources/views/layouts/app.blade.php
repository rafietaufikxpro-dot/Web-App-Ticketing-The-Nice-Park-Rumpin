<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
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
        <div class="print:hidden">
            @include('layouts.navigation')
        </div>

        <!-- Page Heading (For inner pages) -->
        @isset($header)
            <header class="bg-slate-50 border-b border-slate-200 print:hidden">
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
        <footer class="bg-[#0b2e22] text-emerald-100/80 mt-auto print:hidden">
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
                            <li>
                                <strong class="text-white">WhatsApp Reservasi:</strong>
                                <a href="https://wa.me/62817806040" target="_blank" rel="noopener" class="text-amber-300 hover:underline font-semibold">0817806040</a>
                            </li>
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

        <!-- Floating WhatsApp Button -->
        <a href="https://wa.me/62817806040"
           target="_blank"
           rel="noopener"
           aria-label="Hubungi WhatsApp The Nice Park Rumpin"
           class="print:hidden fixed bottom-5 right-5 z-40 inline-flex items-center gap-2.5 px-4 py-3 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-xs sm:text-sm shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-0.5">
            <svg class="w-5 h-5 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.49 0 .14 5.34.14 11.91c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.87 11.87 0 0 0 5.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.17-3.47-8.42ZM12.07 21.8h-.01a9.88 9.88 0 0 1-5.04-1.38l-.36-.21-3.73.98 1-3.64-.24-.37a9.86 9.86 0 0 1-1.52-5.27c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.84 9.84 0 0 1 2.9 7.01c0 5.46-4.45 9.88-9.91 9.88Zm5.43-7.41c-.3-.15-1.76-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
            </svg>
            <span class="hidden sm:inline">Chat WA</span>
        </a>

        <x-sweet-alert />
        @stack('scripts')
    </body>
</html>
