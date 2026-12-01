<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ETicket extends Model
{
    use HasFactory;

    protected $table = 'e_tickets';

    protected $fillable = [
        'order_id',
        'ticket_code',
        'qr_payload',
        'issued_at',
        'status',
        'checked_in_by',
        'checked_in_at',
        'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function checkedInByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function isExpired(): bool
    {
        return $this->status === 'valid'
            && $this->order !== null
            && $this->order->visit_date !== null
            && $this->order->visit_date->isBefore(today());
    }

    public function statusLabel(): string
    {
        if ($this->isExpired()) {
            return 'Hangus / Kedaluwarsa';
        }

        return match ($this->status) {
            'valid' => 'Aktif / Berlaku',
            'used' => 'Sudah Digunakan',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }
}
