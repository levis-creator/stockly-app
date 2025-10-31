<?php

namespace App\Interfaces\Filament\Resources\BranchResource\Pages;

use App\Interfaces\Filament\Resources\BranchResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBranch extends CreateRecord
{
    protected static string $resource = BranchResource::class;
}
