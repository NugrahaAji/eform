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
        $this->userRepo   = $userRepo;
    }

    /**
     * Raw collection — used in form dropdowns where office_code + name are needed.
     */
    public function getAllOffices()
    {
        return $this->officeRepo->all();
    }

    /**
     * Formatted for admin table view.
     */
    public function getFormattedOffices()
    {
        return $this->officeRepo->all()->map(fn ($office) => [
            'id'         => $office->office_code ?? $office->_id ?? $office->id,
            'name'       => $office->name ?? '-',
            'code'       => $office->office_code ?? '-',
            'status'     => $office->status ?? 'ACTIVE',
            'searchable' => strtolower(
                ($office->name ?? '') . ' ' .
                ($office->office_code ?? '') . ' ' .
                ($office->address ?? '')
            ),
        ]);
    }

    public function getOfficeDetail($officeCode)
    {
        $office = $this->officeRepo->findByCode($officeCode);

        if (!$office) {
            throw new Exception('Office not found');
        }

        $employees = $this->userRepo->findByOfficeCode($officeCode);

        return ['office' => $office, 'employees' => $employees];
    }

    public function updateOffice($officeCode, array $data)
    {
        $office = $this->officeRepo->update($officeCode, $data);

        if (!$office) {
            throw new Exception('Office not found');
        }

        return $office;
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
}
