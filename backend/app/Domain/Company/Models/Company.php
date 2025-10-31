<?php

namespace App\Domain\Company\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductCategory;
use App\Domain\Product\Models\ProductTaxCategory;
use App\Domain\Sales\Models\Sale;
use App\Domain\Stock\Models\BranchStock;
use App\Domain\Supply\Models\Supply;
use App\Domain\Supply\Models\SupplyCategory;
use App\Domain\User\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'kra_pin',
        'address',
        'currency',
        'time_zone',
        'status',
        'logo_url',
    ];

    protected $casts = [
        'status' => \App\Domain\Company\Enums\CompanyStatus::class,
    ];

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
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

    public function productTaxCategories(): HasMany
    {
        return $this->hasMany(ProductTaxCategory::class);
    }

    public function productCategories(): HasMany
    {
        return $this->hasMany(ProductCategory::class);
    }

    public function supplyCategories(): HasMany
    {
        return $this->hasMany(SupplyCategory::class);
    }

    public function branchStocks(): HasMany
    {
        return $this->hasMany(BranchStock::class);
    }

    public function features(): HasMany
    {
        return $this->hasMany(CompanyFeature::class);
    }
}
