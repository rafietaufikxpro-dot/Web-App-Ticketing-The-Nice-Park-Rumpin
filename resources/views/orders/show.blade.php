<x-app-layout>
    <x-slot name="header">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <a href="{{ route('orders.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">&larr; Kembali ke Riwayat Pesanan</a>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 mt-1">Detail Pesanan: {{ $order->order_code }}</h1>
            </div>
            <span class="inline-flex items-center self-start sm:self-auto px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $order->statusBadgeClasses() }}">
                {{ $order->statusLabel() }}
            </span>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Banner Status & Tindakan Utama -->
        @if($order->status === 'pending_approval')
            <div class="park-card p-6 border-amber-300 bg-amber-50/80 text-sm text-amber-950">
                <h2 class="font-extrabold text-base">Menunggu Persetujuan Admin</h2>
                <p class="mt-1">Pengajuan paket kunjungan sekolah Anda sedang ditinjau oleh Admin The Nice Park Rumpin. Tombol pembayaran online akan terbuka secara otomatis setelah pengajuan disetujui.</p>
            </div>
        @elseif($order->status === 'rejected')
            <div class="park-card p-6 border-red-300 bg-red-50/80 text-sm text-red-950">
                <h2 class="font-extrabold text-base">Pengajuan Kunjungan Sekolah Ditolak</h2>
                <p class="mt-1">Mohon maaf, pengajuan kunjungan sekolah ini belum dapat kami setujui.</p>
                @if($order->schoolSubmission?->admin_notes)
                    <div class="mt-3 p-4 rounded-xl bg-white border border-red-200 text-xs">
                        <strong>Catatan Admin:</strong> {{ $order->schoolSubmission->admin_notes }}
                    </div>
                @endif
            </div>
        @elseif(! $order->isPaid() && $order->visit_date->isBefore(today()) && in_array($order->status, ['pending_payment', 'approved']))
            <div class="park-card p-6 border-slate-300 bg-slate-100 text-sm text-slate-800">
                <h2 class="font-extrabold text-base">Tanggal Kunjungan Sudah Terlewat</h2>
                <p class="mt-1">Pesanan ini dijadwalkan untuk tanggal <strong>{{ $order->visit_date->format('d F Y') }}</strong> dan sudah melewati tanggal kunjungan sehingga pembayaran tidak lagi tersedia.</p>
            </div>
        @elseif($order->canBePaid())
            <div class="park-card p-6 border-emerald-700/30 bg-emerald-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-sm text-stone-800">
                    <h2 class="font-extrabold text-base text-[#1f513b]">Pesanan Siap Dibayar</h2>
                    <p class="mt-1">Silakan selesaikan pembayaran sebesar <strong class="text-[#1f513b]">{{ $order->formattedTotalAmount() }}</strong> melalui Midtrans Sandbox untuk menerbitkan E-Ticket otomatis.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="{{ route('orders.pay', $order) }}" class="park-btn-primary">
                        Bayar Sekarang (Midtrans) &rarr;
                    </a>
                    @if($order->latestPayment)
                        <form method="POST" action="{{ route('orders.check-payment', $order) }}">
                            @csrf
                            <button type="submit" class="park-btn-secondary">
                                Cek Status Pembayaran Server
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @elseif($order->isPaid() && $order->eTicket)
            <div class="park-card p-6 border-emerald-700/40 bg-emerald-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-sm text-emerald-950">
                    <h2 class="font-extrabold text-base">Pembayaran Lunas &amp; E-Ticket Telah Terbit</h2>
                    <p class="mt-1">Kode E-Ticket Anda: <strong class="font-mono text-[#1f513b]">{{ $order->eTicket->ticket_code }}</strong>. Tunjukkan QR Code E-Ticket kepada petugas saat berkunjung.</p>
                </div>
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('etickets.show', $order) }}" class="park-btn-primary">
                        Lihat E-Ticket
                    </a>
                    <a href="{{ route('etickets.pdf', $order) }}" class="park-btn-secondary">
                        Unduh PDF
                    </a>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Rincian Pesanan -->
            <div class="lg:col-span-2 space-y-6">
                <div class="park-card p-6 sm:p-7">
                    <h2 class="text-base font-extrabold text-stone-900 pb-3 border-b border-stone-200">Informasi Pesanan Wisata</h2>
                    <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-xs text-stone-500">Kode Pesanan</dt>
                            <dd class="font-bold text-stone-900 mt-0.5">{{ $order->order_code }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-stone-500">Tanggal Pemesanan</dt>
                            <dd class="font-semibold text-stone-800 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-stone-500">Nama Produk / Paket</dt>
                            <dd class="font-bold text-stone-900 mt-0.5">{{ $order->product->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-stone-500">Kategori</dt>
                            <dd class="font-semibold text-stone-800 mt-0.5">{{ $order->typeLabel() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-stone-500">Tanggal Kunjungan</dt>
                            <dd class="font-extrabold text-[#1f513b] mt-0.5">{{ $order->visit_date->format('d F Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-stone-500">Pemesan</dt>
                            <dd class="font-semibold text-stone-800 mt-0.5">{{ $order->user->name }} ({{ $order->user->email }})</dd>
                        </div>
                    </dl>
                </div>

                @if($order->schoolSubmission)
                    <div class="park-card p-6 sm:p-7">
                        <h2 class="text-base font-extrabold text-stone-900 pb-3 border-b border-stone-200">Data Pengajuan Kunjungan Sekolah</h2>
                        <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-xs text-stone-500">Nama Sekolah / Instansi</dt>
                                <dd class="font-bold text-stone-900 mt-0.5">{{ $order->schoolSubmission->school_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-stone-500">Penanggung Jawab (PIC)</dt>
                                <dd class="font-semibold text-stone-800 mt-0.5">{{ $order->schoolSubmission->pic_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-stone-500">Nomor Telepon PIC</dt>
                                <dd class="font-semibold text-stone-800 mt-0.5">{{ $order->schoolSubmission->pic_phone }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-stone-500">Status Peninjauan Admin</dt>
                                <dd class="font-semibold text-stone-800 mt-0.5">
                                    @if($order->schoolSubmission->reviewed_at)
                                        Ditinjau pada {{ $order->schoolSubmission->reviewed_at->format('d M Y, H:i') }}
                                        @if($order->schoolSubmission->reviewer)
                                            oleh {{ $order->schoolSubmission->reviewer->name }}
                                        @endif
                                    @else
                                        Belum ditinjau
                                    @endif
                                </dd>
                            </div>
                            @if($order->schoolSubmission->notes)
                                <div class="sm:col-span-2">
                                    <dt class="text-xs text-stone-500">Catatan dari Sekolah</dt>
                                    <dd class="mt-1 p-3.5 rounded-xl park-subtle text-stone-700">{{ $order->schoolSubmission->notes }}</dd>
                                </div>
                            @endif
                            @if($order->schoolSubmission->admin_notes)
                                <div class="sm:col-span-2">
                                    <dt class="text-xs text-stone-500">Catatan / Balasan Admin</dt>
                                    <dd class="mt-1 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-950">{{ $order->schoolSubmission->admin_notes }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                @endif
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="space-y-6">
                <div class="park-card p-6">
                    <h2 class="text-base font-extrabold text-stone-900 pb-3 border-b border-stone-200">Rincian Biaya</h2>
                    <div class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between text-stone-600">
                            <span>Harga Satuan</span>
                            <span class="font-semibold text-stone-800">{{ $order->formattedUnitPrice() }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Jumlah</span>
                            <span class="font-semibold text-stone-800">{{ $order->quantity }} {{ $order->order_type === 'general_ticket' ? 'Tiket' : 'Peserta' }}</span>
                        </div>
                        @if($order->hasDiscount())
                            <div class="flex justify-between text-stone-600">
                                <span>Subtotal</span>
                                <span class="font-semibold text-stone-800">{{ $order->formattedSubtotalAmount() }}</span>
                            </div>
                            <div class="flex justify-between text-red-600 font-semibold">
                                <span>{{ $order->discount_name ?? 'Diskon' }} ({{ $order->formattedDiscountPercentage() }}%)</span>
                                <span>- {{ $order->formattedDiscountAmount() }}</span>
                            </div>
                        @endif
                        <div class="pt-3 border-t border-stone-200 flex justify-between items-center">
                            <span class="font-bold text-stone-900">Total Biaya</span>
                            <span class="text-2xl font-extrabold text-[#1f513b]">{{ $order->formattedTotalAmount() }}</span>
                        </div>
                    </div>

                    @if($order->canBeCancelled() && $order->user_id === auth()->id())
                        <div class="mt-5 pt-4 border-t border-stone-200">
                            <form method="POST"
                                  action="{{ route('orders.cancel', $order) }}"
                                  data-confirm-title="Batalkan Pesanan Ini?"
                                  data-confirm-text="Pesanan {{ $order->order_code }} akan dibatalkan dan tidak dapat dibayar kembali."
                                  data-confirm-button="Ya, Batalkan Pesanan"
                                  data-confirm-icon="warning"
                                  data-confirm-danger="true">
                                @csrf
                                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-red-50 hover:bg-red-600 text-red-700 hover:text-white border border-red-200 text-xs font-bold transition">
                                    Batalkan Pesanan
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="park-card p-6">
                    <h2 class="text-base font-extrabold text-stone-900 pb-3 border-b border-stone-200">Riwayat Pembayaran Midtrans</h2>
                    @if($order->payments->isEmpty())
                        <p class="mt-4 text-xs text-stone-500">Belum ada transaksi pembayaran yang dibuat.</p>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach($order->payments as $payment)
                                <div class="p-3.5 rounded-xl park-subtle text-xs space-y-1">
                                    <div class="flex justify-between font-bold text-stone-800">
                                        <span>{{ $payment->statusLabel() }}</span>
                                        <span>{{ strtoupper($payment->payment_type ?? 'SNAP') }}</span>
                                    </div>
                                    @if($payment->midtrans_transaction_id)
                                        <div class="text-stone-500">ID Transaksi: {{ $payment->midtrans_transaction_id }}</div>
                                    @endif
                                    @if($payment->paid_at)
                                        <div class="text-emerald-800 font-semibold">Lunas: {{ $payment->paid_at->format('d M Y, H:i') }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
