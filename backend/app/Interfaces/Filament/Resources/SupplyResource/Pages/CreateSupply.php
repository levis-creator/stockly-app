<?php

namespace App\Interfaces\Filament\Resources\SupplyResource\Pages;

use App\Interfaces\Filament\Resources\SupplyResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSupply extends CreateRecord
{
    protected static string $resource = SupplyResource::class;
}
