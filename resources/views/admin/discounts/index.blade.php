<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Manajemen Promo &amp; Diskon</h1>
                <p class="text-xs text-stone-500 mt-0.5">Atur nama promo, periode waktu berlaku, target kategori tiket, dan persentase diskon secara fleksibel.</p>
            </div>
            <a href="{{ route('admin.discounts.create') }}" class="park-btn-primary py-2 px-4 text-xs sm:text-sm self-start sm:self-auto">
                + Tambah Promo Diskon
            </a>
        </div>
    </x-slot>

    <div class="park-card overflow-hidden">
        <!-- Mobile & Tablet Card View -->
        <div class="lg:hidden divide-y divide-stone-200">
            @forelse($discounts as $discount)
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-rose-100 text-rose-700 border border-rose-200">
                                    Diskon {{ $discount->formattedPercentage() }}
                                </span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $discount->statusBadgeClasses() }}">
                                    {{ $discount->statusLabel() }}
                                </span>
                            </div>
                            <h3 class="font-bold text-stone-900 text-sm mt-1.5">{{ $discount->name }}</h3>
                            @if($discount->description)
                                <p class="text-xs text-stone-500 mt-0.5">{{ $discount->description }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 p-3 rounded-xl bg-stone-50 border border-stone-200/80 text-xs">
                        <div>
                            <span class="text-stone-500 block">Target &amp; Syarat</span>
                            <span class="font-bold text-stone-800 block">{{ $discount->applicableTypeLabel() }}</span>
                            <span class="text-stone-500">Min. {{ $discount->min_quantity }} tiket &bull; {{ $discount->orders_count }} dipakai</span>
                        </div>
                        <div>
                            <span class="text-stone-500 block">Periode Berlaku</span>
                            <span class="font-semibold text-stone-800 block">{{ $discount->starts_at->format('d M Y, H:i') }}</span>
                            <span class="text-stone-500">s/d {{ $discount->ends_at->format('d M Y, H:i') }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('admin.discounts.edit', $discount) }}" class="flex-1 text-center park-btn-secondary py-2 px-3 text-xs">
                            Ubah Promo
                        </a>
                        <form method="POST"
                              action="{{ route('admin.discounts.destroy', $discount) }}"
                              class="flex-1"
                              data-confirm-title="Hapus Promo Diskon?"
                              data-confirm-text="Promo '{{ $discount->name }}' akan dihapus dari sistem. Riwayat pesanan lama tetap tersimpan."
                              data-confirm-button="Ya, Hapus Promo"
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
                <div class="p-8 text-center text-sm text-stone-500">
                    Belum ada promo diskon. Klik tombol <strong>+ Tambah Promo Diskon</strong> untuk membuat promo baru.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500 font-bold">
                    <tr>
                        <th class="px-4 py-3.5 text-left">Nama Promo</th>
                        <th class="px-4 py-3.5 text-left">Diskon</th>
                        <th class="px-4 py-3.5 text-left">Target &amp; Min. Tiket</th>
                        <th class="px-4 py-3.5 text-left">Periode Waktu</th>
                        <th class="px-4 py-3.5 text-left">Status</th>
                        <th class="px-4 py-3.5 text-left">Dipakai</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80">
                    @forelse($discounts as $discount)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-stone-900">{{ $discount->name }}</div>
                                @if($discount->description)
                                    <div class="text-xs text-stone-500 line-clamp-1 mt-0.5">{{ Str::limit($discount->description, 60) }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-rose-100 text-rose-700 border border-rose-200">
                                    {{ $discount->formattedPercentage() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs">
                                <div class="font-bold text-stone-800">{{ $discount->applicableTypeLabel() }}</div>
                                <div class="text-stone-500 mt-0.5">Min. {{ $discount->min_quantity }} tiket/peserta</div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs text-stone-700">
                                <div><span class="text-stone-400">Mulai:</span> <strong>{{ $discount->starts_at->format('d M Y, H:i') }}</strong></div>
                                <div class="mt-0.5"><span class="text-stone-400">Akhir:</span> <strong>{{ $discount->ends_at->format('d M Y, H:i') }}</strong></div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $discount->statusBadgeClasses() }}">
                                    {{ $discount->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs font-semibold text-stone-700">
                                {{ $discount->orders_count }} Pesanan
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right space-x-1.5">
                                <a href="{{ route('admin.discounts.edit', $discount) }}" class="park-btn-secondary py-1.5 px-3 text-xs">
                                    Ubah
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.discounts.destroy', $discount) }}"
                                      class="inline"
                                      data-confirm-title="Hapus Promo Diskon?"
                                      data-confirm-text="Promo '{{ $discount->name }}' akan dihapus dari sistem. Riwayat pesanan lama tetap tersimpan."
                                      data-confirm-button="Ya, Hapus Promo"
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
                            <td colspan="7" class="px-5 py-10 text-center text-stone-500">
                                Belum ada promo diskon. Klik tombol <strong>+ Tambah Promo Diskon</strong> untuk membuat promo baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($discounts->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50/50">
                {{ $discounts->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
