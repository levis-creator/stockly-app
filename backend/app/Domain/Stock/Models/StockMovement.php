<?php

namespace App\Domain\Stock\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Product\Models\Product;
use App\Domain\Supply\Models\Supply;
use App\Domain\User\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasFactory, HasUuids;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Domain\Scopes\StockMovementCompanyScope);
    }

    protected $fillable = [
        'product_id',
        'supply_id',
        'branch_id',
        'type',
        'quantity',
        'previous_qty',
        'new_qty',
        'user_id',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'previous_qty' => 'decimal:2',
        'new_qty' => 'decimal:2',
        'type' => \App\Domain\Stock\Enums\StockMovementType::class,
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supply(): BelongsTo
    {
        return $this->belongsTo(Supply::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getItemAttribute()
    {
        return $this->product ?? $this->supply;
    }
}
