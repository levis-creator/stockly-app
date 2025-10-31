<?php

namespace App\Interfaces\Filament\Resources\UserResource\Pages;

use App\Application\User\Services\PermissionService;
use App\Interfaces\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Add company_id to the data if not already set (for non-super-admin users)
        if (!isset($data['company_id']) && auth()->user()->company_id) {
            $data['company_id'] = auth()->user()->company_id;
        }

        // Remove spatie_role_id from data as we'll handle it separately
        $spatieRoleId = $data['spatie_role_id'] ?? null;
        unset($data['spatie_role_id']);

        return $data;
    }

    protected function afterCreate(): void
    {
        // Assign spatie role if selected
        $spatieRoleId = $this->data['spatie_role_id'] ?? null;
        if ($spatieRoleId && $this->record->company_id) {
            // Check for both company-specific and global roles
            $role = \App\Domain\User\Models\Role::where('id', $spatieRoleId)
                ->where(function ($q) use ($spatieRoleId) {
                    $q->where('company_id', $this->record->company_id)
                      ->orWhere(function ($subQ) {
                          $subQ->whereNull('company_id')
                               ->where('name', 'company_admin');
                      });
                })
                ->first();
            
            if ($role) {
                $this->record->syncRoles([$role]);
            }
        }

        // Sync enum role with spatie role if both are set
        if ($this->record->role && $this->record->company_id) {
            $this->record->syncEnumRoleWithSpatie();
        }
    }
}
