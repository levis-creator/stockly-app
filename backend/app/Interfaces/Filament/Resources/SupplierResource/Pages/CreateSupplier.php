<?php

namespace App\Interfaces\Filament\Resources\SupplierResource\Pages;

use App\Interfaces\Filament\Resources\SupplierResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSupplier extends CreateRecord
{
    protected static string $resource = SupplierResource::class;
}
