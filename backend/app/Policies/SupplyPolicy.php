<?php

namespace App\Policies;

use App\Domain\Supply\Models\Supply;
use App\Domain\User\Models\Permission;
use App\Domain\User\Models\User;
use Illuminate\Auth\Access\Response;

class SupplyPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::VIEW_SUPPLIES);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Supply $supply): bool
    {
        return $user->can(Permission::VIEW_SUPPLIES);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(Permission::CREATE_SUPPLY);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Supply $supply): bool
    {
        return $user->can(Permission::EDIT_SUPPLY);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Supply $supply): bool
    {
        return $user->can(Permission::DELETE_SUPPLY);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Supply $supply): bool
    {
        return $user->can(Permission::EDIT_SUPPLY);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Supply $supply): bool
    {
        return $user->can(Permission::DELETE_SUPPLY);
    }
}
