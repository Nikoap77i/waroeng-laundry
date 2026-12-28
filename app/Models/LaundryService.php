<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaundryService extends Model
{
    public const PRICING_PER_KG = 'per_kg';
    public const PRICING_PER_USE = 'per_use';
    public const PRICING_PER_ITEM = 'per_item';

    public const PRICING_TYPES = [
        self::PRICING_PER_KG,
        self::PRICING_PER_USE,
        self::PRICING_PER_ITEM,
    ];

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'unit',
        'estimated_time',
        'status',
        'is_featured',
        'pricing_type',
        'extra_kg_price',
        'max_weight',
        'package_weight',
        'package_price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'status' => 'boolean',
            'is_featured' => 'boolean',
            'extra_kg_price' => 'decimal:2',
            'max_weight' => 'decimal:2',
            'package_weight' => 'integer',
            'package_price' => 'decimal:2',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function isPerKg(): bool
    {
        return $this->pricing_type === self::PRICING_PER_KG;
    }

    public function isSelfService(): bool
    {
        return $this->pricing_type === self::PRICING_PER_USE;
    }

    public function isAddon(): bool
    {
        return (bool) ($this->category?->is_addon);
    }

    public function calculateBilledWeight(float $rawWeight): int
    {
        return max(3, (int) floor($rawWeight + 0.5));
    }

    public function calculatePrice(float $quantity): float
    {
        if (! $this->isPerKg()) {
            return round((float) $this->price * max(1, (int) round($quantity)), 2);
        }

        $billed = $this->calculateBilledWeight($quantity);
        $basePrice = (float) $this->price;
        $extraKg = (float) ($this->extra_kg_price ?? 0);

        if ($this->package_weight && $this->package_price !== null) {
            if ($billed <= $this->package_weight) {
                return round(min($basePrice + ($billed - 3) * $extraKg, (float) $this->package_price), 2);
            }

            return round((float) $this->package_price + ($billed - $this->package_weight) * $extraKg, 2);
        }

        return round($basePrice + ($billed - 3) * $extraKg, 2);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'laundry_service_id');
    }
}
