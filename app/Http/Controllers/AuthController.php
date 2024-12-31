<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('accountofficer.auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Temukan pengguna berdasarkan email
        $user = User::where('email', $request->email)->first();

        // Verifikasi password dan login pengguna
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);

            // Redirect ke halaman admin atau dashboard
            return redirect()->route('admin.index');
        }

        // Jika gagal, kembalikan pesan error
        return back()->withErrors(['login_error' => 'Email atau password salah']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
