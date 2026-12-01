<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Laporan Penjualan &amp; Rekap Kunjungan</h1>
                <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi seluruh transaksi berstatus Lunas (Paid) berdasarkan periode tanggal dan kategori produk.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.reports.export-csv', $filters) }}" class="park-btn-secondary py-2 px-4 text-xs">
                    Export CSV (Excel)
                </a>
                <a href="{{ route('admin.reports.export-pdf', $filters) }}" class="park-btn-primary py-2 px-4 text-xs">
                    Unduh Laporan PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Periode & Jenis -->
        <div class="park-card p-5">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="start_date" class="block text-xs font-bold text-slate-600 mb-1.5">Dari Tanggal</label>
                    <input id="start_date" name="start_date" type="date" value="{{ $filters['start_date'] }}" class="park-input w-full py-2 text-xs">
                </div>
                <div>
                    <label for="end_date" class="block text-xs font-bold text-slate-600 mb-1.5">Sampai Tanggal</label>
                    <input id="end_date" name="end_date" type="date" value="{{ $filters['end_date'] }}" class="park-input w-full py-2 text-xs">
                </div>
                <div>
                    <label for="type" class="block text-xs font-bold text-slate-600 mb-1.5">Kategori Produk</label>
                    <select id="type" name="type" class="park-input w-full py-2 text-xs">
                        <option value="">Semua Kategori</option>
                        <option value="general_ticket" @selected($filters['type'] === 'general_ticket')>Tiket Umum</option>
                        <option value="school_package" @selected($filters['type'] === 'school_package')>Paket Kunjungan Sekolah</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 park-btn-primary py-2 px-4 text-xs">
                        Tampilkan
                    </button>
                    <a href="{{ route('admin.reports.index') }}" class="park-btn-secondary py-2 px-3 text-xs">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Ringkasan KPI Laporan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="park-card p-5">
                <span class="text-xs font-bold uppercase text-slate-500">Total Transaksi Lunas</span>
                <div class="text-3xl font-extrabold text-slate-900 mt-1.5">{{ $summary['total_orders'] }}</div>
                <span class="text-xs text-slate-500 mt-1 block">Umum: {{ $summary['general_orders'] }} &bull; Sekolah: {{ $summary['school_orders'] }}</span>
            </div>

            <div class="park-card p-5">
                <span class="text-xs font-bold uppercase text-slate-500">Total Tiket / Peserta</span>
                <div class="text-3xl font-extrabold text-[#0f5132] mt-1.5">{{ number_format($summary['total_visitors'], 0, ',', '.') }}</div>
                <span class="text-xs text-slate-500 mt-1 block">Akumulasi pengunjung terverifikasi</span>
            </div>

            <div class="park-card p-5 sm:col-span-2 bg-[#0b2e22] text-white border-[#0b2e22]">
                <span class="text-xs font-bold uppercase text-amber-300">Total Pendapatan Terverifikasi (Periode Dipilih)</span>
                <div class="text-3xl font-extrabold text-white mt-1.5">
                    Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}
                </div>
                <span class="text-xs text-emerald-200/80 mt-1 block">Periode: {{ $filters['start_date'] }} s.d. {{ $filters['end_date'] }}</span>
            </div>
        </div>

        <!-- Tabel Transaksi Lunas -->
        <div class="park-card overflow-hidden">
            <!-- Mobile & Tablet Card View -->
            <div class="lg:hidden divide-y divide-slate-200">
                @forelse($orders as $order)
                    <div class="p-4 space-y-2.5 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="font-bold text-slate-900 text-sm">{{ $order->order_code }}</div>
                                <div class="text-slate-500">{{ $order->user->name }} @if($order->schoolSubmission) &bull; {{ $order->schoolSubmission->school_name }} @endif</div>
                            </div>
                            <span class="font-extrabold text-[#0f5132] text-sm shrink-0">{{ $order->formattedTotalAmount() }}</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                            <div class="font-semibold text-slate-900">{{ $order->product->name }} ({{ $order->quantity }})</div>
                            <div class="text-slate-600">Transaksi: {{ $order->created_at->format('d M Y') }} &bull; Kunjungan: <strong>{{ $order->visit_date->format('d M Y') }}</strong></div>
                            @if($order->eTicket)
                                <div class="font-mono font-bold text-slate-800">{{ $order->eTicket->ticket_code }} ({{ $order->eTicket->statusLabel() }})</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-500">
                        Tidak ada transaksi lunas pada periode tanggal yang dipilih.
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold">
                        <tr>
                            <th class="px-5 py-4 text-left">Kode Pesanan</th>
                            <th class="px-5 py-4 text-left">Tanggal</th>
                            <th class="px-5 py-4 text-left">Pelanggan / Sekolah</th>
                            <th class="px-5 py-4 text-left">Produk / Paket</th>
                            <th class="px-5 py-4 text-left">Jumlah</th>
                            <th class="px-5 py-4 text-left">Total Biaya</th>
                            <th class="px-5 py-4 text-left">E-Ticket</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80">
                        @forelse($orders as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-bold text-slate-900 whitespace-nowrap">{{ $order->order_code }}</td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-600">
                                    <div>Transaksi: {{ $order->created_at->format('d M Y') }}</div>
                                    <div class="font-semibold text-slate-800">Kunjungan: {{ $order->visit_date->format('d M Y') }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-900">{{ $order->user->name }}</div>
                                    @if($order->schoolSubmission)
                                        <div class="text-xs text-amber-800 font-semibold">{{ $order->schoolSubmission->school_name }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-900">{{ $order->product->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $order->typeLabel() }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap font-semibold text-slate-800">{{ $order->quantity }}</td>
                                <td class="px-5 py-4 whitespace-nowrap font-extrabold text-[#0f5132]">{{ $order->formattedTotalAmount() }}</td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs">
                                    @if($order->eTicket)
                                        <span class="font-mono font-bold text-slate-800">{{ $order->eTicket->ticket_code }}</span>
                                        <span class="block text-[11px] text-slate-500">{{ $order->eTicket->statusLabel() }}</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                                    Tidak ada transaksi lunas pada periode tanggal yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
