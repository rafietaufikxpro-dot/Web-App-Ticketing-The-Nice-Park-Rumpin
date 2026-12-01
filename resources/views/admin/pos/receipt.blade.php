<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Kasir — {{ $order->order_code }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            @page {
                margin: 4mm;
            }
            body {
                background: #ffffff !important;
            }
        }
    </style>
</head>
<body class="bg-stone-100 min-h-screen py-6 px-4 font-mono text-stone-900">
    <!-- Action Bar (Hidden on Print) -->
    <div class="max-w-[320px] mx-auto mb-4 flex items-center justify-between gap-2 print:hidden font-sans">
        <a href="{{ route('admin.pos.index') }}" class="px-3.5 py-2 rounded-xl bg-white border border-stone-300 text-stone-700 hover:bg-stone-50 text-xs font-bold transition">
            &larr; Kembali ke POS
        </a>
        <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-[#0b3b2c] hover:bg-[#082d21] text-white text-xs font-bold shadow-sm transition">
            Cetak Struk Thermal
        </button>
    </div>

    <!-- Thermal Receipt Paper (80mm / 58mm friendly) -->
    <div class="max-w-[320px] mx-auto bg-white border border-stone-300 rounded-xl shadow-sm p-5 text-[12px] leading-snug print:border-0 print:shadow-none print:p-0">
        <!-- Header -->
        <div class="text-center pb-3 border-b border-dashed border-stone-400">
            <div class="font-extrabold text-sm tracking-wide uppercase">THE NICE PARK RUMPIN</div>
            <div class="text-[10px] text-stone-600 mt-0.5">Playland &amp; Mini Zoo • Bogor</div>
            <div class="text-[10px] text-stone-600">WA Reservasi: 0817806040</div>
        </div>

        <!-- Meta -->
        <div class="py-3 border-b border-dashed border-stone-400 space-y-1 text-[11px]">
            <div class="flex justify-between">
                <span class="text-stone-500">No. Struk</span>
                <span class="font-bold">{{ $order->order_code }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-500">Tanggal</span>
                <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-500">Kasir</span>
                <span>{{ $order->servedByUser?->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-500">Pengunjung</span>
                <span class="font-bold text-right">{{ $order->displayCustomerName() }}</span>
            </div>
        </div>

        <!-- Items -->
        <div class="py-3 border-b border-dashed border-stone-400 space-y-2">
            <div>
                <div class="font-bold">{{ $order->product->name }}</div>
                <div class="flex justify-between text-[11px] text-stone-700 mt-0.5">
                    <span>{{ $order->quantity }} x {{ $order->formattedUnitPrice() }}</span>
                    <span class="font-bold">{{ $order->formattedSubtotalAmount() }}</span>
                </div>
            </div>

            @if($order->hasDiscount())
                <div class="flex justify-between text-[11px] text-rose-700">
                    <span>{{ $order->discount_name ?? 'Diskon' }} ({{ $order->formattedDiscountPercentage() }}%)</span>
                    <span>- {{ $order->formattedDiscountAmount() }}</span>
                </div>
            @endif
        </div>

        <!-- Total & Payment -->
        <div class="py-3 border-b border-dashed border-stone-400 space-y-1">
            <div class="flex justify-between items-center text-sm font-extrabold">
                <span>TOTAL BAYAR</span>
                <span>{{ $order->formattedTotalAmount() }}</span>
            </div>
            <div class="flex justify-between text-[11px] text-stone-600">
                <span>Metode</span>
                <span>{{ $order->latestPayment?->payment_type === 'walk_in_qris' ? 'QRIS Loket' : 'Tunai (Cash)' }}</span>
            </div>
            <div class="flex justify-between text-[11px] text-stone-600">
                <span>Status</span>
                <span class="font-bold">LUNAS</span>
            </div>
        </div>

        <!-- QR Code E-Ticket -->
        @if($order->eTicket && $qrCodeSvg)
            <div class="py-4 text-center border-b border-dashed border-stone-400">
                <div class="inline-block p-2 bg-white border border-stone-200 rounded-lg">
                    {!! $qrCodeSvg !!}
                </div>
                <div class="font-bold text-xs mt-2">{{ $order->eTicket->ticket_code }}</div>
                <div class="text-[10px] text-stone-600 mt-0.5">
                    Status Tiket: <strong>{{ strtoupper($order->eTicket->statusLabel()) }}</strong>
                </div>
            </div>
        @endif

        <!-- Footer -->
        <div class="pt-3 text-center text-[10px] text-stone-600 space-y-0.5">
            <div class="font-bold text-stone-800">Terima Kasih Atas Kunjungan Anda!</div>
            <div>Tiket berlaku pada tanggal {{ $order->visit_date->format('d/m/Y') }}.</div>
            <div>IG: @theniceparkrumpin</div>
        </div>
    </div>
</body>
</html>
