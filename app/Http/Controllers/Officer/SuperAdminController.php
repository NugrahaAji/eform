<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Mail\ResponseMail;
use App\Services\ComplaintService;
use App\Services\CreditApplicationService;

class SuperAdminController extends Controller
{
    protected $creditAppService;
    protected $complaintService;

    public function __construct(CreditApplicationService $creditAppService, ComplaintService $complaintService)
    {
        $this->creditAppService = $creditAppService;
        $this->complaintService = $complaintService;
    }

    public function index()
    {
        try {
            $data = $this->creditAppService->getIndexData();
            Log::info('Funding Officer Dashboard accessed', [
                'officer' => Auth::user()->name ?? 'Unknown',
                'total_applications' => $data['applicationTotals']
            ]);
            return view('officer.fundingOfficer.index', [
                'applications' => $data['applications'],
                'applicationTotals' => $data['applicationTotals'],
                'applicationApproved' => $data['applicationApproved'],
                'applicationSubmitted' => $data['applicationSubmitted'],
                'applicationTodaySubmitted' => $data['applicationTodaySubmitted'],
                'applicationTodayApproved' => $data['applicationTodayApproved']
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading Funding Officer dashboard', [
                'error' => $e->getMessage()
            ]);
            return view('officer.superAdmin.index')->with('error', 'Gagal memuat data dashboard');
        }
    }

    public function application()
    {
        try {
            $submittedApplications = $this->creditAppService->getSubmittedApplications();
            $formattedData = $this->creditAppService->formatApplicationsForTable($submittedApplications);

            // Dynamic table configuration
            return view('officer.superAdmin.table', [
                // Page metadata
                'pageTitle' => 'Kelola Pengajuan Kredit | e-Form Bank Lampung',
                'heading' => 'Kelola Pengajuan Kredit',
                'subHeading' => 'Daftar pengajuan kredit yang perlu ditangani',
                'title' => 'Tabel Pengajuan Kredit',
                
                // Breadcrumbs
                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('fo.dashboard')],
                    ['label' => 'Pengajuan Kredit', 'url' => route('fo.application')],
                ],
                
                // Table headers
                'tableHeader' => ['Nama', 'Email', 'No Telepon', 'Jumlah Kredit', 'Status'],
                
                // Table columns configuration
                'tableColumns' => [
                    ['key' => 'name', 'align' => 'start'],
                    ['key' => 'email', 'align' => 'start'],
                    ['key' => 'phone', 'align' => 'start'],
                    ['key' => 'credit_amount', 'type' => 'currency', 'align' => 'start'],
                    ['key' => 'status', 'type' => 'status', 'align' => 'center'],
                ],
                
                // Data
                'datas' => $formattedData,
                
                // Search configuration
                'searchPlaceholder' => 'Cari pengajuan kredit...',
                
                // Actions configuration
                'showActions' => true,
                'actions' => [
                    'delete' => [
                        'route' => fn($data) => route('admin.application.delete', $data['id'])
                    ],
                    'edit' => [
                        'route' => fn($data) => route('admin.application.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],
                
                // Delete modal configuration
                'showDeleteModal' => true,
                'deleteModal' => [
                    'header' => 'Hapus Pengajuan Kredit',
                    'description' => 'Apakah Anda yakin ingin menghapus pengajuan kredit ini?'
                ],
                
                // Empty state
                'emptyMessage' => 'Tidak ada pengajuan kredit.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading credit applications', [
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Gagal memuat daftar pengajuan kredit');
        }
    }

    public function applicationHistory()
    {
        try {
            $approved = $this->creditAppService->getApprovedApplications();
            $rejected = $this->creditAppService->getRejectedApplications();
            $mergedApplications = $approved->merge($rejected)->sortByDesc('created_at');
            $formattedData = $this->creditAppService->formatApplicationsForTable($mergedApplications);

            return view('officer.superAdmin.table', [
                'pageTitle' => 'Histori Pengajuan Kredit | e-Form Bank Lampung',
                'heading' => 'Histori Pengajuan Kredit',
                'subHeading' => 'Daftar pengajuan kredit yang telah diproses',
                'title' => 'Tabel Histori Pengajuan Kredit',
                
                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('fo.dashboard')],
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
                        'route' => fn($data) => route('admin.application.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],
                
                'showDeleteModal' => false,
                'emptyMessage' => 'Belum ada histori pengajuan kredit.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading credit application history', [
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Gagal memuat histori pengajuan kredit');
        }
    }

    public function applicationDelete($id)
    {
        try {
            $result = $this->creditAppService->deleteApplication($id);
            if ($result['success']) {
                Log::info('Credit application deleted', [
                    'id' => $id,
                    'officer' => Auth::user()->name ?? 'Unknown'
                ]);
                return redirect()->back()->with('success', $result['message']);
            } else {
                return redirect()->back()->with('error', $result['message']);
            }
        } catch (\Exception $e) {
            Log::error('Error deleting credit application', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()->with('error', 'Gagal menghapus pengajuan kredit');
        }
    }

    public function applicaitonDetail($id)
    {
        try {
            $application = $this->creditAppService->getApplicationDetail($id);
            if (!$application) {
                Log::warning('Credit application not found', ['id' => $id]);
                return redirect()->back()->with('error', 'Pengajuan kredit tidak ditemukan');
            }
            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('fo.dashboard')],
                ['label' => 'Detail Pengajuan', 'url' => '#'],
            ];
            Log::info('Credit application detail viewed', [
                'id' => $id,
                'resi_number' => $application['resi_number'] ?? '-',
                'status' => $application['status'],
                'officer' => Auth::user()->name ?? 'Unknown'
            ]);
            return view('officer.fundingOfficer.detailApplication', compact('application', 'breadcrumbs'));
        } catch (\Exception $e) {
            Log::error('Error loading credit application detail', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Gagal memuat detail pengajuan kredit: ' . $e->getMessage());
        }
    }

    public function complaint()
    {
        try {
            $pendingComplaints = $this->complaintService->getPendingComplaints();

            return view('officer.superAdmin.table', [
                'pageTitle' => 'Kelola Pengaduan | e-Form Bank Lampung',
                'heading' => 'Kelola Pengaduan',
                'subHeading' => 'Daftar pengaduan yang perlu ditangani',
                'title' => 'Tabel Pengaduan',
                
                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('helpdesk.dashboard')],
                    ['label' => 'Pengaduan', 'url' => route('helpdesk.complaint')],
                ],
                
                'tableHeader' => ['Nama', 'Subjek', 'Email', 'No Telepon', 'Status'],
                
                'tableColumns' => [
                    ['key' => 'name', 'align' => 'start'],
                    ['key' => 'subject', 'align' => 'start'],
                    ['key' => 'email', 'align' => 'start'],
                    ['key' => 'phone', 'align' => 'start'],
                    ['key' => 'status', 'type' => 'status', 'align' => 'center'],
                ],
                
                'datas' => $pendingComplaints,
                'searchPlaceholder' => 'Cari pengaduan...',
                
                'showActions' => true,
                'actions' => [
                    'delete' => [
                        'route' => fn($data) => route('admin.complaint.delete', $data['id'])
                    ],
                    'edit' => [
                        'route' => fn($data) => route('admin.complaint.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],
                
                'showDeleteModal' => true,
                'deleteModal' => [
                    'header' => 'Hapus Pengaduan',
                    'description' => 'Apakah Anda yakin ingin menghapus pengaduan ini?'
                ],
                
                'emptyMessage' => 'Tidak ada pengaduan.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading complaints', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memuat daftar pengaduan');
        }
    }

    public function complaintHistory()
    {
        try {
            $respondedComplaints = $this->complaintService->getRespondedComplaints();

            return view('officer.superAdmin.table', [
                'pageTitle' => 'Histori Pengaduan | e-Form Bank Lampung',
                'heading' => 'Histori Pengaduan',
                'subHeading' => 'Daftar pengaduan yang telah ditangani',
                'title' => 'Tabel Histori Pengaduan',
                
                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('helpdesk.dashboard')],
                    ['label' => 'Histori', 'url' => route('helpdesk.history')],
                ],
                
                'tableHeader' => ['Nama', 'Subjek', 'Email', 'No Telepon', 'Status', 'Tanggal Ditangani'],
                
                'tableColumns' => [
                    ['key' => 'name', 'align' => 'start'],
                    ['key' => 'subject', 'align' => 'start'],
                    ['key' => 'email', 'align' => 'start'],
                    ['key' => 'phone', 'align' => 'start'],
                    ['key' => 'status', 'type' => 'status', 'align' => 'center'],
                    ['key' => 'respond_date', 'type' => 'date', 'align' => 'start'],
                ],
                
                'datas' => $respondedComplaints,
                'searchPlaceholder' => 'Cari histori pengaduan...',
                
                'showActions' => true,
                'actions' => [
                    'edit' => [
                        'route' => fn($data) => route('admin.complaint.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],
                
                'showDeleteModal' => false,
                'emptyMessage' => 'Belum ada histori pengaduan.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading complaint history', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memuat histori pengaduan');
        }
    }

    public function complaintDelete($id)
    {
        try {
            Log::info('Deleting complaint: ' . $id);
            $result = $this->complaintService->deleteComplaint($id);
            if (!$result) {
                Log::warning('Complaint not found for deletion: ' . $id);
                return redirect()->route('helpdesk.complaint')
                    ->with('error', 'Pengaduan tidak ditemukan.');
            }
            Log::info('Complaint deleted successfully: ' . $id);
            return redirect()->route('helpdesk.complaint')
                ->with('success', 'Pengaduan berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting complaint: ' . $e->getMessage());
            return redirect()->route('helpdesk.complaint')
                ->with('error', 'Terjadi kesalahan saat menghapus pengaduan: ' . $e->getMessage());
        }
    }

    public function complaintDetail($id)
    {
        try {
            Log::info('Viewing complaint detail: ' . $id);

            $heading = 'Detail Pengaduan';
            $subHeading = 'Informasi lengkap pengaduan nasabah';
            $title = 'Detail Pengaduan';

            $complaint = $this->complaintRepo->findById($id);

            if (!$complaint) {
                Log::warning('Complaint not found: ' . $id);
                return redirect()->route('helpdesk.complaint')
                    ->with('error', 'Pengaduan tidak ditemukan.');
            }

            $complaint->maker = (object) [
                'name' => $complaint->maker[0]['name'] ?? '-',
                'email' => $complaint->maker[0]['email'] ?? '-',
                'phone' => $complaint->maker[0]['phone'] ?? '-',
                'rekening' => $complaint->maker[0]['rekening'] ?? '-',
            ];

            Log::info('Complaint detail loaded', [
                'id' => $id,
                'status' => $complaint->status,
                'response_text_type' => gettype($complaint->response_text),
                'has_response' => !empty($complaint->response_text)
            ]);

            return view('officer.helpdesk.detailComplaint', compact(
                'complaint',
                'heading',
                'subHeading',
                'title'
            ));

        } catch (\Exception $e) {
            Log::error('Error in HelpdeskController@detail: ' . $e->getMessage());
            return redirect()->route('helpdesk.complaint')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}