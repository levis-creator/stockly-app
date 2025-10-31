<?php

namespace App\Interfaces\Filament\Resources\BranchStockResource\Pages;

use App\Interfaces\Filament\Resources\BranchStockResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBranchStock extends CreateRecord
{
    protected static string $resource = BranchStockResource::class;
}
