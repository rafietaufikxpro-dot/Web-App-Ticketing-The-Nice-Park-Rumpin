<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — @yield('title') | Wisata The Nice Park Rumpin</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-lg mx-auto text-center">
        <!-- Brand -->
        <a href="{{ url('/') }}" class="inline-flex items-center gap-3 mb-6">
            <img src="{{ asset('images/logo/logo.jpg') }}"
                 alt="Logo The Nice Park Rumpin"
                 class="w-12 h-12 rounded-2xl object-cover border border-slate-200 shadow-sm">
            <div class="text-left leading-tight">
                <span class="block font-extrabold text-slate-900 text-base">The Nice Park Rumpin</span>
                <span class="block text-xs text-emerald-800 font-semibold">E-Ticketing Wisata &amp; Sekolah</span>
            </div>
        </a>

        <!-- Error Card -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-8 sm:p-10">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl @yield('badge_class', 'bg-red-50 text-red-600 border border-red-200') font-extrabold text-3xl mb-5">
                @yield('code')
            </div>

            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                @yield('title')
            </h1>

            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                @yield('message')
            </p>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                <button type="button" onclick="history.back()"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm transition">
                    &larr; Kembali
                </button>
                <a href="{{ url('/') }}"
                   class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#0f5132] hover:bg-[#0b3d26] text-white font-bold text-sm shadow-sm transition">
                    Ke Halaman Utama
                </a>
            </div>
        </div>

        <p class="mt-6 text-xs text-slate-400">
            &copy; {{ date('Y') }} Wisata The Nice Park Rumpin &mdash; Bogor
        </p>
    </div>
</body>
</html>
