<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ComplaintService;
use App\Services\CreditApplicationService; // Tambahkan Service Kredit
use Illuminate\Support\Facades\Log;

class StageController extends Controller
{
    protected $complaintService;
    protected $creditService;

    public function __construct(
        ComplaintService $complaintService,
        CreditApplicationService $creditService
    ) {
        $this->complaintService = $complaintService;
        $this->creditService = $creditService;
    }

    /**
     * Halaman Input Cek Status
     */
    public function checkStatus()
    {
        $heading = 'Cek Status Layanan';
        $subheading = 'Periksa layanan (Pengaduan / Kredit) menggunakan nomor resi.';
        return view('guest.stage.checkStatus', compact('heading', 'subheading'));
    }

    /**
     * Logic Pemrosesan Cek Status (Form Submit)
     */
    public function check(Request $request)
    {
        $request->validate(['resi' => 'required|string']);
        $resi = strtoupper(trim($request->resi));

        // Redirect logic handled by specific methods based on prefix
        return redirect()->route('stage.review', ['resi' => $resi]);
    }

    /**
     * Halaman Status Review (Sedang Diproses)
     */
    public function review($resi)
    {
        $resi = strtoupper($resi);
        $data = $this->getDataByResi($resi);

        if (!$data) {
            return redirect()->route('stage.check')->with('error', 'Nomor resi tidak ditemukan: ' . $resi);
        }

        // Logic Redirect jika status sudah selesai (Completed/Rejected/Approved)
        if ($this->isCompletedStatus($data['type'], $data['submission']->status)) {
            return redirect()->route('stage.completed', ['resi' => $resi]);
        }

        // Siapkan data untuk View
        $viewData = [
            'resi' => $resi,
            'submission' => $data['submission'],
            'title' => $data['type'] == 'COMPLAINT' ? 'Pengaduan Sedang Ditinjau' : 'Pengajuan Kredit Sedang Diproses',
            'image' => asset('assets/images/Review.png'),
            'subtitle' => 'Mohon menunggu, tim kami sedang memverifikasi data Anda.',
        ];

        return view('guest.stage.status', $viewData);
    }

    /**
     * Halaman Status Completed (Selesai/Ditolak/Disetujui)
     */
    public function completed($resi)
    {
        $resi = strtoupper($resi);
        $data = $this->getDataByResi($resi);

        if (!$data) {
            return redirect()->route('stage.check')->with('error', 'Nomor resi tidak ditemukan.');
        }

        // Logic Redirect jika status masih pending/submitted (belum selesai)
        if (!$this->isCompletedStatus($data['type'], $data['submission']->status)) {
            return redirect()->route('stage.review', ['resi' => $resi]);
        }

        // Normalisasi Data Response untuk View
        $responseText = '-';
        $statusTitle = 'Layanan Selesai';

        if ($data['type'] == 'COMPLAINT') {
            $responseText = $data['submission']->response_text ?? 'Pengaduan telah ditanggapi.';
            $statusTitle = 'Pengaduan Telah Ditanggapi';
            $image = asset('assets/images/Apply.png');
        } else {
            // Logic untuk Kredit
            if ($data['submission']->status == 'APPROVED') {
                $statusTitle = 'Pengajuan Kredit Disetujui';
                $subTitle = 'Selamat! Pengajuan kredit Anda telah disetujui.
            Silahkan datang ke kantor cabang yang anda ajukan untuk melakukan proses lanjutan terkait pelayanan ini.';
                $image = asset('assets/images/Apply.png');
            } elseif ($data['submission']->status == 'REJECTED') {
                $statusTitle = 'Pengajuan Kredit Ditolak';
                $image = asset('assets/images/reject.png');
                $subTitle = 'Mohon maaf, pengajuan kredit Anda belum dapat kami setujui. Alasan: ' . ($data['submission']->response_detail ?? '-');
            }
        }

        $viewData = [
            'resi' => $resi,
            'submission' => $data['submission'],
            'title' => $statusTitle,
            'image' => $image,
            'subTitle' => $subTitle,
            'responder' => $data['submission']->checker['name'] ?? 'Sistem', 
            'response_text' => $responseText,
            'response_date' => $data['submission']->updated_at,
        ];

        return view('guest.stage.status', $viewData);
    }

    // --- HELPER METHODS ---

    private function getDataByResi($resi)
    {
        if (str_starts_with($resi, 'PO')) {
            $submission = $this->complaintService->getComplaintByResi($resi);
            return $submission ? ['type' => 'COMPLAINT', 'submission' => $submission] : null;
        }
        elseif (str_starts_with($resi, 'CA')) {
            $submission = $this->creditService->getApplicationByResiNumber($resi);
            return $submission ? ['type' => 'CREDIT', 'submission' => $submission] : null;
        }

        return null;
    }

    private function isCompletedStatus($type, $status)
    {
        if ($type == 'COMPLAINT') {
            return $status === 'RESPONDED';
        } elseif ($type == 'CREDIT') {
            return in_array($status, ['APPROVED', 'REJECTED']);
        }
        return false;
    }
}
