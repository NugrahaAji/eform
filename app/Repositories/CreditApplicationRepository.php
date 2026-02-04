<?php

namespace App\Repositories;

use App\Models\CreditApplication;
use Carbon\Carbon;

class CreditApplicationRepository
{
    public function create(array $data)
    {
        return CreditApplication::create($data);
    }

    public function findById($id)
    {
        return CreditApplication::find($id);
    }

    public function findByResiNumber($resiNumber)
    {
        return CreditApplication::where('resi_number', $resiNumber)->first();
    }

    public function findByStatus($status, $officeCode = null)
    {
        $query = CreditApplication::where('status', $status);

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function updateStatus($id, $status, $responseDetail = null)
    {
        $application = $this->findById($id);

        if (!$application) {
            return false;
        }

        $application->status = $status;

        if ($responseDetail !== null) {
            $application->response_detail = $responseDetail;
        }

        return $application->save();
    }

    public function addChecker($id, array $checkerData)
    {
        $application = $this->findById($id);

        if (!$application) {
            return false;
        }

        $application->checker = $checkerData;
        return $application->save();
    }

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

    public function generateResiNumber()
    {
        $date = Carbon::now()->format('Ymd');
        $lastApplication = CreditApplication::where('resi_number', 'like', "RESI-{$date}-%")
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastApplication) {
            $lastNumber = (int) substr($lastApplication->resi_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "RESI-{$date}-{$newNumber}";
    }

    public function getStatistics($officeCode = null)
    {
        $query = CreditApplication::query();

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        $today = Carbon::today();

        return [
            'total' => (clone $query)->count(),
            'submitted' => (clone $query)->where('status', CreditApplication::STATUS_SUBMITTED)->count(),
            'approved' => (clone $query)->where('status', CreditApplication::STATUS_SUCCESS)->count(),
            'rejected' => (clone $query)->where('status', CreditApplication::STATUS_REJECTED)->count(),
            'today_submitted' => (clone $query)
                ->where('status', CreditApplication::STATUS_SUBMITTED)
                ->whereDate('created_at', $today)
                ->count(),
            'today_approved' => (clone $query)
                ->where('status', CreditApplication::STATUS_SUCCESS)
                ->whereDate('updated_at', $today)
                ->count(),
        ];
    }

    public function getStatisticsByOffice($officeCode)
    {
        return $this->getStatistics($officeCode);
    }

    public function search($keyword, $status = null, $officeCode = null)
    {
        $query = CreditApplication::query();

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->where(function($q) use ($keyword) {
            $q->where('resi_number', 'like', "%{$keyword}%")
              ->orWhere('maker.personal_data.name', 'like', "%{$keyword}%")
              ->orWhere('maker.personal_data.email', 'like', "%{$keyword}%")
              ->orWhere('maker.personal_data.phone', 'like', "%{$keyword}%")
              ->orWhere('maker.personal_data.NIK', 'like', "%{$keyword}%");
        })->orderBy('created_at', 'desc')->get();
    }

    public function getTrashed($officeCode = null)
    {
        $query = CreditApplication::onlyTrashed();

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        return $query->orderBy('deleted_at', 'desc')->get();
    }

    public function isNikExists($nik, $excludeId = null)
    {
        $query = CreditApplication::where('maker.personal_data.NIK', $nik);

        if ($excludeId) {
            $query->where('_id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function getTotalCreditAmount($status = null, $officeCode = null)
    {
        $query = CreditApplication::query();

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->sum('maker.credit_data.amount');
    }

    public function getAverageCreditAmount($status = null, $officeCode = null)
    {
        $query = CreditApplication::query();

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->avg('maker.credit_data.amount');
    }

    public function getApplicationsByDateRange($startDate, $endDate, $officeCode = null)
    {
        $query = CreditApplication::whereBetween('created_at', [$startDate, $endDate]);

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getRecentApplications($limit = 10, $officeCode = null)
    {
        $query = CreditApplication::query();

        if ($officeCode) {
            $query->where('office_code', $officeCode);
        }

        return $query->orderBy('created_at', 'desc')->limit($limit)->get();
    }
}
