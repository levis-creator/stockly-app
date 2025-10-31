<?php

namespace App\Interfaces\Filament\Resources\StockMovementResource\Pages;

use App\Interfaces\Filament\Resources\StockMovementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStockMovements extends ListRecords
{
    protected static string $resource = StockMovementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action for audit logs
        ];
    }
}
