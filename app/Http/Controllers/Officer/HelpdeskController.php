<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Mail\ResponseMail;
use Illuminate\Http\Request;
use App\Services\ComplaintService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class HelpdeskController extends Controller
{
    protected $complaintService;

    public function __construct(ComplaintService $complaintService)
    {
        $this->complaintService = $complaintService;
    }

    public function index()
    {
        $complaints = $this->complaintService->getAllComplaints()->take(10);
        $complaintTotals = $this->complaintService->getAllComplaints()->count();
        $complaintCompleteds = $this->complaintService->getRespondedComplaints()->count();
        $complaintSubmittedes = $this->complaintService->getPendingComplaints()->count();
        $complaintTodaySubmittedes = $this->complaintService->getTodaysPendingComplaints()->count();
        $complaintTodayCompleteds = $this->complaintService->getTodaysRespondedComplaints()->count();

        return view('officer.helpdesk.index', compact(
            'complaints',
            'complaintTotals',
            'complaintCompleteds',
            'complaintSubmittedes',
            'complaintTodaySubmittedes',
            'complaintTodayCompleteds'
        ));
    }
    public function complaint()
    {
        try {
            // 1. Ambil Data Mentah
            $pendingComplaints = $this->complaintService->getPendingComplaints();

            // 2. Format Menggunakan Service (Logic Credit)
            $formattedData = $this->complaintService->formatComplaintsForTable($pendingComplaints);

            return view('officer.helpdesk.table', [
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

                'datas' => $formattedData, // Gunakan data yang sudah diformat
                'searchPlaceholder' => 'Cari pengaduan...',

                'showActions' => true,
                'actions' => [
                    'delete' => [
                        // ID sudah aman berupa string dari formatter
                        'route' => fn($data) => route('helpdesk.delete', $data['id'])
                    ],
                    'edit' => [
                        'route' => fn($data) => route('helpdesk.detail', $data['id']),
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

    public function history()
    {
        try {
            // 1. Ambil Data Mentah
            $respondedComplaints = $this->complaintService->getRespondedComplaints();

            // 2. Format Menggunakan Service
            $formattedData = $this->complaintService->formatComplaintsForTable($respondedComplaints);

            return view('officer.helpdesk.table', [
                'pageTitle' => 'Histori Pengaduan | e-Form Bank Lampung',
                'heading' => 'Histori Pengaduan',
                'subHeading' => 'Daftar pengaduan yang telah ditangani',
                'title' => 'Tabel Histori Pengaduan',

                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('helpdesk.dashboard')],
                    ['label' => 'Pengaduan', 'url' => route('helpdesk.complaint')],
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

                'datas' => $formattedData, // Gunakan data yang sudah diformat
                'searchPlaceholder' => 'Cari histori pengaduan...',

                'showActions' => true,
                'actions' => [
                    'edit' => [
                        'route' => fn($data) => route('helpdesk.detail', $data['id']),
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

public function detail($id)
    {
        try {
            $heading = 'Detail Pengaduan';
            $subHeading = 'Informasi lengkap pengaduan nasabah';
            $title = 'Detail Pengaduan';
            // Log untuk debugging
            Log::info('Accessing complaint detail', [
                'id' => $id,
                'id_type' => gettype($id),
                'id_length' => strlen($id),
                'officer' => Auth::user()->name ?? 'Unknown'
            ]);

            $complaint = $this->complaintService->getComplaintById($id);

            // Log hasil query
            Log::info('Complaint query result', [
                'id' => $id,
                'found' => $complaint !== null,
                'complaint_data' => $complaint ? json_encode($complaint) : 'null'
            ]);

            if (!$complaint) {
                Log::warning('Complaint not found', ['id' => $id]);
                return redirect()->route('helpdesk.complaint')
                    ->with('error', 'Pengaduan tidak ditemukan.');
            }

            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('helpdesk.dashboard')],
                ['label' => 'Pengaduan', 'url' => route('helpdesk.complaint')],
                ['label' => 'Detail', 'url' => '#'],
            ];

            // PERBAIKAN: Typo pada nama view
            return view('officer.helpdesk.complaintDetail', compact('complaint', 'breadcrumbs', 'title', 'heading', 'subHeading'));

        } catch (\Exception $e) {
            Log::error('Error loading complaint detail', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('helpdesk.complaint')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $result = $this->complaintService->deleteComplaint($id);
            if (!$result) {
                return redirect()->back()
                    ->with('error', 'Pengaduan tidak ditemukan.');
            }
            Log::info('Complaint deleted', ['id' => $id, 'officer' => Auth::user()->name ?? 'Unknown']);
            return redirect()->back()
                ->with('success', 'Pengaduan berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting complaint', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Gagal menghapus pengaduan');
        }
    }
    public function respond(Request $request, $id)
    {
        try {
            Log::info('Responding to complaint: ' . $id);

            $request->validate([
                'response_text' => 'required|string',
            ], [
                'response_text.required' => 'Tanggapan pengaduan wajib diisi',
            ]);

            $responseText = $request->input('response_text');

            $result = $this->complaintService->respondToComplaint($id, $responseText);

            if (!$result) {
                dd('Complaint not found for responding: ' . $id);
                return redirect()->route('helpdesk.detail', ['id' => $id])
                    ->with('error', 'Pengaduan tidak ditemukan.');
            }

            Log::info('Complaint responded successfully: ' . $id);
            return redirect()->route('helpdesk.detail', ['id' => $id])
                ->with('success', 'Tanggapan pengaduan berhasil dikirim.');

        } catch (\Exception $e) {
            dd('Error responding to complaint: ' . $e->getMessage());
            return redirect()->route('helpdesk.detail', ['id' => $id])
                ->with('error', 'Terjadi kesalahan saat mengirim tanggapan: ' . $e->getMessage());
        }
    }
}
