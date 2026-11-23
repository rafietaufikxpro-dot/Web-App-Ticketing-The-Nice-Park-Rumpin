<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Manajemen Produk Wisata</h1>
                <p class="text-xs text-stone-500 mt-0.5">Kelola daftar Tiket Umum dan Paket Kunjungan Sekolah yang ditampilkan pada katalog publik.</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="park-btn-primary py-2 px-4 text-xs sm:text-sm self-start sm:self-auto">
                + Tambah Produk Wisata
            </a>
        </div>
    </x-slot>

    <div class="park-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500 font-bold">
                    <tr>
                        <th class="px-5 py-4 text-left">Nama Produk</th>
                        <th class="px-5 py-4 text-left">Kategori</th>
                        <th class="px-5 py-4 text-left">Harga Satuan</th>
                        <th class="px-5 py-4 text-left">Min. Peserta</th>
                        <th class="px-5 py-4 text-left">Status Katalog</th>
                        <th class="px-5 py-4 text-left">Total Pesanan</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80">
                    @forelse($products as $product)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-11 h-14 rounded-lg object-cover border border-stone-200 shrink-0">
                                    <div>
                                        <div class="font-bold text-stone-900">{{ $product->name }}</div>
                                        <div class="text-xs text-stone-500 line-clamp-1">{{ Str::limit($product->description, 65) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $product->isGeneralTicket() ? 'bg-emerald-900/10 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">
                                    {{ $product->typeLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap font-extrabold text-[#1f513b]">
                                {{ $product->formattedPrice() }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-stone-700 font-medium">
                                {{ $product->min_participants }} {{ $product->isGeneralTicket() ? 'Tiket' : 'Peserta' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($product->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-stone-200 text-stone-700 border border-stone-300">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-stone-700 font-medium">
                                {{ $product->orders_count }} Transaksi
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="park-btn-secondary py-1.5 px-3 text-xs">
                                    Ubah
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.products.destroy', $product) }}"
                                      class="inline"
                                      data-confirm-title="Hapus Produk Wisata?"
                                      data-confirm-text="Produk '{{ $product->name }}' akan dihapus secara permanen dari sistem."
                                      data-confirm-button="Ya, Hapus Produk"
                                      data-confirm-icon="warning"
                                      data-confirm-danger="true">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-red-50 border border-red-200 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-stone-500">Belum ada data produk wisata.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50/50">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
