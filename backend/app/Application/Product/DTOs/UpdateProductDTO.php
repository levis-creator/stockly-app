<?php

namespace App\Application\Product\DTOs;

class UpdateProductDTO
{
    public function __construct(
        public readonly ?string $sku = null,
        public readonly ?string $barcode = null,
        public readonly ?string $barcodeType = null,
        public readonly ?string $name = null,
        public readonly ?string $description = null,
        public readonly ?string $unit = null,
        public readonly ?string $taxCategoryId = null,
        public readonly ?string $productCategoryId = null,
        public readonly ?bool $isActive = null,
    ) {}

    public function toArray(): array
    {
        $data = [];
        
        if ($this->sku !== null) $data['sku'] = $this->sku;
        if ($this->barcode !== null) $data['barcode'] = $this->barcode;
        if ($this->barcodeType !== null) $data['barcode_type'] = $this->barcodeType;
        if ($this->name !== null) $data['name'] = $this->name;
        if ($this->description !== null) $data['description'] = $this->description;
        if ($this->unit !== null) $data['unit'] = $this->unit;
        if ($this->taxCategoryId !== null) $data['tax_category_id'] = $this->taxCategoryId;
        if ($this->productCategoryId !== null) $data['product_category_id'] = $this->productCategoryId;
        if ($this->isActive !== null) $data['is_active'] = $this->isActive;
        
        return $data;
    }
}
