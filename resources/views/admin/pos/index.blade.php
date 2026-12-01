<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Kasir Loket (Penjualan Walk-In / POS)</h1>
                <p class="text-xs text-stone-500 mt-0.5">Layani pembelian tiket langsung di loket gerbang (Tunai / QRIS). Otomatis menerbitkan E-Ticket &amp; masuk ke Laporan Penjualan.</p>
            </div>
            <a href="{{ route('admin.tickets.verify') }}" class="park-btn-secondary py-2 px-4 text-xs self-start sm:self-auto">
                Buka Scanner Check-In &rarr;
            </a>
        </div>
    </x-slot>

    @php
        $posProducts = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'price' => (float) $p->price,
            'discount_percentage' => (float) $p->discount_percentage,
        ])->values();

        $autoPromos = $activeAutoDiscounts->map(fn ($d) => [
            'name' => $d->name,
            'percentage' => (float) $d->percentage,
            'min_quantity' => (int) $d->min_quantity,
        ])->values();
    @endphp

    @if(session('last_pos_order_id'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="text-xs sm:text-sm text-emerald-950 font-semibold">
                Transaksi loket terakhir berhasil disimpan. Siap cetak struk thermal untuk pengunjung?
            </div>
            <a href="{{ route('admin.pos.receipt', session('last_pos_order_id')) }}"
               target="_blank"
               class="park-btn-primary py-2 px-4 text-xs shrink-0 self-start sm:self-auto">
                Cetak Struk Thermal &rarr;
            </a>
        </div>
    @endif

    <!-- Ringkasan Shift Loket Hari Ini -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="park-card p-5">
            <span class="text-xs font-bold uppercase text-stone-500">Transaksi Walk-In Hari Ini</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">{{ $todaySummary['count'] }}</div>
        </div>
        <div class="park-card p-5">
            <span class="text-xs font-bold uppercase text-stone-500">Total Tiket Terjual di Loket</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#1f513b] mt-1">{{ number_format($todaySummary['visitors'], 0, ',', '.') }} Tiket</div>
        </div>
        <div class="park-card p-5 bg-[#0b3b2c] text-white border-[#0b3b2c]">
            <span class="text-xs font-bold uppercase text-amber-300">Omzet Loket Hari Ini</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Rp {{ number_format($todaySummary['revenue'], 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6"
         x-data="{
            products: @js($posProducts),
            autoPromos: @js($autoPromos),
            selectedProductId: {{ (int) old('product_id', $products->first()?->id ?? 0) }},
            quantity: {{ (int) old('quantity', 1) }},
            paymentMethod: '{{ old('payment_method', 'walk_in_cash') }}',
            cashReceived: 0,
            get selectedProduct() {
                return this.products.find(p => p.id === Number(this.selectedProductId)) || null;
            },
            get unitPrice() {
                return this.selectedProduct ? this.selectedProduct.price : 0;
            },
            get activeAutoPromo() {
                const qty = this.quantity || 0;
                const matched = this.autoPromos.filter(p => qty >= p.min_quantity);
                if (matched.length === 0) return null;
                return matched.reduce((best, cur) => cur.percentage > best.percentage ? cur : best, matched[0]);
            },
            get discountPercent() {
                const prodPct = this.selectedProduct ? this.selectedProduct.discount_percentage : 0;
                const autoPct = this.activeAutoPromo ? this.activeAutoPromo.percentage : 0;
                return Math.max(prodPct, autoPct);
            },
            get discountName() {
                const prodPct = this.selectedProduct ? this.selectedProduct.discount_percentage : 0;
                const autoPct = this.activeAutoPromo ? this.activeAutoPromo.percentage : 0;
                if (autoPct > 0 && autoPct >= prodPct) return this.activeAutoPromo.name;
                return 'Diskon Produk';
            },
            get subtotal() { return (this.quantity || 0) * this.unitPrice; },
            get discountAmount() { return Math.round(this.subtotal * (this.discountPercent / 100)); },
            get finalTotal() { return Math.max(0, this.subtotal - this.discountAmount); },
            get changeAmount() { return Math.max(0, (Number(this.cashReceived) || 0) - this.finalTotal); },
            formatRupiah(num) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
            }
         }">
        <!-- Form Kasir POS -->
        <div class="lg:col-span-5">
            <div class="park-card p-6">
                <h2 class="text-base font-extrabold text-stone-900 pb-3 border-b border-stone-200">Input Transaksi Loket Baru</h2>

                <form method="POST" action="{{ route('admin.pos.store') }}" class="mt-5 space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="product_id" value="Pilih Jenis Tiket" class="font-semibold text-stone-700" />
                        <select id="product_id" name="product_id" x-model.number="selectedProductId" class="park-input mt-1.5 block w-full" required>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} — {{ $product->formattedPrice() }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="quantity" value="Jumlah Tiket" class="font-semibold text-stone-700" />
                            <x-text-input id="quantity" name="quantity" type="number" x-model.number="quantity" min="1" max="100" class="mt-1.5 block w-full" required />
                            <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="customer_name" value="Nama Pengunjung (Opsional)" class="font-semibold text-stone-700" />
                            <x-text-input id="customer_name" name="customer_name" type="text" class="mt-1.5 block w-full" :value="old('customer_name')" placeholder="Default: Pengunjung Walk-In" />
                            <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <span class="block text-sm font-semibold text-stone-700 mb-1.5">Metode Pembayaran di Loket</span>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center justify-center gap-2 p-3 rounded-xl border cursor-pointer text-xs font-bold transition"
                                   :class="paymentMethod === 'walk_in_cash' ? 'bg-emerald-50 border-[#1f513b] text-[#1f513b]' : 'bg-white border-stone-200 text-stone-600'">
                                <input type="radio" name="payment_method" value="walk_in_cash" x-model="paymentMethod" class="sr-only">
                                <span>Tunai (Cash)</span>
                            </label>
                            <label class="flex items-center justify-center gap-2 p-3 rounded-xl border cursor-pointer text-xs font-bold transition"
                                   :class="paymentMethod === 'walk_in_qris' ? 'bg-emerald-50 border-[#1f513b] text-[#1f513b]' : 'bg-white border-stone-200 text-stone-600'">
                                <input type="radio" name="payment_method" value="walk_in_qris" x-model="paymentMethod" class="sr-only">
                                <span>QRIS Loket</span>
                            </label>
                        </div>
                        <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                    </div>

                    <!-- Ringkasan Total & Kalkulator Kembalian -->
                    <div class="p-4 rounded-xl park-subtle space-y-2 text-sm">
                        <div class="flex justify-between text-stone-600">
                            <span>Subtotal (<span x-text="(quantity || 0) + ' Tiket'"></span>)</span>
                            <span class="font-semibold text-stone-800" x-text="formatRupiah(subtotal)"></span>
                        </div>
                        <template x-if="discountPercent > 0">
                            <div class="flex justify-between text-rose-600 font-semibold">
                                <span><span x-text="discountName"></span> (<span x-text="discountPercent"></span>%)</span>
                                <span x-text="'- ' + formatRupiah(discountAmount)"></span>
                            </div>
                        </template>
                        <div class="pt-2 border-t border-stone-200 flex justify-between items-center">
                            <span class="font-bold text-stone-900">Total Bayar</span>
                            <span class="text-2xl font-extrabold text-[#1f513b]" x-text="formatRupiah(finalTotal)"></span>
                        </div>

                        <template x-if="paymentMethod === 'walk_in_cash'">
                            <div class="pt-3 border-t border-stone-200 space-y-2">
                                <div class="flex items-center justify-between gap-3">
                                    <label for="cash_received" class="text-xs font-semibold text-stone-600">Uang Diterima (Rp)</label>
                                    <input id="cash_received" type="number" x-model.number="cashReceived" min="0" step="1000" placeholder="0" class="park-input w-36 py-1.5 text-right text-sm font-bold">
                                </div>
                                <div class="flex justify-between text-xs font-bold">
                                    <span class="text-stone-600">Uang Kembalian</span>
                                    <span class="text-emerald-800 text-sm" x-text="formatRupiah(changeAmount)"></span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex items-center p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200">
                        <input id="auto_checkin" name="auto_checkin" type="checkbox" value="1" checked class="rounded border-stone-300 text-emerald-700 focus:ring-emerald-700" />
                        <label for="auto_checkin" class="ms-2.5 text-xs text-stone-700 font-semibold cursor-pointer">
                            Langsung tandai E-Ticket sebagai <strong>Sudah Digunakan (Check-In)</strong>
                        </label>
                    </div>

                    <button type="submit" class="w-full park-btn-primary py-3 text-sm">
                        Proses Pembayaran &amp; Terbitkan E-Ticket &rarr;
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Transaksi Walk-In Hari Ini -->
        <div class="lg:col-span-7">
            <div class="park-card overflow-hidden">
                <div class="px-6 py-4 border-b border-stone-200 flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-stone-900">Riwayat Transaksi Loket Hari Ini</h2>
                    <span class="text-xs text-stone-500">{{ today()->format('d F Y') }}</span>
                </div>

                @if($todaySales->isEmpty())
                    <div class="p-10 text-center text-sm text-stone-500">
                        Belum ada transaksi walk-in hari ini. Input transaksi baru di panel sebelah kiri.
                    </div>
                @else
                    <div class="divide-y divide-stone-200">
                        @foreach($todaySales as $sale)
                            <div class="p-4 hover:bg-stone-50/70 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-bold text-stone-900 text-sm">{{ $sale->order_code }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            {{ $sale->latestPayment?->payment_type === 'walk_in_qris' ? 'QRIS Loket' : 'Tunai' }}
                                        </span>
                                        <span class="text-xs text-stone-400">{{ $sale->created_at->format('H:i') }} WIB</span>
                                    </div>
                                    <div class="text-xs text-stone-700">
                                        <strong>{{ $sale->displayCustomerName() }}</strong> &bull;
                                        {{ $sale->quantity }}x {{ $sale->product->name }}
                                        @if($sale->hasDiscount())
                                            <span class="text-rose-600 font-semibold">({{ $sale->discount_name }} -{{ $sale->formattedDiscountPercentage() }}%)</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-stone-500">
                                        Kasir: {{ $sale->servedByUser?->name ?? '-' }}
                                        @if($sale->eTicket)
                                            &bull; Tiket: <span class="font-mono font-bold text-stone-700">{{ $sale->eTicket->ticket_code }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-2 shrink-0">
                                    <span class="font-extrabold text-[#1f513b] text-base">{{ $sale->formattedTotalAmount() }}</span>
                                    <a href="{{ route('admin.pos.receipt', $sale) }}" target="_blank" class="park-btn-primary py-1.5 px-3 text-xs">
                                        Struk
                                    </a>
                                    @if($sale->eTicket)
                                        <a href="{{ route('etickets.show', $sale) }}" class="park-btn-secondary py-1.5 px-3 text-xs">
                                            E-Ticket
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
