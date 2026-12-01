<x-app-layout>
    <x-slot name="header">
        <div class="max-w-3xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <a href="{{ route('orders.show', $order) }}" class="text-xs font-bold text-emerald-800 hover:underline">&larr; Kembali ke Detail Pesanan</a>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 mt-1">E-Ticket Resmi — {{ $order->eTicket->ticket_code }}</h1>
            </div>
            <div class="flex items-center gap-2.5">
                <button type="button" onclick="window.print()" class="park-btn-secondary py-2 px-4 text-xs sm:text-sm">
                    Cetak Halaman
                </button>
                <a href="{{ route('etickets.pdf', $order) }}" class="park-btn-primary py-2 px-4 text-xs sm:text-sm">
                    Unduh PDF E-Ticket
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="park-card border-2 border-[#1f513b] overflow-hidden shadow-lg">
            <!-- Header E-Ticket -->
            <div class="park-hero px-6 sm:px-8 py-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs uppercase tracking-wider text-amber-200 font-bold">Tiket Elektronik Resmi (E-Ticket)</span>
                    <h2 class="text-2xl font-extrabold mt-0.5">Wisata The Nice Park Rumpin</h2>
                    <p class="text-xs text-emerald-100">Kec. Rumpin, Kabupaten Bogor, Jawa Barat</p>
                </div>
                <div class="sm:text-right">
                    <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-extrabold bg-amber-400 text-[#163629]">
                        STATUS: {{ strtoupper($order->eTicket->statusLabel()) }}
                    </span>
                    <div class="text-xs text-emerald-100 mt-1.5">Diterbitkan: {{ $order->eTicket->issued_at->format('d M Y, H:i') }} WIB</div>
                </div>
            </div>

            <!-- Body E-Ticket (Gaya Boarding Pass / Sobekan Tiket) -->
            <div class="grid grid-cols-1 md:grid-cols-12 items-stretch">
                <div class="md:col-span-8 p-6 sm:p-8 space-y-4">
                    <div>
                        <span class="text-xs text-stone-500 uppercase font-bold tracking-wider">Kode E-Ticket</span>
                        <div class="text-2xl font-mono font-extrabold text-[#1f513b] mt-0.5">{{ $order->eTicket->ticket_code }}</div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm pt-3 border-t border-stone-200">
                        <div>
                            <span class="text-xs text-stone-500 block">Kode Pesanan</span>
                            <strong class="text-stone-900">{{ $order->order_code }}</strong>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Tanggal Kunjungan</span>
                            <strong class="text-[#1f513b]">{{ $order->visit_date->format('d F Y') }}</strong>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Jenis Tiket / Paket</span>
                            <strong class="text-stone-900">{{ $order->product->name }}</strong>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Jumlah Tiket / Peserta</span>
                            <strong class="text-stone-900">{{ $order->quantity }} {{ $order->order_type === 'general_ticket' ? 'Tiket' : 'Peserta' }}</strong>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Nama Pemesan / Pengunjung</span>
                            <strong class="text-stone-900">{{ $order->displayCustomerName() }}</strong>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Total Terbayar (Lunas)</span>
                            <strong class="text-stone-900">{{ $order->formattedTotalAmount() }}</strong>
                        </div>

                        @if($order->schoolSubmission)
                            <div class="sm:col-span-2 pt-2 border-t border-stone-200">
                                <span class="text-xs text-stone-500 block">Instansi / Sekolah &amp; Penanggung Jawab</span>
                                <strong class="text-stone-900">{{ $order->schoolSubmission->school_name }}</strong>
                                <span class="text-xs text-stone-600 block">PIC: {{ $order->schoolSubmission->pic_name }} ({{ $order->schoolSubmission->pic_phone }})</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- QR Code Stub dengan Garis Sobekan -->
                <div class="md:col-span-4 relative p-6 sm:p-8 bg-stone-50/80 border-t-2 md:border-t-0 md:border-l-2 border-dashed border-stone-300 flex flex-col items-center justify-center">
                    <span class="hidden md:block absolute -top-3 -left-3 w-6 h-6 rounded-full bg-white border-b-2 border-r-2 border-stone-200"></span>
                    <span class="hidden md:block absolute -bottom-3 -left-3 w-6 h-6 rounded-full bg-stone-50 border-t-2 border-r-2 border-stone-200"></span>

                    <div class="bg-white p-3.5 rounded-2xl border border-stone-200 shadow-sm">
                        {!! $qrCodeSvg !!}
                    </div>
                    <span class="text-xs font-mono font-extrabold text-stone-800 mt-3">{{ $order->eTicket->ticket_code }}</span>
                    <span class="text-[11px] text-stone-500 text-center mt-1 leading-snug">Pindai QR Code ini di loket masuk The Nice Park Rumpin</span>
                </div>
            </div>

            <!-- Footer Ketentuan -->
            <div class="bg-stone-50 px-6 py-4 border-t border-stone-200 text-xs text-stone-600 flex flex-col sm:flex-row justify-between gap-2">
                <span>&bull; E-Ticket ini sah dan diterbitkan otomatis setelah verifikasi pembayaran server.</span>
                <span>&bull; Berlaku sesuai tanggal kunjungan yang tertera.</span>
            </div>
        </div>
    </div>
</x-app-layout>
