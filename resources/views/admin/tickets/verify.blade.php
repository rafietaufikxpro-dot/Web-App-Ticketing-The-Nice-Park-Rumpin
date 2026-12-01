<x-admin-layout>
    <x-slot name="header">
        <div class="max-w-4xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Verifikasi &amp; Check-In E-Ticket Loket</h1>
                <p class="text-xs text-slate-500 mt-0.5">Masukkan kode E-Ticket (`ETIX-NPR-...`) atau kode pesanan (`NPR-...`) untuk memvalidasi kedatangan pengunjung di gerbang masuk.</p>
            </div>
            <form method="POST" action="{{ route('admin.tickets.send-reminders') }}" class="shrink-0">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm transition">
                    Kirim Pengingat WA &amp; Email Hari Ini
                </button>
            </form>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Form Pencarian Kode Tiket & Scan QR Kamera -->
        <div class="park-card p-6 sm:p-7 space-y-4">
            <form id="verify-ticket-form" method="GET" action="{{ route('admin.tickets.verify') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <label for="code" class="sr-only">Kode E-Ticket atau Kode Pesanan</label>
                    <input id="code"
                           name="code"
                           type="text"
                           value="{{ $code }}"
                           placeholder="Masukkan Kode E-Ticket (contoh: ETIX-NPR-XXXX-0001) atau scan QR..."
                           class="park-input w-full py-3 font-mono text-sm"
                           autofocus
                           required>
                </div>
                <button type="submit" class="park-btn-primary py-3 px-5 shrink-0">
                    Cek Validitas
                </button>
                <button type="button" id="toggle-qr-btn" class="park-btn-warm py-3 px-5 shrink-0">
                    Scan QR Kamera
                </button>
            </form>

            <!-- Area Kamera QR Scanner -->
            <div id="qr-scanner-wrapper" class="hidden pt-4 border-t border-slate-200">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Pemindai QR Code E-Ticket (Kamera)</h3>
                        <p class="text-xs text-slate-500">Arahkan kamera ke QR Code pada E-Ticket pengunjung. Sistem akan otomatis membaca dan memverifikasi.</p>
                    </div>
                    <button type="button" id="stop-qr-btn" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        Tutup Kamera
                    </button>
                </div>
                <div id="qr-reader" class="w-full max-w-md mx-auto rounded-2xl overflow-hidden border border-slate-300 bg-slate-900"></div>
            </div>
        </div>

        <!-- Hasil Pencarian E-Ticket -->
        @if($searched)
            @if(! $ticket)
                <div class="park-card p-6 border-red-200 bg-red-50/70 text-center">
                    <h2 class="text-base font-extrabold text-red-900">E-Ticket Tidak Ditemukan</h2>
                    <p class="text-xs sm:text-sm text-red-700 mt-1">
                        Kode <strong class="font-mono">{{ $code }}</strong> tidak terdaftar atau pembayaran pesanan belum terverifikasi lunas.
                    </p>
                </div>
            @else
                <div class="park-card overflow-hidden border-2 {{ $ticket->status === 'valid' ? 'border-emerald-600' : 'border-amber-500' }}">
                    <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 {{ $ticket->status === 'valid' ? 'bg-emerald-700 text-white' : 'bg-amber-100 text-amber-950' }}">
                        <div>
                            <span class="text-xs uppercase font-bold opacity-80">Hasil Verifikasi E-Ticket</span>
                            <h2 class="text-xl font-mono font-extrabold">{{ $ticket->ticket_code }}</h2>
                        </div>
                        <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-extrabold {{ $ticket->status === 'valid' ? 'bg-white text-emerald-800' : 'bg-amber-600 text-white' }}">
                            STATUS: {{ strtoupper($ticket->statusLabel()) }}
                        </span>
                    </div>

                    <div class="p-6 sm:p-7 space-y-6">
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-xs text-slate-500">Kode Pesanan</dt>
                                <dd class="font-bold text-slate-900 mt-0.5">{{ $ticket->order->order_code }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">Tanggal Kunjungan</dt>
                                <dd class="font-extrabold text-[#0f5132] mt-0.5">{{ $ticket->order->visit_date->format('d F Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">Produk / Paket Wisata</dt>
                                <dd class="font-bold text-slate-900 mt-0.5">{{ $ticket->order->product->name }} ({{ $ticket->order->typeLabel() }})</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">Jumlah Pengunjung / Peserta</dt>
                                <dd class="font-extrabold text-slate-900 mt-0.5">{{ $ticket->order->quantity }} {{ $ticket->order->order_type === 'general_ticket' ? 'Tiket' : 'Peserta' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">Nama Pemesan</dt>
                                <dd class="font-semibold text-slate-800 mt-0.5">{{ $ticket->order->user->name }} ({{ $ticket->order->user->email }})</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">Waktu Terbit</dt>
                                <dd class="font-semibold text-slate-800 mt-0.5">{{ $ticket->issued_at->format('d M Y, H:i') }} WIB</dd>
                            </div>

                            @if($ticket->checked_in_at)
                                <div class="sm:col-span-2 p-3.5 rounded-xl bg-slate-100 border border-slate-200 text-xs">
                                    <span class="font-bold text-slate-800">Riwayat Check-In Loket:</span>
                                    Divalidasi pada <strong>{{ $ticket->checked_in_at->format('d M Y, H:i') }} WIB</strong>
                                    oleh <strong>{{ $ticket->checkedInByUser?->name ?? 'Petugas' }}</strong>
                                    ({{ $ticket->checkedInByUser?->roleLabel() ?? 'Staf' }}).
                                </div>
                            @endif

                            @if($ticket->order->schoolSubmission)
                                <div class="sm:col-span-2 p-4 rounded-xl bg-amber-50 border border-amber-200">
                                    <span class="text-xs font-bold text-amber-900 block">Rombongan Sekolah:</span>
                                    <strong class="text-slate-900">{{ $ticket->order->schoolSubmission->school_name }}</strong>
                                    <span class="text-xs text-slate-700 block">PIC: {{ $ticket->order->schoolSubmission->pic_name }} ({{ $ticket->order->schoolSubmission->pic_phone }})</span>
                                </div>
                            @endif
                        </dl>

                        @php
                            $isPastDate = $ticket->order->visit_date->isBefore(today());
                            $isFutureDate = $ticket->order->visit_date->isAfter(today());
                        @endphp

                        @if($isPastDate)
                            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs sm:text-sm text-red-900">
                                <strong>Tanggal Kunjungan Sudah Lewat:</strong> Tiket ini berlaku untuk tanggal <strong>{{ $ticket->order->visit_date->format('d F Y') }}</strong> dan sudah kedaluwarsa untuk Check-In.
                            </div>
                        @elseif($isFutureDate)
                            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900">
                                <strong>Perhatian Jadwal Kunjungan:</strong> Tiket ini dijadwalkan untuk tanggal <strong>{{ $ticket->order->visit_date->format('d F Y') }}</strong> (bukan hari ini). Pastikan kembali sebelum melakukan Check-In.
                            </div>
                        @endif

                        <div class="pt-5 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <a href="{{ route('admin.orders.show', $ticket->order) }}" class="park-btn-secondary w-full sm:w-auto">
                                Lihat Detail Pesanan
                            </a>

                            @if($ticket->status === 'valid' && ! $isPastDate)
                                <form method="POST"
                                      action="{{ route('admin.tickets.check-in', $ticket) }}"
                                      class="w-full sm:w-auto"
                                      data-confirm-title="Konfirmasi Check-In Pengunjung?"
                                      data-confirm-text="E-Ticket {{ $ticket->ticket_code }} ({{ $ticket->order->quantity }} orang) akan ditandai sebagai Sudah Digunakan dan tidak dapat dipakai ulang."
                                      data-confirm-button="Ya, Validasi Check-In"
                                      data-confirm-icon="question">
                                    @csrf
                                    <button type="submit" class="w-full sm:w-auto park-btn-primary py-3 px-6">
                                        Validasi / Check-In Sekarang &check;
                                    </button>
                                </form>
                            @elseif($isPastDate)
                                <div class="px-4 py-2.5 rounded-xl bg-red-100 text-red-900 text-xs font-bold">
                                    Check-In Diblokir (Tanggal Kunjungan Terlewat)
                                </div>
                            @else
                                <div class="px-4 py-2.5 rounded-xl bg-amber-100 text-amber-900 text-xs font-bold">
                                    Tiket ini sudah tidak dapat digunakan lagi ({{ $ticket->statusLabel() }}).
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        @endif

        <!-- Daftar E-Ticket Terbaru -->
        <div class="park-card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                <h2 class="text-sm font-extrabold text-slate-900">E-Ticket Terbaru</h2>
            </div>

            @if($recentTickets->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">Belum ada E-Ticket yang diterbitkan.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-xs sm:text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold">
                            <tr>
                                <th class="px-5 py-3 text-left">Kode E-Ticket</th>
                                <th class="px-5 py-3 text-left">Pengunjung / Sekolah</th>
                                <th class="px-5 py-3 text-left">Kunjungan</th>
                                <th class="px-5 py-3 text-left">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/80">
                            @foreach($recentTickets as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-3 font-mono font-bold text-[#0f5132]">{{ $item->ticket_code }}</td>
                                    <td class="px-5 py-3">
                                        <div class="font-semibold text-slate-900">{{ $item->order->user->name }}</div>
                                        @if($item->order->schoolSubmission)
                                            <div class="text-xs text-amber-800">{{ $item->order->schoolSubmission->school_name }}</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap">{{ $item->order->visit_date->format('d M Y') }} ({{ $item->order->quantity }})</td>
                                    <td class="px-5 py-3 whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->status === 'valid' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                            {{ $item->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap text-right">
                                        <a href="{{ route('admin.tickets.verify', ['code' => $item->ticket_code]) }}" class="text-xs font-bold text-[#0f5132] hover:underline">
                                            Periksa &rarr;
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
                const toggleBtn = document.getElementById('toggle-qr-btn');
                const stopBtn = document.getElementById('stop-qr-btn');
                const wrapper = document.getElementById('qr-scanner-wrapper');
                const codeInput = document.getElementById('code');
                const verifyForm = document.getElementById('verify-ticket-form');

                let html5QrCode = null;
                let isScanning = false;

                async function stopScanner() {
                    if (html5QrCode && isScanning) {
                        try {
                            await html5QrCode.stop();
                            html5QrCode.clear();
                        } catch (e) {}
                    }
                    isScanning = false;
                    wrapper.classList.add('hidden');
                }

                async function startScanner() {
                    if (typeof window.Html5Qrcode === 'undefined') {
                        window.showParkAlert?.({
                            icon: 'error',
                            title: 'Pemindai Tidak Tersedia',
                            text: 'Library QR Scanner belum termuat. Silakan refresh halaman.',
                        });
                        return;
                    }

                    wrapper.classList.remove('hidden');
                    html5QrCode = new window.Html5Qrcode('qr-reader');

                    try {
                        isScanning = true;
                        await html5QrCode.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: { width: 240, height: 240 } },
                            async (decodedText) => {
                                await stopScanner();

                                let extractedCode = decodedText.trim();
                                try {
                                    const parsed = JSON.parse(decodedText);
                                    if (parsed.ticket_code) {
                                        extractedCode = parsed.ticket_code;
                                    } else if (parsed.order_code) {
                                        extractedCode = parsed.order_code;
                                    }
                                } catch (e) {
                                    // Plain text ticket code
                                }

                                codeInput.value = extractedCode;
                                verifyForm.submit();
                            },
                            () => {}
                        );
                    } catch (err) {
                        isScanning = false;
                        wrapper.classList.add('hidden');
                        window.showParkAlert?.({
                            icon: 'error',
                            title: 'Kamera Tidak Dapat Diakses',
                            text: 'Pastikan izin kamera browser aktif atau perangkat memiliki kamera. Anda tetap dapat mengetik kode tiket secara manual.',
                        });
                    }
                }

                toggleBtn?.addEventListener('click', function () {
                    if (isScanning) {
                        stopScanner();
                    } else {
                        startScanner();
                    }
                });

                stopBtn?.addEventListener('click', stopScanner);
            });
        </script>
    @endpush
</x-admin-layout>
