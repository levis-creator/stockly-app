<?php

namespace App\Models;

use App\Domain\User\Models\User as DomainUser;

class User extends DomainUser
{
    // This class extends the Domain User model to maintain Laravel's default structure
    // while keeping our DDD architecture intact
}
