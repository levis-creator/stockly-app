<?php

namespace App\Interfaces\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupplyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'unit' => $this->unit,
            'cost_price' => $this->cost_price,
            'quantity_on_hand' => $this->quantity_on_hand,
            'reorder_level' => $this->reorder_level,
            'is_active' => $this->is_active,
            'is_low_stock' => $this->isLowStock(),
            'supply_category' => $this->whenLoaded('supplyCategory', function () {
                return [
                    'id' => $this->supplyCategory->id,
                    'name' => $this->supplyCategory->name,
                    'description' => $this->supplyCategory->description,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
