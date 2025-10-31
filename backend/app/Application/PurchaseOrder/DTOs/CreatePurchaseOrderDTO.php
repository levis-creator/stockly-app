<?php

namespace App\Application\PurchaseOrder\DTOs;

class CreatePurchaseOrderDTO
{
    public function __construct(
        public readonly string $companyId,
        public readonly ?string $branchId,
        public readonly string $supplierId,
        public readonly string $poNumber,
        public readonly string $orderDate,
        public readonly ?string $expectedDelivery,
        public readonly array $items,
        public readonly ?string $notes,
        public readonly string $createdBy,
    ) {}

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'branch_id' => $this->branchId,
            'supplier_id' => $this->supplierId,
            'po_number' => $this->poNumber,
            'order_date' => $this->orderDate,
            'expected_delivery' => $this->expectedDelivery,
            'notes' => $this->notes,
            'created_by' => $this->createdBy,
        ];
    }
}
