<?php

namespace App\Services;

use App\Repositories\CreditApplicationRepository;
use App\Repositories\UserRepository;
use App\Repositories\OfficeRepository;
use Exception;
use Illuminate\Support\Facades\Mail;

class CreditApplicationService
{
    protected $applicationRepo;
    protected $userRepo;
    protected $officeRepo;

    public function __construct(
        CreditApplicationRepository $applicationRepo,
        UserRepository $userRepo,
        OfficeRepository $officeRepo
    ) {
        $this->applicationRepo = $applicationRepo;
        $this->userRepo = $userRepo;
        $this->officeRepo = $officeRepo;
    }

    public function createApplication(array $data)
    {
        $office = $this->officeRepo->findByCode($data['office_code']);
        if (!$office) {
            return('Office not found');
        }

        $data['office_name'] = $office->name;
        $data['status'] = 'SUBMIT';

        $application = $this->applicationRepo->create($data);

        // Send email notification to applicant
        $this->sendEmailNotification($application, 'submit');

        return $application;
    }

    public function checkByCs($id, $csId)
    {
        $cs = $this->userRepo->findById($csId);
        if (!$cs || $cs->role !== 'cs') {
            return('CS not found or invalid role');
        }

        $checkerData = [
            'name' => $cs->name,
            'npp' => $cs->npp,
            'date' => now()->toDateTimeString()
        ];

        $application = $this->applicationRepo->checkByCs($id, $checkerData);

        // Send email notification
        $this->sendEmailNotification($application, 'checked');

        return $application;
    }

    public function reviewBySpv($id, $spvId)
    {
        $spv = $this->userRepo->findById($spvId);
        if (!$spv || $spv->role !== 'supervisor') {
            return('Supervisor not found or invalid role');
        }

        $reviewerData = [
            'name' => $spv->name,
            'npp' => $spv->npp,
            'date' => now()->toDateTimeString()
        ];

        $application = $this->applicationRepo->reviewBySpv($id, $reviewerData);

        // Send email notification
        $this->sendEmailNotification($application, 'reviewed');

        return $application;
    }

    public function validateByKepalaCabang($id, $kepalaCabangId)
    {
        $kepalaCabang = $this->userRepo->findById($kepalaCabangId);
        if (!$kepalaCabang || $kepalaCabang->role !== 'kepala_cabang') {
            return('Kepala Cabang not found or invalid role');
        }

        $validatorData = [
            'name' => $kepalaCabang->name,
            'npp' => $kepalaCabang->npp,
            'date' => now()->toDateTimeString()
        ];

        $application = $this->applicationRepo->validateByKepalaCabang($id, $validatorData);

        // Send email notification
        $this->sendEmailNotification($application, 'approved');

        return $application;
    }

    public function reject($id, $responseDetail, $rejectorId)
    {
        $rejector = $this->userRepo->findById($rejectorId);
        if (!$rejector) {
            return('Rejector not found');
        }

        $rejectorData = [
            'name' => $rejector->name,
            'npp' => $rejector->npp,
            'date' => now()->toDateTimeString()
        ];

        $application = $this->applicationRepo->reject($id, $responseDetail, $rejectorData, $rejector->role);

        // Send email notification
        $this->sendEmailNotification($application, 'rejected');

        return $application;
    }

    public function getApplicationsByOffice($officeCode)
    {
        return $this->applicationRepo->getByOfficeCode($officeCode);
    }

    public function getApplicationsByStatus($status, $officeCode = null)
    {
        return $this->applicationRepo->getByStatus($status, $officeCode);
    }

    public function getApplicationDetail($id)
    {
        $application = $this->applicationRepo->findById($id);
        if (!$application) {
            return('Application not found');
        }
        return $application;
    }

    public function deleteApplication($id)
    {
        return $this->applicationRepo->delete($id);
    }

    public function getStatsByOffice($officeCode)
    {
        return $this->applicationRepo->getStatsByOffice($officeCode);
    }

    public function searchApplications($keyword, $officeCode = null)
    {
        return $this->applicationRepo->search($keyword, $officeCode);
    }

    private function sendEmailNotification($application, $status)
    {
        // Get applicant email from maker array
        if (isset($application->maker[0]['email'])) {
            $email = $application->maker[0]['email'];
            $name = $application->maker[0]['name'];

            $statusMessages = [
                'submit' => 'Pengajuan kredit Anda telah diterima',
                'checked' => 'Pengajuan kredit Anda telah divalidasi oleh CS',
                'reviewed' => 'Pengajuan kredit Anda telah direview oleh Supervisor',
                'approved' => 'Selamat! Pengajuan kredit Anda telah disetujui',
                'rejected' => 'Mohon maaf, pengajuan kredit Anda ditolak'
            ];

            $subject = $statusMessages[$status] ?? 'Update Status Pengajuan Kredit';

            // Using Mailtrap for email
            Mail::raw("Kepada Yth. {$name},

{$subject}.

Status: {$application->status}
" . ($status === 'rejected' ? "Alasan: {$application->response_detail}" : '') . "

Terima kasih,
Bank Lampung", function ($message) use ($email, $subject) {
                $message->to($email)
                        ->subject($subject);
            });
        }
    }
}
