<x-admin-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Monitoring Seluruh Pesanan &amp; Pembayaran</h1>
            <p class="text-xs text-stone-500 mt-0.5">Pantau transaksi tiket umum, paket sekolah, status Midtrans, dan penerbitan E-Ticket.</p>
        </div>
    </x-slot>

    <!-- Filter Bar -->
    <div class="mb-6 park-card p-5">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-bold text-stone-600 mb-1.5">Jenis Pesanan</label>
                <select name="type" class="park-input text-xs py-2">
                    <option value="">Semua Jenis</option>
                    <option value="general_ticket" @selected($typeFilter === 'general_ticket')>Tiket Umum</option>
                    <option value="school_package" @selected($typeFilter === 'school_package')>Paket Kunjungan Sekolah</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-600 mb-1.5">Status Pesanan</label>
                <select name="status" class="park-input text-xs py-2">
                    <option value="">Semua Status</option>
                    <option value="pending_approval" @selected($statusFilter === 'pending_approval')>Menunggu Persetujuan Admin</option>
                    <option value="approved" @selected($statusFilter === 'approved')>Disetujui</option>
                    <option value="rejected" @selected($statusFilter === 'rejected')>Ditolak</option>
                    <option value="pending_payment" @selected($statusFilter === 'pending_payment')>Menunggu Pembayaran</option>
                    <option value="paid" @selected($statusFilter === 'paid')>Lunas</option>
                    <option value="expired" @selected($statusFilter === 'expired')>Kedaluwarsa</option>
                    <option value="cancelled" @selected($statusFilter === 'cancelled')>Dibatalkan</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="park-btn-primary py-2 px-4 text-xs">
                    Terapkan Filter
                </button>
                <a href="{{ route('admin.orders.index') }}" class="park-btn-secondary py-2 px-4 text-xs">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="park-card overflow-hidden">
        <!-- Mobile & Tablet Card View -->
        <div class="lg:hidden divide-y divide-stone-200">
            @forelse($orders as $order)
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="font-bold text-stone-900 text-sm block">{{ $order->order_code }}</span>
                            <span class="text-xs text-stone-500">{{ $order->user->name }} &bull; {{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border shrink-0 {{ $order->statusBadgeClasses() }}">
                            {{ $order->statusLabel() }}
                        </span>
                    </div>

                    <div class="p-3 rounded-xl bg-stone-50 border border-stone-200/80 text-xs space-y-1">
                        <div class="font-bold text-stone-900">{{ $order->product->name }}</div>
                        <div class="text-stone-600">
                            Kunjungan: <strong>{{ $order->visit_date->format('d M Y') }}</strong> ({{ $order->quantity }} tiket)
                            @if($order->schoolSubmission)
                                &bull; {{ $order->schoolSubmission->school_name }}
                            @endif
                        </div>
                        <div class="flex items-center justify-between pt-1 border-t border-stone-200/70">
                            <span class="font-extrabold text-[#1f513b] text-sm">{{ $order->formattedTotalAmount() }}</span>
                            @if($order->eTicket)
                                <span class="font-mono font-bold text-[#1f513b]">{{ $order->eTicket->ticket_code }}</span>
                            @else
                                <span class="text-stone-400">E-Ticket belum terbit</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.orders.show', $order) }}" class="flex-1 text-center park-btn-secondary py-2 px-3 text-xs">
                            Lihat Detail Pesanan
                        </a>
                        @if($order->eTicket)
                            <a href="{{ route('etickets.show', $order) }}" class="flex-1 text-center park-btn-primary py-2 px-3 text-xs">
                                E-Ticket
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-stone-500">Tidak ada pesanan yang ditemukan.</div>
            @endforelse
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
                        <th class="px-4 py-3.5 text-left">E-Ticket</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80">
                    @forelse($orders as $order)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="font-bold text-stone-900">{{ $order->order_code }}</span>
                                <span class="block text-xs text-stone-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-stone-900">{{ $order->user->name }}</div>
                                <div class="text-xs text-stone-500">{{ $order->user->email }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-stone-900">{{ $order->product->name }}</div>
                                <div class="text-xs text-stone-500">
                                    {{ $order->typeLabel() }}
                                    @if($order->schoolSubmission)
                                        &bull; {{ $order->schoolSubmission->school_name }}
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-stone-700 font-medium text-xs">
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
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs">
                                @if($order->eTicket)
                                    <a href="{{ route('etickets.show', $order) }}" class="font-mono font-bold text-[#1f513b] hover:underline">
                                        {{ $order->eTicket->ticket_code }}
                                    </a>
                                @else
                                    <span class="text-stone-400">Belum terbit</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="park-btn-secondary py-1.5 px-3 text-xs">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-stone-500">Tidak ada pesanan yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50/50">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
