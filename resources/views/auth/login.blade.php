<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-extrabold text-stone-900">Masuk ke Akun Anda</h1>
        <p class="text-xs text-stone-500 mt-1">Silakan masuk untuk memesan tiket umum atau mengajukan paket kunjungan sekolah.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email" class="text-stone-700 font-semibold" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="contoh@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi" class="text-stone-700 font-semibold" />
            <x-text-input id="password" class="block mt-1.5 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="Masukkan kata sandi" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-stone-300 text-emerald-700 shadow-sm focus:ring-emerald-700" name="remember">
                <span class="ms-2 text-xs text-stone-600">Ingat saya</span>
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3">
                Masuk Sekarang
            </x-primary-button>
        </div>

        <div class="relative flex items-center py-2">
            <div class="flex-grow border-t border-slate-200"></div>
            <span class="shrink mx-3 text-xs text-slate-400 font-medium">atau</span>
            <div class="flex-grow border-t border-slate-200"></div>
        </div>

        <a href="{{ route('auth.google.redirect') }}"
           class="w-full inline-flex items-center justify-center gap-3 py-2.5 px-4 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-sm shadow-sm transition">
            <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
            </svg>
            Masuk dengan Google
        </a>

        <a href="{{ route('auth.whatsapp.phone') }}"
           class="w-full inline-flex items-center justify-center gap-2.5 py-2.5 px-4 rounded-xl bg-emerald-50 border border-emerald-300 hover:bg-emerald-100 text-emerald-900 font-bold text-sm shadow-sm transition">
            <span>Masuk dengan Nomor WhatsApp (OTP)</span>
        </a>

        <div class="text-center pt-2 text-xs text-stone-600">
            Belum punya akun?
            <a class="font-bold text-emerald-800 hover:underline" href="{{ route('register') }}">
                Daftar Akun Baru
            </a>
        </div>
    </form>
</x-guest-layout>
