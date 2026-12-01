<x-admin-layout>
    <x-slot name="header">
        <div class="max-w-3xl mx-auto">
            <a href="{{ route('admin.discounts.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">&larr; Kembali ke Daftar Promo &amp; Diskon</a>
            <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 mt-1">Ubah Promo: {{ $discount->name }}</h1>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto park-card p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.discounts.update', $discount) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="Nama Promo / Diskon" class="font-semibold text-stone-700" />
                <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $discount->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <x-input-label for="percentage" value="Persentase Diskon (%)" class="font-semibold text-stone-700" />
                    <x-text-input id="percentage" name="percentage" type="number" step="0.01" min="1" max="90" class="mt-1.5 block w-full" :value="old('percentage', (float) $discount->percentage)" required />
                    <p class="text-[11px] text-stone-500 mt-1">Antara 1% sampai 90%.</p>
                    <x-input-error :messages="$errors->get('percentage')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="applicable_type" value="Berlaku Untuk Kategori" class="font-semibold text-stone-700" />
                    <select id="applicable_type" name="applicable_type" class="park-input mt-1.5 block w-full">
                        <option value="all" @selected(old('applicable_type', $discount->applicable_type) === 'all')>Semua Produk</option>
                        <option value="general_ticket" @selected(old('applicable_type', $discount->applicable_type) === 'general_ticket')>Khusus Tiket Umum</option>
                        <option value="school_package" @selected(old('applicable_type', $discount->applicable_type) === 'school_package')>Khusus Paket Sekolah</option>
                    </select>
                    <x-input-error :messages="$errors->get('applicable_type')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="min_quantity" value="Minimal Tiket / Peserta" class="font-semibold text-stone-700" />
                    <x-text-input id="min_quantity" name="min_quantity" type="number" min="1" max="1000" class="mt-1.5 block w-full" :value="old('min_quantity', $discount->min_quantity)" required />
                    <p class="text-[11px] text-stone-500 mt-1">Syarat minimal jumlah pembelian.</p>
                    <x-input-error :messages="$errors->get('min_quantity')" class="mt-2" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="starts_at" value="Waktu Mulai Berlaku" class="font-semibold text-stone-700" />
                    <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="mt-1.5 block w-full" :value="old('starts_at', $discount->starts_at->format('Y-m-d\TH:i'))" required />
                    <x-input-error :messages="$errors->get('starts_at')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="ends_at" value="Waktu Berakhir" class="font-semibold text-stone-700" />
                    <x-text-input id="ends_at" name="ends_at" type="datetime-local" class="mt-1.5 block w-full" :value="old('ends_at', $discount->ends_at->format('Y-m-d\TH:i'))" required />
                    <x-input-error :messages="$errors->get('ends_at')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="description" value="Keterangan / Syarat Promo (Opsional)" class="font-semibold text-stone-700" />
                <textarea id="description" name="description" rows="3" class="park-input mt-1.5 block w-full">{{ old('description', $discount->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="flex items-center p-4 rounded-xl park-subtle">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $discount->is_active)) class="rounded border-stone-300 text-emerald-700 shadow-sm focus:ring-emerald-700" />
                <label for="is_active" class="ms-2.5 text-sm text-stone-700 font-semibold cursor-pointer">Aktifkan promo diskon ini sesuai jadwal waktu</label>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-4 border-t border-stone-200">
                <a href="{{ route('admin.discounts.index') }}" class="w-full sm:w-auto park-btn-secondary">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto park-btn-primary py-2.5 px-6">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
