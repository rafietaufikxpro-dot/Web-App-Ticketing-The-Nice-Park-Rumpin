<x-admin-layout>
    <x-slot name="header">
        <div class="max-w-3xl mx-auto">
            <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">&larr; Kembali ke Daftar Produk</a>
            <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 mt-1">Ubah Produk Wisata: {{ $product->name }}</h1>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto park-card p-6 sm:p-8" x-data="{ previewUrl: '{{ $product->imageUrl() }}' }">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="Nama Produk Wisata / Paket" class="font-semibold text-stone-700" />
                <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $product->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="type" value="Kategori Produk" class="font-semibold text-stone-700" />
                    <select id="type" name="type" class="park-input mt-1.5 block w-full">
                        <option value="general_ticket" @selected(old('type', $product->type) === 'general_ticket')>Tiket Umum</option>
                        <option value="school_package" @selected(old('type', $product->type) === 'school_package')>Paket Kunjungan Sekolah</option>
                    </select>
                    <x-input-error :messages="$errors->get('type')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="price" value="Harga Normal / Satuan (Rp)" class="font-semibold text-stone-700" />
                    <x-text-input id="price" name="price" type="number" step="1" min="1000" class="mt-1.5 block w-full" :value="old('price', (int) $product->price)" required />
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <x-input-label for="discount_percentage" value="Diskon (%)" class="font-semibold text-stone-700" />
                    <x-text-input id="discount_percentage" name="discount_percentage" type="number" step="0.01" min="0" max="90" class="mt-1.5 block w-full" :value="old('discount_percentage', (float) $product->discount_percentage)" />
                    <p class="text-[11px] text-stone-500 mt-1">Isi 0 jika tanpa diskon (maks. 90%).</p>
                    <x-input-error :messages="$errors->get('discount_percentage')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="min_participants" value="Minimal Peserta / Tiket" class="font-semibold text-stone-700" />
                    <x-text-input id="min_participants" name="min_participants" type="number" min="1" class="mt-1.5 block w-full" :value="old('min_participants', $product->min_participants)" required />
                    <x-input-error :messages="$errors->get('min_participants')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="max_participants" value="Maksimal Peserta (Opsional)" class="font-semibold text-stone-700" />
                    <x-text-input id="max_participants" name="max_participants" type="number" min="1" max="1000" class="mt-1.5 block w-full" :value="old('max_participants', $product->max_participants)" placeholder="Contoh: 19" />
                    <p class="text-[11px] text-stone-500 mt-1">Kosongkan untuk rombongan tanpa batas.</p>
                    <x-input-error :messages="$errors->get('max_participants')" class="mt-2" />
                </div>
            </div>

            <!-- Ganti Foto / Poster Produk -->
            <div>
                <x-input-label for="image" value="Foto / Poster Produk (Opsional — Unggah untuk Mengganti)" class="font-semibold text-stone-700" />
                <div class="mt-1.5 flex flex-col sm:flex-row items-start sm:items-center gap-4 p-4 rounded-xl park-subtle">
                    <img :src="previewUrl" alt="{{ $product->name }}" class="w-24 h-28 rounded-xl object-cover border border-slate-200 shadow-sm shrink-0">
                    <div class="flex-1 w-full">
                        <input id="image"
                               name="image"
                               type="file"
                               accept="image/jpeg,image/png,image/webp"
                               @change="if ($event.target.files[0]) { previewUrl = URL.createObjectURL($event.target.files[0]); }"
                               class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0f5132] file:text-white hover:file:bg-[#0b3d26] cursor-pointer">
                        <p class="text-[11px] text-slate-500 mt-1.5">Biarkan kosong jika tetap menggunakan foto saat ini. Format JPG, PNG, atau WEBP (maks. 2 MB).</p>
                    </div>
                </div>
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" value="Deskripsi Lengkap Produk" class="font-semibold text-stone-700" />
                <textarea id="description" name="description" rows="4" class="park-input mt-1.5 block w-full" required>{{ old('description', $product->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="terms" value="Syarat & Ketentuan Kunjungan" class="font-semibold text-stone-700" />
                <textarea id="terms" name="terms" rows="4" class="park-input mt-1.5 block w-full" required>{{ old('terms', $product->terms) }}</textarea>
                <x-input-error :messages="$errors->get('terms')" class="mt-2" />
            </div>

            <div class="flex items-center p-4 rounded-xl park-subtle">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $product->is_active)) class="rounded border-stone-300 text-emerald-700 shadow-sm focus:ring-emerald-700" />
                <label for="is_active" class="ms-2.5 text-sm text-stone-700 font-semibold cursor-pointer">Tampilkan produk ini di katalog publik (Aktif)</label>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-4 border-t border-stone-200">
                <a href="{{ route('admin.products.index') }}" class="w-full sm:w-auto park-btn-secondary">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto park-btn-primary py-2.5 px-6">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
