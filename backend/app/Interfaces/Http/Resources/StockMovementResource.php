<?php

namespace App\Interfaces\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockMovementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'supply_id' => $this->supply_id,
            'branch_id' => $this->branch_id,
            'type' => $this->type->value,
            'quantity' => (float) $this->quantity,
            'previous_qty' => (float) $this->previous_qty,
            'new_qty' => (float) $this->new_qty,
            'user_id' => $this->user_id,
            'product' => $this->whenLoaded('product', function () {
                return [
                    'id' => $this->product->id,
                    'sku' => $this->product->sku,
                    'name' => $this->product->name,
                    'unit' => $this->product->unit,
                ];
            }),
            'branch' => $this->whenLoaded('branch', function () {
                return [
                    'id' => $this->branch->id,
                    'name' => $this->branch->name,
                    'location' => $this->branch->location,
                ];
            }),
            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ];
            }),
            'supply' => $this->whenLoaded('supply', function () {
                return [
                    'id' => $this->supply->id,
                    'quantity' => $this->supply->quantity,
                    'unit_cost' => $this->supply->unit_cost,
                ];
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}

