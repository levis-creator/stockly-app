<?php

namespace App\Interfaces\Filament\Resources\RoleResource\Pages;

use App\Application\User\Services\PermissionService;
use App\Interfaces\Filament\Resources\RoleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->visible(fn (): bool => !$this->record->isDefaultRole() && $this->record->users()->count() === 0),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load current permissions for the role with error handling
        try {
            $data['permissions'] = $this->record->permissions->pluck('name')->toArray();
        } catch (\Exception $e) {
            // Fallback to empty array if permission loading fails
            $data['permissions'] = [];
            \Log::warning('EditRole - Failed to load permissions for role ' . $this->record->id . ': ' . $e->getMessage());
        }
        
        // Debug: Log current permissions
        \Log::info('EditRole - Loading permissions for role ' . $this->record->id, [
            'permissions' => $data['permissions']
        ]);

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Store permissions data for after save
        $this->permissionsData = $data['permissions'] ?? [];
        
        // Debug: Log permissions being saved
        \Log::info('EditRole - Saving permissions for role ' . $this->record->id, [
            'permissions' => $this->permissionsData,
            'raw_data' => $data
        ]);
        
        // Remove permissions from data as we'll handle it separately
        unset($data['permissions']);

        return $data;
    }

    protected function afterSave(): void
    {
        // Sync permissions after role update
        if (isset($this->permissionsData)) {
            \Log::info('EditRole - Syncing permissions for role ' . $this->record->id, [
                'permissions' => $this->permissionsData
            ]);
            
            PermissionService::syncRolePermissions($this->record->id, $this->permissionsData);
            
            \Log::info('EditRole - Permissions synced successfully');
        } else {
            \Log::warning('EditRole - No permissions data found for role ' . $this->record->id);
        }
    }
}
