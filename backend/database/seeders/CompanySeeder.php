<?php

namespace Database\Seeders;

use App\Domain\Company\Models\Company;
use App\Domain\Branch\Models\Branch;
use App\Domain\User\Models\User;
use App\Domain\User\Models\Role;
use App\Domain\User\Models\Permission;
use App\Application\User\Services\PermissionService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating companies with admin users and roles...');

        // Ensure permissions exist first
        PermissionService::seedDefaultPermissions();

        $companies = [
            [
                'name' => 'TechCorp Solutions',
                'kra_pin' => 'A123456789B',
                'address' => '123 Tech Street, Nairobi, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'branches' => [
                    ['name' => 'Head Office', 'location' => 'Nairobi CBD'],
                    ['name' => 'Westlands Branch', 'location' => 'Westlands, Nairobi'],
                ],
                'admin' => [
                    'name' => 'John Tech Admin',
                    'email' => 'admin@techcorp.com',
                    'password' => 'TechAdmin123!',
                ],
                'users' => [
                    [
                        'name' => 'Sarah Manager',
                        'email' => 'manager@techcorp.com',
                        'password' => 'Manager123!',
                        'role' => 'manager',
                        'spatie_role' => 'manager',
                    ],
                    [
                        'name' => 'Mike Cashier',
                        'email' => 'cashier@techcorp.com',
                        'password' => 'Cashier123!',
                        'role' => 'cashier',
                        'spatie_role' => 'cashier',
                    ],
                    [
                        'name' => 'Lisa Inventory',
                        'email' => 'inventory@techcorp.com',
                        'password' => 'Inventory123!',
                        'role' => 'manager',
                        'spatie_role' => 'inventory_staff',
                    ],
                ],
            ],
            [
                'name' => 'RetailMax Ltd',
                'kra_pin' => 'B234567890C',
                'address' => '456 Retail Avenue, Mombasa, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'branches' => [
                    ['name' => 'Main Store', 'location' => 'Mombasa CBD'],
                    ['name' => 'Nyali Branch', 'location' => 'Nyali, Mombasa'],
                ],
                'admin' => [
                    'name' => 'Ahmed Retail Admin',
                    'email' => 'admin@retailmax.com',
                    'password' => 'RetailAdmin123!',
                ],
                'users' => [
                    [
                        'name' => 'Fatma Manager',
                        'email' => 'manager@retailmax.com',
                        'password' => 'Manager123!',
                        'role' => 'manager',
                        'spatie_role' => 'manager',
                    ],
                    [
                        'name' => 'Omar Cashier',
                        'email' => 'cashier@retailmax.com',
                        'password' => 'Cashier123!',
                        'role' => 'cashier',
                        'spatie_role' => 'cashier',
                    ],
                ],
            ],
            [
                'name' => 'Fashion Forward',
                'kra_pin' => 'C345678901D',
                'address' => '789 Fashion Plaza, Kisumu, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'branches' => [
                    ['name' => 'Downtown Store', 'location' => 'Kisumu CBD'],
                ],
                'admin' => [
                    'name' => 'Grace Fashion Admin',
                    'email' => 'admin@fashionforward.com',
                    'password' => 'FashionAdmin123!',
                ],
                'users' => [
                    [
                        'name' => 'Peter Manager',
                        'email' => 'manager@fashionforward.com',
                        'password' => 'Manager123!',
                        'role' => 'manager',
                        'spatie_role' => 'manager',
                    ],
                    [
                        'name' => 'Mary Cashier',
                        'email' => 'cashier@fashionforward.com',
                        'password' => 'Cashier123!',
                        'role' => 'cashier',
                        'spatie_role' => 'cashier',
                    ],
                ],
            ],
            [
                'name' => 'ElectroWorld',
                'kra_pin' => 'D456789012E',
                'address' => '321 Electronics Street, Nakuru, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'branches' => [
                    ['name' => 'Central Store', 'location' => 'Nakuru CBD'],
                    ['name' => 'Rongai Branch', 'location' => 'Rongai, Nakuru'],
                ],
                'admin' => [
                    'name' => 'David Electro Admin',
                    'email' => 'admin@electroworld.com',
                    'password' => 'ElectroAdmin123!',
                ],
                'users' => [
                    [
                        'name' => 'James Manager',
                        'email' => 'manager@electroworld.com',
                        'password' => 'Manager123!',
                        'role' => 'manager',
                        'spatie_role' => 'manager',
                    ],
                    [
                        'name' => 'Susan Cashier',
                        'email' => 'cashier@electroworld.com',
                        'password' => 'Cashier123!',
                        'role' => 'cashier',
                        'spatie_role' => 'cashier',
                    ],
                    [
                        'name' => 'Robert Inventory',
                        'email' => 'inventory@electroworld.com',
                        'password' => 'Inventory123!',
                        'role' => 'manager',
                        'spatie_role' => 'inventory_staff',
                    ],
                ],
            ],
            [
                'name' => 'FoodMart Chain',
                'kra_pin' => 'E567890123F',
                'address' => '654 Food Court, Eldoret, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'branches' => [
                    ['name' => 'Main Branch', 'location' => 'Eldoret CBD'],
                    ['name' => 'Langas Branch', 'location' => 'Langas, Eldoret'],
                ],
                'admin' => [
                    'name' => 'Jane Food Admin',
                    'email' => 'admin@foodmart.com',
                    'password' => 'FoodAdmin123!',
                ],
                'users' => [
                    [
                        'name' => 'Brian Manager',
                        'email' => 'manager@foodmart.com',
                        'password' => 'Manager123!',
                        'role' => 'manager',
                        'spatie_role' => 'manager',
                    ],
                    [
                        'name' => 'Nancy Cashier',
                        'email' => 'cashier@foodmart.com',
                        'password' => 'Cashier123!',
                        'role' => 'cashier',
                        'spatie_role' => 'cashier',
                    ],
                ],
            ],
            [
                'name' => 'SportsZone',
                'kra_pin' => 'F678901234G',
                'address' => '987 Sports Complex, Thika, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'branches' => [
                    ['name' => 'Main Store', 'location' => 'Thika CBD'],
                ],
                'admin' => [
                    'name' => 'Kevin Sports Admin',
                    'email' => 'admin@sportszone.com',
                    'password' => 'SportsAdmin123!',
                ],
                'users' => [
                    [
                        'name' => 'Alex Manager',
                        'email' => 'manager@sportszone.com',
                        'password' => 'Manager123!',
                        'role' => 'manager',
                        'spatie_role' => 'manager',
                    ],
                    [
                        'name' => 'Emma Cashier',
                        'email' => 'cashier@sportszone.com',
                        'password' => 'Cashier123!',
                        'role' => 'cashier',
                        'spatie_role' => 'cashier',
                    ],
                ],
            ],
            [
                'name' => 'BookHaven',
                'kra_pin' => 'G789012345H',
                'address' => '147 Library Street, Meru, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'branches' => [
                    ['name' => 'Central Store', 'location' => 'Meru CBD'],
                ],
                'admin' => [
                    'name' => 'Ruth Book Admin',
                    'email' => 'admin@bookhaven.com',
                    'password' => 'BookAdmin123!',
                ],
                'users' => [
                    [
                        'name' => 'Daniel Manager',
                        'email' => 'manager@bookhaven.com',
                        'password' => 'Manager123!',
                        'role' => 'manager',
                        'spatie_role' => 'manager',
                    ],
                    [
                        'name' => 'Patricia Cashier',
                        'email' => 'cashier@bookhaven.com',
                        'password' => 'Cashier123!',
                        'role' => 'cashier',
                        'spatie_role' => 'cashier',
                    ],
                ],
            ],
            [
                'name' => 'HomeDecor Plus',
                'kra_pin' => 'H890123456I',
                'address' => '258 Decor Avenue, Kakamega, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'branches' => [
                    ['name' => 'Main Store', 'location' => 'Kakamega CBD'],
                    ['name' => 'Mumias Branch', 'location' => 'Mumias, Kakamega'],
                ],
                'admin' => [
                    'name' => 'Samuel Decor Admin',
                    'email' => 'admin@homedecor.com',
                    'password' => 'DecorAdmin123!',
                ],
                'users' => [
                    [
                        'name' => 'Christine Manager',
                        'email' => 'manager@homedecor.com',
                        'password' => 'Manager123!',
                        'role' => 'manager',
                        'spatie_role' => 'manager',
                    ],
                    [
                        'name' => 'Victor Cashier',
                        'email' => 'cashier@homedecor.com',
                        'password' => 'Cashier123!',
                        'role' => 'cashier',
                        'spatie_role' => 'cashier',
                    ],
                    [
                        'name' => 'Irene Inventory',
                        'email' => 'inventory@homedecor.com',
                        'password' => 'Inventory123!',
                        'role' => 'manager',
                        'spatie_role' => 'inventory_staff',
                    ],
                ],
            ],
            [
                'name' => 'AutoParts Central',
                'kra_pin' => 'I901234567J',
                'address' => '369 Auto Street, Machakos, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'branches' => [
                    ['name' => 'Main Store', 'location' => 'Machakos CBD'],
                ],
                'admin' => [
                    'name' => 'Wilson Auto Admin',
                    'email' => 'admin@autoparts.com',
                    'password' => 'AutoAdmin123!',
                ],
                'users' => [
                    [
                        'name' => 'Monica Manager',
                        'email' => 'manager@autoparts.com',
                        'password' => 'Manager123!',
                        'role' => 'manager',
                        'spatie_role' => 'manager',
                    ],
                    [
                        'name' => 'Paul Cashier',
                        'email' => 'cashier@autoparts.com',
                        'password' => 'Cashier123!',
                        'role' => 'cashier',
                        'spatie_role' => 'cashier',
                    ],
                ],
            ],
            [
                'name' => 'PharmaCare',
                'kra_pin' => 'J012345678K',
                'address' => '741 Health Plaza, Nyeri, Kenya',
                'currency' => 'KES',
                'time_zone' => 'Africa/Nairobi',
                'branches' => [
                    ['name' => 'Main Pharmacy', 'location' => 'Nyeri CBD'],
                    ['name' => 'Othaya Branch', 'location' => 'Othaya, Nyeri'],
                ],
                'admin' => [
                    'name' => 'Dr. Anne Pharma Admin',
                    'email' => 'admin@pharmacare.com',
                    'password' => 'PharmaAdmin123!',
                ],
                'users' => [
                    [
                        'name' => 'Dr. Mark Manager',
                        'email' => 'manager@pharmacare.com',
                        'password' => 'Manager123!',
                        'role' => 'manager',
                        'spatie_role' => 'manager',
                    ],
                    [
                        'name' => 'Lucy Cashier',
                        'email' => 'cashier@pharmacare.com',
                        'password' => 'Cashier123!',
                        'role' => 'cashier',
                        'spatie_role' => 'cashier',
                    ],
                    [
                        'name' => 'Dr. Steve Inventory',
                        'email' => 'inventory@pharmacare.com',
                        'password' => 'Inventory123!',
                        'role' => 'manager',
                        'spatie_role' => 'inventory_staff',
                    ],
                ],
            ],
        ];

        foreach ($companies as $companyData) {
            $this->createCompanyWithUsers($companyData);
        }

        $this->command->info('Successfully created 10 companies with admin users and roles!');
    }

    private function createCompanyWithUsers(array $companyData): void
    {
        // Create company
        $company = Company::firstOrCreate(
            ['name' => $companyData['name']],
            [
                'kra_pin' => $companyData['kra_pin'],
                'address' => $companyData['address'],
                'currency' => $companyData['currency'],
                'time_zone' => $companyData['time_zone'],
                'status' => 'active',
            ]
        );

        $this->command->info("Created company: {$company->name}");

        // Create branches
        $branches = [];
        foreach ($companyData['branches'] as $branchData) {
            $branch = Branch::firstOrCreate(
                [
                    'name' => $branchData['name'],
                    'company_id' => $company->id,
                ],
                [
                    'location' => $branchData['location'],
                    'status' => 'active',
                ]
            );
            $branches[] = $branch;
        }

        // Seed default roles for this company
        PermissionService::seedDefaultRolesForCompany($company->id);

        // Create company admin user
        $adminUser = User::firstOrCreate(
            ['email' => $companyData['admin']['email']],
            [
                'name' => $companyData['admin']['name'],
                'password' => Hash::make($companyData['admin']['password']),
                'is_active' => true,
                'company_id' => $company->id,
                'role' => 'manager', // Use manager as enum role
            ]
        );

        // Assign global company_admin role to admin user
        try {
            PermissionService::assignGlobalCompanyAdminRole($adminUser);
            $this->command->info("  - Created admin user: {$adminUser->email} with global company_admin role");
        } catch (\Exception $e) {
            $this->command->error("  - Failed to assign company admin role: " . $e->getMessage());
        }

        // Create regular users
        foreach ($companyData['users'] as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                    'is_active' => true,
                    'company_id' => $company->id,
                    'role' => $userData['role'],
                    'branch_id' => $branches[0]->id, // Assign to first branch
                ]
            );

            // Assign spatie role
            $spatieRole = Role::where('name', $userData['spatie_role'])
                ->where('company_id', $company->id)
                ->where('guard_name', 'web')
                ->first();

            if ($spatieRole) {
                $user->syncRoles([$spatieRole]);
                $this->command->info("  - Created user: {$user->email} ({$userData['spatie_role']})");
            }
        }
    }
}
