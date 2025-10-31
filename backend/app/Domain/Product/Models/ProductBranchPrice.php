<?php

namespace App\Domain\Product\Models;

use App\Domain\Branch\Models\Branch;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductBranchPrice extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'product_id',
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

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
