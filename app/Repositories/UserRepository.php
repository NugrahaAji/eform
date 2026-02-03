<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    protected $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function findById($id)
    {
        return $this->model->find($id);
    }

    public function findByNpp($npp)
    {
        return $this->model->where('npp', $npp)->first();
    }

    public function findByOfficeCode($officeCode)
    {
        return $this->model->where('office_code', $officeCode)->get();
    }

    public function findByRole($role)
    {
        return $this->model->where('role', $role)->get();
    }

    public function create(array $data)
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $user = $this->findById($id);
        if ($user) {
            if (isset($data['password']) && !empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
            $user->update($data);
            return $user;
        }
        return null;
    }

    public function delete($id)
    {
        $user = $this->findById($id);
        if ($user) {
            return $user->delete();
        }
        return false;
    }

    public function getByOfficeAndRole($officeCode, $role)
    {
        return $this->model
            ->where('office_code', $officeCode)
            ->where('role', $role)
            ->get();
    }
    // UserRepository.php

    public function findByUsername($username)
    {
        return User::where('username', $username)->first();
    }

    public function findByEmail($email)
    {
        return User::where('email', $email)->first();
    }
}
