<?php

namespace App\Repositories;

use App\Models\Complaint;
use Carbon\Carbon;

class ComplaintRepository
{
    protected $model;

    public function __construct(Complaint $model)
    {
        $this->model = $model;
    }

    // ===================================================
    // READ
    // ===================================================

    public function all()
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function findById($id)
    {
        return $this->model->find($id);
    }

    public function findByResi($resiNumber)
    {
        return $this->model->where('resi_number', $resiNumber)->first();
    }

    public function getPending()
    {
        return $this->model
            ->where('status', Complaint::STATUS_PENDING)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getResponded()
    {
        return $this->model
            ->where('status', Complaint::STATUS_RESPONDED)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Today's pending complaints — query-level filter prevents loading all docs into memory.
     */
    public function getTodayPending()
    {
        return $this->model
            ->where('status', Complaint::STATUS_PENDING)
            ->whereDate('created_at', Carbon::today())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Today's responded complaints — query-level filter.
     */
    public function getTodayResponded()
    {
        return $this->model
            ->where('status', Complaint::STATUS_RESPONDED)
            ->whereDate('response_date', Carbon::today())
            ->orderBy('response_date', 'desc')
            ->get();
    }

    /**
     * Aggregate stats in as few round-trips as possible.
     */
    public function getStats()
    {
        $base = $this->model->query();

        return [
            'total'     => (clone $base)->count(),
            'pending'   => (clone $base)->where('status', Complaint::STATUS_PENDING)->count(),
            'responded' => (clone $base)->where('status', Complaint::STATUS_RESPONDED)->count(),
            'closed'    => (clone $base)->where('status', Complaint::STATUS_CLOSED)->count(),
        ];
    }

    // ===================================================
    // CREATE / UPDATE
    // ===================================================

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $complaint = $this->findById($id);

        if (!$complaint) {
            return null;
        }

        $complaint->update($data);
        return $complaint;
    }

    public function respond($id, $responseText, $responderName = null)
    {
        return $this->update($id, [
            'response_text' => $responseText,
            'response_date' => now(),
            'responder'     => $responderName,
            'status'        => Complaint::STATUS_RESPONDED,
        ]);
    }

    public function close($id)
    {
        return $this->update($id, [
            'status' => Complaint::STATUS_CLOSED,
        ]);
    }

    // ===================================================
    // DELETE
    // ===================================================

    public function delete($id)
    {
        $complaint = $this->findById($id);

        if (!$complaint) {
            return false;
        }

        return $complaint->delete();
    }
}
