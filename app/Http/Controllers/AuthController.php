<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show login page
     */
    public function loginPage()
    {
        // Redirect if already logged in
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }

        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        // Rate limiting - prevent brute force attacks
        $key = 'login.' . $request->ip();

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

        // Validate input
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

        // Determine credential type (username or email)
        $fieldType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        Log::info('Login attempt', [
            'field_type' => $fieldType,
            'username' => $request->username,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        // Check if user exists
        $user = User::where($fieldType, $request->username)->first();

        if (!$user) {
            RateLimiter::hit($key, 60); // Lock for 60 seconds after failed attempt

            Log::warning('Login failed - User not found', [
                'username' => $request->username,
                'ip' => $request->ip()
            ]);

            return redirect()->back()
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password salah.');
        }

        // HAPUS PENGECEKAN deleted_at karena tidak ada status active/inactive
        // Di sistem Anda, soft delete digunakan untuk menghapus user secara permanen
        // bukan untuk menonaktifkan akun sementara

        // Attempt authentication
        $credentials = [
            $fieldType => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // Clear rate limiter on successful login
            RateLimiter::clear($key);

            // Regenerate session to prevent session fixation
            $request->session()->regenerate();

            Log::info('Login successful', [
                'user_id' => Auth::id(),
                'username' => Auth::user()->username,
                'name' => Auth::user()->name,
                'role' => Auth::user()->role,
                'office_code' => Auth::user()->office_code,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // Redirect based on role
            return $this->redirectToDashboard();
        }

        // Failed authentication
        RateLimiter::hit($key, 60);

        Log::warning('Login failed - Invalid credentials', [
            'username' => $request->username,
            'ip' => $request->ip()
        ]);

        return redirect()->back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah.');
    }

    /**
     * Handle logout request
     */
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

        // Logout user
        Auth::logout();

        // Invalidate session
        $request->session()->invalidate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        return redirect()->route('loginPage')
            ->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Redirect user to appropriate dashboard based on role
     *
     * @return \Illuminate\Http\RedirectResponse
     */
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
