<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketVerificationController extends Controller
{
    /**
     * Halaman pencarian & verifikasi E-Ticket di loket masuk (Admin).
     */
    public function index(Request $request): View
    {
        $code = trim((string) $request->query('code', ''));
        $ticket = null;
        $searched = $code !== '';

        if ($searched) {
            $ticket = ETicket::with(['order.user', 'order.product', 'order.schoolSubmission'])
                ->where('ticket_code', $code)
                ->orWhereHas('order', fn ($q) => $q->where('order_code', $code))
                ->first();
        }

        $recentTickets = ETicket::with(['order.user', 'order.product', 'order.schoolSubmission'])
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('admin.tickets.verify', compact('code', 'ticket', 'searched', 'recentTickets'));
    }

    /**
     * Tandai E-Ticket sebagai sudah digunakan (Check-In di loket masuk).
     */
    public function checkIn(ETicket $eTicket): RedirectResponse
    {
        if ($eTicket->status === 'used') {
            return redirect()
                ->route('admin.tickets.verify', ['code' => $eTicket->ticket_code])
                ->with('error', 'E-Ticket ' . $eTicket->ticket_code . ' sudah pernah digunakan sebelumnya!');
        }

        if ($eTicket->status !== 'valid') {
            return redirect()
                ->route('admin.tickets.verify', ['code' => $eTicket->ticket_code])
                ->with('error', 'E-Ticket ' . $eTicket->ticket_code . ' tidak valid untuk check-in (Status: ' . $eTicket->statusLabel() . ').');
        }

        $eTicket->loadMissing('order');

        if ($eTicket->order && $eTicket->order->visit_date->isBefore(today())) {
            return redirect()
                ->route('admin.tickets.verify', ['code' => $eTicket->ticket_code])
                ->with('error', 'E-Ticket ' . $eTicket->ticket_code . ' sudah melewati tanggal kunjungan (' . $eTicket->order->visit_date->format('d F Y') . ') dan tidak dapat digunakan.');
        }

        $eTicket->update([
            'status' => 'used',
        ]);

        return redirect()
            ->route('admin.tickets.verify', ['code' => $eTicket->ticket_code])
            ->with('success', 'Check-In berhasil! E-Ticket ' . $eTicket->ticket_code . ' telah divalidasi dan ditandai sebagai Sudah Digunakan.');
    }
}
