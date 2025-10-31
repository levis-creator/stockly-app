<?php

namespace App\Interfaces\Filament\Resources\PriceTierResource\Pages;

use App\Interfaces\Filament\Resources\PriceTierResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePriceTier extends CreateRecord
{
    protected static string $resource = PriceTierResource::class;
}
