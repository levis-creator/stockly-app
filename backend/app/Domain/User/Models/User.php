<?php

namespace App\Domain\User\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use App\Domain\User\Models\UserSetting;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids, SoftDeletes, HasRoles;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'branch_id',
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'phone',
        'avatar_url',
        'preferences',
        'last_login_at',
        'timezone',
        'language',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'role' => \App\Domain\User\Enums\UserRole::class,
        'preferences' => 'array',
        'last_login_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function settings()
    {
        return $this->hasMany(UserSetting::class);
    }

    /**
     * Override the default guard name for spatie permissions
     */
    public function getGuardName(): string
    {
        return 'web';
    }

    /**
     * Sync enum role with spatie role
     */
    public function syncEnumRoleWithSpatie(): void
    {
        if ($this->role && $this->company_id) {
            $roleName = $this->role->value;
            $spatieRole = \App\Domain\User\Models\Role::forCompany($this->company_id)
                ->where('name', $roleName)
                ->first();
            
            if ($spatieRole) {
                $this->syncRoles([$spatieRole]);
            }
        }
    }

    /**
     * Get the user's role name (from enum or spatie)
     */
    public function getRoleName(): ?string
    {
        // First try to get from spatie roles
        $spatieRole = $this->roles()->first();
        if ($spatieRole) {
            return $spatieRole->name;
        }

        // Fallback to enum role
        return $this->role?->value;
    }

    /**
     * Check if user has a specific role
     */
    public function hasRoleName(string $roleName): bool
    {
        // Check spatie roles first
        if ($this->hasRole($roleName)) {
            return true;
        }

        // Fallback to enum role
        return $this->role?->value === $roleName;
    }

    /**
     * Check if user can access a specific branch
     */
    public function canAccessBranch(?string $branchId): bool
    {
        // Super admins can access all branches
        if ($this->hasRole('super_admin')) {
            return true;
        }

        // If no branch specified, allow access
        if (!$branchId) {
            return true;
        }

        // Users can access their assigned branch or all branches if no branch assigned
        return !$this->branch_id || $this->branch_id === $branchId;
    }

    /**
     * Get accessible branch IDs for this user
     */
    public function getAccessibleBranchIds(): array
    {
        // Super admins can access all branches
        if ($this->hasRole('super_admin')) {
            return $this->company->branches()->pluck('id')->toArray();
        }

        // If user has no specific branch, they can access all company branches
        if (!$this->branch_id) {
            return $this->company->branches()->pluck('id')->toArray();
        }

        // Otherwise, only their assigned branch
        return [$this->branch_id];
    }

    /**
     * Check if user can access the Filament panel
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() !== 'admin') {
            return false;
        }
        
        // Check if user is active and has ACCESS_ADMIN permission
        return $this->is_active && $this->can('access_admin');
    }
}