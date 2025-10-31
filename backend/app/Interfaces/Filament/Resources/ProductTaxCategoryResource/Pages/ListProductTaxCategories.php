<?php

namespace App\Interfaces\Filament\Resources\ProductTaxCategoryResource\Pages;

use App\Interfaces\Filament\Resources\ProductTaxCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProductTaxCategories extends ListRecords
{
    protected static string $resource = ProductTaxCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
