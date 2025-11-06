<?php

namespace App\Application\Company\Services;

use App\Domain\Company\Models\Company;

class CompanyIndustryResolver
{
    public static function resolve(Company $company): string
    {
        $industry = trim((string) ($company->industry ?? ''));
        if ($industry !== '') {
            return strtolower($industry);
        }
        // Fallback from env or default
        $env = strtolower((string) env('DEFAULT_INDUSTRY', 'supermarket'));
        return $env ?: 'supermarket';
    }
}








