<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            Log::warning('Unauthorized access attempt - User not authenticated', [
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
                'method' => $request->method()
            ]);

            return redirect()->route('loginPage')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Check if user has required role
        if (!in_array($user->role, $roles)) {
            Log::warning('Unauthorized access attempt - Insufficient role', [
                'user_id' => $user->_id ?? $user->id,
                'username' => $user->username,
                'user_role' => $user->role,
                'required_roles' => $roles,
                'ip' => $request->ip(),
                'url' => $request->fullUrl()
            ]);

            // Redirect to appropriate dashboard based on current role
            $redirectRoutes = [
                \App\Models\User::ROLE_SUPER_ADMIN => 'admin.dashboard',
                \App\Models\User::ROLE_HELPDESK => 'helpdesk.dashboard',
                \App\Models\User::ROLE_FO => 'fo.dashboard',
            ];

            $route = $redirectRoutes[$user->role] ?? 'homepage';

            return redirect()->route($route)
                ->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
