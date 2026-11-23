<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk &amp; Daftar — Wisata The Nice Park Rumpin</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo/logo.jpg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans park-canvas min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md mx-auto flex flex-col items-center">
            <div class="text-center mb-6">
                <a href="{{ route('catalog.index') }}" class="inline-flex flex-col items-center gap-2.5 group">
                    <img src="{{ asset('images/logo/logo.jpg') }}"
                         alt="Logo The Nice Park Rumpin"
                         class="w-16 h-16 rounded-2xl object-cover shadow-md border-2 border-white group-hover:scale-105 transition">
                    <span class="font-extrabold text-xl text-stone-900 tracking-tight">Wisata The Nice Park Rumpin</span>
                    <span class="text-xs text-emerald-900 font-semibold bg-emerald-900/10 px-3 py-1 rounded-full">
                        Pemesanan Tiket Umum &amp; Paket Sekolah
                    </span>
                </a>
            </div>

            <div class="w-full park-card p-7 sm:p-8">
                {{ $slot }}
            </div>

            <div class="mt-5 text-xs text-stone-600">
                <a href="{{ route('catalog.index') }}" class="font-semibold text-emerald-800 hover:underline">&larr; Kembali ke Katalog Wisata</a>
            </div>
        </div>

        <x-sweet-alert />
    </body>
</html>
