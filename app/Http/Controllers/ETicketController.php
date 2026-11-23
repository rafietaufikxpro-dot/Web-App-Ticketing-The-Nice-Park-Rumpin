<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ETicketController extends Controller
{
    /**
     * Tampilkan E-Ticket untuk pesanan yang sudah lunas (dilindungi OrderPolicy).
     */
    public function show(Order $order): View|RedirectResponse
    {
        Gate::authorize('viewTicket', $order);

        $order->load(['user', 'product', 'schoolSubmission', 'eTicket']);

        if (! $order->isPaid() || ! $order->eTicket) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'E-Ticket belum tersedia. Pastikan pembayaran pesanan telah terverifikasi lunas.');
        }

        $qrCodeSvg = QrCode::format('svg')
            ->size(180)
            ->margin(1)
            ->generate($order->eTicket->qr_payload);

        return view('etickets.show', compact('order', 'qrCodeSvg'));
    }

    /**
     * Unduh E-Ticket dalam bentuk file PDF.
     */
    public function downloadPdf(Order $order): Response|RedirectResponse
    {
        Gate::authorize('viewTicket', $order);

        $order->load(['user', 'product', 'schoolSubmission', 'eTicket']);

        if (! $order->isPaid() || ! $order->eTicket) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'E-Ticket belum tersedia untuk diunduh.');
        }

        $qrCodeBase64 = base64_encode(
            (string) QrCode::format('svg')
                ->size(160)
                ->margin(1)
                ->generate($order->eTicket->qr_payload)
        );

        $pdf = Pdf::loadView('etickets.pdf', compact('order', 'qrCodeBase64'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('E-Ticket-' . $order->eTicket->ticket_code . '.pdf');
    }
}
