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

    public function createComplaint(array $data)
    {
        $complaintData = [
            'status' => 'SUBMITTED',
            'resi_number' => 'PO'.strtoupper(uniqid()),
            'maker' => [
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'rekening' => $data['rekening'] ?? null,
                    'category' => $data['category'],
                    'subject' => $data['subject'],
                    'detail' => $data['detail']
                ]
            ],
            'responder' => null,
            'response_text' => null,
            'response_date' => null,
        ];

        return $this->complaintRepo->create($complaintData);
    }

    public function getAllComplaints()
    {
        return $this->complaintRepo->all();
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
        return $this->complaintRepo->getPending();
    }

    public function getRespondedComplaints()
    {
        return $this->complaintRepo->getResponded();
    }

    public function getComplaintDetail($id)
    {
        return $this->complaintRepo->findById($id);
    }

    public function getComplaintByResi($resiNumber)
    {
        return $this->complaintRepo->findByResi($resiNumber);
    }

    public function respondToComplaint($id, $helpdeskId, $responseText)
    {
        $helpdesk = $this->userRepo->findById($helpdeskId);
        if (!$helpdesk || $helpdesk->role !== 'helpdesk') {
            throw new \Exception('Helpdesk not found or invalid role');
        }

        $complaint = $this->complaintRepo->findById($id);
        if (!$complaint) {
            throw new \Exception('Complaint not found');
        }

        $responderData = [
            [
                'name' => $helpdesk->name,
                'npp' => $helpdesk->npp,
                'date' => now()->toDateTimeString()
            ]
        ];

        $result = $this->complaintRepo->respond($id, $responderData, $responseText);

        if ($result && isset($complaint->maker[0]['email'])) {
            $this->sendEmailResponse(
                $complaint->maker[0]['email'],
                $complaint->maker[0]['name'],
                $complaint->maker[0]['subject'],
                $responseText,
                $helpdesk->name
            );
        }

        return $result;
    }

    public function closeComplaint($id)
    {
        $complaint = $this->complaintRepo->findById($id);
        if (!$complaint) {
            throw new \Exception('Complaint not found');
        }

        return $this->complaintRepo->close($id);
    }

    public function deleteComplaint($id)
    {
        $complaint = $this->complaintRepo->findById($id);
        if (!$complaint) {
            throw new \Exception('Complaint not found');
        }

        return $this->complaintRepo->delete($id);
    }

    public function getComplaintStats()
    {
        return $this->complaintRepo->getStats();
    }

    private function sendEmailResponse($email, $name, $subject, $responseText, $helpdeskName)
    {
        try {
            Mail::raw("Kepada Yth. {$name},

Terima kasih telah menghubungi Bank Lampung.

Perihal: {$subject}

Respon kami:
{$responseText}

Jika ada pertanyaan lebih lanjut, silakan hubungi kami kembali.

Hormat kami,
{$helpdeskName}
Helpdesk Bank Lampung", function ($message) use ($email, $subject) {
                $message->to($email)
                        ->subject("Re: {$subject}");
            });
        } catch (\Exception $e) {
            \Log::error('Failed to send email: ' . $e->getMessage());
        }
    }
}
