<?php

namespace App\Interfaces\Filament\Resources\StockMovementResource\Pages;

use App\Interfaces\Filament\Resources\StockMovementResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStockMovement extends ViewRecord
{
    protected static string $resource = StockMovementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No edit action for audit logs
        ];
    }
}
