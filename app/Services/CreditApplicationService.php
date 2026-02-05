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
        try {
            // Ambil data dari MongoDB
            $application = CreditApplication::findOrFail($id);

            // Extract nested data dari MongoDB
            $maker = $application->maker ?? [];
            $personalData = $maker['personal_data'] ?? [];
            $jobData = $maker['job_data'] ?? [];
            $familyData = $maker['family_data'] ?? [];
            $creditData = $maker['credit_data'] ?? [];
            $checker = $application->checker ?? [];

            // Helper function untuk generate URL file
            $generateFileUrl = function($path) {
                if (!$path) {
                    Log::warning('File path is empty');
                    return null;
                }

                // Cek apakah file exists di storage
                if (!Storage::disk('public')->exists($path)) {
                    Log::warning('File not found in storage', [
                        'path' => $path,
                        'disk_path' => Storage::disk('public')->path($path)
                    ]);
                    return null;
                }

                // Generate URL dan encode
                $url = Storage::url($path);

                // Parse URL untuk encode hanya path-nya
                $urlParts = parse_url($url);
                $pathParts = explode('/', $urlParts['path']);

                // Encode setiap bagian path kecuali 'storage'
                $encodedParts = array_map(function($part) {
                    return $part === 'storage' ? $part : rawurlencode($part);
                }, $pathParts);

                $encodedUrl = implode('/', $encodedParts);

                Log::info('File URL generated', [
                    'path' => $path,
                    'original_url' => $url,
                    'encoded_url' => $encodedUrl,
                    'exists' => file_exists(public_path('storage/' . $path))
                ]);

                return $encodedUrl;
            };

            // Build array data untuk view
            $data = [
                // Metadata
                'id' => (string) $application->_id,
                'resi_number' => $application->resi_number ?? '-',
                'status' => $application->status ?? 'SUBMITTED',
                'response_detail' => $application->response_detail ?? '',
                'office_code' => $application->office_code ?? '',

                // Data Pribadi
                'name' => $personalData['name'] ?? '-',
                'nik' => $personalData['NIK'] ?? '-',
                'NPWP' => $personalData['NPWP'] ?? '-',
                'date_of_birth' => $personalData['bornDate'] ?? '-',
                'place_of_birth' => $personalData['bornPlace'] ?? '-',
                'gender' => $personalData['gender'] ?? '-',
                'religion' => $personalData['religion'] ?? '-',
                'marital_status' => $personalData['maritalStatus'] ?? '-',
                'phone' => $personalData['phone'] ?? '-',
                'email' => $personalData['email'] ?? '-',

                // Alamat Pribadi
                'address' => $personalData['adress']['detail'] ?? '-',
                'province' => $personalData['adress']['province'] ?? '-',
                'city' => $personalData['adress']['city'] ?? '-',
                'district' => $personalData['adress']['district'] ?? '-',
                'postal_code' => $personalData['adress']['posCode'] ?? '-',

                // File KTP
                'ktp_url' => $generateFileUrl($personalData['file'] ?? null),

                // Data Pekerjaan
                'workplace_name' => $jobData['name'] ?? '-',
                'work_unit' => $jobData['unit'] ?? '-',
                'job_title' => $jobData['position'] ?? '-',
                'employment_status' => $jobData['status'] ?? '-',
                'years_of_work' => $jobData['term'] ?? '-',
                'job_npwp' => $jobData['NPWP'] ?? '-',

                // Alamat Pekerjaan
                'workplace_address' => $jobData['adress']['detail'] ?? '-',
                'job_province' => $jobData['adress']['province'] ?? '-',
                'job_city' => $jobData['adress']['city'] ?? '-',
                'job_district' => $jobData['adress']['district'] ?? '-',
                'job_postal_code' => $jobData['adress']['posCode'] ?? '-',

                // Data Keluarga
                'father_name' => $familyData['father_name'] ?? '-',
                'mother_name' => $familyData['mother_name'] ?? '-',
                'father_nik' => $familyData['father_NIK'] ?? '-',
                'mother_nik' => $familyData['mother_NIK'] ?? '-',

                // Alamat Keluarga
                'family_address' => $familyData['adress']['detail'] ?? '-',
                'family_province' => $familyData['adress']['province'] ?? '-',
                'family_city' => $familyData['adress']['city'] ?? '-',
                'family_district' => $familyData['adress']['district'] ?? '-',
                'family_postal_code' => $familyData['adress']['posCode'] ?? '-',

                // File KK
                'kk_url' => $generateFileUrl($familyData['file'] ?? null),

                // Kontak Darurat
                'emergency_name' => $familyData['emergency_contact']['name'] ?? '-',
                'emergency_phone' => $familyData['emergency_contact']['phone'] ?? '-',
                'emergency_relation' => $familyData['emergency_contact']['status'] ?? '-',

                // Data Kredit
                'amount' => $creditData['amount'] ?? 0,
                'term' => $creditData['term'] ?? 0,
                'monthly_income' => $creditData['income'] ?? 0,
                'additional_income' => $creditData['additional_income'] ?? 0,
                'purpose' => $creditData['purposes'] ?? '-',

                // File Slip Gaji
                'slip_url' => $generateFileUrl($creditData['file'] ?? null),

                // Checker Data
                'checker' => $checker,
                'checker_name' => $checker['name'] ?? null,
                'checker_npp' => $checker['npp'] ?? null,

                // Timestamps
                'created_at' => $application->created_at ?? null,
                'updated_at' => $application->updated_at ?? null,
            ];

            Log::info('File URLs Generated', [
                'ktp_url' => $data['ktp_url'],
                'kk_url' => $data['kk_url'],
                'slip_url' => $data['slip_url'],
                'ktp_path_raw' => $personalData['file'] ?? null,
                'kk_path_raw' => $familyData['file'] ?? null,
                'slip_path_raw' => $creditData['file'] ?? null,
                'ktp_exists' => $personalData['file'] ? Storage::disk('public')->exists($personalData['file']) : false,
                'kk_exists' => $familyData['file'] ? Storage::disk('public')->exists($familyData['file']) : false,
                'slip_exists' => $creditData['file'] ? Storage::disk('public')->exists($creditData['file']) : false,
            ]);


            return $data;

        } catch (\Exception $e) {
            Log::error('Error getting application detail', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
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
        // Sanitize filename - remove spaces, special characters
        $originalName = $file->getClientOriginalName();

        // Replace spaces with underscores
        $sanitizedName = str_replace(' ', '_', $originalName);

        // Remove parentheses and other special chars
        $sanitizedName = preg_replace('/[^\w\.-]/', '_', $sanitizedName);

        // Remove multiple underscores
        $sanitizedName = preg_replace('/_+/', '_', $sanitizedName);

        // Generate filename
        $filename = time() . '_' . $type . '_' . $sanitizedName;

        // Store file
        $path = $file->storeAs('credit_applications/' . $type, $filename, 'public');

        Log::info('File uploaded successfully', [
            'type' => $type,
            'original_name' => $originalName,
            'sanitized_name' => $sanitizedName,
            'path' => $path
        ]);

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
