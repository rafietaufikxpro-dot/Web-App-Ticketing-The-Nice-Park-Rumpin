<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengingat Kunjungan Hari Ini</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f5f7;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 12px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:580px;background-color:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e5e7eb;">
                    <tr>
                        <td style="background-color:#0b3b2c;padding:24px 28px;color:#ffffff;">
                            <div style="font-size:12px;font-weight:bold;color:#fcd34d;text-transform:uppercase;letter-spacing:1px;">Wisata The Nice Park Rumpin</div>
                            <h1 style="margin:6px 0 0;font-size:20px;line-height:1.3;">Pengingat Kunjungan Hari Ini</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px;font-size:14px;line-height:1.6;">
                            <p style="margin:0 0 14px;">Halo <strong>{{ $ticket->order->displayCustomerName() }}</strong>,</p>
                            <p style="margin:0 0 18px;">
                                Masa berlaku E-Ticket wisata Anda adalah <strong>HARI INI ({{ $ticket->order->visit_date->format('d F Y') }})</strong>.
                            </p>

                            <table width="100%" cellpadding="10" cellspacing="0" style="background-color:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;font-size:13px;margin-bottom:18px;">
                                <tr>
                                    <td style="color:#6b7280;width:42%;">Kode E-Ticket</td>
                                    <td style="font-weight:bold;color:#0b3b2c;font-family:monospace;font-size:15px;">{{ $ticket->ticket_code }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;border-top:1px solid #e5e7eb;">Kode Pesanan</td>
                                    <td style="font-weight:bold;border-top:1px solid #e5e7eb;">{{ $ticket->order->order_code }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;border-top:1px solid #e5e7eb;">Produk / Paket</td>
                                    <td style="font-weight:bold;border-top:1px solid #e5e7eb;">{{ $ticket->order->product?->name ?? 'Tiket Wisata' }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;border-top:1px solid #e5e7eb;">Jumlah</td>
                                    <td style="font-weight:bold;border-top:1px solid #e5e7eb;">{{ $ticket->order->quantity }} tiket/peserta</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;border-top:1px solid #e5e7eb;">Jam Operasional</td>
                                    <td style="font-weight:bold;border-top:1px solid #e5e7eb;">08.00 – 17.00 WIB</td>
                                </tr>
                            </table>

                            <div style="background-color:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 14px;border-radius:10px;font-size:13px;margin-bottom:20px;">
                                <strong>Penting:</strong> E-Ticket hanya berlaku hari ini dan akan <strong>HANGUS</strong> secara otomatis jika tidak digunakan hingga jam tutup loket.
                            </div>

                            <p style="margin:0 0 20px;text-align:center;">
                                <a href="{{ route('etickets.show', $ticket->order) }}"
                                   style="display:inline-block;background-color:#0b3b2c;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 22px;border-radius:10px;font-size:14px;">
                                    Lihat QR Code E-Ticket
                                </a>
                            </p>

                            <p style="margin:0;color:#6b7280;font-size:12px;">
                                Tunjukkan QR Code E-Ticket kepada petugas gerbang saat kedatangan. Sampai jumpa di The Nice Park Rumpin!
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
