<?php

namespace App\Domain\Supply\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use App\Domain\Stock\Models\StockMovement;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supply extends Model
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
        'supply_category_id',
        'name',
        'description',
        'unit',
        'cost_price',
        'quantity_on_hand',
        'reorder_level',
        'is_active',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'quantity_on_hand' => 'decimal:2',
        'reorder_level' => 'decimal:2',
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

    public function supplyCategory(): BelongsTo
    {
        return $this->belongsTo(SupplyCategory::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLowStock(): bool
    {
        return $this->quantity_on_hand <= $this->reorder_level;
    }
}
