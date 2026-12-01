<?php

namespace App\Mail;

use App\Models\ETicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VisitDayReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ETicket $ticket) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pengingat Kunjungan Hari Ini — E-Ticket '.$this->ticket->ticket_code.' (The Nice Park Rumpin)',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.visit-day-reminder',
        );
    }
}
