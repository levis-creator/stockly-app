<?php

namespace App\Application\Discount\DTOs;

class ApplyDiscountDTO
{
    public function __construct(
        public readonly array $cartItems,
        public readonly array $discountIds,
        public readonly ?string $customerId = null,
    ) {}
}
