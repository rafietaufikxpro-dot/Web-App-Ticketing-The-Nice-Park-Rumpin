<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-extrabold text-stone-900">Masuk dengan Nomor WhatsApp</h1>
        <p class="text-xs text-stone-500 mt-1">Kami akan mengirimkan 6 digit kode OTP ke nomor WhatsApp Anda melalui Fonnte.</p>
    </div>

    <form method="POST" action="{{ route('auth.whatsapp.send') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="phone" value="Nomor WhatsApp" class="text-stone-700 font-semibold" />
            <x-text-input id="phone"
                          name="phone"
                          type="text"
                          class="block mt-1.5 w-full"
                          :value="old('phone')"
                          placeholder="Contoh: 081234567890"
                          required
                          autofocus />
            <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="name" value="Nama Lengkap (Opsional untuk Pengguna Baru)" class="text-stone-700 font-semibold" />
            <x-text-input id="name"
                          name="name"
                          type="text"
                          class="block mt-1.5 w-full"
                          :value="old('name')"
                          placeholder="Kosongkan jika nomor sudah terdaftar" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3">
                Kirim Kode OTP WhatsApp &rarr;
            </x-primary-button>
        </div>

        <div class="text-center pt-2 text-xs text-stone-600">
            Ingin masuk dengan Email atau Google?
            <a class="font-bold text-emerald-800 hover:underline" href="{{ route('login') }}">
                Kembali ke Halaman Login
            </a>
        </div>
    </form>
</x-guest-layout>
