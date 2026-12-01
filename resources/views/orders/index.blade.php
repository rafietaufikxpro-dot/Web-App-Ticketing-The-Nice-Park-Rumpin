<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Riwayat Pesanan Saya</h1>
                <p class="text-xs text-stone-500 mt-0.5">Pantau status pemesanan tiket umum, persetujuan paket kunjungan sekolah, dan unduh E-Ticket Anda.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="park-btn-primary py-2 px-4 text-xs sm:text-sm self-start sm:self-auto">
                + Buat Pesanan Baru
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($orders->isEmpty())
            <div class="park-card p-12 text-center max-w-xl mx-auto">
                <h2 class="text-xl font-extrabold text-stone-900">Belum Ada Riwayat Pesanan</h2>
                <p class="text-sm text-stone-600 mt-2">Anda belum memiliki pesanan tiket umum maupun pengajuan paket kunjungan sekolah.</p>
                <a href="{{ route('catalog.index') }}" class="mt-6 park-btn-primary">
                    Jelajahi Katalog Wisata
                </a>
            </div>
        @else
            <div class="park-card overflow-hidden">
                <!-- Mobile & Tablet Card View (Anti Terpotong) -->
                <div class="lg:hidden divide-y divide-stone-200">
                    @foreach($orders as $order)
                        <div class="p-4 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="font-bold text-stone-900 text-sm block">{{ $order->order_code }}</span>
                                    <span class="text-xs text-stone-500">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border shrink-0 {{ $order->statusBadgeClasses() }}">
                                    {{ $order->statusLabel() }}
                                </span>
                            </div>

                            <div class="p-3 rounded-xl bg-stone-50 border border-stone-200/80 text-xs space-y-1">
                                <div class="font-bold text-stone-900">{{ $order->product->name }}</div>
                                <div class="text-stone-600">
                                    Kunjungan: <strong>{{ $order->visit_date->format('d M Y') }}</strong> &bull;
                                    {{ $order->quantity }} {{ $order->order_type === 'general_ticket' ? 'Tiket' : 'Peserta' }}
                                    @if($order->schoolSubmission)
                                        &bull; {{ $order->schoolSubmission->school_name }}
                                    @endif
                                </div>
                                <div class="pt-1 border-t border-stone-200/70 font-extrabold text-[#1f513b] text-sm">
                                    {{ $order->formattedTotalAmount() }}
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('orders.show', $order) }}" class="flex-1 text-center park-btn-secondary py-2 px-3 text-xs">
                                    Detail
                                </a>

                                @if($order->canBePaid())
                                    <a href="{{ route('orders.pay', $order) }}" class="flex-1 text-center park-btn-primary py-2 px-3 text-xs">
                                        Bayar Sekarang
                                    </a>
                                @endif

                                @if($order->isPaid() && $order->eTicket)
                                    <a href="{{ route('etickets.show', $order) }}" class="flex-1 text-center py-2 px-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold transition">
                                        E-Ticket
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Table View -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-xs uppercase text-stone-500 font-bold">
                            <tr>
                                <th class="px-5 py-4 text-left">Kode Pesanan</th>
                                <th class="px-5 py-4 text-left">Produk / Paket</th>
                                <th class="px-5 py-4 text-left">Tgl Kunjungan</th>
                                <th class="px-5 py-4 text-left">Jumlah</th>
                                <th class="px-5 py-4 text-left">Total Biaya</th>
                                <th class="px-5 py-4 text-left">Status</th>
                                <th class="px-5 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200/80">
                            @foreach($orders as $order)
                                <tr class="hover:bg-stone-50/70 transition">
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="font-bold text-stone-900">{{ $order->order_code }}</span>
                                        <span class="block text-xs text-stone-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-stone-900">{{ $order->product->name }}</div>
                                        <div class="text-xs text-stone-500">
                                            {{ $order->typeLabel() }}
                                            @if($order->schoolSubmission)
                                                &bull; {{ $order->schoolSubmission->school_name }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-stone-800 font-semibold">
                                        {{ $order->visit_date->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-stone-700">
                                        {{ $order->quantity }} {{ $order->order_type === 'general_ticket' ? 'Tiket' : 'Peserta' }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap font-extrabold text-[#1f513b]">
                                        {{ $order->formattedTotalAmount() }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $order->statusBadgeClasses() }}">
                                            {{ $order->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-right space-x-1.5">
                                        <a href="{{ route('orders.show', $order) }}" class="park-btn-secondary py-1.5 px-3 text-xs">
                                            Detail
                                        </a>

                                        @if($order->canBePaid())
                                            <a href="{{ route('orders.pay', $order) }}" class="park-btn-primary py-1.5 px-3 text-xs">
                                                Bayar
                                            </a>
                                        @endif

                                        @if($order->isPaid() && $order->eTicket)
                                            <a href="{{ route('etickets.show', $order) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold transition">
                                                E-Ticket
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($orders->hasPages())
                    <div class="px-6 py-4 border-t border-stone-200 bg-stone-50/50">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>
