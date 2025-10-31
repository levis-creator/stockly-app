<?php

namespace App\Policies;

use App\Domain\Product\Models\ProductTaxCategory;
use App\Domain\User\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductTaxCategoryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_product_tax_categories');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ProductTaxCategory $productTaxCategory): bool
    {
        return $user->can('view_product_tax_categories') && 
               $user->company_id === $productTaxCategory->company_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_product_tax_category');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ProductTaxCategory $productTaxCategory): bool
    {
        return $user->can('edit_product_tax_category') && 
               $user->company_id === $productTaxCategory->company_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ProductTaxCategory $productTaxCategory): bool
    {
        return $user->can('delete_product_tax_category') && 
               $user->company_id === $productTaxCategory->company_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ProductTaxCategory $productTaxCategory): bool
    {
        return $user->can('edit_product_tax_category') && 
               $user->company_id === $productTaxCategory->company_id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ProductTaxCategory $productTaxCategory): bool
    {
        return $user->can('delete_product_tax_category') && 
               $user->company_id === $productTaxCategory->company_id;
    }
}

