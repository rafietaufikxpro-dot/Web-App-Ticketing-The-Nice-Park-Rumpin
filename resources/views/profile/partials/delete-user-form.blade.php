<section class="space-y-4">
    <header>
        <h2 class="text-lg font-extrabold text-red-800">Hapus Akun</h2>
        <p class="mt-1 text-xs sm:text-sm text-slate-600">
            Setelah akun Anda dihapus, seluruh data terkait akun ini akan dihapus secara permanen. Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun.
        </p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4"
          data-confirm-title="Hapus Akun Permanen?"
          data-confirm-text="Tindakan ini tidak dapat dibatalkan. Seluruh data akun Anda akan dihapus permanen."
          data-confirm-button="Ya, Hapus Akun Saya"
          data-confirm-icon="warning"
          data-confirm-danger="true">
        @csrf
        @method('delete')

        <div>
            <x-input-label for="delete_account_password" value="Konfirmasi Kata Sandi" class="font-semibold text-slate-700" />
            <x-text-input id="delete_account_password" name="password" type="password" class="mt-1.5 block w-full max-w-md" placeholder="Masukkan kata sandi Anda" required />
            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
        </div>

        <div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold shadow-sm transition">
                Hapus Akun Permanen
            </button>
        </div>
    </form>
</section>
