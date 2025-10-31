<?php

namespace App\Interfaces\Filament\Resources\CompanyResource\Pages;

use App\Interfaces\Filament\Resources\CompanyResource;
use App\Application\Company\Services\FeatureService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompany extends EditRecord
{
    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load current feature values into the form
        $data['features'] = [
            'pos' => FeatureService::isFeatureEnabled($this->record->id, FeatureService::FEATURE_POS),
            'supplies' => FeatureService::isFeatureEnabled($this->record->id, FeatureService::FEATURE_SUPPLIES),
            'reports' => FeatureService::isFeatureEnabled($this->record->id, FeatureService::FEATURE_REPORTS),
            'barcode_scanning' => FeatureService::isFeatureEnabled($this->record->id, FeatureService::FEATURE_BARCODE_SCANNING),
        ];

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Extract features data before saving
        $features = $data['features'] ?? [];
        unset($data['features']);

        // Store features data for after save
        $this->featuresData = $features;

        return $data;
    }

    protected function afterSave(): void
    {
        // Save features after the company is saved
        if (isset($this->featuresData)) {
            FeatureService::updateCompanyFeatures($this->record->id, $this->featuresData);
        }
    }
}
