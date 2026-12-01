<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'percentage',
        'applicable_type',
        'min_quantity',
        'starts_at',
        'ends_at',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'min_quantity' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope: Diskon yang sedang aktif dan berada dalam periode waktu berlaku.
     */
    public function scopeCurrentlyActive(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now);
    }

    /**
     * Scope: Filter diskon yang berlaku untuk kategori produk tertentu.
     */
    public function scopeForProductType(Builder $query, string $productType): Builder
    {
        return $query->whereIn('applicable_type', ['all', $productType]);
    }

    /**
     * Cari semua promo aktif yang relevan untuk suatu produk.
     *
     * @return Collection<int, Discount>
     */
    public static function activeForProduct(Product $product): Collection
    {
        return static::currentlyActive()
            ->forProductType($product->type)
            ->orderByDesc('percentage')
            ->get();
    }

    /**
     * Tentukan diskon terbaik (terbesar) di server untuk produk dan jumlah tiket tertentu.
     * Membandingkan promo terjadwal aktif dengan diskon bawaan produk (jika ada).
     *
     * @return array{discount_id: ?int, discount_name: ?string, discount_percentage: float}
     */
    public static function resolveBestForOrder(Product $product, int $quantity): array
    {
        $bestScheduled = static::currentlyActive()
            ->forProductType($product->type)
            ->where('min_quantity', '<=', $quantity)
            ->orderByDesc('percentage')
            ->first();

        $productDiscount = (float) $product->discount_percentage;
        $scheduledDiscount = $bestScheduled ? (float) $bestScheduled->percentage : 0.0;

        if ($scheduledDiscount >= $productDiscount && $scheduledDiscount > 0 && $bestScheduled) {
            return [
                'discount_id' => $bestScheduled->id,
                'discount_name' => $bestScheduled->name,
                'discount_percentage' => $scheduledDiscount,
            ];
        }

        if ($productDiscount > 0) {
            return [
                'discount_id' => null,
                'discount_name' => 'Diskon Produk',
                'discount_percentage' => $productDiscount,
            ];
        }

        return [
            'discount_id' => null,
            'discount_name' => null,
            'discount_percentage' => 0.0,
        ];
    }

    public function applicableTypeLabel(): string
    {
        return match ($this->applicable_type) {
            'all' => 'Semua Produk',
            'general_ticket' => 'Khusus Tiket Umum',
            'school_package' => 'Khusus Paket Sekolah',
            default => $this->applicable_type,
        };
    }

    public function statusKey(): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        if ($this->starts_at->isFuture()) {
            return 'scheduled';
        }

        if ($this->ends_at->isPast()) {
            return 'expired';
        }

        return 'active';
    }

    public function statusLabel(): string
    {
        return match ($this->statusKey()) {
            'active' => 'Sedang Berlangsung',
            'scheduled' => 'Terjadwal',
            'expired' => 'Berakhir',
            default => 'Nonaktif',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->statusKey()) {
            'active' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'scheduled' => 'bg-sky-100 text-sky-800 border-sky-200',
            'expired' => 'bg-stone-200 text-stone-700 border-stone-300',
            default => 'bg-rose-100 text-rose-700 border-rose-200',
        };
    }

    public function formattedPercentage(): string
    {
        return rtrim(rtrim(number_format((float) $this->percentage, 2, '.', ''), '0'), '.').'%';
    }
}
