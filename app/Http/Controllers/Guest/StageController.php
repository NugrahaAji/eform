<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ComplaintService;
use App\Services\CreditApplicationService;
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

    public function checkStatus()
    {
        $heading = 'Cek Status Layanan';
        $subheading = 'Periksa layanan (Pengaduan / Kredit) menggunakan nomor resi.';
        return view('guest.stage.checkStatus', compact('heading', 'subheading'));
    }

    public function check(Request $request)
    {
        try {
            $request->validate([
                'resi' => 'required|string|min:3'
            ], [
                'resi.required' => 'Nomor resi wajib diisi.',
                'resi.min' => 'Nomor resi minimal 3 karakter.'
            ]);

            $resi = strtoupper(trim($request->resi));

            if (!$this->isValidResiFormat($resi)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Format nomor resi tidak valid. Gunakan format PO-XXX untuk pengaduan atau CA-XXX untuk kredit.');
            }

            $data = $this->getDataByResi($resi);

            if (!$data) {
                Log::warning('Resi not found', ['resi' => $resi]);
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Nomor resi tidak ditemukan. Pastikan nomor resi yang Anda masukkan benar.');
            }

            return redirect()->route('stage.checkResi', ['resi' => $resi]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Error in check status', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memeriksa status. Silakan coba lagi.');
        }
    }

    public function checkResi($resi)
    {
        try {
            $resi = strtoupper($resi);

            if (!$this->isValidResiFormat($resi)) {
                return redirect()->route('stage.check')
                    ->with('error', 'Format nomor resi tidak valid.');
            }

            $data = $this->getDataByResi($resi);

            if (!$data) {
                Log::warning('Resi not found in checkResi', ['resi' => $resi]);
                return redirect()->route('stage.check')
                    ->with('error', 'Nomor resi tidak ditemukan.');
            }

            $submission = $data['submission'];
            $type = $data['type'];
            $isCompleted = $this->isCompletedStatus($type, $submission['status'] ?? '');

            $viewData = $this->buildViewData($resi, $type, $submission, $isCompleted);

            return view('guest.stage.status', $viewData);

        } catch (\Exception $e) {
            Log::error('Error in checkResi', [
                'resi' => $resi,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('stage.check')
                ->with('error', 'Terjadi kesalahan saat memuat status. Silakan coba lagi.');
        }
    }

    private function buildViewData($resi, $type, $submission, $isCompleted)
    {
        $viewData = [
            'resi'        => $resi,
            'type'        => $type,
            'submission'  => $submission,
            'isCompleted' => $isCompleted,
            'status'      => $this->mapStatusForView($type, $submission['status'] ?? ''),
        ];

        if (!$isCompleted) {
            return array_merge($viewData, $this->getPendingData($type, $submission));
        }

        return array_merge($viewData, $this->getCompletedData($type, $submission));
    }

    private function getPendingData($type, $submission)
    {
        $isPending = ($submission['status'] ?? '') === 'SUBMITTED';

        if ($type === 'COMPLAINT') {
            return [
                'title'      => 'Status Pengaduan',
                'subTitle'   => $isPending
                    ? 'Pengaduan Anda sedang diproses'
                    : 'Pengaduan dalam proses',
                'image'      => asset('assets/images/review.png'),
                'message'    => 'Pengaduan Anda akan segera ditanggapi oleh tim kami. Terima kasih atas kesabaran Anda.',
            ];
        }

        return [
            'title'    => 'Status Pengajuan Kredit',
            'subTitle' => $isPending
                ? 'Pengajuan kredit Anda sedang diproses'
                : 'Pengajuan dalam proses',
            'image'    => asset('assets/images/review.png'),
            'message'  => 'Pengajuan kredit Anda sedang ditinjau oleh tim kami. Kami akan segera memberikan kabar.',
        ];
    }

    private function getCompletedData($type, $submission)
    {
        $base = [
            'response_date' => $submission['updated_at'] ?? $submission['response_date'] ?? now(),
        ];

        if ($type === 'COMPLAINT') {
            $responder = $submission['responder'] ?? null;
            return array_merge($base, [
                'title'         => 'Pengaduan Telah Ditanggapi',
                'subTitle'      => 'Tim kami telah menanggapi pengaduan Anda.',
                'image'         => asset('assets/images/Apply.png'),
                'response_text' => $submission['response_text'] ?? 'Pengaduan telah ditanggapi.',
                'responder'     => is_array($responder) ? ($responder['name'] ?? 'Tim Helpdesk') : ($responder ?? 'Tim Helpdesk'),
            ]);
        }

        $checkerName = $submission['checker_name'] ?? null;
        if (!$checkerName) {
            $checker = $submission['checker'] ?? null;
            $checkerName = is_array($checker) ? ($checker['name'] ?? 'Tim Funding Officer') : 'Tim Funding Officer';
        }

        if (($submission['status'] ?? '') === 'SUCCESS' || ($submission['status'] ?? '') === 'APPROVED') {
            return array_merge($base, [
                'title'         => 'Pengajuan Kredit Disetujui',
                'subTitle'      => 'Selamat! Pengajuan kredit Anda telah disetujui. Silahkan datang ke kantor cabang yang Anda ajukan untuk melakukan proses lanjutan terkait pelayanan ini.',
                'image'         => asset('assets/images/Apply.png'),
                'response_text' => $submission['response_detail'] ?? 'Pengajuan kredit Anda telah disetujui.',
                'responder'     => $checkerName,
                'office_code'   => $submission['office_code'] ?? null,
            ]);
        }

        return array_merge($base, [
            'title'         => 'Pengajuan Kredit Ditolak',
            'subTitle'      => 'Mohon maaf, pengajuan kredit Anda belum dapat kami setujui.',
            'image'         => asset('assets/images/reject.png'),
            'response_text' => 'Alasan: ' . ($submission['response_detail'] ?? 'Tidak memenuhi persyaratan.'),
            'responder'     => $checkerName,
        ]);
    }

    private function getDataByResi($resi)
    {
        try {
            if (str_starts_with($resi, 'PO')) {
                $submission = $this->complaintService->getComplaintByResi($resi);
                if ($submission) {
                    Log::info('Complaint found', ['resi' => $resi, 'status' => $submission['status'] ?? '']);
                    return ['type' => 'COMPLAINT', 'submission' => $submission];
                }
            } elseif (str_starts_with($resi, 'CA')) {
                $submission = $this->creditService->getApplicationByResiNumber($resi);
                if ($submission) {
                    Log::info('Credit application found', ['resi' => $resi, 'status' => $submission['status'] ?? '']);
                    return ['type' => 'CREDIT', 'submission' => $submission];
                }
            }

            Log::warning('No data found for resi', ['resi' => $resi]);
            return null;

        } catch (\Exception $e) {
            Log::error('Error in getDataByResi', [
                'resi'  => $resi,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    private function isCompletedStatus($type, $status)
    {
        if ($type === 'COMPLAINT') {
            return $status === 'RESPONDED';
        }

        if ($type === 'CREDIT') {
            return in_array($status, ['APPROVED', 'REJECTED']);
        }

        return false;
    }

    private function mapStatusForView($type, $rawStatus)
    {
        if ($type === 'COMPLAINT') {
            return $rawStatus === 'RESPONDED' ? 'completed' : 'pending';
        }

        if ($type === 'CREDIT') {
            if (in_array($rawStatus, ['APPROVED', 'SUCCESS'])) {
                return 'success';
            }
            if ($rawStatus === 'REJECTED') {
                return 'rejected';
            }
        }

        return 'pending';
    }

    private function isValidResiFormat($resi)
    {
        return preg_match('/^(PO|CA)[A-Z0-9]+$/i', $resi);
    }
}
