<?php

namespace App\Domain\Observers;

use App\Domain\Company\Models\Company;
use App\Application\User\Services\PermissionService;
use Illuminate\Support\Facades\Log;

class CompanyObserver
{
    /**
     * Handle the Company "created" event.
     */
    public function created(Company $company): void
    {
        // Skip if this is the System company (to avoid seeding roles for it)
        if ($company->name === 'System') {
            return;
        }

        try {
            // Ensure permissions exist first
            PermissionService::seedDefaultPermissions();

            // Seed default roles for the company
            PermissionService::seedDefaultRolesForCompany($company->id);

            Log::info('Default roles seeded for company', [
                'company_id' => $company->id,
                'company_name' => $company->name,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to seed default roles for company', [
                'company_id' => $company->id,
                'company_name' => $company->name,
                'error' => $e->getMessage(),
            ]);

            // Don't throw exception to prevent company creation from failing
            // Roles can be seeded manually later if needed
        }
    }
}
