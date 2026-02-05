<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Services\CreditApplicationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class FundingOfficerController extends Controller
{
    protected $creditAppService;

    public function __construct(CreditApplicationService $creditAppService)
    {
        $this->creditAppService = $creditAppService;
    }

    public function index()
    {
        try {
            $officeCode = Auth::user()->office_code;
            $data = $this->creditAppService->getIndexData($officeCode);

            Log::info('Funding Officer Dashboard accessed', [
                'officer'                   => Auth::user()->name ?? 'Unknown',
                'office_code'               => $officeCode,
                'total_applications'        => $data['applicationTotals']
            ]);

            return view('officer.fundingOfficer.index', [
                'applications'              => $data['applications'],
                'applicationTotals'         => $data['applicationTotals'],
                'applicationApproved'       => $data['applicationApproved'],
                'applicationSubmitted'      => $data['applicationSubmitted'],
                'applicationTodaySubmitted' => $data['applicationTodaySubmitted'],
                'applicationTodayApproved'  => $data['applicationTodayApproved']
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading Funding Officer dashboard', [
                'error' => $e->getMessage()
            ]);

            return view('officer.fundingOfficer.index')->with('error', 'Gagal memuat data dashboard');
        }
    }

    public function application()
    {
        try {
            $officeCode = Auth::user()->office_code;
            $submittedApplications = $this->creditAppService->getSubmittedApplications($officeCode);
            $formattedData = $this->creditAppService->formatApplicationsForTable($submittedApplications);

            return view('officer.fundingOfficer.table', [
                'pageTitle' => 'Kelola Pengajuan Kredit | e-Form Bank Lampung',
                'heading' => 'Kelola Pengajuan Kredit',
                'subHeading' => 'Daftar pengajuan kredit yang perlu ditangani',
                'title' => 'Tabel Pengajuan Kredit',

                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('fo.dashboard')],
                    ['label' => 'Pengajuan Kredit', 'url' => route('fo.application')],
                ],

                'tableHeader' => ['Nama', 'Email', 'No Telepon', 'Jumlah Kredit', 'Status'],
                'tableColumns' => [
                    ['key' => 'name', 'align' => 'start'],
                    ['key' => 'email', 'align' => 'start'],
                    ['key' => 'phone', 'align' => 'start'],
                    ['key' => 'credit_amount', 'type' => 'currency', 'align' => 'start'],
                    ['key' => 'status', 'type' => 'status', 'align' => 'center'],
                ],

                'datas' => $formattedData,
                'searchPlaceholder' => 'Cari pengajuan kredit...',

                'showActions' => true,
                'actions' => [
                    'delete' => [
                        'route' => fn($data) => route('fo.delete', $data['id'])
                    ],
                    'edit' => [
                        'route' => fn($data) => route('fo.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],

                'showDeleteModal' => true,
                'deleteModal' => [
                    'header' => 'Hapus Pengajuan Kredit',
                    'description' => 'Apakah Anda yakin ingin menghapus pengajuan kredit ini?'
                ],

                'emptyMessage' => 'Tidak ada pengajuan kredit.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading credit applications', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memuat daftar pengajuan kredit');
        }
    }

    public function history()
    {
        try {
            $officeCode = Auth::user()->office_code;
            $approved = $this->creditAppService->getApprovedApplications($officeCode);
            $rejected = $this->creditAppService->getRejectedApplications($officeCode);
            $mergedApplications = $approved->merge($rejected)->sortByDesc('created_at');
            $formattedData = $this->creditAppService->formatApplicationsForTable($mergedApplications);

            return view('officer.fundingOfficer.table', [
                'pageTitle' => 'Histori Pengajuan Kredit | e-Form Bank Lampung',
                'heading' => 'Histori Pengajuan Kredit',
                'subHeading' => 'Daftar pengajuan kredit yang telah diproses',
                'title' => 'Tabel Histori Pengajuan Kredit',

                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('fo.dashboard')],
                    ['label' => 'Pengajuan Kredit', 'url' => route('fo.application')],
                    ['label' => 'Histori', 'url' => route('fo.history')],
                ],

                'tableHeader' => ['Nama', 'Email', 'No Telepon', 'Jumlah Kredit', 'Status', 'Tanggal Proses'],
                'tableColumns' => [
                    ['key' => 'name', 'align' => 'start'],
                    ['key' => 'email', 'align' => 'start'],
                    ['key' => 'phone', 'align' => 'start'],
                    ['key' => 'credit_amount', 'type' => 'currency', 'align' => 'start'],
                    ['key' => 'status', 'type' => 'status', 'align' => 'center'],
                    ['key' => 'processed_at', 'type' => 'date', 'align' => 'start'],
                ],

                'datas' => $formattedData,
                'searchPlaceholder' => 'Cari histori pengajuan...',

                'showActions' => true,
                'actions' => [
                    'edit' => [
                        'route' => fn($data) => route('fo.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],

                'showDeleteModal' => false,
                'emptyMessage' => 'Belum ada histori pengajuan kredit.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading credit application history', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memuat histori pengajuan kredit');
        }
    }

    public function detail($id)
    {
        try {
            $officeCode = Auth::user()->office_code;
            $application = $this->creditAppService->getApplicationDetail($id);

            // DEBUGGING: Log semua data yang diterima
            Log::info('Application Detail Data', [
                'id' => $id,
                'application' => $application,
                'keys' => $application ? array_keys($application) : []
            ]);

            if (!$application) {
                Log::warning('Credit application not found', ['id' => $id]);
                return redirect()->back()->with('error', 'Pengajuan kredit tidak ditemukan');
            }

            // Check if application belongs to FO's office
            if ($application['office_code'] !== $officeCode) {
                Log::warning('Unauthorized access attempt to credit application', [
                    'id' => $id,
                    'fo_office' => $officeCode,
                    'app_office' => $application['office_code']
                ]);
                return redirect()->back()->with('error', 'Anda tidak memiliki akses ke pengajuan kredit ini');
            }

            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('fo.dashboard')],
                ['label' => 'Pengajuan Kredit', 'url' => route('fo.application')],
                ['label' => 'Detail', 'url' => '#'],
            ];

            // DEBUGGING: Log data sebelum dikirim ke view
            Log::info('Sending to view', [
                'application_count' => count($application),
                'sample_keys' => array_slice(array_keys($application), 0, 10)
            ]);

            return view('officer.fundingOfficer.applicationDetail', compact('application', 'breadcrumbs'));

        } catch (\Exception $e) {
            Log::error('Error loading credit application detail', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Gagal memuat detail pengajuan kredit');
        }
    }

    public function delete($id)
    {
        try {
            $officeCode = Auth::user()->office_code;
            $application = $this->creditAppService->getApplicationDetail($id);

            if (!$application) {
                return redirect()->back()->with('error', 'Pengajuan kredit tidak ditemukan');
            }

            // Check if application belongs to FO's office
            if ($application['office_code'] !== $officeCode) {
                Log::warning('Unauthorized delete attempt', [
                    'id' => $id,
                    'fo_office' => $officeCode,
                    'app_office' => $application['office_code']
                ]);
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus pengajuan kredit ini');
            }

            $result = $this->creditAppService->deleteApplication($id);
            if ($result['success']) {
                Log::info('Credit application deleted', [
                    'id' => $id,
                    'officer' => Auth::user()->name ?? 'Unknown'
                ]);
                return redirect()->back()->with('success', $result['message']);
            }
            return redirect()->back()->with('error', $result['message']);
        } catch (\Exception $e) {
            Log::error('Error deleting credit application', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menghapus pengajuan kredit');
        }
    }

    public function approve(Request $request, $id)
    {
        try {
            $officeCode = Auth::user()->office_code;
            $application = $this->creditAppService->getApplicationDetail($id);

            if (!$application) {
                return redirect()->back()->with('error', 'Pengajuan kredit tidak ditemukan');
            }

            // Check if application belongs to FO's office
            if ($application['office_code'] !== $officeCode) {
                Log::warning('Unauthorized approve attempt', [
                    'id' => $id,
                    'fo_office' => $officeCode,
                    'app_office' => $application['office_code']
                ]);
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menyetujui pengajuan kredit ini');
            }

            // Validasi request
            $validated = $request->validate([
                'checker_name' => 'nullable|string|max:255',
                'checker_npp' => 'nullable|string|max:20',
            ]);

            // Data checker dari user yang login
            $checkerData = [
                'name' => $validated['checker_name'] ?? Auth::user()->name ?? 'Unknown',
                'npp' => $validated['checker_npp'] ?? Auth::user()->npp ?? '-',
            ];

            // Approve aplikasi
            $result = $this->creditAppService->approveApplication($id, $checkerData);

            if ($result['success']) {
                Log::info('Credit application approved', [
                    'id' => $id,
                    'checker' => $checkerData['name']
                ]);

                return redirect()->route('fo.application')->with('success', $result['message']);
            } else {
                return redirect()->back()->with('error', $result['message']);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (\Exception $e) {
            Log::error('Error approving credit application', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->with('error', 'Gagal menyetujui pengajuan kredit: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $officeCode = Auth::user()->office_code;
            $application = $this->creditAppService->getApplicationDetail($id);

            if (!$application) {
                return redirect()->back()->with('error', 'Pengajuan kredit tidak ditemukan');
            }

            // Check if application belongs to FO's office
            if ($application['office_code'] !== $officeCode) {
                Log::warning('Unauthorized reject attempt', [
                    'id' => $id,
                    'fo_office' => $officeCode,
                    'app_office' => $application['office_code']
                ]);
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menolak pengajuan kredit ini');
            }

            // Validasi request
            $validated = $request->validate([
                'response_detail' => 'required|string|min:10',
                'checker_name' => 'nullable|string|max:255',
                'checker_npp' => 'nullable|string|max:20',
            ], [
                'response_detail.required' => 'Alasan penolakan harus diisi',
                'response_detail.min' => 'Alasan penolakan minimal 10 karakter',
            ]);

            // Data checker
            $checkerData = [
                'name' => $validated['checker_name'] ?? Auth::user()->name ?? 'Unknown',
                'npp' => $validated['checker_npp'] ?? Auth::user()->npp ?? '-',
            ];

            // Alasan penolakan
            $responseDetail = $validated['response_detail'];

            // Reject aplikasi
            $result = $this->creditAppService->rejectApplication($id, $responseDetail, $checkerData);

            if ($result['success']) {
                Log::info('Credit application rejected', [
                    'id' => $id,
                    'checker' => $checkerData['name'],
                    'reason' => $responseDetail
                ]);

                return redirect()->route('fo.application')->with('success', $result['message']);
            } else {
                return redirect()->back()->with('error', $result['message']);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (\Exception $e) {
            Log::error('Error rejecting credit application', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->with('error', 'Gagal menolak pengajuan kredit: ' . $e->getMessage());
        }
    }
}
