<?php

namespace App\Services;

use App\Repositories\CreditApplicationRepository;
use App\Models\CreditApplication;
use App\Mail\CreditNotificationMail;
use App\Mail\CreditApprovedMail;
use App\Mail\CreditRejectedMail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CreditApplicationService
{
    protected $creditAppRepo;

    public function __construct(CreditApplicationRepository $creditAppRepo)
    {
        $this->creditAppRepo = $creditAppRepo;
    }

    public function createApplication(array $requestData)
    {
        try {
            // Upload files
            $personalFile = $this->uploadFile($requestData['personal_file'] ?? null, 'personal');
            $familyFile = $this->uploadFile($requestData['family_file'] ?? null, 'family');
            $creditFile = $this->uploadFile($requestData['credit_file'] ?? null, 'credit');

            // Generate resi number
            $resiNumber = $this->creditAppRepo->generateResiNumber();

            // Struktur data sesuai MongoDB schema
            $applicationData = [
                'resi_number' => $resiNumber,
                'status' => CreditApplication::STATUS_SUBMITTED,
                'response_detail' => null,
                'office_code' => $requestData['office_code'],
                'maker' => [
                    'personal_data' => [
                        'name' => $requestData['name'],
                        'NIK' => $requestData['nik'],
                        'NPWP' => $requestData['NPWP'] ?? null,
                        'bornDate' => $requestData['born_date'],
                        'bornPlace' => $requestData['born_place'],
                        'gender' => $requestData['gender'],
                        'phone' => $requestData['phone'],
                        'email' => $requestData['email'],
                        'religion' => $requestData['religion'],
                        'adress' => [
                            'province' => $requestData['province'],
                            'city' => $requestData['city'],
                            'district' => $requestData['district'],
                            'posCode' => $requestData['pos_code'],
                            'detail' => $requestData['address_detail'],
                        ],
                        'file' => $personalFile,
                    ],
                    'job_data' => [
                        'name' => $requestData['job_name'],
                        'unit' => $requestData['job_unit'],
                        'position' => $requestData['job_position'],
                        'status' => $requestData['job_status'],
                        'term' => $requestData['job_term'],
                        'NPWP' => $requestData['job_npwp'] ?? null,
                        'adress' => [
                            'province' => $requestData['job_province'],
                            'city' => $requestData['job_city'],
                            'district' => $requestData['job_district'],
                            'posCode' => $requestData['job_pos_code'],
                            'detail' => $requestData['job_address_detail'],
                        ],
                    ],
                    'family_data' => [
                        'father_name' => $requestData['father_name'],
                        'mother_name' => $requestData['mother_name'],
                        'father_NIK' => $requestData['father_nik'],
                        'mother_NIK' => $requestData['mother_nik'],
                        'emergency_contact' => [
                            'name' => $requestData['emergency_name'],
                            'status' => $requestData['emergency_status'],
                            'phone' => $requestData['emergency_phone'],
                        ],
                        'adress' => [
                            'province' => $requestData['family_province'],
                            'city' => $requestData['family_city'],
                            'district' => $requestData['family_district'],
                            'posCode' => $requestData['family_pos_code'],
                            'detail' => $requestData['family_address_detail'],
                        ],
                        'file' => $familyFile,
                    ],
                    'credit_data' => [
                        'amount' => $requestData['credit_amount'],
                        'term' => $requestData['credit_term'],
                        'income' => $requestData['income'],
                        'additional_income' => $requestData['additional_income'] ?? 0,
                        'office_code' => $requestData['office_code'],
                        'purposes' => $requestData['purposes'],
                        'file' => $creditFile,
                    ],
                ],
                'checker' => null,
            ];

            // Simpan ke database
            $application = $this->creditAppRepo->create($applicationData);

            // Kirim email notifikasi ke nasabah
            try {
                Mail::to($requestData['email'])->send(new CreditNotificationMail($application));
                Log::info('Credit notification email sent', [
                    'resi_number' => $resiNumber,
                    'email' => $requestData['email']
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send credit notification email', [
                    'resi_number' => $resiNumber,
                    'email' => $requestData['email'],
                    'error' => $e->getMessage()
                ]);
                // Tidak menghentikan proses meskipun email gagal
            }

            Log::info('Credit application created successfully', [
                'resi_number' => $resiNumber,
                'applicant_name' => $requestData['name']
            ]);

            return [
                'success' => true,
                'data' => $application,
                'resi_number' => $resiNumber
            ];

        } catch (\Exception $e) {
            Log::error('Failed to create credit application', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Gagal menyimpan pengajuan kredit: ' . $e->getMessage()
            ];
        }
    }

    public function approveApplication($id, $checkerData)
    {
        try {
            // Cek apakah aplikasi exists
            $application = $this->creditAppRepo->findById($id);

            if (!$application) {
                return ['success' => false, 'message' => 'Aplikasi tidak ditemukan'];
            }

            // Cek apakah status masih SUBMITTED
            if ($application->status !== CreditApplication::STATUS_SUBMITTED) {
                return ['success' => false, 'message' => 'Aplikasi tidak dapat disetujui. Status: ' . $application->status];
            }

            // Update status
            $statusUpdated = $this->creditAppRepo->updateStatus($id, CreditApplication::STATUS_SUCCESS);

            if (!$statusUpdated) {
                return ['success' => false, 'message' => 'Gagal mengubah status aplikasi'];
            }

            // Add checker data
            $checkerAdded = $this->creditAppRepo->addChecker($id, [
                'name' => $checkerData['name'],
                'npp' => $checkerData['npp'],
            ]);

            if (!$checkerAdded) {
                Log::warning('Checker data failed to add', ['id' => $id]);
            }

            // Refresh application data setelah update
            $application = $this->creditAppRepo->findById($id);

            // Kirim email approval ke nasabah
            try {
                $email = $application->maker['personal_data']['email'] ?? null;
                if ($email) {
                    Mail::to($email)->send(new CreditApprovedMail($application));
                    Log::info('Credit approved email sent', [
                        'id' => $id,
                        'email' => $email,
                        'resi_number' => $application->resi_number
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to send credit approved email', [
                    'id' => $id,
                    'error' => $e->getMessage()
                ]);
                // Tidak menghentikan proses meskipun email gagal
            }

            Log::info('Credit application approved', ['id' => $id]);

            return ['success' => true, 'message' => 'Aplikasi kredit berhasil disetujui'];

        } catch (\Exception $e) {
            Log::error('Failed to approve credit application', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return ['success' => false, 'message' => 'Gagal menyetujui aplikasi: ' . $e->getMessage()];
        }
    }

    public function rejectApplication($id, $responseDetail, $checkerData)
    {
        try {
            // Cek apakah aplikasi exists
            $application = $this->creditAppRepo->findById($id);

            if (!$application) {
                return ['success' => false, 'message' => 'Aplikasi tidak ditemukan'];
            }

            // Cek apakah status masih SUBMITTED
            if ($application->status !== CreditApplication::STATUS_SUBMITTED) {
                return ['success' => false, 'message' => 'Aplikasi tidak dapat ditolak. Status: ' . $application->status];
            }

            // Update status dengan alasan penolakan
            $statusUpdated = $this->creditAppRepo->updateStatus($id, CreditApplication::STATUS_REJECTED, $responseDetail);

            if (!$statusUpdated) {
                return ['success' => false, 'message' => 'Gagal mengubah status aplikasi'];
            }

            // Add checker data
            $checkerAdded = $this->creditAppRepo->addChecker($id, [
                'name' => $checkerData['name'],
                'npp' => $checkerData['npp'],
            ]);

            if (!$checkerAdded) {
                Log::warning('Checker data failed to add', ['id' => $id]);
            }

            // Refresh application data setelah update
            $application = $this->creditAppRepo->findById($id);

            // Kirim email rejection ke nasabah
            try {
                $email = $application->maker['personal_data']['email'] ?? null;
                if ($email) {
                    Mail::to($email)->send(new CreditRejectedMail($application, $responseDetail));
                    Log::info('Credit rejected email sent', [
                        'id' => $id,
                        'email' => $email,
                        'resi_number' => $application->resi_number
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to send credit rejected email', [
                    'id' => $id,
                    'error' => $e->getMessage()
                ]);
                // Tidak menghentikan proses meskipun email gagal
            }

            Log::info('Credit application rejected', [
                'id' => $id,
                'reason' => $responseDetail
            ]);

            return ['success' => true, 'message' => 'Aplikasi kredit berhasil ditolak'];

        } catch (\Exception $e) {
            Log::error('Failed to reject credit application', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return ['success' => false, 'message' => 'Gagal menolak aplikasi: ' . $e->getMessage()];
        }
    }

    public function getSubmittedApplications($officeCode = null)
    {
        return $this->creditAppRepo->findByStatus(CreditApplication::STATUS_SUBMITTED, $officeCode);
    }

    public function getApprovedApplications($officeCode = null)
    {
        return $this->creditAppRepo->findByStatus(CreditApplication::STATUS_SUCCESS, $officeCode);
    }

    public function getRejectedApplications($officeCode = null)
    {
        return $this->creditAppRepo->findByStatus(CreditApplication::STATUS_REJECTED, $officeCode);
    }

    public function getApplicationDetail($id)
    {
        $application = $this->creditAppRepo->findById($id);

        if (!$application) {
            return null;
        }

        // Helper untuk get nested value dengan fallback
        $maker = $application->maker ?? [];
        $personalData = $maker['personal_data'] ?? [];
        $jobData = $maker['job_data'] ?? [];
        $familyData = $maker['family_data'] ?? [];
        $creditData = $maker['credit_data'] ?? [];
        $personalAddress = $personalData['adress'] ?? [];
        $jobAddress = $jobData['adress'] ?? [];
        $familyAddress = $familyData['adress'] ?? [];
        $emergencyContact = $familyData['emergency_contact'] ?? [];

        // Format data untuk view
        return [
            'id' => $application->_id,
            'resi_number' => $application->resi_number ?? '-',
            'status' => $application->status ?? '-',
            'response_detail' => $application->response_detail ?? null,
            'office_code' => $application->office_code ?? '-',

            // Personal Data - DIPERBAIKI KEY NAMES
            'name' => $personalData['name'] ?? '-',
            'nik' => $personalData['NIK'] ?? '-',
            'NPWP' => $personalData['NPWP'] ?? '-',
            'date_of_birth' => $personalData['bornDate'] ?? '-', // FIXED
            'place_of_birth' => $personalData['bornPlace'] ?? '-', // FIXED
            'gender' => $personalData['gender'] ?? '-',
            'religion' => $personalData['religion'] ?? '-', // TAMBAHKAN INI
            'marital_status' => $personalData['marital_status'] ?? '-', // TAMBAHKAN INI
            'phone' => $personalData['phone'] ?? '-',
            'email' => $personalData['email'] ?? '-',

            // Personal Address - DIPERBAIKI
            'address' => $personalAddress['detail'] ?? '-',
            'province' => $personalAddress['province'] ?? '-',
            'city' => $personalAddress['city'] ?? '-',
            'district' => $personalAddress['district'] ?? '-',
            'postal_code' => $personalAddress['posCode'] ?? '-',

            // File URLs - TAMBAHKAN STORAGE URL
            'ktp_url' => $personalData['file'] ? Storage::url($personalData['file']) : null,

            // Job Data - DIPERBAIKI KEY NAMES
            'workplace_name' => $jobData['name'] ?? '-', // FIXED
            'work_unit' => $jobData['unit'] ?? '-', // FIXED
            'job_title' => $jobData['position'] ?? '-', // FIXED
            'employment_status' => $jobData['status'] ?? '-', // FIXED
            'years_of_work' => $jobData['term'] ?? '-', // FIXED
            'job_npwp' => $jobData['NPWP'] ?? '-',

            // Job Address
            'workplace_address' => $jobAddress['detail'] ?? '-',
            'job_province' => $jobAddress['province'] ?? '-',
            'job_city' => $jobAddress['city'] ?? '-',
            'job_district' => $jobAddress['district'] ?? '-',
            'job_postal_code' => $jobAddress['posCode'] ?? '-',

            // Family Data
            'father_name' => $familyData['father_name'] ?? '-',
            'mother_name' => $familyData['mother_name'] ?? '-',
            'father_nik' => $familyData['father_NIK'] ?? '-',
            'mother_nik' => $familyData['mother_NIK'] ?? '-',

            // Family Address
            'family_address' => $familyAddress['detail'] ?? '-',
            'family_province' => $familyAddress['province'] ?? '-',
            'family_city' => $familyAddress['city'] ?? '-',
            'family_district' => $familyAddress['district'] ?? '-',
            'family_postal_code' => $familyAddress['posCode'] ?? '-',

            // File URLs
            'kk_url' => $familyData['file'] ? Storage::url($familyData['file']) : null,

            // Emergency Contact
            'emergency_name' => $emergencyContact['name'] ?? '-',
            'emergency_phone' => $emergencyContact['phone'] ?? '-',
            'emergency_relation' => $emergencyContact['status'] ?? '-',

            // Credit Data
            'amount' => $creditData['amount'] ?? 0,
            'term' => $creditData['term'] ?? 0,
            'monthly_income' => $creditData['income'] ?? 0, // FIXED
            'additional_income' => $creditData['additional_income'] ?? 0,
            'purpose' => $creditData['purposes'] ?? '-', // FIXED (singular)

            // File URLs
            'slip_url' => $creditData['file'] ? Storage::url($creditData['file']) : null,

            // Checker Data
            'checker' => $application->checker ?? null,
            'checker_name' => $application->checker['name'] ?? null,
            'checker_npp' => $application->checker['npp'] ?? null,

            // Timestamps
            'created_at' => $application->created_at ?? null,
            'updated_at' => $application->updated_at ?? null,
        ];
    }

    public function getApplicationByResiNumber($resiNumber)
    {
        return $this->creditAppRepo->findByResiNumber($resiNumber);
    }

    public function deleteApplication($id)
    {
        try {
            // Hapus files terkait jika ada
            $application = $this->creditAppRepo->findById($id);

            if ($application) {
                $this->deleteApplicationFiles($application);
            }

            $this->creditAppRepo->delete($id);

            Log::info('Credit application deleted', ['id' => $id]);

            return ['success' => true, 'message' => 'Aplikasi berhasil dihapus'];

        } catch (\Exception $e) {
            Log::error('Failed to delete credit application', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return ['success' => false, 'message' => 'Gagal menghapus aplikasi: ' . $e->getMessage()];
        }
    }

    public function restoreApplication($id)
    {
        try {
            $this->creditAppRepo->restore($id);

            Log::info('Credit application restored', ['id' => $id]);

            return ['success' => true, 'message' => 'Aplikasi berhasil dipulihkan'];

        } catch (\Exception $e) {
            Log::error('Failed to restore credit application', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return ['success' => false, 'message' => 'Gagal memulihkan aplikasi: ' . $e->getMessage()];
        }
    }

    public function getDashboardStatistics($officeCode = null)
    {
        return $this->creditAppRepo->getStatistics($officeCode);
    }

    public function getIndexData($officeCode = null)
    {
        $applications = $this->creditAppRepo->findByStatus(CreditApplication::STATUS_SUBMITTED, $officeCode);
        $stats = $this->getDashboardStatistics($officeCode);

        return [
            'applications' => $applications->map(function($app) {
                return [
                    'id' => $app->_id,
                    'name' => $app->maker['personal_data']['name'] ?? '-',
                    'email' => $app->maker['personal_data']['email'] ?? '-',
                    'purposes' => $app->maker['credit_data']['purposes'] ?? '-',
                    'amount' => $app->maker['credit_data']['amount'] ?? 0,
                    'term' => $app->maker['credit_data']['term'] ?? 0,
                    'resi_number' => $app->resi_number ?? '-',
                    'status' => $app->status ?? '-',
                    'created_at' => $app->created_at ?? null,
                ];
            }),
            'applicationTotals' => $stats['total'],
            'applicationApproved' => $stats['approved'],
            'applicationSubmitted' => $stats['submitted'],
            'applicationTodaySubmitted' => $stats['today_submitted'],
            'applicationTodayApproved' => $stats['today_approved'],
        ];
    }

    public function formatApplicationsForTable($applications)
    {
        return $applications->map(function($app) {
            return [

                'id' => (string)($app->_id ?? $app->id),
                'name' => $app->maker['personal_data']['name'] ?? '-',
                'email' => $app->maker['personal_data']['email'] ?? '-',
                'phone' => $app->maker['personal_data']['phone'] ?? '-',
                'credit_amount' => $app->maker['credit_data']['amount'] ?? 0,
                'status' => $app->status ?? '-',
                'resi_number' => $app->resi_number ?? '-',
                'processed_at' => $app->updated_at ?? $app->created_at ?? null,
                'created_at' => $app->created_at ?? null,

                // Searchable
                'searchable' => strtolower(
                    ($app->maker['personal_data']['name'] ?? '') . ' ' .
                    ($app->maker['personal_data']['email'] ?? '') . ' ' .
                    ($app->maker['personal_data']['phone'] ?? '') . ' ' .
                    ($app->resi_number ?? '')
                ),
            ];
        })->toArray();
    }

    protected function uploadFile($file, $type)
    {
        if (!$file) {
            return null;
        }

        try {
            $filename = time() . '_' . $type . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('credit_applications/' . $type, $filename, 'public');

            return $path;
        } catch (\Exception $e) {
            Log::error('File upload failed', [
                'type' => $type,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    protected function deleteApplicationFiles($application)
    {
        $files = [
            $application->maker['personal_data']['file'] ?? null,
            $application->maker['family_data']['file'] ?? null,
            $application->maker['credit_data']['file'] ?? null,
        ];

        foreach ($files as $file) {
            if ($file && Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }
        }
    }

    public function searchApplications($keyword, $status = null, $officeCode = null)
    {
        return $this->creditAppRepo->search($keyword, $status, $officeCode);
    }

    public function getTrashedApplications($officeCode = null)
    {
        return $this->creditAppRepo->getTrashed($officeCode);
    }

    public function isNikExists($nik, $excludeId = null)
    {
        return $this->creditAppRepo->isNikExists($nik, $excludeId);
    }

    public function bulkApprove(array $ids, $checkerData)
    {
        try {
            foreach ($ids as $id) {
                $this->approveApplication($id, $checkerData);
            }

            Log::info('Bulk approve completed', ['count' => count($ids)]);

            return ['success' => true, 'message' => count($ids) . ' aplikasi berhasil disetujui'];

        } catch (\Exception $e) {
            Log::error('Failed to bulk approve', ['error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'Gagal approve aplikasi: ' . $e->getMessage()];
        }
    }

    public function bulkReject(array $ids, $responseDetail, $checkerData)
    {
        try {
            foreach ($ids as $id) {
                $this->rejectApplication($id, $responseDetail, $checkerData);
            }

            Log::info('Bulk reject completed', ['count' => count($ids)]);

            return ['success' => true, 'message' => count($ids) . ' aplikasi berhasil ditolak'];

        } catch (\Exception $e) {
            Log::error('Failed to bulk reject', ['error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'Gagal reject aplikasi: ' . $e->getMessage()];
        }
    }

    public function getStatisticsByOffice($officeCode)
    {
        return $this->creditAppRepo->getStatisticsByOffice($officeCode);
    }

    public function getCreditAmountStatistics($status = null, $officeCode = null)
    {
        return [
            'total' => $this->creditAppRepo->getTotalCreditAmount($status, $officeCode),
            'average' => $this->creditAppRepo->getAverageCreditAmount($status, $officeCode),
        ];
    }
}
