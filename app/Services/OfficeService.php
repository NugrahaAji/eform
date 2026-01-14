<?php

namespace App\Services;

use App\Repositories\OfficeRepository;
use App\Repositories\UserRepository;
use Exception;

class OfficeService
{
    protected $officeRepo;
    protected $userRepo;

    public function __construct(OfficeRepository $officeRepo, UserRepository $userRepo)
    {
        $this->officeRepo = $officeRepo;
        $this->userRepo = $userRepo;
    }

    public function getAllOffices()
    {
        return $this->officeRepo->all();
    }

    public function getOfficeDetail($officeCode)
    {
        $office = $this->officeRepo->findByCode($officeCode);
        if (!$office) {
            return('Office not found');
        }

        $employees = $this->userRepo->findByOfficeCode($officeCode);

        return [
            'office' => $office,
            'employees' => $employees
        ];
    }

    public function createOffice(array $data)
    {
        $data['status'] = $data['status'] ?? 'active';
        return $this->officeRepo->create($data);
    }

    public function updateOffice($officeCode, array $data)
    {
        $office = $this->officeRepo->update($officeCode, $data);
        if (!$office) {
            return('Office not found');
        }
        return $office;
    }

    public function deleteOffice($officeCode)
    {
        $result = $this->officeRepo->delete($officeCode);
        if (!$result) {
            return('Office not found or failed to delete');
        }
        return $result;
    }

    public function freezeOffice($officeCode)
    {
        $office = $this->officeRepo->freezeOffice($officeCode);
        if (!$office) {
            return('Office not found');
        }
        return $office;
    }

    public function activateOffice($officeCode)
    {
        $office = $this->officeRepo->activateOffice($officeCode);
        if (!$office) {
            return('Office not found');
        }
        return $office;
    }

    public function getActiveOffices()
    {
        return $this->officeRepo->getActiveOffices();
    }

    public function getFrozenOffices()
    {
        return $this->officeRepo->getFrozenOffices();
    }
}
