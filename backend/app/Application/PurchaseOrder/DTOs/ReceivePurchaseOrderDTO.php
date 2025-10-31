<?php

namespace App\Application\PurchaseOrder\DTOs;

class ReceivePurchaseOrderDTO
{
    public function __construct(
        public readonly string $purchaseOrderId,
        public readonly array $receivedItems,
        public readonly string $receivedBy,
    ) {}
}
