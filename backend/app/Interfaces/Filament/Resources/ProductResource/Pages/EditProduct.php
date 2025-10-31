<?php

namespace App\Interfaces\Filament\Resources\ProductResource\Pages;

use App\Interfaces\Filament\Resources\ProductResource;
use App\Domain\Product\Models\ProductVariant;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load attribute values for each variant
        if ($this->record && isset($data['variants'])) {
            foreach ($data['variants'] as $key => $variant) {
                if (isset($variant['id'])) {
                    $variantModel = ProductVariant::find($variant['id']);
                    if ($variantModel) {
                        $data['variants'][$key]['attribute_values'] = $variantModel->attributeValues()->pluck('id')->toArray();
                    }
                }
            }
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Extract attribute_values from each variant and store them temporarily
        if (isset($data['variants'])) {
            foreach ($data['variants'] as $key => $variant) {
                if (isset($variant['attribute_values'])) {
                    // Store attribute values for after save
                    if (!isset($this->variantAttributeValues)) {
                        $this->variantAttributeValues = [];
                    }
                    $variantId = $variant['id'] ?? $variant['uuid'] ?? null;
                    $this->variantAttributeValues[$variantId ?? $key] = $variant['attribute_values'];
                    // Remove from data as it's not a direct field
                    unset($data['variants'][$key]['attribute_values']);
                }
                // Ensure company_id and unit are set from parent
                if (!isset($data['variants'][$key]['company_id'])) {
                    $data['variants'][$key]['company_id'] = $data['company_id'] ?? $this->record->company_id;
                }
                if (!isset($data['variants'][$key]['unit'])) {
                    $data['variants'][$key]['unit'] = $data['unit'] ?? $this->record->unit;
                }
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        // Sync attribute values for each variant
        if (isset($this->variantAttributeValues) && $this->record) {
            $variants = $this->record->variants()->get();
            
            foreach ($variants as $variant) {
                $key = $variant->id;
                // Also check by index for new variants
                if (!isset($this->variantAttributeValues[$key])) {
                    // Try to find by matching UUID or index
                    foreach ($this->variantAttributeValues as $variantKey => $attributeValues) {
                        if (is_string($variantKey) && $variantKey === $variant->id) {
                            $key = $variantKey;
                            break;
                        }
                    }
                }
                
                if (isset($this->variantAttributeValues[$key])) {
                    $attributeValueIds = $this->variantAttributeValues[$key];
                    $variant->attributeValues()->sync($attributeValueIds);
                    
                    // Regenerate name based on attributes
                    $variant->refresh();
                    $variant->update(['name' => $variant->generateNameFromAttributes()]);
                }
            }
        }
    }
}
