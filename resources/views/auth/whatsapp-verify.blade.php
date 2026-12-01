<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-extrabold text-stone-900">Verifikasi Kode OTP WhatsApp</h1>
        <p class="text-xs text-stone-500 mt-1">
            Masukkan 6 digit kode OTP yang dikirim ke nomor WhatsApp <strong class="text-stone-800">{{ $phone }}</strong>.
        </p>
    </div>

    <form method="POST" action="{{ route('auth.whatsapp.verify') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="otp" value="Kode OTP (6 Digit Angka)" class="text-stone-700 font-semibold text-center" />
            <x-text-input id="otp"
                          name="otp"
                          type="text"
                          inputmode="numeric"
                          maxlength="6"
                          class="block mt-1.5 w-full text-center font-mono text-2xl tracking-[0.4em] font-extrabold"
                          placeholder="000000"
                          required
                          autofocus />
            <x-input-error :messages="$errors->get('otp')" class="mt-1.5 text-center" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3">
                Verifikasi &amp; Masuk
            </x-primary-button>
        </div>

        <div class="text-center pt-2 text-xs text-stone-600">
            Belum menerima kode atau nomor salah?
            <a class="font-bold text-emerald-800 hover:underline" href="{{ route('auth.whatsapp.phone') }}">
                Kirim Ulang OTP
            </a>
        </div>
    </form>
</x-guest-layout>
