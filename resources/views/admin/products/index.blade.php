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
        <!-- Mobile & Tablet Card View (Anti Terpotong) -->
        <div class="lg:hidden divide-y divide-stone-200">
            @forelse($products as $product)
                <div class="p-4 space-y-3">
                    <div class="flex items-start gap-3">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-14 h-16 rounded-xl object-cover border border-stone-200 shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $product->isGeneralTicket() ? 'bg-emerald-900/10 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">
                                    {{ $product->typeLabel() }}
                                </span>
                                @if($product->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-stone-200 text-stone-700 border border-stone-300">Nonaktif</span>
                                @endif
                            </div>
                            <h3 class="font-bold text-stone-900 text-sm mt-1 leading-snug">{{ $product->name }}</h3>
                            <p class="text-xs text-stone-500 line-clamp-2 mt-0.5">{{ $product->description }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 p-3 rounded-xl bg-stone-50 border border-stone-200/80 text-xs">
                        <div>
                            <span class="text-stone-500 block">Harga</span>
                            @if($product->hasDiscount())
                                <span class="text-[11px] text-stone-400 line-through">{{ $product->formattedPrice() }}</span>
                                <span class="block font-extrabold text-[#1f513b]">{{ $product->formattedDiscountedPrice() }}</span>
                                <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700">Diskon {{ $product->formattedDiscountPercentage() }}%</span>
                            @else
                                <span class="font-extrabold text-[#1f513b]">{{ $product->formattedPrice() }}</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-stone-500 block">Batas &amp; Transaksi</span>
                            <span class="font-semibold text-stone-800 block">
                                Min. {{ $product->min_participants }}{{ $product->max_participants ? ' — Maks. '.$product->max_participants : '+' }}
                            </span>
                            <span class="text-stone-500">{{ $product->orders_count }} Transaksi</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('admin.products.edit', $product) }}" class="flex-1 text-center park-btn-secondary py-2 px-3 text-xs">
                            Ubah Produk
                        </a>
                        <form method="POST"
                              action="{{ route('admin.products.destroy', $product) }}"
                              class="flex-1"
                              data-confirm-title="Hapus Produk Wisata?"
                              data-confirm-text="Produk '{{ $product->name }}' akan dihapus secara permanen dari sistem."
                              data-confirm-button="Ya, Hapus Produk"
                              data-confirm-icon="warning"
                              data-confirm-danger="true">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-2 px-3 rounded-xl bg-red-50 border border-red-200 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-stone-500">Belum ada data produk wisata.</div>
            @endforelse
        </div>

        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500 font-bold">
                    <tr>
                        <th class="px-4 py-3.5 text-left">Nama Produk</th>
                        <th class="px-4 py-3.5 text-left">Kategori</th>
                        <th class="px-4 py-3.5 text-left">Harga &amp; Diskon</th>
                        <th class="px-4 py-3.5 text-left">Batas Peserta</th>
                        <th class="px-4 py-3.5 text-left">Status</th>
                        <th class="px-4 py-3.5 text-left">Pesanan</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80">
                    @forelse($products as $product)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-11 h-14 rounded-lg object-cover border border-stone-200 shrink-0">
                                    <div class="min-w-0">
                                        <div class="font-bold text-stone-900">{{ $product->name }}</div>
                                        <div class="text-xs text-stone-500 line-clamp-1">{{ Str::limit($product->description, 55) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $product->isGeneralTicket() ? 'bg-emerald-900/10 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">
                                    {{ $product->typeLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($product->hasDiscount())
                                    <div class="text-xs text-stone-400 line-through">{{ $product->formattedPrice() }}</div>
                                    <div class="font-extrabold text-[#1f513b]">{{ $product->formattedDiscountedPrice() }}</div>
                                    <span class="inline-flex items-center mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">
                                        Diskon {{ $product->formattedDiscountPercentage() }}%
                                    </span>
                                @else
                                    <span class="font-extrabold text-[#1f513b]">{{ $product->formattedPrice() }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-stone-700 font-medium text-xs">
                                <div>Min. {{ $product->min_participants }} {{ $product->isGeneralTicket() ? 'Tiket' : 'Peserta' }}</div>
                                @if($product->max_participants)
                                    <div class="text-stone-500 mt-0.5">Maks. {{ $product->max_participants }} {{ $product->isGeneralTicket() ? 'Tiket' : 'Peserta' }}</div>
                                @else
                                    <div class="text-stone-400 mt-0.5">Tanpa batas maks.</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($product->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-stone-200 text-stone-700 border border-stone-300">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-stone-700 font-medium text-xs">
                                {{ $product->orders_count }} Transaksi
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right space-x-1.5">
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
