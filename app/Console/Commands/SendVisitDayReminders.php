<?php

namespace App\Console\Commands;

use App\Mail\VisitDayReminderMail;
use App\Models\ETicket;
use App\Services\FonnteWhatsAppService;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendVisitDayReminders extends Command
{
    protected $signature = 'tickets:send-visit-reminders';

    protected $description = 'Kirim notifikasi WhatsApp & Email pengingat bahwa masa berlaku E-Ticket adalah hari ini dan akan hangus jika tidak digunakan.';

    public function handle(FonnteWhatsAppService $whatsApp): int
    {
        $tickets = ETicket::with(['order.user', 'order.product', 'order.schoolSubmission'])
            ->where('status', 'valid')
            ->whereNull('reminder_sent_at')
            ->whereHas('order', function ($query) {
                $query->where('status', 'paid')
                    ->where('sales_channel', 'online')
                    ->whereDate('visit_date', today());
            })
            ->get();

        $waSentCount = 0;
        $emailSentCount = 0;

        foreach ($tickets as $ticket) {
            $order = $ticket->order;
            $phone = $order->schoolSubmission?->pic_phone ?: $order->user?->phone;
            $email = $order->user?->email;
            $sentAny = false;

            if ($phone) {
                $customerName = $order->displayCustomerName();
                $visitDate = $order->visit_date->format('d F Y');
                $productName = $order->product?->name ?? 'Tiket Wisata';

                $message = "*PENGINGAT KUNJUNGAN — WISATA THE NICE PARK RUMPIN*\n\n"
                    ."Halo *{$customerName}*,\n"
                    ."Tiket wisata Anda berlaku *HARI INI ({$visitDate})*.\n\n"
                    ."• Kode E-Ticket: *{$ticket->ticket_code}*\n"
                    ."• Kode Pesanan: {$order->order_code}\n"
                    ."• Produk: {$productName}\n"
                    ."• Jumlah: {$order->quantity} tiket/peserta\n"
                    ."• Jam Operasional: 08.00 – 17.00 WIB\n\n"
                    ."⚠️ *Penting:* E-Ticket hanya berlaku hari ini dan akan *HANGUS* secara otomatis jika tidak digunakan hingga jam tutup loket.\n\n"
                    .'Tunjukkan QR Code E-Ticket kepada petugas gerbang saat kedatangan. Sampai jumpa di The Nice Park Rumpin!';

                if ($whatsApp->send($phone, $message)) {
                    $waSentCount++;
                    $sentAny = true;
                }
            }

            if ($email && ! str_starts_with($email, 'wa.')) {
                try {
                    Mail::to($email)->send(new VisitDayReminderMail($ticket));
                    $emailSentCount++;
                    $sentAny = true;
                } catch (Exception $e) {
                    Log::warning('Gagal mengirim Email pengingat ke '.$email.': '.$e->getMessage());
                }
            }

            if ($sentAny) {
                $ticket->update(['reminder_sent_at' => now()]);
            }
        }

        $this->info("Berhasil mengirim {$waSentCount} pengingat WhatsApp dan {$emailSentCount} pengingat Email untuk tiket hari ini.");

        return self::SUCCESS;
    }
}
