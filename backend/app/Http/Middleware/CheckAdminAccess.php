<?php

namespace App\Http\Middleware;

use App\Domain\User\Models\Permission;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated with web guard
        if (!Auth::guard('web')->check()) {
            return redirect()->route('filament.admin.auth.login');
        }

        $user = Auth::guard('web')->user();

        // Check if user is active
        if (!$user->is_active) {
            Auth::guard('web')->logout();
            return redirect()->route('filament.admin.auth.login')
                ->withErrors(['email' => 'Your account has been deactivated.']);
        }

        // Check if user has ACCESS_ADMIN permission
        if (!$user->can('access_admin')) {
            abort(403, 'You do not have permission to access the admin panel.');
        }

        return $next($request);
    }
}
