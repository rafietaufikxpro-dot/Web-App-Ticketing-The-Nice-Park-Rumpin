<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'midtrans_transaction_id',
        'snap_token',
        'payment_type',
        'gross_amount',
        'transaction_status',
        'paid_at',
        'raw_response',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'raw_response' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function statusLabel(): string
    {
        return match ($this->transaction_status) {
            'pending' => 'Menunggu Pembayaran',
            'settlement', 'capture' => 'Berhasil (Settlement)',
            'expire' => 'Kedaluwarsa',
            'deny' => 'Ditolak',
            'cancel' => 'Dibatalkan',
            default => $this->transaction_status,
        };
    }
}
