<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ComplaintService;
use Illuminate\Support\Facades\Log;

class StageController extends Controller
{
    protected $complaintService;

    public function __construct(ComplaintService $complaintService)
    {
        $this->complaintService = $complaintService;
    }

    public function review($resi)
    {
        try {
            Log::info('=== Stage Review Accessed ===');
            Log::info('Resi: ' . $resi);

            $resi = strtoupper($resi);

            $submission = $this->complaintService->getComplaintByResi($resi);

            if (!$submission) {
                Log::warning('Submission not found for resi: ' . $resi);
                return redirect()->route('pengaduan.form')
                    ->with('error', 'Nomor resi pengaduan tidak ditemukan: ' . $resi);
            }

            Log::info('Submission found:', [
                'id' => $submission->_id ?? $submission->id,
                'status' => $submission->status
            ]);

            // Jika sudah selesai, redirect ke completed
            if ($submission->status === 'RESPONDED') {
                Log::info('Status is RESPONDED, redirecting to completed');
                return redirect()->route('stage.completed', ['resi' => $resi]);
            }

            $viewData = [
                'type' => 'complaint',
                'status' => 'review',
                'resi' => $resi,
                'submission' => $submission,
                'title' => 'Pengaduanmu Sedang Ditinjau',
                'image' => asset('assets/images/Review.png'),
                'subtitle' => 'Proses membutuhkan 1x24 jam kerja, kami akan mengirimkan hasil peninjauan melalui email.',
            ];

            Log::info('Rendering review view');
            return view('guest.stage.status', $viewData);

        } catch (\Exception $e) {
            Log::error('Error in review method:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return redirect()->route('pengaduan.form')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function completed($resi)
    {
        try {
            Log::info('=== Stage Completed Accessed ===');
            Log::info('Resi: ' . $resi);

            $resi = strtoupper($resi);

            $submission = $this->complaintService->getComplaintByResi($resi);

            if (!$submission) {
                Log::warning('Submission not found for resi: ' . $resi);
                return redirect()->route('pengaduan.form')
                    ->with('error', 'Nomor resi pengaduan tidak ditemukan: ' . $resi);
            }

            Log::info('Submission found:', [
                'id' => $submission->_id ?? $submission->id,
                'status' => $submission->status
            ]);

            // Jika belum selesai, redirect ke review
            if ($submission->status === 'SUBMITTED') {
                Log::info('Status is SUBMITTED, redirecting to review');
                return redirect()->route('stage.review', ['resi' => $resi]);
            }

            $viewData = [
                'type' => 'complaint',
                'status' => 'completed',
                'resi' => $resi,
                'submission' => $submission,
                'title' => 'Pengaduan Telah Ditanggapi',
                'subtitle' => 'Terima kasih atas laporan Anda. Kami telah mengirimkan tanggapan melalui email.',
                'image' => asset('assets/images/Apply.png'),
                'responder' => $submission->responder[0] ?? null,
                'response_text' => $submission->response_text,
                'response_date' => $submission->response_date,
            ];

            Log::info('Rendering completed view');
            return view('guest.stage.status', $viewData);

        } catch (\Exception $e) {
            Log::error('Error in completed method:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return redirect()->route('pengaduan.form')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function checkStatus()
    {
        $heading = 'Cek Status Layanan';
        $subheading = 'Periksa layanan yang anda ajukan menggunakan nomor resi yang diterima melalui email.';
        return view('guest.stage.checkStatus', compact('heading', 'subheading'));
    }

    public function check(Request $request)
    {
        try {
            Log::info('=== Check Status Request ===');
            Log::info('Request Data:', $request->all());

            $request->validate([
                'resi' => 'required|string'
            ], [
                'resi.required' => 'Nomor resi wajib diisi'
            ]);

            $resi = strtoupper(trim($request->resi));
            Log::info('Checking resi: ' . $resi);

            // Validasi format resi (harus dimulai dengan PO untuk pengaduan)
            if (strpos($resi, 'PO') !== 0) {
                Log::warning('Invalid resi format: ' . $resi);
                return back()->with('error', 'Format nomor resi tidak valid. Nomor resi pengaduan harus dimulai dengan "PO".');
            }

            $submission = $this->complaintService->getComplaintByResi($resi);

            if (!$submission) {
                Log::warning('Submission not found for resi: ' . $resi);
                return back()->with('error', 'Nomor resi tidak ditemukan di sistem kami: ' . $resi);
            }

            Log::info('Submission found, status: ' . $submission->status);

            // Redirect berdasarkan status
            if ($submission->status === 'RESPONDED') {
                return redirect()->route('stage.completed', ['resi' => $resi]);
            }

            return redirect()->route('stage.review', ['resi' => $resi]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation failed:', $e->errors());
            throw $e;
        } catch (\Exception $e) {
            Log::error('Error in check method:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
