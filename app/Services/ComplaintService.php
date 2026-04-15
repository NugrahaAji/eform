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
        $this->userRepo      = $userRepo;
    }

    // ===================================================
    // CREATE
    // ===================================================

    public function createComplaint(array $data)
    {
        try {
            $complaintData = [
                'status'        => 'SUBMITTED',
                'resi_number'   => 'PO' . strtoupper(uniqid()),
                // maker is now a plain OBJECT (not array of objects)
                'maker'         => [
                    'name'     => $data['name'],
                    'email'    => $data['email'],
                    'phone'    => $data['phone'],
                    'rekening' => $data['rekening'] ?? null,
                ],
                'subject'       => $data['subject'],
                'detail'        => $data['detail'],
                'responder'     => null,
                'response_text' => null,
                'response_date' => null,
            ];

            $complaint = $this->complaintRepo->create($complaintData);

            if (!$complaint) {
                throw new \Exception('Repository gagal membuat complaint');
            }

            $recipientEmail = $complaint->maker['email'] ?? null;

            if ($recipientEmail) {
                try {
                    Mail::to($recipientEmail)->send(new NotificationMail($complaint));
                    Log::info('Notification email sent successfully', [
                        'complaint_id'    => $complaint->_id,
                        'recipient_email' => $recipientEmail,
                        'resi_number'     => $complaint->resi_number,
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to send notification email', [
                        'complaint_id'    => $complaint->_id,
                        'recipient_email' => $recipientEmail,
                        'error'           => $e->getMessage(),
                    ]);
                }
            } else {
                Log::warning('No email found for complaint notification', ['complaint_id' => $complaint->_id]);
            }

            return $complaint;

        } catch (\Exception $e) {
            Log::error('Error in createComplaint service: ' . $e->getMessage());
            throw $e;
        }
    }

    // ===================================================
    // RESPOND
    // ===================================================

    public function respondToComplaint($id, $responseText, $responderName = null)
    {
        try {
            $complaint = $this->complaintRepo->findById($id);

            if (!$complaint) {
                return false;
            }

            $result = $this->complaintRepo->respond($id, $responseText, $responderName);

            if (!$result) {
                return false;
            }

            $updatedComplaint = $this->complaintRepo->findById($id);
            $recipientEmail   = $updatedComplaint->maker['email'] ?? null;

            if ($recipientEmail) {
                try {
                    Mail::to($recipientEmail)->send(new ResponseMail($updatedComplaint, $responseText));
                    Log::info('Response email sent successfully', [
                        'complaint_id'    => $id,
                        'recipient_email' => $recipientEmail,
                        'resi_number'     => $updatedComplaint->resi_number,
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to send response email', [
                        'complaint_id'    => $id,
                        'recipient_email' => $recipientEmail,
                        'error'           => $e->getMessage(),
                    ]);
                }
            } else {
                Log::warning('No email found for complaint', ['complaint_id' => $id]);
            }

            return $result;

        } catch (\Exception $e) {
            Log::error('Error in respondToComplaint', ['complaint_id' => $id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    // ===================================================
    // READ / LISTING
    // ===================================================

    public function getPendingComplaints()
    {
        return $this->complaintRepo->getPending();
    }

    public function getRespondedComplaints()
    {
        return $this->complaintRepo->getResponded();
    }

    /**
     * Returns formatted array usable as table rows.
     */
    public function formatComplaintsForTable($complaints)
    {
        return $complaints->map(fn ($complaint) => [
            'id'          => (string) ($complaint->_id ?? $complaint->id),
            'name'        => $complaint->maker['name'] ?? '-',
            'subject'     => $complaint->subject ?? '-',
            'email'       => $complaint->maker['email'] ?? '-',
            'phone'       => $complaint->maker['phone'] ?? '-',
            'rekening'    => $complaint->maker['rekening'] ?? '-',
            'status'      => $complaint->status ?? '-',
            'respond_date'=> $complaint->response_date ?? $complaint->updated_at ?? null,
            'resi_number' => $complaint->resi_number ?? '-',
            'created_at'  => $complaint->created_at ?? null,
            'searchable'  => strtolower(
                ($complaint->maker['name'] ?? '') . ' ' .
                ($complaint->subject ?? '') . ' ' .
                ($complaint->maker['email'] ?? '') . ' ' .
                ($complaint->maker['phone'] ?? '') . ' ' .
                ($complaint->resi_number ?? '')
            ),
        ])->toArray();
    }

    /**
     * Single call to get all complaint stats for a dashboard.
     * Delegates to the repository's optimized getStats().
     */
    public function getComplaintStats()
    {
        return $this->complaintRepo->getStats();
    }

    /**
     * Returns all stat counts + today counts in one service call
     * for dashboard controllers that need both.
     */
    public function getDashboardStats()
    {
        $stats         = $this->complaintRepo->getStats();
        $todayPending  = $this->complaintRepo->getTodayPending()->count();
        $todayResponded = $this->complaintRepo->getTodayResponded()->count();

        return array_merge($stats, [
            'today_pending'   => $todayPending,
            'today_responded' => $todayResponded,
        ]);
    }

    public function getTodaysPendingCount()
    {
        return $this->complaintRepo->getTodayPending()->count();
    }

    public function getTodaysRespondedCount()
    {
        return $this->complaintRepo->getTodayResponded()->count();
    }

    public function getComplaintById($id)
    {
        $complaint = $this->complaintRepo->findById($id);

        if (!$complaint) {
            return null;
        }

        return [
            'id'            => $complaint->_id ?? $complaint->id,
            'resi_number'   => $complaint->resi_number ?? '-',
            'status'        => $complaint->status ?? '-',
            'subject'       => $complaint->subject ?? '-',
            'detail'        => $complaint->detail ?? '-',

            'name'          => $complaint->maker['name'] ?? '-',
            'email'         => $complaint->maker['email'] ?? '-',
            'phone'         => $complaint->maker['phone'] ?? '-',
            'rekening'      => $complaint->maker['rekening'] ?? '-',

            'responder'     => $complaint->responder ?? null,
            'response_text' => $complaint->response_text ?? null,
            'response_date' => $complaint->response_date ?? null,

            'created_at'    => $complaint->created_at ?? null,
            'updated_at'    => $complaint->updated_at ?? null,
        ];
    }

    public function getComplaintByResi($resiNumber)
    {
        $complaint = $this->complaintRepo->findByResi($resiNumber);

        if (!$complaint) {
            return null;
        }

        return $this->getComplaintById($complaint->_id);
    }

    public function getComplaintStatusByResi($resiNumber)
    {
        $complaint = $this->getComplaintByResi($resiNumber);

        if (!$complaint) {
            return null;
        }

        return $complaint['status'] ?? null;
    }

    // ===================================================
    // DELETE
    // ===================================================

    public function deleteComplaint($id)
    {
        $complaint = $this->complaintRepo->findById($id);

        if (!$complaint) {
            return false;
        }

        return $this->complaintRepo->delete($id);
    }
}
