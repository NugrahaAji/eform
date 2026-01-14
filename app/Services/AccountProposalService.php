<?php

namespace App\Services;

use App\Repositories\AccountProposalRepository;
use App\Repositories\UserRepository;
use App\Repositories\OfficeRepository;
use Exception;

class AccountProposalService
{
    protected $proposalRepo;
    protected $userRepo;
    protected $officeRepo;

    public function __construct(
        AccountProposalRepository $proposalRepo,
        UserRepository $userRepo,
        OfficeRepository $officeRepo
    ) {
        $this->proposalRepo = $proposalRepo;
        $this->userRepo = $userRepo;
        $this->officeRepo = $officeRepo;
    }

    public function createProposal(array $data, $proposerId)
    {
        $proposer = $this->userRepo->findById($proposerId);
        if (!$proposer) {
            throw new Exception('Proposer not found');
        }

        // Validate office
        $office = $this->officeRepo->findByCode($data['office_code']);
        if (!$office) {
            throw new Exception('Office not found');
        }

        $data['office_name'] = $office->name;
        $data['status'] = 'pending_kepala_cabang';
        $data['proposer'] = [
            'name' => $proposer->name,
            'npp' => $proposer->npp,
            'role' => $proposer->role,
            'date' => now()->toDateTimeString()
        ];

        return $this->proposalRepo->create($data);
    }

    public function getPendingForKepalaCabang($officeCode)
    {
        return $this->proposalRepo->getPendingForKepalaCabang($officeCode);
    }

    public function getPendingForSuperAdmin()
    {
        return $this->proposalRepo->getPendingForSuperAdmin();
    }

    public function approveByKepalaCabang($id, $kepalaCabangId)
    {
        $kepalaCabang = $this->userRepo->findById($kepalaCabangId);
        if (!$kepalaCabang) {
            throw new Exception('Kepala Cabang not found');
        }

        $approvalData = [
            'name' => $kepalaCabang->name,
            'npp' => $kepalaCabang->npp,
            'date' => now()->toDateTimeString()
        ];

        return $this->proposalRepo->approveByKepalaCabang($id, $approvalData);
    }

    public function approveBySuperAdmin($id, $superAdminId)
    {
        $superAdmin = $this->userRepo->findById($superAdminId);
        if (!$superAdmin) {
            throw new Exception('Super Admin not found');
        }

        $proposal = $this->proposalRepo->findById($id);
        if (!$proposal) {
            throw new Exception('Proposal not found');
        }

        $approvalData = [
            'name' => $superAdmin->name,
            'npp' => $superAdmin->npp,
            'date' => now()->toDateTimeString()
        ];

        $result = $this->proposalRepo->approveBySuperAdmin($id, $approvalData);

        // Create the actual user account
        if ($result) {
            $userData = [
                'name' => $proposal->name,
                'username' => $proposal->username,
                'email' => $proposal->email,
                'password' => $proposal->password,
                'npp' => $proposal->npp,
                'role' => $proposal->role,
                'office_code' => $proposal->office_code,
                'office_name' => $proposal->office_name,
                'employee_card_file' => $proposal->employee_card_file
            ];

            $this->userRepo->create($userData);
        }

        return $result;
    }

    public function reject($id, $reason, $rejectorId)
    {
        $rejector = $this->userRepo->findById($rejectorId);
        if (!$rejector) {
            throw new Exception('Rejector not found');
        }

        $fullReason = "Ditolak oleh {$rejector->name} ({$rejector->role}): {$reason}";
        return $this->proposalRepo->reject($id, $fullReason);
    }

    public function getProposalDetail($id)
    {
        $proposal = $this->proposalRepo->findById($id);
        if (!$proposal) {
            throw new Exception('Proposal not found');
        }
        return $proposal;
    }

    public function importFromProposal($proposalId)
    {
        $proposal = $this->proposalRepo->findById($proposalId);
        if (!$proposal) {
            throw new Exception('Proposal not found');
        }

        return [
            'name' => $proposal->name,
            'username' => $proposal->username,
            'email' => $proposal->email,
            'password' => $proposal->password,
            'npp' => $proposal->npp,
            'role' => $proposal->role,
            'office_code' => $proposal->office_code,
            'office_name' => $proposal->office_name,
            'employee_card_file' => $proposal->employee_card_file
        ];
    }
}
