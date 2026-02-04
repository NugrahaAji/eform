<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ActiveMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('loginPage')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Check if user account is active (not soft deleted)
        if ($user->deleted_at !== null) {
            Log::warning('Inactive account access attempt', [
                'user_id' => $user->_id ?? $user->id,
                'username' => $user->username,
                'deleted_at' => $user->deleted_at,
                'ip' => $request->ip(),
                'url' => $request->fullUrl()
            ]);

            // Force logout
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('loginPage')
                ->with('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.');
        }

        return $next($request);
    }
}
