<x-admin-layout>
    <x-slot name="header">
        <div class="max-w-2xl mx-auto">
            <a href="{{ route('admin.staff.index') }}" class="text-xs font-bold text-[#0f5132] hover:underline">&larr; Kembali ke Daftar Karyawan</a>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Ubah Akun Karyawan: {{ $staff->name }}</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto park-card p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.staff.update', $staff) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="Nama Lengkap Karyawan" class="font-semibold text-slate-700" />
                <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $staff->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="email" value="Alamat Email Login" class="font-semibold text-slate-700" />
                    <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full" :value="old('email', $staff->email)" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" value="Nomor Telepon / WhatsApp" class="font-semibold text-slate-700" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1.5 block w-full" :value="old('phone', $staff->phone)" required />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="role" value="Jabatan / Peran Akses" class="font-semibold text-slate-700" />
                <select id="role" name="role" class="park-input mt-1.5 block w-full">
                    <option value="petugas_loket" @selected(old('role', $staff->role) === 'petugas_loket')>Petugas Loket (Khusus Cek Tiket &amp; Scan QR Gerbang Masuk)</option>
                    <option value="staf_marketing" @selected(old('role', $staff->role) === 'staf_marketing')>Staf Marketing (Tinjau Pengajuan Sekolah &amp; Monitoring Pesanan)</option>
                    <option value="admin" @selected(old('role', $staff->role) === 'admin')>Administrator (Akses Penuh Seluruh Fitur &amp; Laporan)</option>
                </select>
                <x-input-error :messages="$errors->get('role')" class="mt-2" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="password" value="Kata Sandi Baru (Kosongkan jika tidak diubah)" class="font-semibold text-slate-700" />
                    <x-text-input id="password" name="password" type="password" class="mt-1.5 block w-full" placeholder="Kosongkan jika tetap" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi Baru" class="font-semibold text-slate-700" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1.5 block w-full" placeholder="Ulangi kata sandi baru" />
                </div>
            </div>

            <div class="flex items-center p-4 rounded-xl park-subtle">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $staff->is_active)) class="rounded border-slate-300 text-emerald-700 shadow-sm focus:ring-emerald-700" />
                <label for="is_active" class="ms-2.5 text-sm text-slate-700 font-semibold cursor-pointer">Akun Aktif (Karyawan diizinkan login ke sistem)</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.staff.index') }}" class="park-btn-secondary">Batal</a>
                <button type="submit" class="park-btn-primary py-2.5 px-6">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-admin-layout>

