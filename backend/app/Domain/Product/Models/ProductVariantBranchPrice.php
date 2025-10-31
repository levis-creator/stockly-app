<?php

namespace App\Domain\Product\Models;

use App\Domain\Branch\Models\Branch;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariantBranchPrice extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'product_variant_id',
        'branch_id',
        'selling_price',
        'cost_price',
        'effective_from',
        'price_type',
        'effective_to',
    ];

    protected $casts = [
        'selling_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'effective_from' => 'datetime',
        'effective_to' => 'datetime',
        'price_type' => \App\Domain\Product\Enums\PriceType::class,
    ];

    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}

