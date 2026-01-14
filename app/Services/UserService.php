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
        return $this->userRepo->all();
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

        // Confirm NPP for security
        if ($user->npp !== $confirmNpp) {
            throw new Exception('NPP confirmation does not match');
        }

        // If office_code changed, update office_name
        if (isset($data['office_code']) && $data['office_code'] !== $user->office_code) {
            $office = $this->officeRepo->findByCode($data['office_code']);
            if (!$office) {
                throw new Exception('Office not found');
            }
            $data['office_name'] = $office->name;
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
