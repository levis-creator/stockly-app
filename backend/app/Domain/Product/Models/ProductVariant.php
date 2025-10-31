<?php

namespace App\Domain\Product\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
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
        'product_id',
        'company_id',
        'branch_id',
        'sku',
        'barcode',
        'name',
        'description',
        'unit',
        'tax_category_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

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

    public function attributeValues(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductAttributeValue::class,
            'product_variant_attribute_values',
            'product_variant_id',
            'product_attribute_value_id'
        )->withTimestamps();
    }

    public function branchPrices(): HasMany
    {
        return $this->hasMany(ProductVariantBranchPrice::class, 'product_variant_id');
    }

    /**
     * Generate variant name from product name and attribute values
     */
    public function generateNameFromAttributes(): string
    {
        $attributeValues = $this->attributeValues()
            ->with('productAttribute')
            ->get()
            ->sortBy(function ($value) {
                return $value->productAttribute->sort_order ?? 0;
            })
            ->pluck('value')
            ->implode(' ');

        // Load product if not already loaded
        if (!$this->relationLoaded('product')) {
            $this->load('product');
        }
        
        $baseName = $this->product->name ?? '';
        
        if (empty($attributeValues)) {
            return $baseName ?: 'Variant';
        }

        return $baseName . ' - ' . $attributeValues;
    }

    /**
     * Get the display name for the variant
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->name;
    }
}

