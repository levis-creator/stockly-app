<?php

namespace App\Interfaces\Filament\Resources\PurchaseOrderResource\Pages;

use App\Interfaces\Filament\Resources\PurchaseOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePurchaseOrder extends CreateRecord
{
    protected static string $resource = PurchaseOrderResource::class;
}
