<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>E-Ticket {{ $order->eTicket->ticket_code }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 12px;
            margin: 20px;
        }
        .ticket-box {
            border: 2px solid #047857;
            border-radius: 12px;
            overflow: hidden;
        }
        .header {
            background-color: #047857;
            color: #ffffff;
            padding: 18px 22px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #d1fae5;
        }
        .content {
            padding: 20px 22px;
        }
        .ticket-code {
            font-size: 20px;
            font-weight: bold;
            color: #047857;
            margin-bottom: 14px;
        }
        table.details {
            width: 100%;
            border-collapse: collapse;
        }
        table.details td {
            padding: 7px 4px;
            vertical-align: top;
            border-bottom: 1px solid #e2e8f0;
        }
        .label {
            color: #64748b;
            font-size: 11px;
            width: 38%;
        }
        .value {
            font-weight: bold;
            color: #0f172a;
        }
        .qr-section {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }
        .footer {
            background-color: #f1f5f9;
            padding: 12px 22px;
            font-size: 10px;
            color: #475569;
            border-top: 1px solid #cbd5e1;
        }
    </style>
</head>
<body>
    <div class="ticket-box">
        <div class="header">
            <h1>E-TICKET WISATA THE NICE PARK RUMPIN</h1>
            <p>Tiket Elektronik Resmi &bull; Status: {{ strtoupper($order->eTicket->statusLabel()) }}</p>
        </div>

        <div class="content">
            <div class="ticket-code">Kode Tiket: {{ $order->eTicket->ticket_code }}</div>

            <table class="details">
                <tr>
                    <td class="label">Kode Pesanan</td>
                    <td class="value">{{ $order->order_code }}</td>
                </tr>
                <tr>
                    <td class="label">Nama Produk / Paket</td>
                    <td class="value">{{ $order->product->name }} ({{ $order->typeLabel() }})</td>
                </tr>
                <tr>
                    <td class="label">Tanggal Kunjungan</td>
                    <td class="value">{{ $order->visit_date->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Jumlah Tiket / Peserta</td>
                    <td class="value">{{ $order->quantity }} {{ $order->order_type === 'general_ticket' ? 'Tiket' : 'Peserta' }}</td>
                </tr>
                <tr>
                    <td class="label">Nama Pemesan / Pengunjung</td>
                    <td class="value">
                        {{ $order->displayCustomerName() }}
                        @if(! $order->isWalkIn())
                            ({{ $order->user->email }})
                        @else
                            (Kasir Loket)
                        @endif
                    </td>
                </tr>
                @if($order->schoolSubmission)
                    <tr>
                        <td class="label">Nama Sekolah / Instansi</td>
                        <td class="value">{{ $order->schoolSubmission->school_name }}</td>
                    </tr>
                    <tr>
                        <td class="label">Penanggung Jawab (PIC)</td>
                        <td class="value">{{ $order->schoolSubmission->pic_name }} ({{ $order->schoolSubmission->pic_phone }})</td>
                    </tr>
                @endif
                @if($order->hasDiscount())
                    <tr>
                        <td class="label">Subtotal</td>
                        <td class="value">{{ $order->formattedSubtotalAmount() }}</td>
                    </tr>
                    <tr>
                        <td class="label">{{ $order->discount_name ?? 'Diskon' }} ({{ $order->formattedDiscountPercentage() }}%)</td>
                        <td class="value" style="color: #be123c;">- {{ $order->formattedDiscountAmount() }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="label">Total Pembayaran</td>
                    <td class="value">{{ $order->formattedTotalAmount() }} (LUNAS)</td>
                </tr>
                <tr>
                    <td class="label">Waktu Penerbitan</td>
                    <td class="value">{{ $order->eTicket->issued_at->format('d M Y, H:i') }} WIB</td>
                </tr>
            </table>

            <div class="qr-section">
                <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" alt="QR Code E-Ticket" width="150" height="150">
                <div style="margin-top: 8px; font-weight: bold;">{{ $order->eTicket->ticket_code }}</div>
                <div style="font-size: 10px; color: #64748b;">Tunjukkan QR Code ini kepada petugas loket masuk The Nice Park Rumpin</div>
            </div>
        </div>

        <div class="footer">
            Dokumen E-Ticket ini diterbitkan secara otomatis oleh sistem Web App Ticketing Wisata The Nice Park Rumpin setelah pembayaran terverifikasi lunas.
        </div>
    </div>
</body>
</html>
