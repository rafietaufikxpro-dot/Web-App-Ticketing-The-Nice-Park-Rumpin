<x-app-layout>
    <x-slot name="header">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <a href="{{ route('catalog.index') }}" class="text-xs font-bold text-[#0f5132] hover:underline">&larr; Kembali ke Beranda &amp; Katalog</a>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">{{ $product->name }}</h1>
            </div>
            <span class="inline-flex items-center self-start sm:self-auto px-3 py-1 rounded-lg text-xs font-bold {{ $product->isGeneralTicket() ? 'bg-[#0f5132] text-white' : 'bg-[#ea580c] text-white' }}">
                {{ $product->typeLabel() }}
            </span>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <!-- Poster Produk -->
            <div class="lg:col-span-5 bg-slate-100">
                <img src="{{ $product->imageUrl() }}"
                     alt="{{ $product->name }}"
                     class="w-full h-full object-cover">
            </div>

            <!-- Detail Produk -->
            <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-200">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-slate-500 uppercase font-bold tracking-wider">Harga Resmi</span>
                                @if($product->hasDiscount())
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-extrabold bg-red-600 text-white">
                                        Diskon {{ $product->formattedDiscountPercentage() }}%
                                    </span>
                                @endif
                            </div>
                            <div class="mt-1 flex items-baseline gap-2.5 flex-wrap">
                                @if($product->hasDiscount())
                                    <span class="text-base text-slate-400 line-through font-semibold">{{ $product->formattedPrice() }}</span>
                                    <span class="text-3xl font-extrabold {{ $product->isGeneralTicket() ? 'text-[#0f5132]' : 'text-[#ea580c]' }}">
                                        {{ $product->formattedDiscountedPrice() }}
                                    </span>
                                @else
                                    <span class="text-3xl font-extrabold {{ $product->isGeneralTicket() ? 'text-[#0f5132]' : 'text-[#ea580c]' }}">
                                        {{ $product->formattedPrice() }}
                                    </span>
                                @endif
                                <span class="text-sm font-medium text-slate-500">/ {{ $product->isGeneralTicket() ? 'tiket' : 'peserta' }}</span>
                            </div>
                        </div>
                        <div class="bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl text-sm space-y-0.5">
                            <div>
                                <span class="text-slate-600">Min. Pemesanan:</span>
                                <strong class="text-slate-900 ms-1">{{ $product->min_participants }} {{ $product->isGeneralTicket() ? 'Tiket' : 'Peserta' }}</strong>
                            </div>
                            @if($product->max_participants)
                                <div>
                                    <span class="text-slate-600">Maks. Pembelian:</span>
                                    <strong class="text-red-700 ms-1">{{ $product->max_participants }} {{ $product->isGeneralTicket() ? 'Tiket' : 'Peserta' }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($activeDiscounts->isNotEmpty())
                        <div class="space-y-2.5">
                            @foreach($activeDiscounts as $promo)
                                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-950 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-extrabold bg-rose-600 text-white me-1.5">
                                            Diskon {{ $promo->formattedPercentage() }}
                                        </span>
                                        <strong>{{ $promo->name }}</strong>
                                        <span class="text-rose-800 block sm:inline sm:ms-1">(Min. {{ $promo->min_quantity }} {{ $product->isGeneralTicket() ? 'tiket' : 'peserta' }})</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-rose-700 shrink-0">
                                        s/d {{ $promo->ends_at->format('d M Y, H:i') }} WIB
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div>
                        <h2 class="text-base font-extrabold text-slate-900 mb-2">Deskripsi &amp; Fasilitas</h2>
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                    </div>

                    <div class="p-5 rounded-xl bg-slate-50 border border-slate-200">
                        <h2 class="text-base font-extrabold text-slate-900 mb-2">Syarat &amp; Ketentuan Kunjungan</h2>
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $product->terms }}</p>
                    </div>

                    @if($product->isSchoolPackage())
                        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-950">
                            <strong>Alur Persetujuan Rombongan:</strong> Pengajuan paket sekolah akan ditinjau terlebih dahulu oleh Admin The Nice Park Rumpin sebelum pembayaran online Midtrans dibuka.
                        </div>
                    @endif
                </div>

                <div class="pt-5 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <a href="{{ route('catalog.index') }}#tiket" class="w-full sm:w-auto park-btn-secondary">
                        Lihat Tiket Lainnya
                    </a>

                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('admin.products.edit', $product) }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold transition text-center">
                            Kelola Produk di Panel Admin &rarr;
                        </a>
                    @elseif($product->isGeneralTicket())
                        <a href="{{ route('orders.create-general', $product) }}" class="w-full sm:w-auto park-btn-primary py-3 px-6">
                            Pesan Tiket Umum Sekarang &rarr;
                        </a>
                    @else
                        <a href="{{ route('orders.create-school', $product) }}" class="w-full sm:w-auto park-btn-warm py-3 px-6">
                            Ajukan Paket Sekolah &rarr;
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
