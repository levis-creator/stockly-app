<?php

namespace App\Application\Product\DTOs;

class CreateProductDTO
{
    public function __construct(
        public readonly string $companyId,
        public readonly ?string $branchId,
        public readonly string $sku,
        public readonly ?string $barcode,
        public readonly ?string $barcodeType,
        public readonly string $name,
        public readonly ?string $description,
        public readonly string $unit,
        public readonly ?string $taxCategoryId,
        public readonly ?string $productCategoryId,
        public readonly bool $isActive = true,
    ) {}

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'branch_id' => $this->branchId,
            'sku' => $this->sku,
            'barcode' => $this->barcode,
            'barcode_type' => $this->barcodeType,
            'name' => $this->name,
            'description' => $this->description,
            'unit' => $this->unit,
            'tax_category_id' => $this->taxCategoryId,
            'product_category_id' => $this->productCategoryId,
            'is_active' => $this->isActive,
        ];
    }
}
