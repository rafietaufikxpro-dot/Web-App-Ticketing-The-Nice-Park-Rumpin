<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">&larr; Kembali ke Daftar Pesanan</a>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 mt-1">Detail Pesanan: {{ $order->order_code }}</h1>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $order->statusBadgeClasses() }}">
                    {{ $order->statusLabel() }}
                </span>
                @if($order->eTicket)
                    <a href="{{ route('etickets.show', $order) }}" class="park-btn-primary py-1.5 px-4 text-xs">
                        Lihat E-Ticket
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="park-card p-6 sm:p-7">
                <h2 class="text-base font-extrabold text-stone-900 pb-3 border-b border-stone-200">Informasi Pesanan &amp; Pelanggan</h2>
                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-xs text-stone-500">Kode Pesanan</dt>
                        <dd class="font-bold text-stone-900 mt-0.5">{{ $order->order_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Waktu Dibuat</dt>
                        <dd class="font-semibold text-stone-800 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }} WIB</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Nama Pelanggan / Pengunjung</dt>
                        <dd class="font-bold text-stone-900 mt-0.5">{{ $order->displayCustomerName() }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Channel Penjualan</dt>
                        <dd class="font-semibold text-stone-800 mt-0.5">
                            {{ $order->salesChannelLabel() }}
                            @if($order->isWalkIn() && $order->servedByUser)
                                <span class="text-xs text-stone-500">(Kasir: {{ $order->servedByUser->name }})</span>
                            @endif
                        </dd>
                    </div>
                    @if(! $order->isWalkIn())
                        <div>
                            <dt class="text-xs text-stone-500">Kontak Pelanggan</dt>
                            <dd class="font-semibold text-stone-800 mt-0.5">{{ $order->user->email }} / {{ $order->user->phone ?? '-' }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs text-stone-500">Produk Wisata</dt>
                        <dd class="font-bold text-stone-900 mt-0.5">{{ $order->product->name }} ({{ $order->typeLabel() }})</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Tanggal Kunjungan</dt>
                        <dd class="font-extrabold text-[#1f513b] mt-0.5">{{ $order->visit_date->format('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-stone-500">Jumlah &amp; Harga Satuan</dt>
                        <dd class="font-semibold text-stone-800 mt-0.5">{{ $order->quantity }} &times; {{ $order->formattedUnitPrice() }}</dd>
                    </div>
                    @if($order->hasDiscount())
                        <div>
                            <dt class="text-xs text-stone-500">Subtotal</dt>
                            <dd class="font-semibold text-stone-800 mt-0.5">{{ $order->formattedSubtotalAmount() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-stone-500">{{ $order->discount_name ?? 'Diskon' }} ({{ $order->formattedDiscountPercentage() }}%)</dt>
                            <dd class="font-bold text-rose-600 mt-0.5">- {{ $order->formattedDiscountAmount() }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs text-stone-500">Total Biaya</dt>
                        <dd class="font-extrabold text-[#1f513b] mt-0.5">{{ $order->formattedTotalAmount() }}</dd>
                    </div>
                </dl>
            </div>

            @if($order->schoolSubmission)
                <div class="park-card p-6 sm:p-7">
                    <div class="flex items-center justify-between pb-3 border-b border-stone-200">
                        <h2 class="text-base font-extrabold text-stone-900">Detail Pengajuan Sekolah</h2>
                        <a href="{{ route('admin.school-submissions.show', $order->schoolSubmission) }}" class="text-xs font-bold text-[#1f513b] hover:underline">
                            Buka Halaman Peninjauan &rarr;
                        </a>
                    </div>
                    <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-xs text-stone-500">Nama Sekolah</dt>
                            <dd class="font-bold text-stone-900 mt-0.5">{{ $order->schoolSubmission->school_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-stone-500">Penanggung Jawab (PIC)</dt>
                            <dd class="font-semibold text-stone-800 mt-0.5">{{ $order->schoolSubmission->pic_name }} ({{ $order->schoolSubmission->pic_phone }})</dd>
                        </div>
                        @if($order->schoolSubmission->notes)
                            <div class="sm:col-span-2">
                                <dt class="text-xs text-stone-500">Catatan Sekolah</dt>
                                <dd class="mt-1 p-3.5 rounded-xl park-subtle">{{ $order->schoolSubmission->notes }}</dd>
                            </div>
                        @endif
                        @if($order->schoolSubmission->admin_notes)
                            <div class="sm:col-span-2">
                                <dt class="text-xs text-stone-500">Catatan Admin</dt>
                                <dd class="mt-1 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-950">{{ $order->schoolSubmission->admin_notes }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <!-- Status E-Ticket -->
            <div class="park-card p-6">
                <h2 class="text-base font-extrabold text-stone-900 pb-3 border-b border-stone-200">Informasi E-Ticket</h2>
                @if($order->eTicket)
                    <div class="mt-4 space-y-2.5 text-sm">
                        <div>
                            <span class="text-xs text-stone-500 block">Kode E-Ticket</span>
                            <span class="font-mono font-extrabold text-[#1f513b] text-base">{{ $order->eTicket->ticket_code }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Status Tiket</span>
                            <span class="font-bold text-stone-800">{{ $order->eTicket->statusLabel() }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Waktu Terbit</span>
                            <span class="text-stone-700">{{ $order->eTicket->issued_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                    </div>
                @else
                    <p class="mt-4 text-xs text-stone-500">E-Ticket belum diterbitkan karena pembayaran belum terverifikasi lunas.</p>
                @endif
            </div>

            <!-- Log Pembayaran Midtrans -->
            <div class="park-card p-6">
                <h2 class="text-base font-extrabold text-stone-900 pb-3 border-b border-stone-200">Catatan Pembayaran Midtrans</h2>
                @if($order->payments->isEmpty())
                    <p class="mt-4 text-xs text-stone-500">Belum ada percobaan pembayaran.</p>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach($order->payments as $payment)
                            <div class="p-3.5 rounded-xl park-subtle text-xs space-y-1">
                                <div class="font-bold text-stone-900">{{ $payment->statusLabel() }}</div>
                                <div>Metode: {{ strtoupper($payment->payment_type ?? 'SNAP') }}</div>
                                <div>Nominal: Rp {{ number_format((float) $payment->gross_amount, 0, ',', '.') }}</div>
                                @if($payment->midtrans_transaction_id)
                                    <div class="text-stone-500">Midtrans ID: {{ $payment->midtrans_transaction_id }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
