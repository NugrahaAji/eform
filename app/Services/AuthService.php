<?php
namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

public function attemptLogin(string $username, string $password, string $ip, string $userAgent): User|false
{
    $fieldType = filter_var($username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    Log::info('Login attempt', [
        'field_type'  => $fieldType,
        'username'    => $username,
        'ip'          => $ip,
        'user_agent'  => $userAgent,
    ]);

    $user = User::where($fieldType, $username)->first();

    if (!$user) {
        Log::warning('Login failed - User not found', [
            'username' => $username,
            'ip'       => $ip,
        ]);
        return false;
    }

    $credentials = [$fieldType => $username, 'password' => $password];

    if (!Auth::attempt($credentials)) {
        Log::warning('Login failed - Invalid credentials', [
            'username' => $username,
            'ip'       => $ip,
        ]);
        return false;
    }

    Log::info('Login successful', [
        'user_id'     => $user->id,
        'username'    => $user->username,
        'name'        => $user->name,
        'role'        => $user->role,
        'office_code' => $user->office_code,
        'ip'          => $ip,
        'user_agent'  => $userAgent,
    ]);

    return $user;
}
public function getDashboardRoute(User $user): string
{
    return [
        User::ROLE_SUPER_ADMIN => 'admin.dashboard',
        User::ROLE_HELPDESK    => 'helpdesk.dashboard',
        User::ROLE_FO          => 'fo.dashboard',
    ][$user->role] ?? 'homepage';
}
}
