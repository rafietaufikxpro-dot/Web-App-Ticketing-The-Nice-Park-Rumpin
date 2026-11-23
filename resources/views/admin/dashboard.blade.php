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
                <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Produk Wisata Aktif</span>
                <div class="text-3xl font-extrabold text-stone-900 mt-2">{{ $stats['active_products'] }}</div>
                <a href="{{ route('admin.products.index') }}" class="inline-block mt-3 text-xs font-bold text-[#1f513b] hover:underline">Kelola Produk &rarr;</a>
            </div>

            <div class="park-card-hover p-6 border-amber-300/70">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Pengajuan Sekolah Menunggu</span>
                <div class="text-3xl font-extrabold text-[#c96a1b] mt-2">{{ $stats['pending_school_submissions'] }}</div>
                <a href="{{ route('admin.school-submissions.index', ['status' => 'pending_approval']) }}" class="inline-block mt-3 text-xs font-bold text-[#c96a1b] hover:underline">Tinjau Sekarang &rarr;</a>
            </div>

            <div class="park-card-hover p-6 border-emerald-700/30">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-900">Pesanan Lunas (Paid)</span>
                <div class="text-3xl font-extrabold text-[#1f513b] mt-2">{{ $stats['paid_orders'] }}</div>
                <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}" class="inline-block mt-3 text-xs font-bold text-[#1f513b] hover:underline">Lihat Pesanan Lunas &rarr;</a>
            </div>

            <div class="park-card-hover p-6">
                <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Pendapatan Terverifikasi</span>
                <div class="text-2xl font-extrabold text-stone-900 mt-2">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </div>
                <span class="inline-block mt-3 text-xs text-stone-500 font-medium">Dari transaksi berstatus Lunas</span>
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
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-xs uppercase text-stone-500 font-bold">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Kode Pesanan</th>
                                <th class="px-5 py-3.5 text-left">Pelanggan</th>
                                <th class="px-5 py-3.5 text-left">Produk / Sekolah</th>
                                <th class="px-5 py-3.5 text-left">Kunjungan</th>
                                <th class="px-5 py-3.5 text-left">Total</th>
                                <th class="px-5 py-3.5 text-left">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200/80">
                            @foreach($recentOrders as $order)
                                <tr class="hover:bg-stone-50/70 transition">
                                    <td class="px-5 py-4 font-bold text-stone-900 whitespace-nowrap">
                                        {{ $order->order_code }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-stone-900">{{ $order->user->name }}</div>
                                        <div class="text-xs text-stone-500">{{ $order->user->email }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-stone-900">{{ $order->product->name }}</div>
                                        @if($order->schoolSubmission)
                                            <div class="text-xs text-[#c96a1b] font-semibold">Sekolah: {{ $order->schoolSubmission->school_name }}</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap font-medium text-stone-700">
                                        {{ $order->visit_date->format('d M Y') }} ({{ $order->quantity }})
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap font-extrabold text-[#1f513b]">
                                        {{ $order->formattedTotalAmount() }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $order->statusBadgeClasses() }}">
                                            {{ $order->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-right">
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
