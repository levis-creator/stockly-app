<?php

namespace App\Domain\Discount\Enums;

enum DiscountType: string
{
    case PERCENTAGE = 'percentage';
    case FIXED = 'fixed';
    case BUNDLE = 'bundle';
}
