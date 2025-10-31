<?php

namespace App\Domain\Product\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use App\Domain\Sales\Models\SaleItem;
use App\Domain\Stock\Models\BranchStock;
use App\Domain\Stock\Models\StockMovement;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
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
        'sku',
        'barcode',
        'barcode_type',
        'name',
        'description',
        'unit',
        'tax_category_id',
        'product_category_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'barcode_type' => \App\Domain\Product\Enums\BarcodeType::class,
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function taxCategory(): BelongsTo
    {
        return $this->belongsTo(ProductTaxCategory::class, 'tax_category_id');
    }

    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function branchPrices(): HasMany
    {
        return $this->hasMany(ProductBranchPrice::class);
    }

    public function productPriceTiers(): HasMany
    {
        return $this->hasMany(ProductPriceTier::class);
    }

    public function branchStocks(): HasMany
    {
        return $this->hasMany(BranchStock::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function hasVariants(): bool
    {
        return $this->variants()->exists();
    }

    public function getMainImageAttribute(): ?ProductImage
    {
        return $this->images()->where('is_main', true)->first();
    }

    public function getCurrentPriceAttribute(): ?ProductBranchPrice
    {
        return $this->branchPrices()
            ->where('effective_from', '<=', now())
            ->orderBy('effective_from', 'desc')
            ->first();
    }
}
