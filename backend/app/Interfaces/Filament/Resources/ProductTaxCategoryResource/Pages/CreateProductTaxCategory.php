<?php

namespace App\Interfaces\Filament\Resources\ProductTaxCategoryResource\Pages;

use App\Interfaces\Filament\Resources\ProductTaxCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProductTaxCategory extends CreateRecord
{
    protected static string $resource = ProductTaxCategoryResource::class;
}
