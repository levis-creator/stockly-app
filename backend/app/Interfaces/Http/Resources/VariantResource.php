<?php

namespace App\Interfaces\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VariantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sku' => $this->sku,
            'barcode' => $this->barcode,
            'name' => $this->name,
            'description' => $this->description,
            'unit' => $this->unit,
            'is_active' => $this->is_active,
            'parent_product' => $this->whenLoaded('product', function () {
                $productData = [
                    'id' => $this->product->id,
                    'name' => $this->product->name,
                ];
                
                // Check if productCategory is loaded on the product
                if ($this->product->relationLoaded('productCategory') && $this->product->productCategory) {
                    $productData['product_category'] = [
                        'id' => $this->product->productCategory->id,
                        'name' => $this->product->productCategory->name,
                        'description' => $this->product->productCategory->description,
                    ];
                }
                
                return $productData;
            }),
            'attribute_values' => $this->whenLoaded('attributeValues', function () {
                return $this->attributeValues->map(function ($attrValue) {
                    return [
                        'attribute_id' => $attrValue->productAttribute->id ?? null,
                        'attribute_name' => $attrValue->productAttribute->display_name ?? $attrValue->productAttribute->name ?? '',
                        'value' => $attrValue->value,
                    ];
                })->sortBy(function ($attr) {
                    return $attr['attribute_name'];
                })->values();
            }),
            'current_price' => $this->whenLoaded('branchPrices', function () {
                $now = now();
                $currentPrice = $this->branchPrices
                    ->filter(function ($price) use ($now) {
                        return $price->effective_from <= $now &&
                               ($price->effective_to === null || $price->effective_to >= $now);
                    })
                    ->sortByDesc('effective_from')
                    ->first();
                
                return $currentPrice ? [
                    'selling_price' => $currentPrice->selling_price,
                    'cost_price' => $currentPrice->cost_price,
                    'effective_from' => $currentPrice->effective_from,
                ] : null;
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

