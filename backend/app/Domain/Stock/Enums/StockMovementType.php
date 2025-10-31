<?php

namespace App\Domain\Stock\Enums;

enum StockMovementType: string
{
    case ADDITION = 'addition';
    case SUBTRACTION = 'subtraction';
    case ADJUSTMENT = 'adjustment';
    case SALE = 'sale';
    case RETURN = 'return';
    case TRANSFER = 'transfer';
}
