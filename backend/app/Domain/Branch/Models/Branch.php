<?php

namespace App\Domain\Branch\Models;

use App\Domain\Company\Models\Company;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductBranchPrice;
use App\Domain\Sales\Models\Sale;
use App\Domain\Stock\Models\BranchStock;
use App\Domain\Stock\Models\StockMovement;
use App\Domain\Supply\Models\Supply;
use App\Domain\User\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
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
        'name',
        'location',
        'status',
    ];

    protected $casts = [
        'status' => \App\Domain\Branch\Enums\BranchStatus::class,
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function supplies(): HasMany
    {
        return $this->hasMany(Supply::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function branchStocks(): HasMany
    {
        return $this->hasMany(BranchStock::class);
    }

    public function productBranchPrices(): HasMany
    {
        return $this->hasMany(ProductBranchPrice::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
