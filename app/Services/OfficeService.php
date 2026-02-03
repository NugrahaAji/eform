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

    /**
     * Get all offices - returns original collection for form display
     */
    public function getAllOffices()
    {
        return $this->officeRepo->all();
    }

    /**
     * Get formatted offices for table/admin view
     */
    public function getFormattedOffices()
    {
        $offices = $this->officeRepo->all();

        // Format untuk table view
        return $offices->map(function($office) {
            return [
                'id' => $office->office_code ?? $office->_id ?? $office->id,
                'name' => $office->name ?? '-',
                'code' => $office->office_code ?? '-',
                'address' => $office->address ?? '-',
                'status' => $office->status ?? 'ACTIVE',

                // Untuk search
                'searchable' => strtolower(
                    ($office->name ?? '') . ' ' .
                    ($office->office_code ?? '') . ' ' .
                    ($office->address ?? '')
                ),
            ];
        });
    }

    public function getOfficeDetail($officeCode)
    {
        $office = $this->officeRepo->findByCode($officeCode);
        if (!$office) {
            throw new Exception('Office not found');
        }

        $employees = $this->userRepo->findByOfficeCode($officeCode);

        return [
            'office' => $office,
            'employees' => $employees
        ];
    }

    public function createOffice(array $data)
    {
        $data['status'] = $data['status'] ?? 'ACTIVE';
        return $this->officeRepo->create($data);
    }

    public function updateOffice($officeCode, array $data)
    {
        $office = $this->officeRepo->update($officeCode, $data);
        if (!$office) {
            throw new Exception('Office not found');
        }
        return $office;
    }

    public function deleteOffice($officeCode)
    {
        $result = $this->officeRepo->delete($officeCode);
        if (!$result) {
            throw new Exception('Office not found or failed to delete');
        }
        return $result;
    }

    public function freezeOffice($officeCode)
    {
        $office = $this->officeRepo->freezeOffice($officeCode);
        if (!$office) {
            throw new Exception('Office not found');
        }
        return $office;
    }

    public function activateOffice($officeCode)
    {
        $office = $this->officeRepo->activateOffice($officeCode);
        if (!$office) {
            throw new Exception('Office not found');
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
