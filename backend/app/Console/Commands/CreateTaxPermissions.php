<?php

namespace App\Console\Commands;

use App\Domain\User\Models\Permission;
use Illuminate\Console\Command;

class CreateTaxPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permissions:create-tax-categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Product Tax Category permissions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating Product Tax Category permissions...');

        $permissions = [
            [
                'name' => 'create_product_tax_category',
                'display_name' => 'Create Product Tax Category',
                'category' => 'products',
            ],
            [
                'name' => 'edit_product_tax_category',
                'display_name' => 'Edit Product Tax Category',
                'category' => 'products',
            ],
            [
                'name' => 'delete_product_tax_category',
                'display_name' => 'Delete Product Tax Category',
                'category' => 'products',
            ],
            [
                'name' => 'view_product_tax_categories',
                'display_name' => 'View Product Tax Categories',
                'category' => 'products',
            ],
        ];

        $guards = ['web', 'admin'];

        foreach ($guards as $guard) {
            $this->info("Creating permissions for guard: {$guard}");
            
            foreach ($permissions as $permissionData) {
                $permission = Permission::firstOrCreate(
                    [
                        'name' => $permissionData['name'],
                        'guard_name' => $guard,
                    ],
                    [
                        'display_name' => $permissionData['display_name'],
                        'category' => $permissionData['category'],
                    ]
                );
                
                $this->line("  ✓ {$permission->name} - {$permission->display_name}");
            }
        }

        $totalPermissions = Permission::count();
        $taxPermissions = Permission::where('name', 'like', '%product_tax_category%')->count();

        $this->info("Done!");
        $this->info("Total permissions in database: {$totalPermissions}");
        $this->info("Product Tax Category permissions: {$taxPermissions}");

        // Clear permission cache
        $this->call('permission:cache-reset');
        $this->info("Permission cache cleared!");

        return Command::SUCCESS;
    }
}