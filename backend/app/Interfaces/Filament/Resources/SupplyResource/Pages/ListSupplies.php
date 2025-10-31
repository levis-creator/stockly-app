<?php

namespace App\Interfaces\Filament\Resources\SupplyResource\Pages;

use App\Interfaces\Filament\Resources\SupplyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSupplies extends ListRecords
{
    protected static string $resource = SupplyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
