<?php

namespace App\Repositories;

use App\Models\CreditApplication;
use Carbon\Carbon;

class CreditApplicationRepository
{
    protected $model;

    public function __construct(CreditApplication $model)
    {
        $this->model = $model;
    }

    // ===================================================
    // CREATE
    // ===================================================

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    // ===================================================
    // READ
    // ===================================================

    public function findById($id)
    {
        return $this->model->find($id);
    }

    public function findByResiNumber($resiNumber)
    {
        return $this->model->where('resi_number', $resiNumber)->first();
    }

    /**
     * Get applications by status with optional office scope.
     */
    public function findByStatus($status, $officeCode = null)
    {
        $query = $this->model->where('status', $status);

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get all processed (SUCCESS + REJECTED) applications in a single query.
     * Replaces two separate findByStatus calls + PHP-side merge.
     */
    public function findProcessed($officeCode = null)
    {
        $query = $this->model->whereIn('status', [
            CreditApplication::STATUS_SUCCESS,
            CreditApplication::STATUS_REJECTED,
        ]);

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        return $query->orderBy('updated_at', 'desc')->get();
    }

    public function getTrashed($officeCode = null)
    {
        $query = $this->model->onlyTrashed();

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        return $query->orderBy('deleted_at', 'desc')->get();
    }

    public function getRecentApplications($limit = 10, $officeCode = null)
    {
        $query = $this->model->query();

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        return $query->orderBy('created_at', 'desc')->limit($limit)->get();
    }

    public function search($keyword, $status = null, $officeCode = null)
    {
        $query = $this->model->query();

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->where(function ($q) use ($keyword) {
            $q->where('resi_number', 'like', "%{$keyword}%")
              ->orWhere('maker.personal_data.name', 'like', "%{$keyword}%")
              ->orWhere('maker.personal_data.email', 'like', "%{$keyword}%")
              ->orWhere('maker.personal_data.phone', 'like', "%{$keyword}%")
              ->orWhere('maker.personal_data.NIK', 'like', "%{$keyword}%");
        })->orderBy('created_at', 'desc')->get();
    }

    public function isNikExists($nik, $excludeId = null)
    {
        $query = $this->model->where('maker.personal_data.NIK', $nik);

        if ($excludeId) {
            $query->where('_id', '!=', $excludeId);
        }

        return $query->exists();
    }

    // ===================================================
    // STATISTICS (single round-trip)
    // ===================================================

    public function getStatistics($officeCode = null)
    {
        $query = $this->model->query();

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        $today = Carbon::today();

        return [
            'total'           => (clone $query)->count(),
            'submitted'       => (clone $query)->where('status', CreditApplication::STATUS_SUBMITTED)->count(),
            'approved'        => (clone $query)->where('status', CreditApplication::STATUS_SUCCESS)->count(),
            'rejected'        => (clone $query)->where('status', CreditApplication::STATUS_REJECTED)->count(),
            'today_submitted' => (clone $query)
                ->where('status', CreditApplication::STATUS_SUBMITTED)
                ->whereDate('created_at', $today)
                ->count(),
            'today_approved'  => (clone $query)
                ->where('status', CreditApplication::STATUS_SUCCESS)
                ->whereDate('updated_at', $today)
                ->count(),
        ];
    }

    // ===================================================
    // UPDATE (atomic — status + checker in one save)
    // ===================================================

    /**
     * Atomically set status, optional response detail, and checker data in one DB round-trip.
     */
    public function approveWithChecker($id, $status, array $checkerData, $responseDetail = null)
    {
        $application = $this->findById($id);

        if (!$application) {
            return false;
        }

        $application->status  = $status;
        $application->checker = $checkerData;

        if ($responseDetail !== null) {
            $application->response_detail = $responseDetail;
        }

        return $application->save();
    }

    // ===================================================
    // DELETE / RESTORE
    // ===================================================

    public function delete($id)
    {
        $application = $this->findById($id);

        if (!$application) {
            return false;
        }

        return $application->delete();
    }

    public function restore($id)
    {
        return CreditApplication::withTrashed()->find($id)?->restore();
    }

    // ===================================================
    // HELPERS
    // ===================================================

    public function generateResiNumber()
    {
        return 'CA' . strtoupper(uniqid());
    }
}
