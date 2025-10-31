<?php

namespace App\Domain\Discount\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscountRule extends Model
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
        'type',
        'value',
        'min_quantity',
        'min_amount',
        'max_usage_per_customer',
        'total_usage_limit',
        'current_usage',
        'valid_from',
        'valid_to',
        'is_stackable',
        'priority',
        'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_quantity' => 'decimal:2',
        'min_amount' => 'decimal:2',
        'valid_from' => 'datetime',
        'valid_to' => 'datetime',
        'is_stackable' => 'boolean',
        'is_active' => 'boolean',
        'type' => \App\Domain\Discount\Enums\DiscountType::class,
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function discountApplications(): HasMany
    {
        return $this->hasMany(DiscountApplication::class);
    }

    public function isActive(): bool
    {
        $now = now();
        return $this->is_active 
            && $this->valid_from <= $now 
            && ($this->valid_to === null || $this->valid_to >= $now);
    }

    public function canBeUsed(): bool
    {
        return $this->isActive() 
            && ($this->total_usage_limit === null || $this->current_usage < $this->total_usage_limit);
    }

    public function incrementUsage(): void
    {
        $this->increment('current_usage');
    }
}
