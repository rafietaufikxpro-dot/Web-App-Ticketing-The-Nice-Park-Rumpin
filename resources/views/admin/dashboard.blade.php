<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Dashboard Administrator</h1>
                <p class="text-xs text-stone-500 mt-0.5">Ringkasan operasional pemesanan tiket umum, pengajuan paket sekolah, dan pendapatan wisata.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.school-submissions.index') }}" class="park-btn-warm py-2 px-4 text-xs">
                    Tinjau Pengajuan Sekolah ({{ $stats['pending_school_submissions'] }})
                </a>
                <a href="{{ route('admin.products.create') }}" class="park-btn-primary py-2 px-4 text-xs">
                    + Tambah Produk
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="park-card-hover p-6">
                <div class="flex items-start justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Produk Wisata Aktif</span>
                    <span class="w-9 h-9 rounded-xl bg-emerald-100 text-[#0f5132] inline-flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" /></svg>
                    </span>
                </div>
                <div class="text-3xl font-extrabold text-stone-900 mt-2">{{ $stats['active_products'] }}</div>
                <a href="{{ route('admin.products.index') }}" class="inline-block mt-3 text-xs font-bold text-[#1f513b] hover:underline">Kelola Produk &rarr;</a>
            </div>

            <div class="park-card-hover p-6 border-amber-300/70">
                <div class="flex items-start justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Pengajuan Sekolah Menunggu</span>
                    <span class="w-9 h-9 rounded-xl bg-amber-100 text-[#c96a1b] inline-flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </span>
                </div>
                <div class="text-3xl font-extrabold text-[#c96a1b] mt-2">{{ $stats['pending_school_submissions'] }}</div>
                <a href="{{ route('admin.school-submissions.index', ['status' => 'pending_approval']) }}" class="inline-block mt-3 text-xs font-bold text-[#c96a1b] hover:underline">Tinjau Sekarang &rarr;</a>
            </div>

            <div class="park-card-hover p-6 border-emerald-700/30">
                <div class="flex items-start justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-900">Pesanan Lunas (Paid)</span>
                    <span class="w-9 h-9 rounded-xl bg-teal-100 text-teal-800 inline-flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </span>
                </div>
                <div class="text-3xl font-extrabold text-[#1f513b] mt-2">{{ $stats['paid_orders'] }}</div>
                <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}" class="inline-block mt-3 text-xs font-bold text-[#1f513b] hover:underline">Lihat Pesanan Lunas &rarr;</a>
            </div>

            <div class="park-card-hover p-6 bg-[#0b3b2c] text-white border-[#0b3b2c]">
                <div class="flex items-start justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Total Pendapatan</span>
                    <span class="w-9 h-9 rounded-xl bg-white/15 text-amber-300 inline-flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-white mt-2">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </div>
                <span class="inline-block mt-3 text-xs text-emerald-200/80 font-medium">Dari transaksi berstatus Lunas</span>
            </div>
        </div>

        <!-- Grafik Statistik Penjualan (Chart.js) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="park-card p-6 lg:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-extrabold text-stone-900">Tren Pendapatan 7 Hari Terakhir</h2>
                        <p class="text-xs text-stone-500">Akumulasi nominal transaksi berstatus Lunas (Paid) per hari.</p>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-[#0f5132] hover:underline">Lihat Laporan &rarr;</a>
                </div>
                <div class="h-64">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <div class="park-card p-6 flex flex-col justify-between">
                <div class="mb-4">
                    <h2 class="text-base font-extrabold text-stone-900">Komposisi Pesanan Lunas</h2>
                    <p class="text-xs text-stone-500">Perbandingan Tiket Umum vs Paket Sekolah.</p>
                </div>
                <div class="h-56 flex items-center justify-center">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabel Pesanan Terbaru -->
        <div class="park-card overflow-hidden">
            <div class="px-6 py-5 border-b border-stone-200 flex items-center justify-between bg-stone-50/70">
                <h2 class="text-base font-extrabold text-stone-900">Pesanan &amp; Pengajuan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#1f513b] hover:underline">Lihat Semua Pesanan &rarr;</a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="p-10 text-center text-sm text-stone-500">
                    Belum ada data pesanan yang masuk.
                </div>
            @else
                <!-- Mobile & Tablet Card View -->
                <div class="lg:hidden divide-y divide-stone-200">
                    @foreach($recentOrders as $order)
                        <div class="p-4 space-y-2.5 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="font-bold text-stone-900 text-sm">{{ $order->order_code }}</div>
                                    <div class="text-stone-500">{{ $order->displayCustomerName() }}</div>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border shrink-0 {{ $order->statusBadgeClasses() }}">
                                    {{ $order->statusLabel() }}
                                </span>
                            </div>
                            <div class="p-3 rounded-xl bg-stone-50 border border-stone-200/80 space-y-1">
                                <div class="font-bold text-stone-900">{{ $order->product->name }}</div>
                                @if($order->schoolSubmission)
                                    <div class="text-[#c96a1b] font-semibold">Sekolah: {{ $order->schoolSubmission->school_name }}</div>
                                @endif
                                <div class="flex items-center justify-between pt-1 border-t border-stone-200/70">
                                    <span class="text-stone-600">{{ $order->visit_date->format('d M Y') }} ({{ $order->quantity }})</span>
                                    <span class="font-extrabold text-[#1f513b] text-sm">{{ $order->formattedTotalAmount() }}</span>
                                </div>
                            </div>
                            <a href="{{ route('admin.orders.show', $order) }}" class="block w-full text-center park-btn-secondary py-2 px-3 text-xs">
                                Detail Pesanan &rarr;
                            </a>
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Table View -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-xs uppercase text-stone-500 font-bold">
                            <tr>
                                <th class="px-4 py-3.5 text-left">Kode Pesanan</th>
                                <th class="px-4 py-3.5 text-left">Pelanggan</th>
                                <th class="px-4 py-3.5 text-left">Produk / Sekolah</th>
                                <th class="px-4 py-3.5 text-left">Kunjungan</th>
                                <th class="px-4 py-3.5 text-left">Total</th>
                                <th class="px-4 py-3.5 text-left">Status</th>
                                <th class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200/80">
                            @foreach($recentOrders as $order)
                                <tr class="hover:bg-stone-50/70 transition">
                                    <td class="px-4 py-3.5 font-bold text-stone-900 whitespace-nowrap">
                                        {{ $order->order_code }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-semibold text-stone-900">{{ $order->displayCustomerName() }}</div>
                                        <div class="text-xs text-stone-500">{{ $order->user->email }}</div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-stone-900">{{ $order->product->name }}</div>
                                        @if($order->schoolSubmission)
                                            <div class="text-xs text-[#c96a1b] font-semibold">Sekolah: {{ $order->schoolSubmission->school_name }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap font-medium text-stone-700 text-xs">
                                        {{ $order->visit_date->format('d M Y') }} ({{ $order->quantity }})
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap font-extrabold text-[#1f513b]">
                                        {{ $order->formattedTotalAmount() }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $order->statusBadgeClasses() }}">
                                            {{ $order->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="park-btn-secondary py-1.5 px-3 text-xs">
                                            Detail &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof window.Chart === 'undefined') return;

                const chartData = @json($chartData);

                const revCtx = document.getElementById('revenueChart');
                if (revCtx) {
                    new window.Chart(revCtx, {
                        type: 'bar',
                        data: {
                            labels: chartData.daily_labels,
                            datasets: [{
                                label: 'Pendapatan (Rp)',
                                data: chartData.daily_revenues,
                                backgroundColor: 'rgba(15, 81, 50, 0.85)',
                                hoverBackgroundColor: '#0b3d26',
                                borderRadius: 8,
                                maxBarThickness: 42,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => 'Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y || 0),
                                    },
                                },
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val),
                                        font: { size: 11 },
                                    },
                                    grid: { color: 'rgba(226, 232, 240, 0.7)' },
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: { font: { size: 11 } },
                                },
                            },
                        },
                    });
                }

                const catCtx = document.getElementById('categoryChart');
                if (catCtx) {
                    const totalCat = (chartData.category_counts[0] || 0) + (chartData.category_counts[1] || 0);
                    new window.Chart(catCtx, {
                        type: 'doughnut',
                        data: {
                            labels: chartData.category_labels,
                            datasets: [{
                                data: totalCat > 0 ? chartData.category_counts : [1, 0],
                                backgroundColor: totalCat > 0 ? ['#0f5132', '#ea580c'] : ['#e2e8f0', '#f1f5f9'],
                                borderWidth: 0,
                                hoverOffset: 6,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '65%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 12,
                                        padding: 16,
                                        font: { size: 12, weight: 'bold' },
                                    },
                                },
                                tooltip: {
                                    enabled: totalCat > 0,
                                    callbacks: {
                                        label: (ctx) => `${ctx.label}: ${ctx.parsed} Pesanan`,
                                    },
                                },
                            },
                        },
                    });
                }
            });
        </script>
    @endpush
</x-admin-layout>
