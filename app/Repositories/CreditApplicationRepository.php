<?php

namespace App\Repositories;

use App\Models\CreditApplication;

class CreditApplicationRepository
{
    protected $model;

    public function __construct(CreditApplication $model)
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

    public function getByOfficeCode($officeCode)
    {
        return $this->model
            ->where('office_code', $officeCode)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getByStatus($status, $officeCode = null)
    {
        $query = $this->model->where('status', $status);

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $application = $this->findById($id);
        if ($application) {
            $application->update($data);
            return $application;
        }
        return null;
    }

    public function checkByFo($id, array $checkerData)
    {
        return $this->update($id, [
            'checker' => $checkerData,
            'status' => CreditApplication::STATUS_CHECKED
        ]);
    }

    public function reviewBySpv($id, array $reviewerData)
    {
        return $this->update($id, [
            'reviewer' => $reviewerData,
            'status' => CreditApplication::STATUS_REVIEWED
        ]);
    }

    public function validateByKepalaCabang($id, array $validatorData)
    {
        return $this->update($id, [
            'validator' => $validatorData,
            'status' => CreditApplication::STATUS_APPROVED
        ]);
    }

    public function reject($id, $responseDetail, $rejectorData, $rejectorRole)
    {
        $updateData = [
            'status' => CreditApplication::STATUS_REJECT,
            'response_detail' => $responseDetail
        ];

        // Update sesuai role yang reject
        if ($rejectorRole === 'cs') {
            $updateData['checker'] = $rejectorData;
        } elseif ($rejectorRole === 'supervisor') {
            $updateData['reviewer'] = $rejectorData;
        } elseif ($rejectorRole === 'kepala_cabang') {
            $updateData['validator'] = $rejectorData;
        }

        return $this->update($id, $updateData);
    }

    public function delete($id)
    {
        $application = $this->findById($id);
        if ($application) {
            return $application->delete();
        }
        return false;
    }

    public function getStatsByOffice($officeCode)
    {
        $stats = [
            'total' => $this->model->where('office_code', $officeCode)->count(),
            'submit' => $this->model->where('office_code', $officeCode)->where('status', CreditApplication::STATUS_SUBMIT)->count(),
            'checked' => $this->model->where('office_code', $officeCode)->where('status', CreditApplication::STATUS_CHECKED)->count(),
            'reviewed' => $this->model->where('office_code', $officeCode)->where('status', CreditApplication::STATUS_REVIEWED)->count(),
            'approved' => $this->model->where('office_code', $officeCode)->where('status', CreditApplication::STATUS_APPROVED)->count(),
            'rejected' => $this->model->where('office_code', $officeCode)->where('status', CreditApplication::STATUS_REJECT)->count(),
        ];

        return $stats;
    }

    public function search($keyword, $officeCode = null)
    {
        $query = $this->model->where(function($q) use ($keyword) {
            $q->where('maker.name', 'like', "%{$keyword}%")
              ->orWhere('maker.NIK', 'like', "%{$keyword}%")
              ->orWhere('maker.email', 'like', "%{$keyword}%");
        });

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}
