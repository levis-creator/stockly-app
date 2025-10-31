<?php

namespace App\Interfaces\Filament\Resources\RoleResource\Pages;

use App\Application\User\Services\PermissionService;
use App\Interfaces\Filament\Resources\RoleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Add company_id to the data if not already set (for non-super-admin users)
        if (!isset($data['company_id']) && auth()->user()->company_id) {
            $data['company_id'] = auth()->user()->company_id;
        }
        
        $data['guard_name'] = 'web';
        
        // Store permissions data for after create
        $this->permissionsData = $data['permissions'] ?? [];
        
        // Remove permissions from data as we'll handle it separately
        unset($data['permissions']);

        return $data;
    }

    protected function afterCreate(): void
    {
        // Sync permissions after role creation
        if (isset($this->permissionsData) && !empty($this->permissionsData)) {
            PermissionService::syncRolePermissions($this->record->id, $this->permissionsData);
        }
    }
}
