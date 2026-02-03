<?php

namespace App\Services;

use App\Repositories\ComplaintRepository;
use App\Repositories\UserRepository;
use App\Mail\ResponseMail;
use App\Mail\NotificationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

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
                throw new \Exception('Repository gagal membuat complaint');
            }

            // Kirim email notifikasi ke nasabah
            $recipientEmail = $complaint->maker[0]['email'] ?? null;
            $recipientName = $complaint->maker[0]['name'] ?? 'Nasabah';

            if ($recipientEmail) {
                try {
                    Mail::to($recipientEmail)->send(new NotificationMail($complaint));

                    Log::info('Notification email sent successfully', [
                        'complaint_id' => $complaint->_id,
                        'recipient_email' => $recipientEmail,
                        'resi_number' => $complaint->resi_number
                    ]);
                } catch (\Exception $e) {
                    // Log error tapi tetap lanjut karena complaint sudah tersimpan
                    Log::error('Failed to send notification email', [
                        'complaint_id' => $complaint->_id,
                        'recipient_email' => $recipientEmail,
                        'error' => $e->getMessage()
                    ]);
                }
            } else {
                Log::warning('No email found for complaint notification', [
                    'complaint_id' => $complaint->_id
                ]);
            }

            return $complaint;

        } catch (\Exception $e) {
            Log::error('Error in createComplaint service: ' . $e->getMessage());
            throw $e;
        }
    }

        public function formatComplaintsForTable($complaints)
{
    return $complaints->map(function ($complaint) {
        return [
            'id' => $complaint->_id ?? $complaint->id,
            'name' => $complaint->maker[0]['name'] ?? '-',
            'subject' => $complaint->subject ?? '-',
            'email' => $complaint->maker[0]['email'] ?? '-',
            'phone' => $complaint->maker[0]['phone'] ?? '-',
            'status' => $complaint->status ?? '-',
            'respond_date' => $complaint->respond_date ?? $complaint->updated_at ?? null,
            'resi_number' => $complaint->resi_number ?? '-',

            // Custom searchable string for search functionality
            'searchable' => strtolower(
                ($complaint->maker[0]['name'] ?? '') . ' ' .
                ($complaint->subject ?? '') . ' ' .
                ($complaint->maker[0]['email'] ?? '') . ' ' .
                ($complaint->maker[0]['phone'] ?? '') . ' ' .
                ($complaint->resi_number ?? '')
            ),
        ];
    })->toArray();
}

    public function respondToComplaint($id, $responseText)
    {
        try {
            // Cari complaint
            $complaint = $this->complaintRepo->findById($id);
            if (!$complaint) {
                return false;
            }

            // Update complaint dengan response
            $result = $this->complaintRepo->respond($id, $responseText);

            if (!$result) {
                return false;
            }

            // Ambil complaint yang sudah di-update untuk mendapat data terbaru
            $updatedComplaint = $this->complaintRepo->findById($id);

            // Ambil email dari maker
            $recipientEmail = $updatedComplaint->maker[0]['email'] ?? null;
            $recipientName = $updatedComplaint->maker[0]['name'] ?? 'Nasabah';

            // Kirim email jika email tersedia
            if ($recipientEmail) {
                try {
                    Mail::to($recipientEmail)->send(new ResponseMail($updatedComplaint, $responseText));

                    Log::info('Response email sent successfully', [
                        'complaint_id' => $id,
                        'recipient_email' => $recipientEmail,
                        'resi_number' => $updatedComplaint->resi_number
                    ]);
                } catch (\Exception $e) {
                    // Log error tapi tetap return true karena update sudah berhasil
                    Log::error('Failed to send response email', [
                        'complaint_id' => $id,
                        'recipient_email' => $recipientEmail,
                        'error' => $e->getMessage()
                    ]);
                }
            } else {
                Log::warning('No email found for complaint', [
                    'complaint_id' => $id
                ]);
            }

            return $result;

        } catch (\Exception $e) {
            Log::error('Error in respondToComplaint', [
                'complaint_id' => $id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    // ===== GET functions
    public function getAllComplaints()
    {
        return $this->complaintRepo->all()->map(function ($complaint) {
            return [
                'id' => $complaint->_id,
                'resi_number' => $complaint->resi_number,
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
                'resi_number' => $complaint->resi_number,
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
                'resi_number' => $complaint->resi_number,
                'name' => $complaint->maker[0]['name'] ?? '-',
                'email' => $complaint->maker[0]['email'] ?? '-',
                'phone' => $complaint->maker[0]['phone'] ?? '-',
                'subject' => $complaint->subject ?? '-',
                'status' => $complaint->status,
                'respond_date' => $complaint->respond_date ?? $complaint->updated_at ?? null,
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
