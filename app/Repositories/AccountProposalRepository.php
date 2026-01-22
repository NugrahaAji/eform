<?php

namespace App\Repositories;

use App\Models\AccountProposal;

class AccountProposalRepository
{
    protected $model;

    public function __construct(AccountProposal $model)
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

    public function getPendingForKepalaCabang($officeCode)
    {
        return $this->model
            ->where('office_code', $officeCode)
            ->where('status', AccountProposal::STATUS_PENDING_KEPALA)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getPendingForSuperAdmin()
    {
        return $this->model
            ->where('status', AccountProposal::STATUS_PENDING_SUPER_ADMIN)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $proposal = $this->findById($id);
        if ($proposal) {
            $proposal->update($data);
            return $proposal;
        }
        return null;
    }

    public function approveByKepalaCabang($id, array $approvalData)
    {
        return $this->update($id, [
            'kepala_cabang_approval' => $approvalData,
            'status' => AccountProposal::STATUS_PENDING_SUPER_ADMIN
        ]);
    }

    public function approveBySuperAdmin($id, array $approvalData)
    {
        return $this->update($id, [
            'super_admin_approval' => $approvalData,
            'status' => AccountProposal::STATUS_APPROVED
        ]);
    }

    public function reject($id, $reason)
    {
        return $this->update($id, [
            'status' => AccountProposal::STATUS_REJECTED,
            'rejection_reason' => $reason
        ]);
    }

    public function delete($id)
    {
        $proposal = $this->findById($id);
        if ($proposal) {
            return $proposal->delete();
        }
        return false;
    }
}
