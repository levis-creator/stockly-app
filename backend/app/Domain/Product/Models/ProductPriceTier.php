<?php

namespace App\Domain\Product\Models;

use App\Domain\Branch\Models\Branch;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPriceTier extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'product_id',
        'branch_id',
        'price_tier_id',
        'selling_price',
        'min_quantity',
        'effective_from',
        'effective_to',
        'is_active',
    ];

    protected $casts = [
        'selling_price' => 'decimal:2',
        'min_quantity' => 'decimal:2',
        'effective_from' => 'datetime',
        'effective_to' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function priceTier(): BelongsTo
    {
        return $this->belongsTo(PriceTier::class);
    }

    public function isEffective(): bool
    {
        $now = now();
        return $this->is_active 
            && $this->effective_from <= $now 
            && ($this->effective_to === null || $this->effective_to >= $now);
    }
}
