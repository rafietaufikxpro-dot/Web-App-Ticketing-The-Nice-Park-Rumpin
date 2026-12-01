<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Wisata The Nice Park Rumpin</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #0f172a;
            margin: 18px;
        }
        .header {
            border-bottom: 2px solid #0f5132;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #0f5132;
        }
        .header p {
            margin: 4px 0 0;
            color: #475569;
            font-size: 10px;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .summary-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            background-color: #f8fafc;
        }
        .summary-label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
        }
        table.data th {
            background-color: #0f5132;
            color: #ffffff;
            text-align: left;
            padding: 7px 6px;
            font-size: 10px;
        }
        table.data td {
            border-bottom: 1px solid #e2e8f0;
            padding: 6px;
            font-size: 10px;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 18px;
            font-size: 9px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENJUALAN &amp; REKAP KUNJUNGAN — WISATA THE NICE PARK RUMPIN</h1>
        <p>
            Periode: <strong>{{ $filters['start_date'] }}</strong> s.d. <strong>{{ $filters['end_date'] }}</strong>
            &bull; Kategori: <strong>{{ $filters['type'] === 'general_ticket' ? 'Tiket Umum' : ($filters['type'] === 'school_package' ? 'Paket Kunjungan Sekolah' : 'Semua Kategori') }}</strong>
            &bull; Dicetak: {{ now()->format('d M Y, H:i') }} WIB
        </p>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Transaksi Lunas</div>
                <div class="summary-value">{{ $summary['total_orders'] }} Transaksi</div>
            </td>
            <td>
                <div class="summary-label">Tiket Umum / Paket Sekolah</div>
                <div class="summary-value">{{ $summary['general_orders'] }} / {{ $summary['school_orders'] }}</div>
            </td>
            <td>
                <div class="summary-label">Total Pengunjung / Peserta</div>
                <div class="summary-value">{{ number_format($summary['total_visitors'], 0, ',', '.') }} Orang</div>
            </td>
            <td>
                <div class="summary-label">Total Pendapatan Terverifikasi</div>
                <div class="summary-value" style="color: #0f5132;">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pesanan</th>
                <th>Tgl Transaksi</th>
                <th>Tgl Kunjungan</th>
                <th>Pelanggan / Sekolah</th>
                <th>Produk / Paket</th>
                <th class="text-right">Jumlah</th>
                <th class="text-right">Total (Rp)</th>
                <th>E-Ticket</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $order->order_code }}</strong>
                        <br><span style="font-size: 9px; color: #475569;">{{ $order->salesChannelLabel() }}</span>
                    </td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td>{{ $order->visit_date->format('d/m/Y') }}</td>
                    <td>
                        {{ $order->displayCustomerName() }}
                        @if($order->schoolSubmission)
                            <br><span style="color: #9a3412;">{{ $order->schoolSubmission->school_name }}</span>
                        @endif
                    </td>
                    <td>{{ $order->product->name }}</td>
                    <td class="text-right">{{ $order->quantity }}</td>
                    <td class="text-right"><strong>{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong></td>
                    <td>{{ $order->eTicket?->ticket_code ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 14px; color: #64748b;">
                        Tidak ada transaksi lunas pada periode yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen dihasilkan otomatis oleh Sistem Web App Ticketing — Wisata The Nice Park Rumpin.
    </div>
</body>
</html>
