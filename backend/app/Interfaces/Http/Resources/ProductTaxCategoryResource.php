<?php

namespace App\Interfaces\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductTaxCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'code' => $this->code,
            'rate_percent' => $this->rate_percent,
            'description' => $this->description,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Relationships
            'company' => new CompanyResource($this->whenLoaded('company')),
            'products_count' => $this->when($this->products_count !== null, $this->products_count),
            'products' => ProductResource::collection($this->whenLoaded('products')),
        ];
    }
}

