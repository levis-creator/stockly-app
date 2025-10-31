<?php

namespace App\Domain\Product\Enums;

enum BarcodeType: string
{
    case CODE128 = 'code128';
    case EAN13 = 'ean13';
    case QR = 'qr';
}
