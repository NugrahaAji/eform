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

class CreditApplicationService
{
    protected $creditAppRepo;

    public function __construct(CreditApplicationRepository $creditAppRepo)
    {
        $this->creditAppRepo = $creditAppRepo;
    }

    // ===================================================
    // CREATE
    // ===================================================

    public function createApplication(array $requestData)
    {
        try {
            $personalFile = $this->uploadFile($requestData['personal_file'] ?? null, 'personal');
            $familyFile   = $this->uploadFile($requestData['family_file'] ?? null, 'family');
            $creditFile   = $this->uploadFile($requestData['credit_file'] ?? null, 'credit');

            $resiNumber = $this->creditAppRepo->generateResiNumber();

            $applicationData = [
                'resi_number'     => $resiNumber,
                'status'          => CreditApplication::STATUS_SUBMITTED,
                'response_detail' => null,
                'office_code'     => $requestData['office_code'],
                'maker'           => [
                    'personal_data' => [
                        'name'      => $requestData['name'],
                        'NIK'       => $requestData['nik'],
                        'NPWP'      => $requestData['NPWP'] ?? null,
                        'bornDate'  => $requestData['born_date'],
                        'bornPlace' => $requestData['born_place'],
                        'gender'    => $requestData['gender'],
                        'phone'     => $requestData['phone'],
                        'email'     => $requestData['email'],
                        'religion'  => $requestData['religion'],
                        'adress'    => [
                            'province' => $requestData['province'],
                            'city'     => $requestData['city'],
                            'district' => $requestData['district'],
                            'posCode'  => $requestData['pos_code'],
                            'detail'   => $requestData['address_detail'],
                        ],
                        'file' => $personalFile,
                    ],
                    'job_data' => [
                        'name'     => $requestData['job_name'],
                        'unit'     => $requestData['job_unit'],
                        'position' => $requestData['job_position'],
                        'status'   => $requestData['job_status'],
                        'term'     => $requestData['job_term'],
                        'NPWP'     => $requestData['job_npwp'] ?? null,
                        'adress'   => [
                            'province' => $requestData['job_province'],
                            'city'     => $requestData['job_city'],
                            'district' => $requestData['job_district'],
                            'posCode'  => $requestData['job_pos_code'],
                            'detail'   => $requestData['job_address_detail'],
                        ],
                    ],
                    'family_data' => [
                        'father_name'     => $requestData['father_name'],
                        'mother_name'     => $requestData['mother_name'],
                        'father_NIK'      => $requestData['father_nik'],
                        'mother_NIK'      => $requestData['mother_nik'],
                        'emergency_contact' => [
                            'name'   => $requestData['emergency_name'],
                            'status' => $requestData['emergency_status'],
                            'phone'  => $requestData['emergency_phone'],
                        ],
                        'adress' => [
                            'province' => $requestData['family_province'],
                            'city'     => $requestData['family_city'],
                            'district' => $requestData['family_district'],
                            'posCode'  => $requestData['family_pos_code'],
                            'detail'   => $requestData['family_address_detail'],
                        ],
                        'file' => $familyFile,
                    ],
                    'credit_data' => [
                        'amount'            => $requestData['credit_amount'],
                        'term'              => $requestData['credit_term'],
                        'income'            => $requestData['income'],
                        'additional_income' => $requestData['additional_income'] ?? 0,
                        'office_code'       => $requestData['office_code'],
                        'purposes'          => $requestData['purposes'],
                        'file'              => $creditFile,
                    ],
                ],
                'checker' => null,
            ];

            $application = $this->creditAppRepo->create($applicationData);

            try {
                Mail::to($requestData['email'])->send(new CreditNotificationMail($application));
                Log::info('Credit notification email sent', [
                    'resi_number' => $resiNumber,
                    'email'       => $requestData['email'],
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send credit notification email', [
                    'resi_number' => $resiNumber,
                    'email'       => $requestData['email'],
                    'error'       => $e->getMessage(),
                ]);
            }

            Log::info('Credit application created successfully', [
                'resi_number'    => $resiNumber,
                'applicant_name' => $requestData['name'],
            ]);

            return [
                'success'     => true,
                'data'        => $application,
                'resi_number' => $resiNumber,
            ];

        } catch (\Exception $e) {
            Log::error('Failed to create credit application', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Gagal menyimpan pengajuan kredit: ' . $e->getMessage(),
            ];
        }
    }

    // ===================================================
    // APPROVE / REJECT (atomic — single repository round-trip)
    // ===================================================

    public function approveApplication($id, array $checkerData)
    {
        try {
            $application = $this->creditAppRepo->findById($id);

            if (!$application) {
                return ['success' => false, 'message' => 'Aplikasi tidak ditemukan'];
            }

            if ($application->status !== CreditApplication::STATUS_SUBMITTED) {
                return ['success' => false, 'message' => 'Aplikasi tidak dapat disetujui. Status: ' . $application->status];
            }

            $saved = $this->creditAppRepo->approveWithChecker(
                $id,
                CreditApplication::STATUS_SUCCESS,
                ['name' => $checkerData['name'], 'npp' => $checkerData['npp']]
            );

            if (!$saved) {
                return ['success' => false, 'message' => 'Gagal mengubah status aplikasi'];
            }

            $application = $this->creditAppRepo->findById($id);

            try {
                $email = $application->maker['personal_data']['email'] ?? null;
                if ($email) {
                    Mail::to($email)->send(new CreditApprovedMail($application));
                    Log::info('Credit approved email sent', [
                        'id'          => $id,
                        'email'       => $email,
                        'resi_number' => $application->resi_number,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to send credit approved email', ['id' => $id, 'error' => $e->getMessage()]);
            }

            Log::info('Credit application approved', ['id' => $id]);

            return ['success' => true, 'message' => 'Aplikasi kredit berhasil disetujui'];

        } catch (\Exception $e) {
            Log::error('Failed to approve credit application', [
                'id'    => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return ['success' => false, 'message' => 'Gagal menyetujui aplikasi: ' . $e->getMessage()];
        }
    }

    public function rejectApplication($id, $responseDetail, array $checkerData)
    {
        try {
            $application = $this->creditAppRepo->findById($id);

            if (!$application) {
                return ['success' => false, 'message' => 'Aplikasi tidak ditemukan'];
            }

            if ($application->status !== CreditApplication::STATUS_SUBMITTED) {
                return ['success' => false, 'message' => 'Aplikasi tidak dapat ditolak. Status: ' . $application->status];
            }

            $saved = $this->creditAppRepo->approveWithChecker(
                $id,
                CreditApplication::STATUS_REJECTED,
                ['name' => $checkerData['name'], 'npp' => $checkerData['npp']],
                $responseDetail
            );

            if (!$saved) {
                return ['success' => false, 'message' => 'Gagal mengubah status aplikasi'];
            }

            $application = $this->creditAppRepo->findById($id);

            try {
                $email = $application->maker['personal_data']['email'] ?? null;
                if ($email) {
                    Mail::to($email)->send(new CreditRejectedMail($application, $responseDetail));
                    Log::info('Credit rejected email sent', [
                        'id'          => $id,
                        'email'       => $email,
                        'resi_number' => $application->resi_number,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to send credit rejected email', ['id' => $id, 'error' => $e->getMessage()]);
            }

            Log::info('Credit application rejected', ['id' => $id, 'reason' => $responseDetail]);

            return ['success' => true, 'message' => 'Aplikasi kredit berhasil ditolak'];

        } catch (\Exception $e) {
            Log::error('Failed to reject credit application', [
                'id'    => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return ['success' => false, 'message' => 'Gagal menolak aplikasi: ' . $e->getMessage()];
        }
    }

    // ===================================================
    // READ / LISTING
    // ===================================================

    public function getSubmittedApplications($officeCode = null)
    {
        return $this->creditAppRepo->findByStatus(CreditApplication::STATUS_SUBMITTED, $officeCode);
    }

    /**
     * Returns SUCCESS + REJECTED in a single DB query.
     */
    public function getProcessedApplications($officeCode = null)
    {
        return $this->creditAppRepo->findProcessed($officeCode);
    }

    public function getApplicationDetail($id)
    {
        try {
            // All data access goes through the Repository — no direct Model calls
            $application = $this->creditAppRepo->findById($id);

            if (!$application) {
                return null;
            }

            $maker       = $application->maker ?? [];
            $personalData = $maker['personal_data'] ?? [];
            $jobData      = $maker['job_data'] ?? [];
            $familyData   = $maker['family_data'] ?? [];
            $creditData   = $maker['credit_data'] ?? [];
            $checker      = $application->checker ?? [];

            $generateFileUrl = function ($path) {
                if (!$path) {
                    return null;
                }

                if (!Storage::disk('public')->exists($path)) {
                    Log::warning('File not found in storage', ['path' => $path]);
                    return null;
                }

                $url      = Storage::url($path);
                $urlParts = parse_url($url);
                $parts    = explode('/', $urlParts['path']);

                $encoded = array_map(
                    fn ($part) => $part === 'storage' ? $part : rawurlencode($part),
                    $parts
                );

                return implode('/', $encoded);
            };

            return [
                // Metadata
                'id'              => (string) $application->_id,
                'resi_number'     => $application->resi_number ?? '-',
                'status'          => $application->status ?? 'SUBMITTED',
                'response_detail' => $application->response_detail ?? '',
                'office_code'     => $application->office_code ?? '',

                // Data Pribadi
                'name'            => $personalData['name'] ?? '-',
                'nik'             => $personalData['NIK'] ?? '-',
                'NPWP'            => $personalData['NPWP'] ?? '-',
                'date_of_birth'   => $personalData['bornDate'] ?? '-',
                'place_of_birth'  => $personalData['bornPlace'] ?? '-',
                'gender'          => $personalData['gender'] ?? '-',
                'religion'        => $personalData['religion'] ?? '-',
                'marital_status'  => $personalData['maritalStatus'] ?? '-',
                'phone'           => $personalData['phone'] ?? '-',
                'email'           => $personalData['email'] ?? '-',

                // Alamat Pribadi
                'address'         => $personalData['adress']['detail'] ?? '-',
                'province'        => $personalData['adress']['province'] ?? '-',
                'city'            => $personalData['adress']['city'] ?? '-',
                'district'        => $personalData['adress']['district'] ?? '-',
                'postal_code'     => $personalData['adress']['posCode'] ?? '-',

                'ktp_url' => $generateFileUrl($personalData['file'] ?? null),

                // Data Pekerjaan
                'workplace_name'   => $jobData['name'] ?? '-',
                'work_unit'        => $jobData['unit'] ?? '-',
                'job_title'        => $jobData['position'] ?? '-',
                'employment_status'=> $jobData['status'] ?? '-',
                'years_of_work'    => $jobData['term'] ?? '-',
                'job_npwp'         => $jobData['NPWP'] ?? '-',

                'workplace_address' => $jobData['adress']['detail'] ?? '-',
                'job_province'      => $jobData['adress']['province'] ?? '-',
                'job_city'          => $jobData['adress']['city'] ?? '-',
                'job_district'      => $jobData['adress']['district'] ?? '-',
                'job_postal_code'   => $jobData['adress']['posCode'] ?? '-',

                // Data Keluarga
                'father_name'     => $familyData['father_name'] ?? '-',
                'mother_name'     => $familyData['mother_name'] ?? '-',
                'father_nik'      => $familyData['father_NIK'] ?? '-',
                'mother_nik'      => $familyData['mother_NIK'] ?? '-',

                'family_address'  => $familyData['adress']['detail'] ?? '-',
                'family_province' => $familyData['adress']['province'] ?? '-',
                'family_city'     => $familyData['adress']['city'] ?? '-',
                'family_district' => $familyData['adress']['district'] ?? '-',
                'family_postal_code' => $familyData['adress']['posCode'] ?? '-',

                'kk_url' => $generateFileUrl($familyData['file'] ?? null),

                'emergency_name'     => $familyData['emergency_contact']['name'] ?? '-',
                'emergency_phone'    => $familyData['emergency_contact']['phone'] ?? '-',
                'emergency_relation' => $familyData['emergency_contact']['status'] ?? '-',

                // Data Kredit
                'amount'            => $creditData['amount'] ?? 0,
                'term'              => $creditData['term'] ?? 0,
                'monthly_income'    => $creditData['income'] ?? 0,
                'additional_income' => $creditData['additional_income'] ?? 0,
                'purpose'           => $creditData['purposes'] ?? '-',

                'slip_url' => $generateFileUrl($creditData['file'] ?? null),

                // Checker
                'checker'      => $checker,
                'checker_name' => $checker['name'] ?? null,
                'checker_npp'  => $checker['npp'] ?? null,

                // Timestamps
                'created_at' => $application->created_at ?? null,
                'updated_at' => $application->updated_at ?? null,
            ];

        } catch (\Exception $e) {
            Log::error('Error getting application detail', [
                'id'    => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    public function getApplicationByResiNumber($resiNumber)
    {
        $application = $this->creditAppRepo->findByResiNumber($resiNumber);

        if (!$application) {
            return null;
        }

        return $this->getApplicationDetail($application->_id);
    }

    public function getDashboardStatistics($officeCode = null)
    {
        return $this->creditAppRepo->getStatistics($officeCode);
    }

    public function getIndexData($officeCode = null)
    {
        $applications = $this->creditAppRepo->findByStatus(CreditApplication::STATUS_SUBMITTED, $officeCode);
        $stats        = $this->creditAppRepo->getStatistics($officeCode);

        return [
            'applications' => $applications->map(fn ($app) => [
                'id'          => $app->_id,
                'name'        => $app->maker['personal_data']['name'] ?? '-',
                'email'       => $app->maker['personal_data']['email'] ?? '-',
                'purposes'    => $app->maker['credit_data']['purposes'] ?? '-',
                'amount'      => $app->maker['credit_data']['amount'] ?? 0,
                'term'        => $app->maker['credit_data']['term'] ?? 0,
                'resi_number' => $app->resi_number ?? '-',
                'status'      => $app->status ?? '-',
                'created_at'  => $app->created_at ?? null,
            ]),
            'applicationTotals'          => $stats['total'],
            'applicationApproved'        => $stats['approved'],
            'applicationSubmitted'       => $stats['submitted'],
            'applicationTodaySubmitted'  => $stats['today_submitted'],
            'applicationTodayApproved'   => $stats['today_approved'],
        ];
    }

    public function formatApplicationsForTable($applications)
    {
        return $applications->map(fn ($app) => [
            'id'           => (string) ($app->_id ?? $app->id),
            'name'         => $app->maker['personal_data']['name'] ?? '-',
            'email'        => $app->maker['personal_data']['email'] ?? '-',
            'phone'        => $app->maker['personal_data']['phone'] ?? '-',
            'credit_amount'=> $app->maker['credit_data']['amount'] ?? 0,
            'status'       => $app->status ?? '-',
            'resi_number'  => $app->resi_number ?? '-',
            'processed_at' => $app->updated_at ?? $app->created_at ?? null,
            'created_at'   => $app->created_at ?? null,
            'searchable'   => strtolower(
                ($app->maker['personal_data']['name'] ?? '') . ' ' .
                ($app->maker['personal_data']['email'] ?? '') . ' ' .
                ($app->maker['personal_data']['phone'] ?? '') . ' ' .
                ($app->resi_number ?? '')
            ),
        ])->toArray();
    }

    // ===================================================
    // DELETE / RESTORE
    // ===================================================

    public function deleteApplication($id)
    {
        try {
            $application = $this->creditAppRepo->findById($id);

            if ($application) {
                $this->deleteApplicationFiles($application);
            }

            $this->creditAppRepo->delete($id);

            Log::info('Credit application deleted', ['id' => $id]);

            return ['success' => true, 'message' => 'Aplikasi berhasil dihapus'];

        } catch (\Exception $e) {
            Log::error('Failed to delete credit application', ['id' => $id, 'error' => $e->getMessage()]);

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
            Log::error('Failed to restore credit application', ['id' => $id, 'error' => $e->getMessage()]);

            return ['success' => false, 'message' => 'Gagal memulihkan aplikasi: ' . $e->getMessage()];
        }
    }

    public function isNikExists($nik, $excludeId = null)
    {
        return $this->creditAppRepo->isNikExists($nik, $excludeId);
    }

    public function searchApplications($keyword, $status = null, $officeCode = null)
    {
        return $this->creditAppRepo->search($keyword, $status, $officeCode);
    }

    public function getTrashedApplications($officeCode = null)
    {
        return $this->creditAppRepo->getTrashed($officeCode);
    }

    // ===================================================
    // PRIVATE HELPERS
    // ===================================================

    protected function uploadFile($file, $type)
    {
        if (!$file) {
            return null;
        }

        try {
            $originalName  = $file->getClientOriginalName();
            $sanitizedName = preg_replace('/_+/', '_', preg_replace('/[^\w\.-]/', '_', str_replace(' ', '_', $originalName)));
            $filename      = time() . '_' . $type . '_' . $sanitizedName;
            $path          = $file->storeAs('credit_applications/' . $type, $filename, 'public');

            Log::info('File uploaded successfully', ['type' => $type, 'path' => $path]);

            return $path;

        } catch (\Exception $e) {
            Log::error('File upload failed', ['type' => $type, 'error' => $e->getMessage()]);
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
}
