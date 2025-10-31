<?php

namespace App\Interfaces\Filament\Resources\ActivityLogResource\Pages;

use App\Interfaces\Filament\Resources\ActivityLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewActivityLog extends ViewRecord
{
    protected static string $resource = ActivityLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No edit action for audit logs
        ];
    }
}
