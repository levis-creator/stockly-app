<?php

namespace App\Domain\Branch\Enums;

enum BranchStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
