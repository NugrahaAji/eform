<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use App\Services\AuthService;
use App\Models\User;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    public function loginPage()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }

        return view('auth.login');
    }

        public function login(Request $request)
        {
            $key = 'login.' . $request->ip();

            // Rate limiting check
            if (RateLimiter::tooManyAttempts($key, 5)) {
                $seconds = RateLimiter::availableIn($key);

                Log::warning('Too many login attempts', [
                    'ip' => $request->ip(),
                    'username' => $request->username
                ]);

                return redirect()->back()
                    ->withInput($request->only('username'))
                    ->with('error', "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.");
            }

            // Validation
            $validator = Validator::make($request->all(), [
                'username' => 'required|string|max:255',
                'password' => 'required|string',
            ], [
                'username.required' => 'Username atau email wajib diisi',
                'password.required' => 'Password wajib diisi',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput($request->only('username'));
            }

            $user = $this->authService->attemptLogin(
                $request->username,
                $request->password,
                $request->ip(),
                $request->userAgent()
            );

            if (!$user) {
                RateLimiter::hit($key, 60);

                return redirect()->back()
                    ->withInput($request->only('username'))
                    ->with('error', 'Username atau password salah.');
            }

            // Login success
            RateLimiter::clear($key);
            $request->session()->regenerate();

            $route = $this->authService->getDashboardRoute($user);

            return redirect()->route($route)
                ->with('success', 'Selamat datang, ' . $user->name);
        }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            Log::info('User logout', [
                'user_id' => $user->_id ?? $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'role' => $user->role,
                'ip' => $request->ip()
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('loginPage')
            ->with('success', 'Anda telah berhasil logout.');
    }

    protected function redirectToDashboard()
    {
        $user = Auth::user();

        $redirectRoutes = [
            User::ROLE_SUPER_ADMIN => 'admin.dashboard',
            User::ROLE_HELPDESK => 'helpdesk.dashboard',
            User::ROLE_FO => 'fo.dashboard',
        ];

        $route = $redirectRoutes[$user->role] ?? 'homepage';

        return redirect()->route($route)
            ->with('success', 'Selamat datang, ' . $user->name);
    }
}
