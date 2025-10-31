<?php

namespace App\Interfaces\Filament\Resources\ProductResource\Pages;

use App\Interfaces\Filament\Resources\ProductResource;
use App\Domain\Product\Models\ProductVariant;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Arr;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Extract attribute_values from each variant and store them temporarily
        if (isset($data['variants'])) {
            foreach ($data['variants'] as $key => $variant) {
                if (isset($variant['attribute_values'])) {
                    // Store attribute values for after create
                    $this->variantAttributeValues[$key] = $variant['attribute_values'];
                    // Remove from data as it's not a direct field
                    unset($data['variants'][$key]['attribute_values']);
                }
                // Ensure company_id and unit are set from parent
                if (!isset($data['variants'][$key]['company_id'])) {
                    $data['variants'][$key]['company_id'] = $data['company_id'] ?? auth()->user()->company_id;
                }
                if (!isset($data['variants'][$key]['unit'])) {
                    $data['variants'][$key]['unit'] = $data['unit'] ?? 'piece';
                }
            }
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        // Sync attribute values for each variant
        if (isset($this->variantAttributeValues) && $this->record) {
            $variants = $this->record->variants()->orderBy('created_at')->get();
            $index = 0;
            
            foreach ($variants as $variant) {
                if (isset($this->variantAttributeValues[$index])) {
                    $attributeValueIds = $this->variantAttributeValues[$index];
                    $variant->attributeValues()->sync($attributeValueIds);
                    
                    // Regenerate name based on attributes
                    $variant->refresh();
                    $generatedName = $variant->generateNameFromAttributes();
                    if (empty($variant->name) || $variant->name === $variant->getOriginal('name')) {
                        $variant->update(['name' => $generatedName]);
                    }
                }
                $index++;
            }
        }
    }
}
