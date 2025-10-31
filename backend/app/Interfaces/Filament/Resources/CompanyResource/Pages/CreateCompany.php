<?php

namespace App\Interfaces\Filament\Resources\CompanyResource\Pages;

use App\Interfaces\Filament\Resources\CompanyResource;
use App\Application\Company\Services\FeatureService;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCompany extends CreateRecord
{
    protected static string $resource = CompanyResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Set default feature values for new companies
        $data['features'] = [
            'pos' => true,
            'supplies' => true,
            'reports' => true,
            'barcode_scanning' => false,
        ];

        return $data;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set default feature values for new companies
        if (!isset($data['features'])) {
            $data['features'] = [
                'pos' => true,
                'supplies' => true,
                'reports' => true,
                'barcode_scanning' => false,
            ];
        }

        // Extract features data before creating
        $features = $data['features'] ?? [];
        unset($data['features']);

        // Store features data for after create
        $this->featuresData = $features;

        return $data;
    }

    protected function afterCreate(): void
    {
        // Save features after the company is created
        if (isset($this->featuresData)) {
            FeatureService::updateCompanyFeatures($this->record->id, $this->featuresData);
        } else {
            // Seed default features if no features were specified
            FeatureService::seedDefaultFeatures($this->record->id);
        }

        // Seed default roles for the company
        \App\Application\User\Services\PermissionService::seedDefaultRolesForCompany($this->record->id);
    }
}
