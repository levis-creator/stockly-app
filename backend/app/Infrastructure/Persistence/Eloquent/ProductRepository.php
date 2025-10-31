<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Product\Models\Product;
use App\Domain\Product\Repositories\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    public function findById(string $id): ?Product
    {
        return Product::with([
            'productCategory', 
            'branchPrices',
            'variants.attributeValues.productAttribute',
            'variants.branchPrices',
            'variants.product.productCategory'
        ])->find($id);
    }

    public function findAll(): Collection
    {
        return Product::with([
            'productCategory', 
            'branchPrices',
            'variants.attributeValues.productAttribute',
            'variants.branchPrices',
            'variants.product.productCategory'
        ])->get();
    }

    public function findByCompany(string $companyId): Collection
    {
        return Product::with([
            'productCategory', 
            'branchPrices',
            'variants.attributeValues.productAttribute',
            'variants.branchPrices',
            'variants.product.productCategory'
        ])
            ->where('company_id', $companyId)
            ->get();
    }

    public function findByBranch(string $branchId): Collection
    {
        return Product::with([
            'productCategory', 
            'branchPrices',
            'variants.attributeValues.productAttribute',
            'variants.branchPrices',
            'variants.product.productCategory'
        ])
            ->where('branch_id', $branchId)
            ->get();
    }

    public function findBySku(string $sku): ?Product
    {
        return Product::with([
            'productCategory', 
            'branchPrices',
            'variants.attributeValues.productAttribute',
            'variants.branchPrices',
            'variants.product.productCategory'
        ])
            ->where('sku', $sku)
            ->first();
    }

    public function findByBarcode(string $barcode): ?Product
    {
        return Product::with([
            'productCategory', 
            'branchPrices',
            'variants.attributeValues.productAttribute',
            'variants.branchPrices',
            'variants.product.productCategory'
        ])
            ->where('barcode', $barcode)
            ->first();
    }

    public function create(array $data): Product
    {
        $product = Product::create($data);
        // Reload with relationships
        return Product::with([
            'productCategory', 
            'branchPrices',
            'variants.attributeValues.productAttribute',
            'variants.branchPrices',
            'variants.product.productCategory'
        ])->find($product->id);
    }

    public function update(string $id, array $data): Product
    {
        $product = Product::find($id);
        $product->update($data);
        // Reload with relationships
        return Product::with([
            'productCategory', 
            'branchPrices',
            'variants.attributeValues.productAttribute',
            'variants.branchPrices',
            'variants.product.productCategory'
        ])->find($id);
    }

    public function delete(string $id): bool
    {
        $product = $this->findById($id);
        return $product ? $product->delete() : false;
    }

    public function search(string $query): Collection
    {
        return Product::with([
            'productCategory', 
            'branchPrices',
            'variants.attributeValues.productAttribute',
            'variants.branchPrices',
            'variants.product.productCategory'
        ])
            ->where('name', 'like', "%{$query}%")
            ->orWhere('sku', 'like', "%{$query}%")
            ->orWhere('barcode', 'like', "%{$query}%")
            ->get();
    }

    public function getLowStockProducts(string $companyId, float $threshold = 10): Collection
    {
        return Product::with([
            'productCategory', 
            'branchPrices',
            'variants.attributeValues.productAttribute',
            'variants.branchPrices',
            'variants.product.productCategory'
        ])
            ->whereHas('branchStocks', function ($query) use ($threshold) {
                $query->where('qty_on_hand', '<=', $threshold);
            })
            ->where('company_id', $companyId)
            ->get();
    }

    public function findVariantByBarcode(string $barcode): ?\App\Domain\Product\Models\ProductVariant
    {
        return \App\Domain\Product\Models\ProductVariant::with([
            'product.productCategory',
            'attributeValues.productAttribute',
            'branchPrices'
        ])
            ->where('barcode', $barcode)
            ->where('is_active', true)
            ->first();
    }
}
