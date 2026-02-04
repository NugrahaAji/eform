<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // User sudah login, redirect ke dashboard sesuai role
                $user = Auth::user();

                $redirectRoutes = [
                    User::ROLE_SUPER_ADMIN => 'admin.dashboard',
                    User::ROLE_HELPDESK => 'helpdesk.dashboard',
                    User::ROLE_FO => 'fo.dashboard',
                ];

                $route = $redirectRoutes[$user->role] ?? 'homepage';

                return redirect()->route($route);
            }
        }

        return $next($request);
    }
}
