<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Repositories\OfficeRepository;
use Exception;

class UserService
{
    protected $userRepo;
    protected $officeRepo;

    public function __construct(UserRepository $userRepo, OfficeRepository $officeRepo)
    {
        $this->userRepo = $userRepo;
        $this->officeRepo = $officeRepo;
    }

   public function getAllUsers()
{
    $users = $this->userRepo->all();

    // Format data untuk view table
    return $users->map(function($user) {
        return [
            'id' => (string)($user->_id ?? $user->id),
            'name' => $user->name ?? '-',
            'email' => $user->email ?? '-',
            'username' => $user->username ?? '-',
            'role' => $user->role ?? '-',
            'office_code' => $user->office_code ?? '-',
            'office_name' => $user->office_name ?? '-',
            'npp' => $user->npp ?? '-',
            'is_active' => $user->is_active ?? true,

            // Searchable
            'searchable' => strtolower(
                ($user->name ?? '') . ' ' .
                ($user->email ?? '') . ' ' .
                ($user->username ?? '') . ' ' .
                ($user->npp ?? '') . ' ' .
                ($user->office_name ?? '')
            ),
        ];
    });
}

    public function getUserDetail($id)
    {
        $user = $this->userRepo->findById($id);
        if (!$user) {
            throw new Exception('User not found');
        }
        return $user;
    }

    public function createUser(array $data)
    {
        // Validate office exists
        $office = $this->officeRepo->findByCode($data['office_code']);
        if (!$office) {
            throw new Exception('Office not found');
        }

        // Add office name
        $data['office_code'] = $office->office_code;
        $data['office_name'] = $office->name;

        // Check if NPP already exists
        $existingUser = $this->userRepo->findByNpp($data['npp']);
        if ($existingUser) {
            throw new Exception('NPP already exists');
        }

        return $this->userRepo->create($data);
    }

    public function updateUser($id, array $data, $confirmNpp)
{
    $user = $this->userRepo->findById($id);
    if (!$user) {
        throw new Exception('User not found');
    }

    // Confirm NPP for security - HARUS SELALU MATCH dengan NPP LAMA
    if ($user->npp !== $confirmNpp) {
        throw new Exception('NPP confirmation does not match. Please enter the current NPP to confirm.');
    }

    // Cek NPP duplikat HANYA jika NPP berubah dari nilai sebelumnya
    if (isset($data['npp']) && $data['npp'] !== $user->npp) {
        $existingUser = $this->userRepo->findByNpp($data['npp']);
        if ($existingUser && $existingUser->id !== $id) {
            throw new Exception('NPP already exists');
        }
    }

    // Cek username duplikat HANYA jika username berubah
    if (isset($data['username']) && $data['username'] !== $user->username) {
        $existingUser = $this->userRepo->findByUsername($data['username']);
        if ($existingUser && $existingUser->id !== $id) {
            throw new Exception('Username already exists');
        }
    }

    // Cek email duplikat HANYA jika email berubah
    if (isset($data['email']) && $data['email'] !== $user->email) {
        $existingUser = $this->userRepo->findByEmail($data['email']);
        if ($existingUser && $existingUser->id !== $id) {
            throw new Exception('Email already exists');
        }
    }

    // If office_code changed, update office_name
    if (isset($data['office_code']) && $data['office_code'] !== $user->office_code) {
        $office = $this->officeRepo->findByCode($data['office_code']);
        if (!$office) {
            throw new Exception('Office not found');
        }
        $data['office_name'] = $office->name;
    }

    // Jika password kosong, hapus dari data update
    if (isset($data['password']) && empty($data['password'])) {
        unset($data['password']);
    }

    return $this->userRepo->update($id, $data);
}

    public function deleteUser($id, $confirmNpp)
    {
        $user = $this->userRepo->findById($id);
        if (!$user) {
            throw new Exception('User not found');
        }

        // Confirm NPP for security
        if ($user->npp !== $confirmNpp) {
            throw new Exception('NPP confirmation does not match');
        }

        return $this->userRepo->delete($id);
    }

    public function getUsersByOffice($office_code)
    {
        return $this->userRepo->findByOfficeCode($office_code);
    }

    public function getUsersByRole($role)
    {
        return $this->userRepo->findByRole($role);
    }
}
