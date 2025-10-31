<?php

namespace App\Interfaces\Filament\Resources\UserResource\Pages;

use App\Interfaces\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Hash;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('reset_password')
                ->label('Reset Password')
                ->icon('heroicon-o-key')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Reset User Password')
                ->modalDescription(fn (): string => "Are you sure you want to reset the password for {$this->record->name}? A new temporary password will be generated and displayed once.")
                ->action(function () {
                    // Generate a secure random password
                    $newPassword = \Illuminate\Support\Str::random(12);
                    
                    // Update user password
                    $this->record->update([
                        'password' => Hash::make($newPassword),
                    ]);
                    
                    // Show notification with the new password
                    \Filament\Notifications\Notification::make()
                        ->title('Password Reset Successfully')
                        ->body("New password for {$this->record->name}: **{$newPassword}**\n\nPlease save this password securely. It will not be shown again.")
                        ->success()
                        ->persistent()
                        ->send();
                })
                ->visible(fn (): bool => auth()->user()->can('manage_users')),
            Actions\Action::make('sync_role')
                ->label('Sync Role')
                ->icon('heroicon-o-arrow-path')
                ->action(function () {
                    $this->record->syncEnumRoleWithSpatie();
                    $this->refreshFormData(['spatie_role_id']);
                })
                ->requiresConfirmation()
                ->modalDescription('This will sync the user\'s enum role with their spatie role assignment.')
                ->visible(fn (): bool => $this->record->role !== null),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ensure company_id is set for role filtering
        if ($this->record->company_id) {
            $data['company_id'] = $this->record->company_id;
        }

        return $data;
    }
}
