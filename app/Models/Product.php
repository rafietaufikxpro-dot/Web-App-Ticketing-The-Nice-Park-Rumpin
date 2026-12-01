<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'price',
        'discount_percentage',
        'min_participants',
        'max_participants',
        'description',
        'terms',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount_percentage' => 'decimal:2',
            'min_participants' => 'integer',
            'max_participants' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isSchoolPackage(): bool
    {
        return $this->type === 'school_package';
    }

    public function isGeneralTicket(): bool
    {
        return $this->type === 'general_ticket';
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'general_ticket' => 'Tiket Umum',
            'school_package' => 'Paket Kunjungan Sekolah',
            default => $this->type,
        };
    }

    public function hasDiscount(): bool
    {
        return (float) $this->discount_percentage > 0;
    }

    public function discountedPrice(): float
    {
        $price = (float) $this->price;
        if (! $this->hasDiscount()) {
            return $price;
        }

        return round($price * (1 - ((float) $this->discount_percentage / 100)), 2);
    }

    public function formattedPrice(): string
    {
        return 'Rp '.number_format((float) $this->price, 0, ',', '.');
    }

    public function formattedDiscountedPrice(): string
    {
        return 'Rp '.number_format($this->discountedPrice(), 0, ',', '.');
    }

    public function formattedDiscountPercentage(): string
    {
        return rtrim(rtrim(number_format((float) $this->discount_percentage, 2, '.', ''), '0'), '.');
    }

    public function imageUrl(): string
    {
        if (! empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }

            if (str_starts_with($this->image, 'images/')) {
                return asset($this->image);
            }

            return asset('storage/'.ltrim($this->image, '/'));
        }

        $nameLower = strtolower($this->name);

        if ($this->isGeneralTicket()) {
            $file = str_contains($nameLower, 'weekend') || str_contains($nameLower, 'libur')
                ? 'activity today.jpg'
                : 'the nice have.jpg';
        } else {
            $file = str_contains($nameLower, 'smp') || str_contains($nameLower, 'sma')
                ? 'diskon rombonagn sekolah.jpg'
                : 'eksporasi maksimal.jpg';
        }

        return asset('images/'.rawurlencode($file));
    }
}
