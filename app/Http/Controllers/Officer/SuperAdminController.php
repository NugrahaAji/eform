<?php

namespace App\Http\Controllers\Officer;

use App\Mail\ResponseMail;
use Illuminate\Http\Request;
use App\Services\ComplaintService;
use App\Repositories\ComplaintRepository;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use App\Services\CreditApplicationService;
use Illuminate\Support\Facades\Auth;

class FundingOfficerController extends Controller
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
            return view('officer.fundingOfficer.index')->with('error', 'Gagal memuat data dashboard');
        }
    }

    public function application()
    {
        try {
            $heading = 'Kelola Pengajuan Kredit';
            $subHeading = 'Daftar pengajuan kredit yang perlu ditangani';
            $title = 'Tabel Pengajuan Kredit';
            $tableHeader = ['Nama', 'Email', 'No Telepon', 'Jumlah Kredit', 'Status'];
            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('fo.dashboard')],
                ['label' => 'Pengajuan Kredit', 'url' => route('fo.application')],
            ];
            $submittedApplications = $this->creditAppService->getSubmittedApplications();
            $applications = $this->creditAppService->formatApplicationsForTable($submittedApplications);
            Log::info('Credit applications list loaded', [
                'count' => $applications->count(),
                'officer' => Auth::user()->name ?? 'Unknown'
            ]);
            return view('officer.fundingOfficer.application', compact(
                'applications',
                'heading',
                'subHeading',
                'title',
                'tableHeader',
                'breadcrumbs'
            ));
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
            $heading = 'Histori Pengajuan Kredit';
            $subHeading = 'Daftar pengajuan kredit yang telah diproses';
            $title = 'Tabel Pengajuan Kredit';
            $tableHeader = ['Nama', 'Email', 'No Telepon', 'Jumlah Kredit', 'Status'];
            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('fo.dashboard')],
                ['label' => 'Histori', 'url' => route('fo.history')],
            ];
            $approved = $this->creditAppService->getApprovedApplications();
            $rejected = $this->creditAppService->getRejectedApplications();
            $mergedApplications = $approved->merge($rejected)->sortByDesc('created_at');
            $applications = $this->creditAppService->formatApplicationsForTable($mergedApplications);
            Log::info('Credit application history loaded', [
                'count' => $applications->count(),
                'officer' => Auth::user()->name ?? 'Unknown'
            ]);
            return view('officer.fundingOfficer.application', compact(
                'applications',
                'heading',
                'subHeading',
                'title',
                'tableHeader',
                'breadcrumbs'
            ));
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
        $heading = 'Kelola Pengaduan';
        $subHeading = 'Daftar pengaduan yang perlu ditangani';
        $title = 'Tabel Pengaduan';
        $tableHeader = ['Nama', 'Subjek', 'Email', 'No Telepon','Status'];
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => route('helpdesk.dashboard')],
            ['label' => 'Pengaduan', 'url' => route('helpdesk.complaint')],
        ];
        $complaints = $this->complaintService->getPendingComplaints();
        return view('officer.helpdesk.complaint', compact(
            'complaints',
            'heading',
            'subHeading',
            'title',
            'tableHeader',
            'breadcrumbs'
        ));
    }

    public function complaintHistory()
    {
        $heading = 'Histori Pengaduan';
        $subHeading = 'Daftar pengaduan yang telah ditangani';
        $title = 'Tabel Pengaduan';
        $tableHeader = ['Nama', 'Subjek', 'Email', 'No Telepon','Status'];
        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => route('helpdesk.dashboard')],
            ['label' => 'Histori', 'url' => route('helpdesk.history')],
        ];
        $complaints = $this->complaintService->getRespondedComplaints();
        Log::info('Complaint list loaded', [
            'count' => $complaints->count()
        ]);
        return view('officer.helpdesk.complaint', compact(
            'complaints',
            'heading',
            'subHeading',
            'title',
            'tableHeader',
            'breadcrumbs'
        ));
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

            // Ambil data fresh dari database
            $complaint = $this->complaintRepo->findById($id);

            if (!$complaint) {
                Log::warning('Complaint not found: ' . $id);
                return redirect()->route('helpdesk.complaint')
                    ->with('error', 'Pengaduan tidak ditemukan.');
            }

            // Transform maker data untuk view
            $complaint->maker = (object) [
                'name' => $complaint->maker[0]['name'] ?? '-',
                'email' => $complaint->maker[0]['email'] ?? '-',
                'phone' => $complaint->maker[0]['phone'] ?? '-',
                'rekening' => $complaint->maker[0]['rekening'] ?? '-',
            ];
            // $complaint->respond_date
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
