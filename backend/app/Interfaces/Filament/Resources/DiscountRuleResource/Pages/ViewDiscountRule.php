<?php

namespace App\Interfaces\Filament\Resources\DiscountRuleResource\Pages;

use App\Interfaces\Filament\Resources\DiscountRuleResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewDiscountRule extends ViewRecord
{
    protected static string $resource = DiscountRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
