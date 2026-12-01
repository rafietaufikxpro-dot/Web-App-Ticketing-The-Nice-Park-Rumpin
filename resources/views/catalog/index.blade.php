@php
    $allProducts = $generalTickets->concat($schoolPackages)->values();
@endphp

<x-app-layout>
    <!-- 1. FULL-BLEED PHOTOGRAPHIC HERO (Ala Taman Safari, Dufan Ancol & Jungleland) -->
    <section class="relative bg-[#0b2e22] text-white overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('images/' . rawurlencode('diskon rombonagn sekolah.jpg')) }}"
                 alt="Suasana Wisata The Nice Park Rumpin"
                 class="w-full h-full object-cover object-center opacity-45 scale-105">
            <div class="absolute inset-0 bg-gradient-to-r from-[#072219]/95 via-[#0b2e22]/80 to-[#0b2e22]/35"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#072219] via-transparent to-transparent"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-28 lg:pt-24 lg:pb-36">
            <div class="max-w-2xl">
                <p class="text-amber-300 font-bold text-xs sm:text-sm uppercase tracking-widest mb-3">
                    The Nice Park Rumpin &mdash; Bogor
                </p>
                <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold tracking-tight leading-[1.12] text-white">
                    Beli Tiket Sekali, Main Sepuasnya Sampai Sore.
                </h1>
                <p class="mt-5 text-emerald-50/90 text-base sm:text-lg leading-relaxed max-w-xl">
                    Taman rekreasi keluarga, Mini Zoo, Mini Outbound, Cooking Class, dan destinasi kunjungan sekolah di Rumpin. Pesan tiket resmi secara online tanpa antre di loket.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a href="#tiket" class="px-6 py-3.5 rounded-xl bg-[#ea580c] hover:bg-[#c2410c] text-white font-bold text-sm shadow-lg transition">
                        Pilih Tiket Sekarang
                    </a>
                    <a href="#rombongan-sekolah" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/30 font-bold text-sm transition">
                        Reservasi Rombongan Sekolah
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. FLOATING QUICK BOOKING BAR -->
    <section class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-14">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-5 sm:p-6"
             x-data="{
                selectedUrl: '{{ $allProducts->first() ? ($allProducts->first()->isGeneralTicket() ? route('orders.create-general', $allProducts->first()) : route('orders.create-school', $allProducts->first())) : '#tiket' }}'
             }">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-5">
                    <label for="quick-ticket" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                        Pilih Jenis Tiket / Paket
                    </label>
                    <select id="quick-ticket" x-model="selectedUrl" class="park-input w-full py-3 font-semibold text-slate-800">
                        @if($generalTickets->isNotEmpty())
                            <optgroup label="Tiket Masuk Umum (Langsung Bayar)">
                                @foreach($generalTickets as $ticket)
                                    <option value="{{ route('orders.create-general', $ticket) }}">
                                        {{ $ticket->name }} — {{ $ticket->formattedPrice() }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                        @if($schoolPackages->isNotEmpty())
                            <optgroup label="Paket Kunjungan Sekolah (Persetujuan Admin)">
                                @foreach($schoolPackages as $pkg)
                                    <option value="{{ route('orders.create-school', $pkg) }}">
                                        {{ $pkg->name }} — {{ $pkg->formattedPrice() }}/peserta
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                </div>

                <div class="md:col-span-4">
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                        Jam Operasional &amp; Lokasi
                    </span>
                    <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-700">
                        08.00 – 17.00 WIB &bull; Rumpin, Bogor
                    </div>
                </div>

                <div class="md:col-span-3">
                    <a :href="selectedUrl" class="w-full inline-flex items-center justify-center py-3 px-5 rounded-xl bg-[#0f5132] hover:bg-[#0b3d26] text-white font-bold text-sm shadow-sm transition">
                        Lanjut Pemesanan &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. KATALOG TIKET & PAKET DENGAN TAB FILTER -->
    <section id="tiket" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20 scroll-mt-20" x-data="{ tab: 'all' }">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8 border-b border-slate-200">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Pilihan Tiket &amp; Paket Wisata
                </h2>
                <p class="text-sm text-slate-600 mt-1.5">
                    Harga resmi The Nice Park Rumpin. Pembayaran online aman via Midtrans dengan E-Ticket QR Code otomatis.
                </p>
            </div>

            <!-- Category Tabs -->
            <div class="inline-flex p-1 rounded-xl bg-slate-100 border border-slate-200 self-start md:self-auto">
                <button type="button" @click="tab = 'all'"
                        :class="tab === 'all' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition">
                    Semua ({{ $allProducts->count() }})
                </button>
                <button type="button" @click="tab = 'general'"
                        :class="tab === 'general' ? 'bg-[#0f5132] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition">
                    Tiket Umum ({{ $generalTickets->count() }})
                </button>
                <button type="button" @click="tab = 'school'"
                        :class="tab === 'school' ? 'bg-[#ea580c] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition">
                    Paket Sekolah ({{ $schoolPackages->count() }})
                </button>
            </div>
        </div>

        @if($activeDiscounts->isNotEmpty())
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                @foreach($activeDiscounts as $promo)
                    <div class="flex items-center justify-between gap-4 p-4 rounded-2xl bg-gradient-to-r from-rose-50 via-amber-50/70 to-emerald-50 border border-rose-200/80 shadow-sm">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-rose-600 text-white">
                                    DISKON {{ $promo->formattedPercentage() }}
                                </span>
                                <span class="font-extrabold text-slate-900 text-sm truncate">{{ $promo->name }}</span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1">
                                {{ $promo->applicableTypeLabel() }} &bull; Min. {{ $promo->min_quantity }} tiket &bull; Berlaku s/d <strong>{{ $promo->ends_at->format('d M Y, H:i') }} WIB</strong>
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if($allProducts->isEmpty())
            <div class="py-16 text-center text-slate-500">
                Belum ada produk tiket yang aktif saat ini.
            </div>
        @else
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($allProducts as $product)
                    @php
                        $bestPromo = $activeDiscounts->first(fn ($d) => in_array($d->applicable_type, ['all', $product->type], true));
                        $displayDiscountPercent = max((float) $product->discount_percentage, (float) ($bestPromo?->percentage ?? 0));
                        $displayDiscountLabel = $bestPromo && (float) $bestPromo->percentage >= (float) $product->discount_percentage
                            ? $bestPromo->name
                            : null;
                        $displayDiscountedPrice = max(0, round((float) $product->price - ((float) $product->price * ($displayDiscountPercent / 100)), 2));
                    @endphp
                    <div x-show="tab === 'all' || (tab === 'general' && '{{ $product->type }}' === 'general_ticket') || (tab === 'school' && '{{ $product->type }}' === 'school_package')"
                         x-transition.opacity
                         class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-emerald-700/40 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="relative aspect-[4/5] bg-slate-100 overflow-hidden">
                                <img src="{{ $product->imageUrl() }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold shadow-sm {{ $product->isGeneralTicket() ? 'bg-[#0f5132] text-white' : 'bg-[#ea580c] text-white' }}">
                                        {{ $product->isGeneralTicket() ? 'Tiket Umum' : 'Paket Sekolah' }}
                                    </span>
                                    @if($displayDiscountPercent > 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-extrabold bg-red-600 text-white shadow-sm">
                                            Diskon {{ rtrim(rtrim(number_format($displayDiscountPercent, 2, '.', ''), '0'), '.') }}%
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="p-5">
                                <h3 class="font-extrabold text-slate-900 text-base leading-snug line-clamp-2">
                                    <a href="{{ route('catalog.show', $product) }}" class="hover:text-[#0f5132] transition">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $product->description }}
                                </p>
                                <div class="mt-3 text-xs font-semibold text-slate-500">
                                    Min. {{ $product->min_participants }} {{ $product->isGeneralTicket() ? 'tiket' : 'peserta' }}
                                    @if($product->max_participants)
                                        &bull; Maks. {{ $product->max_participants }} {{ $product->isGeneralTicket() ? 'tiket' : 'peserta' }}
                                    @endif
                                    @if($product->isSchoolPackage())
                                        &bull; <span class="text-amber-700">Verifikasi Admin</span>
                                    @endif
                                </div>
                                @if($displayDiscountLabel)
                                    <div class="mt-2 text-[11px] font-bold text-rose-700 bg-rose-50 border border-rose-200/80 rounded-lg px-2.5 py-1 inline-block">
                                        {{ $displayDiscountLabel }} (min. {{ $bestPromo->min_quantity }} tiket)
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="px-5 pb-5 pt-3 border-t border-slate-100">
                            <div class="flex items-baseline justify-between mb-3.5">
                                <span class="text-xs text-slate-500">{{ $displayDiscountPercent > 0 ? 'Mulai Harga Promo' : 'Harga Resmi' }}</span>
                                <div class="text-right">
                                    @if($displayDiscountPercent > 0)
                                        <span class="block text-xs text-slate-400 line-through">{{ $product->formattedPrice() }}</span>
                                        <span class="text-xl font-extrabold {{ $product->isGeneralTicket() ? 'text-[#0f5132]' : 'text-[#ea580c]' }}">
                                            Rp {{ number_format($displayDiscountedPrice, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="text-xl font-extrabold {{ $product->isGeneralTicket() ? 'text-[#0f5132]' : 'text-[#ea580c]' }}">
                                            {{ $product->formattedPrice() }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('catalog.show', $product) }}" class="text-center py-2.5 px-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-bold transition">
                                    Lihat Detail
                                </a>
                                @if(auth()->user()?->isAdmin())
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-center py-2.5 px-3 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition">
                                        Kelola
                                    </a>
                                @elseif($product->isGeneralTicket())
                                    <a href="{{ route('orders.create-general', $product) }}" class="text-center py-2.5 px-3 rounded-xl bg-[#0f5132] hover:bg-[#0b3d26] text-white text-xs font-bold transition">
                                        Beli Tiket
                                    </a>
                                @else
                                    <a href="{{ route('orders.create-school', $product) }}" class="text-center py-2.5 px-3 rounded-xl bg-[#ea580c] hover:bg-[#c2410c] text-white text-xs font-bold transition">
                                        Ajukan
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- 4. WAHANA, SATWA & AKTIVITAS EDUKASI (Ala Taman Safari & Dufan) -->
    <section id="wahana" class="bg-slate-50 border-y border-slate-200 py-16 lg:py-20 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Wahana, Satwa &amp; Aktivitas Edukasi
                    </h2>
                    <p class="text-sm text-slate-600 mt-1.5 max-w-2xl">
                        Dari interaksi satwa Burung Unta di Mini Zoo, ketangkasan Mini Outbound, hingga kelas memasak seru untuk anak-anak.
                    </p>
                </div>
                <a href="https://www.instagram.com/theniceparkrumpin/" target="_blank" rel="noopener" class="text-sm font-bold text-[#0f5132] hover:underline shrink-0">
                    Galeri @theniceparkrumpin &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @php
                    $attractions = [
                        [
                            'file' => 'have mini zoo.jpg',
                            'title' => 'Mini Zoo Interaktif',
                            'desc' => 'Berinteraksi langsung dan memberi makan satwa ramah anak.',
                        ],
                        [
                            'file' => 'burung unta.jpg',
                            'title' => 'Edukasi Satwa: Burung Unta',
                            'desc' => 'Kenali lebih dekat Struthio camelus, sang pelari dari sabana.',
                        ],
                        [
                            'file' => 'have mini outbound.jpg',
                            'title' => 'Mini Outbound & Playground',
                            'desc' => 'Area ketangkasan, panjat dinding mini, dan Rainbow Slide.',
                        ],
                        [
                            'file' => 'cooking class.jpg',
                            'title' => 'Cooking Class Little Chef',
                            'desc' => 'Aktivitas memasak seru dan edukatif favorit anak-anak & sekolah.',
                        ],
                    ];
                @endphp

                @foreach($attractions as $item)
                    <div class="group relative rounded-2xl overflow-hidden aspect-[4/5] bg-slate-900 shadow-md">
                        <img src="{{ asset('images/' . rawurlencode($item['file'])) }}"
                             alt="{{ $item['title'] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                            <h3 class="font-extrabold text-lg leading-tight">{{ $item['title'] }}</h3>
                            <p class="text-xs text-slate-200 mt-1 leading-relaxed">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. KULINER & FOODCOURT THE NICE (The Nice Food & Beverage) -->
    <section id="kuliner" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20 scroll-mt-20">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Foodcourt &amp; Kuliner The Nice
                </h2>
                <p class="text-sm text-slate-600 mt-1.5 max-w-2xl">
                    Lengkapi momen liburan keluarga dengan aneka paket makanan, jajanan favorit, dan kopi segar di area Foodcourt.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @php
                $culinary = [
                    ['file' => 'have foodcourt.jpg', 'title' => 'Area Foodcourt', 'price' => 'Nyaman & Luas'],
                    ['file' => 'best combo.jpg', 'title' => 'Best Combo Rice Bowl', 'price' => 'Rp 40.000'],
                    ['file' => 'kombinasi santapan.jpg', 'title' => 'Nice Fried Chicken & Tea', 'price' => 'Mulai Rp 10.000'],
                    ['file' => 'coffe menu.jpg', 'title' => 'Coffee & Berry Drinks', 'price' => 'Rp 18.000'],
                    ['file' => 'combo jajanan.jpg', 'title' => 'Combo Dimsum & Jasuke', 'price' => 'Favorit Anak'],
                ];
            @endphp

            @foreach($culinary as $food)
                <div class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition">
                    <div class="aspect-[4/5] bg-slate-100 overflow-hidden">
                        <img src="{{ asset('images/' . rawurlencode($food['file'])) }}"
                             alt="{{ $food['title'] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-3.5">
                        <h3 class="font-bold text-slate-900 text-sm leading-snug">{{ $food['title'] }}</h3>
                        <p class="text-xs font-extrabold text-[#0f5132] mt-1">{{ $food['price'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 6. EDITORIAL SPLIT & PROMO ROMBONGAN SEKOLAH (Ala Jungleland & Taman Safari) -->
    <section id="rombongan-sekolah" class="bg-slate-50 border-t border-slate-200 py-16 lg:py-20 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="bg-[#0b2e22] rounded-3xl overflow-hidden shadow-xl grid grid-cols-1 lg:grid-cols-12 items-center">
                <!-- Left Content -->
                <div class="lg:col-span-7 p-8 sm:p-12 lg:p-14 text-white">
                    <span class="inline-block text-amber-300 font-bold text-xs uppercase tracking-widest mb-3">
                        Program Field Trip &amp; Study Tour
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                        Bawa Rombongan Sekolah Lebih Murah di The Nice Park!
                    </h2>
                    <p class="mt-4 text-emerald-100/85 text-sm sm:text-base leading-relaxed">
                        Dapatkan harga spesial dan fasilitas lengkap untuk kegiatan <em>outing class</em> TK, SD, SMP, hingga SMA dengan sistem persetujuan jadwal resmi oleh Admin.
                    </p>

                    <ul class="mt-6 space-y-3 text-sm text-emerald-50">
                        <li class="flex items-start gap-3">
                            <span class="text-amber-400 font-extrabold">&check;</span>
                            <span>Harga spesial rombongan sekolah (minimal 20–30 peserta sesuai paket).</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-amber-400 font-extrabold">&check;</span>
                            <span>Peninjauan &amp; persetujuan jadwal resmi oleh Admin sebelum tahap pembayaran.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-amber-400 font-extrabold">&check;</span>
                            <span>Pembayaran online Midtrans &amp; E-Ticket rombongan siap diunduh dalam format PDF.</span>
                        </li>
                    </ul>

                    <div class="mt-8 flex flex-wrap gap-3">
                        @if($schoolPackages->first())
                            <a href="{{ route('orders.create-school', $schoolPackages->first()) }}" class="px-6 py-3.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-[#0b2e22] font-extrabold text-sm shadow-md transition">
                                Ajukan Kunjungan Sekolah
                            </a>
                        @endif
                        <a href="#tiket" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/25 font-bold text-sm transition">
                            Lihat Semua Paket
                        </a>
                    </div>
                </div>

                <!-- Right Editorial Photo -->
                <div class="lg:col-span-5 h-full">
                    <img src="{{ asset('images/' . rawurlencode('bawa rombongan.jpg')) }}"
                         alt="Bawa Rombongan Lebih Murah The Nice Park Rumpin"
                         class="w-full h-full min-h-[340px] object-cover">
                </div>
            </div>

            <!-- 3-Column School Promo Posters -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm">
                    <img src="{{ asset('images/' . rawurlencode('eksporasi maksimal.jpg')) }}"
                         alt="Eksplorasi Maksimal Rombongan Sekolah"
                         class="w-full aspect-[4/5] object-cover">
                </div>
                <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm">
                    <img src="{{ asset('images/' . rawurlencode('diskon rombonagn sekolah.jpg')) }}"
                         alt="Diskon Rombongan Sekolah Minimal 20 Anak"
                         class="w-full aspect-[4/5] object-cover">
                </div>
                <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm">
                    <img src="{{ asset('images/' . rawurlencode('diskon rombongan.jpg')) }}"
                         alt="Diskon 20% Untuk Rombongan"
                         class="w-full aspect-[4/5] object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- 7. CARA PESAN TIKET ONLINE (3 LANGKAH MUDAH) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-extrabold uppercase tracking-widest text-[#0f5132]">Cepat &amp; Tanpa Antre</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1.5">
                Cara Pesan Tiket Online dalam 3 Langkah
            </h2>
            <p class="text-sm text-slate-600 mt-2">
                Pemesanan resmi The Nice Park Rumpin dapat dilakukan kapan saja langsung dari smartphone Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition">
                <div class="w-11 h-11 rounded-xl bg-emerald-100 text-[#0f5132] font-extrabold text-base flex items-center justify-center mb-4">
                    01
                </div>
                <h3 class="font-extrabold text-slate-900 text-base">Pilih Tiket &amp; Tanggal</h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                    Pilih Tiket Umum (Weekday/Weekend) atau ajukan Paket Rombongan Sekolah, lalu tentukan tanggal kunjungan dan jumlah tiket.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition">
                <div class="w-11 h-11 rounded-xl bg-amber-100 text-[#c96a1b] font-extrabold text-base flex items-center justify-center mb-4">
                    02
                </div>
                <h3 class="font-extrabold text-slate-900 text-base">Bayar Aman via Midtrans</h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                    Selesaikan pembayaran secara online menggunakan QRIS, Virtual Account, atau e-Wallet yang terverifikasi otomatis oleh sistem.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition">
                <div class="w-11 h-11 rounded-xl bg-teal-100 text-teal-800 font-extrabold text-base flex items-center justify-center mb-4">
                    03
                </div>
                <h3 class="font-extrabold text-slate-900 text-base">Scan QR E-Ticket di Gerbang</h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                    E-Ticket QR Code terbit otomatis setelah lunas. Cukup tunjukkan dari HP atau unduh PDF kepada petugas loket saat kedatangan.
                </p>
            </div>
        </div>
    </section>

    <!-- 8. FAQ SINGKAT & PETA LOKASI WISATA -->
    <section class="bg-slate-50 border-t border-slate-200 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- FAQ Interaktif -->
            <div class="lg:col-span-6 space-y-4" x-data="{ openFaq: 1 }">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-[#0f5132]">Informasi Pengunjung</span>
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Pertanyaan yang Sering Diajukan</h2>
                </div>

                @php
                    $faqs = [
                        [
                            'id' => 1,
                            'q' => 'Apakah anak-anak wajib membeli tiket masuk?',
                            'a' => 'Anak dengan tinggi badan di atas 80 cm wajib memiliki tiket penuh. Untuk balita di bawah 80 cm gratis masuk kawasan.',
                        ],
                        [
                            'id' => 2,
                            'q' => 'Apakah E-Ticket bisa digunakan di hari lain?',
                            'a' => 'Tidak. E-Ticket hanya berlaku pada tanggal kunjungan yang dipilih saat pemesanan dan akan hangus jika tidak digunakan hingga jam tutup loket (17.00 WIB).',
                        ],
                        [
                            'id' => 3,
                            'q' => 'Bagaimana cara memesan untuk rombongan 20 orang atau lebih?',
                            'a' => 'Untuk kunjungan 20 peserta atau lebih (sekolah/instansi), silakan pilih menu Paket Kunjungan Sekolah (minimal H-3) agar mendapatkan potongan rombongan dan jadwal khusus dari Admin.',
                        ],
                        [
                            'id' => 4,
                            'q' => 'Bagaimana jika saya sudah bayar tapi E-Ticket belum muncul?',
                            'a' => 'Buka halaman Detail Pesanan lalu klik tombol "Cek Status Pembayaran" agar server memverifikasi langsung ke Midtrans dan menerbitkan E-Ticket Anda.',
                        ],
                    ];
                @endphp

                <div class="space-y-2.5 pt-2">
                    @foreach($faqs as $faq)
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                            <button type="button"
                                    @click="openFaq = openFaq === {{ $faq['id'] }} ? null : {{ $faq['id'] }}"
                                    class="w-full px-5 py-4 text-left flex items-center justify-between gap-3 font-bold text-sm text-slate-900 hover:bg-slate-50 transition">
                                <span>{{ $faq['q'] }}</span>
                                <span class="text-[#0f5132] text-lg leading-none shrink-0" x-text="openFaq === {{ $faq['id'] }} ? '−' : '+'"></span>
                            </button>
                            <div x-show="openFaq === {{ $faq['id'] }}"
                                 x-transition
                                 class="px-5 pb-4 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Peta Lokasi & Info Kontak -->
            <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="aspect-[16/10] w-full bg-slate-100">
                    <iframe
                        title="Peta Lokasi Wisata The Nice Park Rumpin"
                        src="https://www.google.com/maps?q=The+Nice+Park+Rumpin+Bogor&output=embed"
                        class="w-full h-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base">Lokasi Wisata The Nice Park Rumpin</h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1">
                            Kecamatan Rumpin, Kabupaten Bogor, Jawa Barat &bull; Buka Setiap Hari pukul <strong>08.00 – 17.00 WIB</strong>.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        <a href="https://www.google.com/maps/search/?api=1&query=The+Nice+Park+Rumpin+Bogor"
                           target="_blank"
                           rel="noopener"
                           class="park-btn-primary py-2.5 px-4 text-xs">
                            Buka di Google Maps &rarr;
                        </a>
                        <a href="https://wa.me/62817806040"
                           target="_blank"
                           rel="noopener"
                           class="park-btn-secondary py-2.5 px-4 text-xs">
                            Hubungi WA 0817806040
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
