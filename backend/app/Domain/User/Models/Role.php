<?php

namespace App\Domain\User\Models;

use App\Domain\Company\Models\Company;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use HasUuids;

    protected $fillable = [
        'name',
        'guard_name',
        'display_name',
        'description',
        'company_id',
    ];

    protected $casts = [
        'name' => 'string',
        'guard_name' => 'string',
        'display_name' => 'string',
        'description' => 'string',
        'company_id' => 'string',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        // Remove global scope to prevent infinite loops
        // Company scoping will be handled at the query level in resources
    }

    /**
     * Get the company that owns the role.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }


    /**
     * Scope a query to only include roles for a specific company.
     */
    public function scopeForCompany($query, string $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Check if this is a system role (not company-specific)
     */
    public function isSystemRole(): bool
    {
        return is_null($this->company_id);
    }

    /**
     * Check if this is a company role
     */
    public function isCompanyRole(): bool
    {
        return !is_null($this->company_id);
    }

    /**
     * Get default role names for a company
     */
    public static function getDefaultRoleNames(): array
    {
        return [
            'company_admin',
            'manager',
            'cashier',
            'inventory_staff',
            'accountant',
            'store_supervisor',
            'sales_staff',
            'stock_auditor',
            'supply_manager',
        ];
    }

    /**
     * Check if role name is a default role
     */
    public function isDefaultRole(): bool
    {
        return in_array($this->name, self::getDefaultRoleNames());
    }

    /**
     * Get the global company admin role
     */
    public static function getGlobalCompanyAdminRole(): ?self
    {
        return self::where('name', 'company_admin')
            ->where('company_id', null)
            ->where('guard_name', 'web')
            ->first();
    }

    /**
     * Get company-specific roles for a given company
     */
    public static function getCompanySpecificRoles(string $companyId): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('company_id', $companyId)
            ->where('guard_name', 'web')
            ->get();
    }

    /**
     * Get all available roles for a company (including global company_admin)
     */
    public static function getAllAvailableRoles(string $companyId): \Illuminate\Database\Eloquent\Collection
    {
        // Get global company admin role
        $globalAdminRole = self::getGlobalCompanyAdminRole();
        
        // Get company-specific roles
        $companyRoles = self::getCompanySpecificRoles($companyId);
        
        // Combine them
        $allRoles = collect();
        
        if ($globalAdminRole) {
            $allRoles->push($globalAdminRole);
        }
        
        return $allRoles->merge($companyRoles);
    }
}
