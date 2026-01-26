<?php

namespace App\Http\Controllers\Officer;

use App\Mail\ResponseMail;
use Illuminate\Http\Request;
use App\Services\ComplaintService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;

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
            $heading = 'Kelola Pengaduan';
            $subHeading = 'Daftar pengaduan yang perlu ditangani';
            $title = 'Tabel Pengaduan';

            $tableHeader = [
                'No',
                'Nama Nasabah',
                'Subjek Pengaduan',
                'Email',
                'No. Telepon',
                'Status',
            ];
            $complaints = $this->complaintService->getPendingComplaints();
            Log::info('Complaint list loaded', [
                'count' => $complaints->count()
            ]);

            return view('officer.helpdesk.complaint', compact(
                'complaints',
                'heading',
                'subHeading',
                'title',
                'tableHeader'
            ));
    }
    public function history()
    {
            $heading = 'Histori Pengaduan';
            $subHeading = 'Daftar pengaduan yang telah ditangani';
            $title = 'Tabel Pengaduan';

            $complaints = $this->complaintService->getRespondedComplaints();

            $tableHeader = [
                'No',
                'Nama Nasabah',
                'Subjek Pengaduan',
                'Email',
                'No. Telepon',
                'Status',
            ];
            Log::info('Complaint list loaded', [
                'count' => $complaints->count()
            ]);

            return view('officer.helpdesk.complaint', compact(
                'complaints',
                'heading',
                'subHeading',
                'title',
                'tableHeader'
            ));
    }

    public function delete($id)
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

    public function detail($id)
    {
        try {
            Log::info('Viewing complaint detail: ' . $id);

            $heading = 'Detail Pengaduan';
            $subHeading = 'Informasi lengkap pengaduan nasabah';
            $title = 'Detail Pengaduan';

            // Ambil data fresh dari database
            $complaint = $this->complaintService->getComplaintById($id);

            if (!$complaint) {
                Log::warning('Complaint not found: ' . $id);
                return redirect()->route('helpdesk.complaint')
                    ->with('error', 'Pengaduan tidak ditemukan.');
            }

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
