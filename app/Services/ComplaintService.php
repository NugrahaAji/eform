<?php

namespace App\Services;

use App\Repositories\ComplaintRepository;
use App\Repositories\UserRepository;
use Exception;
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
            'status' => 'pending',
            'maker' => [
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'rekening' => $data['rekening'],
                    'subject' => $data['subject'],
                    'detail' => $data['detail']
                ]
            ]
        ];

        return $this->complaintRepo->create($complaintData);
    }

    public function getAllComplaints()
    {
        return $this->complaintRepo->all();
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
        $complaint = $this->complaintRepo->findById($id);
        if (!$complaint) {
            return('Complaint not found');
        }
        return $complaint;
    }

    public function respondToComplaint($id, $helpdeskId, $responseText)
    {
        $helpdesk = $this->userRepo->findById($helpdeskId);
        if (!$helpdesk || $helpdesk->role !== 'helpdesk') {
            return('Helpdesk not found or invalid role');
        }

        $complaint = $this->complaintRepo->findById($id);
        if (!$complaint) {
            return('Complaint not found');
        }

        $responderData = [
            [
                'name' => $helpdesk->name,
                'npp' => $helpdesk->npp,
                'date' => now()->toDateTimeString()
            ]
        ];

        $result = $this->complaintRepo->respond($id, $responderData, $responseText);

        // Send email response using Mailtrap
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
        return $this->complaintRepo->close($id);
    }

    public function deleteComplaint($id)
    {
        return $this->complaintRepo->delete($id);
    }

    public function getComplaintStats()
    {
        return $this->complaintRepo->getStats();
    }

    private function sendEmailResponse($email, $name, $subject, $responseText, $helpdeskName)
    {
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
    }
}
