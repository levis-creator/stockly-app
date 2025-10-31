<?php

namespace App\Console\Commands;

use App\Domain\User\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TestLogin extends Command
{
    protected $signature = 'test:login';
    protected $description = 'Test admin login process';

    public function handle()
    {
        $this->info('Testing admin login...');

        $email = 'superadmin@stockly.com';
        $password = 'SuperSecure123';

        // Find user
        $user = User::where('email', $email)->first();
        if (!$user) {
            $this->error('User not found!');
            return 1;
        }

        $this->info('User found: ' . $user->name);

        // Test password
        $passwordValid = Hash::check($password, $user->password);
        $this->info('Password valid: ' . ($passwordValid ? 'YES' : 'NO'));

        if (!$passwordValid) {
            $this->error('Password is invalid!');
            return 1;
        }

        // Test authentication
        $credentials = ['email' => $email, 'password' => $password];
        $authResult = Auth::guard('web')->attempt($credentials);
        $this->info('Authentication result: ' . ($authResult ? 'SUCCESS' : 'FAILED'));

        if ($authResult) {
            $authenticatedUser = Auth::guard('web')->user();
            $this->info('Authenticated user: ' . $authenticatedUser->name);
            
            // Test panel access
            $adminPanel = \Filament\Facades\Filament::getPanel('admin');
            $canAccess = $authenticatedUser->canAccessPanel($adminPanel);
            $this->info('Can access admin panel: ' . ($canAccess ? 'YES' : 'NO'));
            
            // Test permission
            $hasPermission = $authenticatedUser->can('access_admin');
            $this->info('Has ACCESS_ADMIN permission: ' . ($hasPermission ? 'YES' : 'NO'));
            
            Auth::guard('web')->logout();
        }

        return 0;
    }
}
