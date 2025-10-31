<?php

namespace App\Domain\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class CompanyScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // Skip scope for admin-related models
        if ($this->isAdminModel($model)) {
            return;
        }
        
        // Skip scope for admin guard (superadmins)
        if (Auth::guard('admin')->check()) {
            return;
        }
        
        // Skip scope if model doesn't have company_id field
        if (!in_array('company_id', $model->getFillable()) && !$model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'company_id')) {
            return;
        }
        
        // Skip scope if user has VIEW_ALL_DATA or VIEW_COMPANY_DATA permission (with safety check)
        if (Auth::check()) {
            try {
                $user = Auth::user();
                if ($user && method_exists($user, 'can') && ($user->can('view_all_data') || $user->can('view_company_data'))) {
                    return;
                }
            } catch (\Exception $e) {
                // If permission check fails, continue with scoping
            }
        }
        
        // Apply scope for regular users (web guard)
        if (Auth::check() && Auth::user()->company_id) {
            $builder->where('company_id', Auth::user()->company_id);
        }
    }
    
    /**
     * Check if the model is admin-related and should skip scoping
     */
    private function isAdminModel(Model $model): bool
    {
        $adminModels = [
            \App\Domain\ActivityLog\Models\ActivityLog::class,
            \App\Domain\User\Models\User::class, // Exclude User model to prevent circular dependency during auth
        ];
        
        return in_array(get_class($model), $adminModels);
    }
}
