<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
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
        // Single service call instead of 5 separate calls
        $stats     = $this->complaintService->getDashboardStats();
        $complaints = $this->complaintService->formatComplaintsForTable(
            $this->complaintService->getPendingComplaints()
        );
        $recentComplaints = collect($complaints)->take(10);

        return view('officer.helpdesk.index', [
            'complaints'                => $recentComplaints,
            'complaintTotals'           => $stats['total'],
            'complaintCompleteds'       => $stats['responded'],
            'complaintSubmittedes'      => $stats['pending'],
            'complaintTodaySubmittedes' => $stats['today_pending'],
            'complaintTodayCompleteds'  => $stats['today_responded'],
        ]);
    }

    public function complaint()
    {
        try {
            $formattedData = $this->complaintService->formatComplaintsForTable(
                $this->complaintService->getPendingComplaints()
            );

            return view('officer.helpdesk.table', [
                'pageTitle'         => 'Kelola Pengaduan | e-Form Bank Lampung',
                'heading'           => 'Kelola Pengaduan',
                'subHeading'        => 'Daftar pengaduan yang perlu ditangani',
                'title'             => 'Tabel Pengaduan',

                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('helpdesk.dashboard')],
                    ['label' => 'Pengaduan', 'url' => route('helpdesk.complaint')],
                ],

                'tableHeader'  => ['Nama', 'Subjek', 'Email', 'No Telepon', 'Status'],
                'tableColumns' => [
                    ['key' => 'name',    'align' => 'start'],
                    ['key' => 'subject', 'align' => 'start'],
                    ['key' => 'email',   'align' => 'start'],
                    ['key' => 'phone',   'align' => 'start'],
                    ['key' => 'status',  'type' => 'status', 'align' => 'center'],
                ],

                'datas'             => $formattedData,
                'searchPlaceholder' => 'Cari pengaduan...',

                'showActions' => true,
                'actions' => [
                    'delete' => ['route' => fn ($data) => route('helpdesk.delete', $data['id'])],
                    'edit'   => ['route' => fn ($data) => route('helpdesk.detail', $data['id']), 'title' => 'Lihat Detail'],
                ],

                'showDeleteModal' => true,
                'deleteModal' => [
                    'header'      => 'Hapus Pengaduan',
                    'description' => 'Apakah Anda yakin ingin menghapus pengaduan ini?',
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
            $formattedData = $this->complaintService->formatComplaintsForTable(
                $this->complaintService->getRespondedComplaints()
            );

            return view('officer.helpdesk.table', [
                'pageTitle'         => 'Histori Pengaduan | e-Form Bank Lampung',
                'heading'           => 'Histori Pengaduan',
                'subHeading'        => 'Daftar pengaduan yang telah ditangani',
                'title'             => 'Tabel Histori Pengaduan',

                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('helpdesk.dashboard')],
                    ['label' => 'Pengaduan', 'url' => route('helpdesk.complaint')],
                    ['label' => 'Histori',   'url' => route('helpdesk.history')],
                ],

                'tableHeader'  => ['Nama', 'Subjek', 'Email', 'No Telepon', 'Status', 'Tanggal Ditangani'],
                'tableColumns' => [
                    ['key' => 'name',         'align' => 'start'],
                    ['key' => 'subject',      'align' => 'start'],
                    ['key' => 'email',        'align' => 'start'],
                    ['key' => 'phone',        'align' => 'start'],
                    ['key' => 'status',       'type' => 'status', 'align' => 'center'],
                    ['key' => 'respond_date', 'type' => 'date',   'align' => 'start'],
                ],

                'datas'             => $formattedData,
                'searchPlaceholder' => 'Cari histori pengaduan...',

                'showActions' => true,
                'actions' => [
                    'edit' => ['route' => fn ($data) => route('helpdesk.detail', $data['id']), 'title' => 'Lihat Detail'],
                ],

                'showDeleteModal' => false,
                'emptyMessage'   => 'Belum ada histori pengaduan.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading complaint history', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memuat histori pengaduan');
        }
    }

    public function detail($id)
    {
        try {
            Log::info('Accessing complaint detail', [
                'id'      => $id,
                'officer' => Auth::user()->name ?? 'Unknown',
            ]);

            $complaint = $this->complaintService->getComplaintById($id);

            if (!$complaint) {
                Log::warning('Complaint not found', ['id' => $id]);
                return redirect()->route('helpdesk.complaint')->with('error', 'Pengaduan tidak ditemukan.');
            }

            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('helpdesk.dashboard')],
                ['label' => 'Pengaduan', 'url' => route('helpdesk.complaint')],
                ['label' => 'Detail',    'url' => '#'],
            ];

            $heading    = 'Detail Pengaduan';
            $subHeading = 'Informasi lengkap pengaduan nasabah';
            $title      = 'Detail Pengaduan';

            return view('officer.helpdesk.complaintDetail', compact('complaint', 'breadcrumbs', 'title', 'heading', 'subHeading'));

        } catch (\Exception $e) {
            Log::error('Error loading complaint detail', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->route('helpdesk.complaint')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $result = $this->complaintService->deleteComplaint($id);

            if (!$result) {
                return redirect()->back()->with('error', 'Pengaduan tidak ditemukan.');
            }

            Log::info('Complaint deleted', ['id' => $id, 'officer' => Auth::user()->name ?? 'Unknown']);
            return redirect()->back()->with('success', 'Pengaduan berhasil dihapus.');

        } catch (\Exception $e) {
            Log::error('Error deleting complaint', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menghapus pengaduan');
        }
    }

    public function respond(Request $request, $id)
    {
        try {
            $request->validate([
                'response_text' => 'required|string',
            ], [
                'response_text.required' => 'Tanggapan pengaduan wajib diisi',
            ]);

            $responderName = Auth::user()->name ?? null;
            $result = $this->complaintService->respondToComplaint(
                $id,
                $request->input('response_text'),
                $responderName
            );

            if (!$result) {
                return redirect()->route('helpdesk.detail', ['id' => $id])
                    ->with('error', 'Pengaduan tidak ditemukan.');
            }

            Log::info('Complaint responded successfully', ['id' => $id, 'responder' => $responderName]);

            return redirect()->route('helpdesk.detail', ['id' => $id])
                ->with('success', 'Tanggapan pengaduan berhasil dikirim.');

        } catch (\Exception $e) {
            Log::error('Error responding to complaint', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->route('helpdesk.detail', ['id' => $id])
                ->with('error', 'Terjadi kesalahan saat mengirim tanggapan: ' . $e->getMessage());
        }
    }
}
