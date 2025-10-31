<?php

namespace App\Domain\User\Enums;

enum UserRole: string
{
    case CASHIER = 'cashier';
    case MANAGER = 'manager';
    case ADMIN = 'admin';
}
