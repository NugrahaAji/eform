<?php

namespace App\Services;

use App\Repositories\ComplaintRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Mail;

class ComplaintService
{
    protected $complaintRepo;
    protected $userRepo;

    public function __construct(ComplaintRepository $complaintRepo, UserRepository $userRepo)
    {
        $this->complaintRepo = $complaintRepo;
        $this->userRepo = $userRepo;
    }

    // ===== POST function
    public function createComplaint(array $data)
    {
        try {
            $complaintData = [
                'status' => 'SUBMITTED',
                'resi_number' => 'PO' . strtoupper(uniqid()),
                'maker' => [
                    [
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'],
                        'rekening' => $data['rekening'] ?? null,
                    ]
                ],
                'subject' => $data['subject'],
                'detail' => $data['detail'],
                'responder' => null,
                'response_text' => null,
                'response_date' => null,
            ];

            $complaint = $this->complaintRepo->create($complaintData);

            if (!$complaint) {
                dd('Repository gagal membuat complaint');
            }

            dd('Complaint created successfully', [
                'id' => $complaint->_id,
                'resi' => $complaint->resi_number
            ]);

            return $complaint;

        } catch (\Exception $e) {
            dd('Error in createComplaint service: ' . $e->getMessage());
            throw $e;
        }
    }

    public function respondToComplaint($id, $responseText)
    {
        $complaint = $this->complaintRepo->findById($id);
        if (!$complaint) {
            return false;
        }

        // PERBAIKAN: Langsung pass $responseText ke repository
        $result = $this->complaintRepo->respond($id, $responseText);

        return $result;
    }

    // ===== GET functions
    public function getAllComplaints()
    {
        return $this->complaintRepo->all()->map(function ($complaint) {
            return [
                'id' => $complaint->_id,
                'name' => $complaint->maker[0]['name'] ?? '-',
                'email' => $complaint->maker[0]['email'] ?? '-',
                'phone' => $complaint->maker[0]['phone'] ?? '-',
                'subject' => $complaint->subject ?? '-',
                'status' => $complaint->status,
                'created_at' => $complaint->created_at->format('d-m-Y H:i'),
            ];
        });
    }

    public function getTodaysPendingComplaints()
    {
        $today = now()->startOfDay();
        return $this->complaintRepo->getPending()->filter(function ($complaint) use ($today) {
            return $complaint->created_at->greaterThanOrEqualTo($today);
        });
    }

    public function getTodaysRespondedComplaints()
    {
        $today = now()->startOfDay();
        return $this->complaintRepo->getResponded()->filter(function ($complaint) use ($today) {
            return $complaint->created_at->greaterThanOrEqualTo($today);
        });
    }

    public function getPendingComplaints()
    {
        return $this->complaintRepo->getPending()->map(function ($complaint) {
            return [
                'id' => $complaint->_id,
                'name' => $complaint->maker[0]['name'] ?? '-',
                'email' => $complaint->maker[0]['email'] ?? '-',
                'phone' => $complaint->maker[0]['phone'] ?? '-',
                'rekening' => $complaint->maker[0]['rekening'] ?? '-',
                'subject' => $complaint->subject ?? '-',
                'status' => $complaint->status,
                'created_at' => $complaint->created_at
            ];
        });
    }

    public function getRespondedComplaints()
    {
        return $this->complaintRepo->getResponded()->map(function ($complaint) {
            return [
                'id' => $complaint->_id,
                'name' => $complaint->maker[0]['name'] ?? '-',
                'email' => $complaint->maker[0]['email'] ?? '-',
                'phone' => $complaint->maker[0]['phone'] ?? '-',
                'subject' => $complaint->subject ?? '-',
                'status' => $complaint->status,
                'created_at' => $complaint->created_at->format('d-m-Y H:i'),
            ];
        });
    }

    public function getComplaintById($id)
    {
        $complaint = $this->complaintRepo->findById($id);

        if (!$complaint) {
            return null;
        }

        $complaint->maker = (object) [
            'name' => $complaint->maker[0]['name'] ?? '-',
            'email' => $complaint->maker[0]['email'] ?? '-',
            'phone' => $complaint->maker[0]['phone'] ?? '-',
            'rekening' => $complaint->maker[0]['rekening'] ?? '-',
        ];

        return $complaint;
    }

    public function getComplaintByResi($resiNumber)
    {
        $complaint = $this->complaintRepo->findByResi($resiNumber);

        if (!$complaint) {
            return null;
        }

        $complaint->maker_info = (object) [
            'name' => $complaint->maker[0]['name'] ?? '-',
            'email' => $complaint->maker[0]['email'] ?? '-',
            'phone' => $complaint->maker[0]['phone'] ?? '-',
            'rekening' => $complaint->maker[0]['rekening'] ?? '-',
        ];

        return $complaint;
    }

    public function getComplaintStats()
    {
        return $this->complaintRepo->getStats();
    }

    public function getComplaintStatusByResi($resiNumber)
    {
        $complaint = $this->getComplaintByResi($resiNumber);
        if (!$complaint) {
            return null;
        }
        return $complaint->status;
    }

    // ===== DELETE function
    public function deleteComplaint($id)
    {
        $complaint = $this->complaintRepo->findById($id);
        if (!$complaint) {
            return false;
        }

        return $this->complaintRepo->delete($id);
    }

}
