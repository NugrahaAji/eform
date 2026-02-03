<?php

namespace App\Repositories;

use App\Models\CreditApplication;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CreditApplicationRepository
{
    protected $model;

    public function __construct(CreditApplication $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function findById($id): ?CreditApplication
    {
        return $this->model->find($id);
    }

    public function findByResiNumber(string $resiNumber): ?CreditApplication
    {
        return $this->model->where('resi_number', $resiNumber)->first();
    }

    public function findByStatus(string $status): Collection
    {
        return $this->model
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByOfficeCode(string $officeCode): Collection
    {
        return $this->model
            ->where('office_code', $officeCode)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function create(array $data): ?CreditApplication
    {
        return $this->model->create($data);
    }

    public function update($id, array $data): bool
    {
        $application = $this->findById($id);

        if (!$application) {
            return false;
        }

        return $application->update($data);
    }

    public function updateStatus($id, string $status, ?string $responseDetail = null): bool
    {
        $application = $this->findById($id);

        if (!$application) {
            return false;
        }

        $updateData = ['status' => $status];

        if ($responseDetail !== null) {
            $updateData['response_detail'] = $responseDetail;
        }

        return $application->update($updateData);
    }

    public function addChecker($id, array $checkerData): bool
    {
        $application = $this->findById($id);

        if (!$application) {
            return false;
        }

        $checkerData['checked_date'] = Carbon::now();

        return $application->update(['checker' => $checkerData]);
    }

    public function delete($id): bool
    {
        $application = $this->findById($id);

        if (!$application) {
            return false;
        }

        return $application->delete();
    }

    public function forceDelete($id): bool
    {
        $application = $this->model->withTrashed()->find($id);

        if (!$application) {
            return false;
        }

        return $application->forceDelete();
    }

    public function restore($id): bool
    {
        $application = $this->model->withTrashed()->find($id);

        if (!$application) {
            return false;
        }

        return $application->restore();
    }

    public function countAll(): int
    {
        return $this->model->count();
    }

    public function countByStatus(string $status): int
    {
        return $this->model->where('status', $status)->count();
    }

    public function countTodayByStatus(string $status): int
    {
        $today = Carbon::today();

        return $this->model
            ->where('status', $status)
            ->where('created_at', '>=', $today)
            ->count();
    }

    public function paginate(int $perPage = 15, ?string $status = null)
    {
        $query = $this->model->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }

    public function generateResiNumber(): string
    {
        do {
            $resiNumber = 'CA' . strtoupper(uniqid());

            $exists = $this->model->where('resi_number', $resiNumber)->exists();
        } while ($exists);

        return $resiNumber;
    }

    public function getStatistics(): array
    {
        return [
            'total' => $this->countAll(),
            'submitted' => $this->countByStatus(CreditApplication::STATUS_SUBMITTED),
            'approved' => $this->countByStatus(CreditApplication::STATUS_SUCCESS),
            'rejected' => $this->countByStatus(CreditApplication::STATUS_REJECTED),
            'today_submitted' => $this->countTodayByStatus(CreditApplication::STATUS_SUBMITTED),
            'today_approved' => $this->countTodayByStatus(CreditApplication::STATUS_SUCCESS),
        ];
    }

    public function search(string $keyword, ?string $status = null): Collection
    {
        $query = $this->model->where(function($q) use ($keyword) {
            $q->where('maker.personal_data.name', 'like', "%{$keyword}%")
              ->orWhere('maker.personal_data.email', 'like', "%{$keyword}%")
              ->orWhere('maker.personal_data.NIK', 'like', "%{$keyword}%")
              ->orWhere('resi_number', 'like', "%{$keyword}%");
        });

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getTrashed(): Collection
    {
        return $this->model->onlyTrashed()->orderBy('deleted_at', 'desc')->get();
    }

    public function getAllWithTrashed(): Collection
    {
        return $this->model->withTrashed()->orderBy('created_at', 'desc')->get();
    }

    public function bulkUpdateStatus(array $ids, string $status, ?string $responseDetail = null): int
    {
        $updateData = ['status' => $status];

        if ($responseDetail !== null) {
            $updateData['response_detail'] = $responseDetail;
        }

        return $this->model->whereIn('_id', $ids)->update($updateData);
    }

    public function bulkDelete(array $ids): int
    {
        return $this->model->whereIn('_id', $ids)->delete();
    }

    public function findByDateRange(Carbon $startDate, Carbon $endDate, ?string $status = null): Collection
    {
        $query = $this->model
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getStatisticsByOffice(string $officeCode): array
    {
        $baseQuery = $this->model->where('office_code', $officeCode);

        return [
            'total' => $baseQuery->count(),
            'submitted' => (clone $baseQuery)->where('status', CreditApplication::STATUS_SUBMITTED)->count(),
            'approved' => (clone $baseQuery)->where('status', CreditApplication::STATUS_SUCCESS)->count(),
            'rejected' => (clone $baseQuery)->where('status', CreditApplication::STATUS_REJECTED)->count(),
        ];
    }

    public function getLatest(int $limit = 10): Collection
    {
        return $this->model
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function isNikExists(string $nik, $excludeId = null): bool
    {
        $query = $this->model->where('maker.personal_data.NIK', $nik);

        if ($excludeId) {
            $query->where('_id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function getTotalCreditAmount(?string $status = null): float
    {
        $query = $this->model;

        if ($status) {
            $query->where('status', $status);
        }

        return $query->get()->sum('maker.credit_data.amount');
    }

    public function getAverageCreditAmount(?string $status = null): float
    {
        $query = $this->model;

        if ($status) {
            $query->where('status', $status);
        }

        return $query->get()->avg('maker.credit_data.amount');
    }
}
