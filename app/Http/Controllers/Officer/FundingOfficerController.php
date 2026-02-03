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

    public function __construct(CreditApplicationService $creditAppServicep)
    {
        $this->creditAppService = $creditAppService;
    }

    /**
     * Dashboard Funding Officer
     * Data yang harus dikirim ke index: nama, email, purposes, amount, created date, term, resi_number
     */
    public function index()
    {
        try {
            // Ambil data index dari service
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

    /**
     * Function untuk menunjukan application yang statusnya STATUS_SUBMITTED
     */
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

            // Ambil aplikasi dengan status SUBMITTED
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

    /**
     * Function untuk menunjukan application yang statusnya STATUS_REJECTED dan STATUS_SUCCESS
     */
    public function history()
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

            // Gabungkan aplikasi yang approved dan rejected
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

    /**
     * Menghapus application dan redirect dari mana delete ini dipanggil
     * (fo.dashboard, fo.application, fo.history)
     */
    public function delete($id)
    {
        try {
            // Hapus aplikasi menggunakan service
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

    /**
     * Semua data ditampilkan disini (detail lengkap aplikasi)
     */
/**
 * Semua data ditampilkan disini (detail lengkap aplikasi)
 */
public function detail($id)
{
    try {
        // Ambil detail aplikasi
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

public function approve(Request $request, $id)
{
    try {
        // Validasi request
        $validated = $request->validate([
            'checker_name' => 'nullable|string|max:255',
            'checker_npwp' => 'nullable|string|max:20',
        ]);

        // Data checker dari user yang login
        $checkerData = [
            'name' => $validated['checker_name'] ?? Auth::user()->name ?? 'Unknown',
            'npwp' => $validated['checker_npwp'] ?? Auth::user()->npwp ?? '-',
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

    /**
     * Merubah status application menjadi STATUS_REJECTED dan menyimpan response_detail
     */
    /**
 * Merubah status application menjadi STATUS_REJECTED dan menyimpan response_detail
 */
public function reject(Request $request, $id)
{
    try {
        // Validasi request
        $validated = $request->validate([
            'response_detail' => 'required|string|min:10',
            'checker_name' => 'nullable|string|max:255',
            'checker_npwp' => 'nullable|string|max:20',
        ], [
            'response_detail.required' => 'Alasan penolakan harus diisi',
            'response_detail.min' => 'Alasan penolakan minimal 10 karakter',
        ]);

        // Data checker
        $checkerData = [
            'name' => $validated['checker_name'] ?? Auth::user()->name ?? 'Unknown',
            'npwp' => $validated['checker_npwp'] ?? Auth::user()->npwp ?? '-',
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

    /**
     * Search aplikasi kredit
     */
    public function search(Request $request)
    {
        try {
            $keyword = $request->input('search');
            $status = $request->input('status');

            if (empty($keyword)) {
                return redirect()->back();
            }

            $results = $this->creditAppService->searchApplications($keyword, $status);
            $applications = $this->creditAppService->formatApplicationsForTable($results);

            $heading = 'Hasil Pencarian';
            $subHeading = "Hasil pencarian untuk: {$keyword}";
            $title = 'Tabel Pengajuan Kredit';
            $tableHeader = ['Nama', 'Email', 'No Telepon', 'Jumlah Kredit', 'Status'];
            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('fo.dashboard')],
                ['label' => 'Pencarian', 'url' => '#'],
            ];

            Log::info('Credit application search', [
                'keyword' => $keyword,
                'status' => $status,
                'results_count' => $applications->count()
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
            Log::error('Error searching credit applications', [
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'Gagal melakukan pencarian');
        }
    }
}
