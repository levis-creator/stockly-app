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

class Promotion extends Model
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
        'discount_rule_ids',
        'applicable_products',
        'applicable_categories',
        'valid_from',
        'valid_to',
        'priority',
        'is_active',
    ];

    protected $casts = [
        'discount_rule_ids' => 'array',
        'applicable_products' => 'array',
        'applicable_categories' => 'array',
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

    public function getDiscountRules(): \Illuminate\Database\Eloquent\Collection
    {
        if (empty($this->discount_rule_ids)) {
            return collect();
        }

        return DiscountRule::whereIn('id', $this->discount_rule_ids)
            ->where('is_active', true)
            ->get();
    }
}
