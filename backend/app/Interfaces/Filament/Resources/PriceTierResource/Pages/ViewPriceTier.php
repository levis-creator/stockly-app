<?php

namespace App\Interfaces\Filament\Resources\PriceTierResource\Pages;

use App\Interfaces\Filament\Resources\PriceTierResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPriceTier extends ViewRecord
{
    protected static string $resource = PriceTierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
