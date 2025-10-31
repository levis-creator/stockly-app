<?php

namespace App\Domain\Product\Enums;

enum PriceType: string
{
    case STANDARD = 'standard';
    case SEASONAL = 'seasonal';
    case PROMOTIONAL = 'promotional';
    case CLEARANCE = 'clearance';
}
