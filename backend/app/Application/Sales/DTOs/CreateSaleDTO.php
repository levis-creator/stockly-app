<?php

namespace App\Application\Sales\DTOs;

class CreateSaleDTO
{
    public function __construct(
        public readonly string $companyId,
        public readonly ?string $branchId,
        public readonly string $userId,
        public readonly array $items,
        public readonly float $discount = 0,
        public readonly float $taxAmount = 0,
        public readonly string $status = 'completed',
    ) {}

    public function getTotalAmount(): float
    {
        $subtotal = array_sum(array_map(fn($item) => $item['total_price'], $this->items));
        return $subtotal - $this->discount + $this->taxAmount;
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'branch_id' => $this->branchId,
            'user_id' => $this->userId,
            'total_amount' => $this->getTotalAmount(),
            'discount' => $this->discount,
            'tax_amount' => $this->taxAmount,
            'status' => $this->status,
        ];
    }
}
