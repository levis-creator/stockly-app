<?php

namespace App\Interfaces\Filament\Resources\BranchStockResource\Pages;

use App\Interfaces\Filament\Resources\BranchStockResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewBranchStock extends ViewRecord
{
    protected static string $resource = BranchStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
