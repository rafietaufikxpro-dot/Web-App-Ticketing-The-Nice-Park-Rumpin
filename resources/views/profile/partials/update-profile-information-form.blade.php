<section>
    <header>
        <h2 class="text-lg font-extrabold text-slate-900">Informasi Profil</h2>
        <p class="mt-1 text-xs sm:text-sm text-slate-600">
            Perbarui informasi akun, alamat email, dan nomor telepon/WhatsApp Anda untuk keperluan pemesanan tiket.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama Lengkap" class="font-semibold text-slate-700" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat Email" class="font-semibold text-slate-700" />
            <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="phone" value="Nomor Telepon / WhatsApp" class="font-semibold text-slate-700" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1.5 block w-full" :value="old('phone', $user->phone)" placeholder="0812xxxxxxxx" autocomplete="tel" />
            <p class="text-xs text-slate-500 mt-1">Digunakan untuk konfirmasi pemesanan dan kontak PIC kunjungan sekolah.</p>
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button>Simpan Perubahan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-xs font-bold text-emerald-700"
                >Profil berhasil disimpan.</p>
            @endif
        </div>
    </form>
</section>
