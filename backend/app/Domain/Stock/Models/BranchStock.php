<?php

namespace App\Domain\Stock\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use App\Domain\Product\Models\Product;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BranchStock extends Model
{
    use HasFactory, HasUuids;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Domain\Scopes\CompanyScope);
    }

    protected $fillable = [
        'company_id',
        'branch_id',
        'product_id',
        'qty_on_hand',
        'qty_reserved',
        'average_cost',
    ];

    protected $casts = [
        'qty_on_hand' => 'decimal:2',
        'qty_reserved' => 'decimal:2',
        'average_cost' => 'decimal:2',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getAvailableQtyAttribute(): float
    {
        return $this->qty_on_hand - $this->qty_reserved;
    }

    public function isLowStock(float $threshold = 10): bool
    {
        return $this->qty_on_hand <= $threshold;
    }

    /**
     * Calculate weighted average cost when receiving new stock
     */
    public function calculateWeightedAverageCost(float $newQuantity, float $newCost): float
    {
        if ($this->qty_on_hand <= 0) {
            return $newCost;
        }

        $totalCost = ($this->qty_on_hand * $this->average_cost) + ($newQuantity * $newCost);
        $totalQuantity = $this->qty_on_hand + $newQuantity;

        return $totalCost / $totalQuantity;
    }

    /**
     * Update average cost after receiving stock
     */
    public function updateAverageCost(float $receivedQuantity, float $unitCost): void
    {
        $newAverageCost = $this->calculateWeightedAverageCost($receivedQuantity, $unitCost);
        $this->update(['average_cost' => $newAverageCost]);
    }
}
