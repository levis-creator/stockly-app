<?php

namespace App\Policies;

use App\Domain\Product\Models\ProductCategory;
use App\Domain\User\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductCategoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view_product_categories');
    }

    public function view(User $user, ProductCategory $productCategory): bool
    {
        return $user->can('view_product_categories') &&
               $user->company_id === $productCategory->company_id;
    }

    public function create(User $user): bool
    {
        return $user->can('create_product_category');
    }

    public function update(User $user, ProductCategory $productCategory): bool
    {
        return $user->can('edit_product_category') &&
               $user->company_id === $productCategory->company_id;
    }

    public function delete(User $user, ProductCategory $productCategory): bool
    {
        return $user->can('delete_product_category') &&
               $user->company_id === $productCategory->company_id;
    }

    public function restore(User $user, ProductCategory $productCategory): bool
    {
        return $user->can('edit_product_category') &&
               $user->company_id === $productCategory->company_id;
    }

    public function forceDelete(User $user, ProductCategory $productCategory): bool
    {
        return $user->can('delete_product_category') &&
               $user->company_id === $productCategory->company_id;
    }
}


