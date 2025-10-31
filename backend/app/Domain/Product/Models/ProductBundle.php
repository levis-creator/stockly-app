<?php

namespace App\Domain\Product\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductBundle extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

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
        'name',
        'description',
        'bundle_price',
        'valid_from',
        'valid_to',
        'is_active',
    ];

    protected $casts = [
        'bundle_price' => 'decimal:2',
        'valid_from' => 'datetime',
        'valid_to' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function bundleItems(): HasMany
    {
        return $this->hasMany(BundleItem::class);
    }

    public function isActive(): bool
    {
        $now = now();
        return $this->is_active 
            && $this->valid_from <= $now 
            && ($this->valid_to === null || $this->valid_to >= $now);
    }

    public function calculateSavings(): float
    {
        $totalIndividualPrice = $this->bundleItems->sum(function ($item) {
            return $item->product->branchPrices()
                ->where('branch_id', $this->branch_id)
                ->where('effective_from', '<=', now())
                ->orderBy('effective_from', 'desc')
                ->first()?->selling_price * $item->quantity ?? 0;
        });

        return $totalIndividualPrice - $this->bundle_price;
    }
}
