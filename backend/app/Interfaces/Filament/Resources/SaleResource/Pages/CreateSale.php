<?php

namespace App\Interfaces\Filament\Resources\SaleResource\Pages;

use App\Interfaces\Filament\Resources\SaleResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;
}
