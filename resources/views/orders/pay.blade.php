<x-app-layout>
    @push('head')
        <script type="text/javascript"
                src="{{ config('midtrans.snap_url') }}"
                data-client-key="{{ config('midtrans.client_key') }}"></script>
    @endpush

    <x-slot name="header">
        <div class="max-w-3xl mx-auto">
            <a href="{{ route('orders.show', $order) }}" class="text-xs font-bold text-emerald-800 hover:underline">&larr; Kembali ke Detail Pesanan</a>
            <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 mt-1">Pembayaran Online Midtrans Sandbox</h1>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="park-card p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-stone-200">
                <div>
                    <span class="text-xs text-stone-500 uppercase font-bold tracking-wider">Kode Pesanan</span>
                    <h2 class="text-xl font-extrabold text-stone-900 mt-0.5">{{ $order->order_code }}</h2>
                    <p class="text-sm text-stone-600 mt-0.5">{{ $order->product->name }} ({{ $order->quantity }} {{ $order->order_type === 'general_ticket' ? 'Tiket' : 'Peserta' }})</p>
                </div>
                <div class="sm:text-right">
                    <span class="text-xs text-stone-500 uppercase font-bold tracking-wider">Total Tagihan</span>
                    <div class="text-3xl font-extrabold text-[#1f513b] mt-0.5">{{ $order->formattedTotalAmount() }}</div>
                </div>
            </div>

            <div class="p-5 rounded-xl park-subtle text-xs sm:text-sm text-stone-700 space-y-1.5">
                <p class="font-extrabold text-[#1f513b]">Petunjuk Pembayaran &amp; Verifikasi Server:</p>
                <p>1. Klik tombol <strong>"Buka Popup Pembayaran Midtrans"</strong> di bawah ini dan pilih metode pembayaran (Virtual Account / QRIS / GoPay Sandbox).</p>
                <p>2. Selesaikan simulasi pembayaran pada Midtrans Simulator.</p>
                <p>3. Setelah membayar, sistem akan otomatis memverifikasi status pembayaran ke server Midtrans untuk menerbitkan <strong>E-Ticket</strong> Anda.</p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center sm:justify-between gap-4 pt-2">
                <button type="button" id="pay-button" class="w-full sm:w-auto park-btn-primary py-3 px-7">
                    Buka Popup Pembayaran Midtrans
                </button>

                <form id="verify-payment-form" method="POST" action="{{ route('orders.check-payment', $order) }}" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto park-btn-secondary py-3 px-6">
                        Saya Sudah Bayar (Verifikasi Server)
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function () {
                const payButton = document.getElementById('pay-button');
                const verifyForm = document.getElementById('verify-payment-form');
                const snapToken = @json($payment->snap_token);

                if (payButton && snapToken && typeof window.snap !== 'undefined') {
                    payButton.addEventListener('click', function (e) {
                        e.preventDefault();
                        window.snap.pay(snapToken, {
                            onSuccess: function () {
                                verifyForm.submit();
                            },
                            onPending: function () {
                                verifyForm.submit();
                            },
                            onError: function () {
                                if (typeof window.showParkAlert === 'function') {
                                    window.showParkAlert({
                                        icon: 'error',
                                        title: 'Pembayaran Gagal',
                                        text: 'Pembayaran mengalami kendala. Silakan coba kembali atau cek status pembayaran.',
                                    });
                                }
                            },
                            onClose: function () {
                                if (typeof window.showParkAlert === 'function') {
                                    window.showParkAlert({
                                        icon: 'info',
                                        title: 'Popup Ditutup',
                                        text: 'Anda menutup jendela pembayaran Midtrans. Jika sudah membayar, silakan klik "Saya Sudah Bayar (Verifikasi Server)".',
                                    });
                                }
                            }
                        });
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>
