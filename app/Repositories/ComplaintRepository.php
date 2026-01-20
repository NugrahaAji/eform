<?php

namespace App\Repositories;

use App\Models\Complaint;

class ComplaintRepository
{
    protected $model;

    public function __construct(Complaint $model)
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

    public function findByResi($resiNumber)
    {
        return $this->model->where('resi_number', $resiNumber)->first();
    }

    public function getPending()
    {
        return $this->model
            ->where('status', Complaint::STATUS_PENDING)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getResponded()
    {
        return $this->model
            ->where('status', Complaint::STATUS_RESPONDED)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $complaint = $this->findById($id);
        if ($complaint) {
            $complaint->update($data);
            return $complaint;
        }
        return null;
    }

    public function respond($id, array $responderData, $responseText)
    {
        return $this->update($id, [
            'responder' => $responderData,
            'response_text' => $responseText,
            'response_date' => now(),
            'status' => Complaint::STATUS_RESPONDED
        ]);
    }

    public function close($id)
    {
        return $this->update($id, [
            'status' => Complaint::STATUS_CLOSED
        ]);
    }

    public function delete($id)
    {
        $complaint = $this->findById($id);
        if ($complaint) {
            return $complaint->delete();
        }
        return false;
    }

    public function getStats()
    {
        return [
            'total' => $this->model->count(),
            'pending' => $this->model->where('status', Complaint::STATUS_PENDING)->count(),
            'responded' => $this->model->where('status', Complaint::STATUS_RESPONDED)->count(),
            'closed' => $this->model->where('status', Complaint::STATUS_CLOSED)->count(),
        ];
    }
}
