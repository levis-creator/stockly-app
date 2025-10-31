<?php

namespace App\Interfaces\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sku' => $this->sku,
            'barcode' => $this->barcode,
            'barcode_type' => $this->barcode_type,
            'name' => $this->name,
            'description' => $this->description,
            'unit' => $this->unit,
            'is_active' => $this->is_active,
            'product_category' => $this->whenLoaded('productCategory', function () {
                return [
                    'id' => $this->productCategory->id,
                    'name' => $this->productCategory->name,
                    'description' => $this->productCategory->description,
                ];
            }),
            'tax_category' => $this->whenLoaded('taxCategory', function () {
                return [
                    'id' => $this->taxCategory->id,
                    'code' => $this->taxCategory->code,
                    'rate_percent' => $this->taxCategory->rate_percent,
                    'description' => $this->taxCategory->description,
                ];
            }),
            'images' => $this->whenLoaded('images', function () {
                return $this->images->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'url' => asset('storage/' . $image->url),
                        'is_main' => $image->is_main,
                    ];
                });
            }),
            'current_price' => $this->whenLoaded('branchPrices', function () {
                $currentPrice = $this->branchPrices
                    ->where('effective_from', '<=', now())
                    ->sortByDesc('effective_from')
                    ->first();
                
                return $currentPrice ? [
                    'selling_price' => $currentPrice->selling_price,
                    'cost_price' => $currentPrice->cost_price,
                    'effective_from' => $currentPrice->effective_from,
                ] : null;
            }),
            'stock' => $this->whenLoaded('branchStocks', function () {
                return $this->branchStocks->map(function ($stock) {
                    return [
                        'branch_id' => $stock->branch_id,
                        'qty_on_hand' => $stock->qty_on_hand,
                        'qty_reserved' => $stock->qty_reserved,
                        'available_qty' => $stock->available_qty,
                        'average_cost' => $stock->average_cost,
                    ];
                });
            }),
            'has_variants' => $this->whenLoaded('variants', function () {
                return $this->variants->isNotEmpty();
            }, $this->hasVariants()),
            'variants' => $this->whenLoaded('variants', function () {
                return VariantResource::collection($this->variants);
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
