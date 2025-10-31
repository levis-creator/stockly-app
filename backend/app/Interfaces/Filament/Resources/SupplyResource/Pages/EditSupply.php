<?php

namespace App\Interfaces\Filament\Resources\SupplyResource\Pages;

use App\Interfaces\Filament\Resources\SupplyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSupply extends EditRecord
{
    protected static string $resource = SupplyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
