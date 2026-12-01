<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'customer_name',
        'product_id',
        'discount_id',
        'order_type',
        'sales_channel',
        'visit_date',
        'quantity',
        'unit_price',
        'subtotal_amount',
        'discount_percentage',
        'discount_name',
        'discount_amount',
        'total_amount',
        'status',
        'served_by',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'subtotal_amount' => 'decimal:2',
            'discount_percentage' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class);
    }

    public function servedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'served_by');
    }

    public function isWalkIn(): bool
    {
        return $this->sales_channel === 'walk_in';
    }

    public function salesChannelLabel(): string
    {
        return $this->isWalkIn() ? 'Kasir Loket (Walk-In)' : 'Online (Midtrans)';
    }

    public function displayCustomerName(): string
    {
        return $this->customer_name ?: ($this->user?->name ?? 'Pengunjung');
    }

    public function schoolSubmission(): HasOne
    {
        return $this->hasOne(SchoolSubmission::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function eTicket(): HasOne
    {
        return $this->hasOne(ETicket::class);
    }

    public function canBePaid(): bool
    {
        if ($this->visit_date && $this->visit_date->isBefore(today())) {
            return false;
        }

        if ($this->order_type === 'general_ticket') {
            return $this->status === 'pending_payment';
        }

        if ($this->order_type === 'school_package') {
            return in_array($this->status, ['approved', 'pending_payment'], true);
        }

        return false;
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending_approval', 'approved', 'pending_payment'], true);
    }

    public function typeLabel(): string
    {
        return match ($this->order_type) {
            'general_ticket' => 'Tiket Umum',
            'school_package' => 'Paket Kunjungan Sekolah',
            default => $this->order_type,
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending_approval' => 'Menunggu Persetujuan Admin',
            'approved' => 'Disetujui (Siap Dibayar)',
            'rejected' => 'Pengajuan Ditolak',
            'pending_payment' => 'Menunggu Pembayaran',
            'paid' => 'Lunas',
            'expired' => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'pending_approval' => 'bg-amber-100 text-amber-800 border-amber-200',
            'approved' => 'bg-sky-100 text-sky-800 border-sky-200',
            'rejected' => 'bg-red-100 text-red-800 border-red-200',
            'pending_payment' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'paid' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'expired' => 'bg-gray-100 text-gray-700 border-gray-200',
            'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }

    public function formattedTotalAmount(): string
    {
        return 'Rp '.number_format((float) $this->total_amount, 0, ',', '.');
    }

    public function formattedUnitPrice(): string
    {
        return 'Rp '.number_format((float) $this->unit_price, 0, ',', '.');
    }

    public function hasDiscount(): bool
    {
        return (float) $this->discount_amount > 0;
    }

    public function formattedSubtotalAmount(): string
    {
        $subtotal = (float) $this->subtotal_amount > 0
            ? (float) $this->subtotal_amount
            : ((float) $this->unit_price * (int) $this->quantity);

        return 'Rp '.number_format($subtotal, 0, ',', '.');
    }

    public function formattedDiscountAmount(): string
    {
        return 'Rp '.number_format((float) $this->discount_amount, 0, ',', '.');
    }

    public function formattedDiscountPercentage(): string
    {
        return rtrim(rtrim(number_format((float) $this->discount_percentage, 2, '.', ''), '0'), '.');
    }
}
