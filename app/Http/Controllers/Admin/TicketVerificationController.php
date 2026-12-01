<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ETicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class TicketVerificationController extends Controller
{
    /**
     * Halaman pencarian & verifikasi E-Ticket di loket masuk (Admin & Petugas Loket).
     */
    public function index(Request $request): View
    {
        $code = trim((string) $request->query('code', ''));
        $ticket = null;
        $searched = $code !== '';

        if ($searched) {
            $ticket = ETicket::with(['order.user', 'order.product', 'order.schoolSubmission', 'checkedInByUser'])
                ->where('ticket_code', $code)
                ->orWhereHas('order', fn ($q) => $q->where('order_code', $code))
                ->first();
        }

        $recentTickets = ETicket::with(['order.user', 'order.product', 'order.schoolSubmission', 'checkedInByUser'])
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('admin.tickets.verify', compact('code', 'ticket', 'searched', 'recentTickets'));
    }

    /**
     * Tandai E-Ticket sebagai sudah digunakan (Check-In di loket masuk) & catat petugas.
     */
    public function checkIn(ETicket $eTicket): RedirectResponse
    {
        if ($eTicket->status === 'used') {
            return redirect()
                ->route('admin.tickets.verify', ['code' => $eTicket->ticket_code])
                ->with('error', 'E-Ticket '.$eTicket->ticket_code.' sudah pernah digunakan sebelumnya!');
        }

        if ($eTicket->status !== 'valid') {
            return redirect()
                ->route('admin.tickets.verify', ['code' => $eTicket->ticket_code])
                ->with('error', 'E-Ticket '.$eTicket->ticket_code.' tidak valid untuk check-in (Status: '.$eTicket->statusLabel().').');
        }

        $eTicket->loadMissing('order');

        if ($eTicket->order && $eTicket->order->visit_date->isBefore(today())) {
            return redirect()
                ->route('admin.tickets.verify', ['code' => $eTicket->ticket_code])
                ->with('error', 'E-Ticket '.$eTicket->ticket_code.' sudah melewati tanggal kunjungan ('.$eTicket->order->visit_date->format('d F Y').') dan tidak dapat digunakan.');
        }

        if ($eTicket->order && $eTicket->order->visit_date->isAfter(today())) {
            return redirect()
                ->route('admin.tickets.verify', ['code' => $eTicket->ticket_code])
                ->with('error', 'E-Ticket '.$eTicket->ticket_code.' belum berlaku hari ini. Jadwal kunjungan resmi adalah '.$eTicket->order->visit_date->format('d F Y').'.');
        }

        $eTicket->update([
            'status' => 'used',
            'checked_in_by' => auth()->id(),
            'checked_in_at' => now(),
        ]);

        ActivityLog::record(
            'ticket.checkin',
            "Memvalidasi Check-In E-Ticket {$eTicket->ticket_code} (Pesanan: {$eTicket->order?->order_code}, {$eTicket->order?->quantity} orang)",
            $eTicket
        );

        return redirect()
            ->route('admin.tickets.verify', ['code' => $eTicket->ticket_code])
            ->with('success', 'Check-In berhasil! E-Ticket '.$eTicket->ticket_code.' telah divalidasi dan ditandai sebagai Sudah Digunakan.');
    }

    /**
     * Kirim manual pengingat WhatsApp untuk semua E-Ticket yang berlaku hari ini.
     */
    public function sendReminders(): RedirectResponse
    {
        Artisan::call('tickets:send-visit-reminders');
        $output = trim(Artisan::output());

        ActivityLog::record(
            'ticket.reminders',
            'Menjalankan pengiriman notifikasi WA pengingat tiket hari ini: '.($output ?: 'Selesai')
        );

        return redirect()
            ->route('admin.tickets.verify')
            ->with('success', $output ?: 'Proses pengiriman pengingat WhatsApp tiket hari ini selesai.');
    }
}
