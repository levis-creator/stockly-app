<?php

namespace App\Interfaces\Filament\Resources\DiscountRuleResource\Pages;

use App\Interfaces\Filament\Resources\DiscountRuleResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDiscountRule extends CreateRecord
{
    protected static string $resource = DiscountRuleResource::class;
}
