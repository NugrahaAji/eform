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
                    ->with('error', 'Format nomor resi tidak valid. Gunakan format POXXX untuk pengaduan atau CAXXX untuk kredit.');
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
            $isCompleted = $this->isCompletedStatus($type, $submission->status);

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
        // Extract data sesuai type
        $extractedData = $this->extractSubmissionData($type, $submission);

        $viewData = [
            'resi'        => $resi,
            'type'        => $type,
            'submission'  => $extractedData, // Data yang sudah di-extract
            'isCompleted' => $isCompleted,
            'status'      => $this->getStatusType($type, $submission->status),
        ];

        if (!$isCompleted) {
            return array_merge($viewData, $this->getPendingData($type, $submission));
        }

        return array_merge($viewData, $this->getCompletedData($type, $submission));
    }

    /**
     * FUNGSI BARU: Extract data dari submission sesuai type
     */
    private function extractSubmissionData($type, $submission)
    {
        if ($type === 'COMPLAINT') {
            // Extract data dari complaint
            return (object) [
                'name' => $submission->maker[0]['name'] ?? '-',
                'email' => $submission->maker[0]['email'] ?? '-',
                'phone' => $submission->maker[0]['phone'] ?? '-',
                'subject' => $submission->subject ?? '-',
                'detail' => $submission->detail ?? '-',
                'created_at' => $submission->created_at,
                'updated_at' => $submission->updated_at ?? null,
            ];
        }

        // Extract data dari credit application
        $maker = $submission->maker ?? [];
        $personalData = $maker['personal_data'] ?? [];
        $creditData = $maker['credit_data'] ?? [];

        return (object) [
            'name' => $personalData['name'] ?? '-',
            'email' => $personalData['email'] ?? '-',
            'phone' => $personalData['phone'] ?? '-',
            'credit_type' => $creditData['purposes'] ?? '-', // Purposes sebagai credit type
            'credit_amount' => $creditData['amount'] ?? 0,
            'credit_term' => $creditData['term'] ?? 0,
            'office_code' => $submission->office_code ?? '-',
            'created_at' => $submission->created_at,
            'updated_at' => $submission->updated_at ?? null,
        ];
    }

    /**
     * Menentukan tipe status untuk styling
     */
    private function getStatusType($type, $status)
    {
        if ($type === 'COMPLAINT') {
            return $status === 'RESPONDED' ? 'completed' : 'pending';
        }

        if ($type === 'CREDIT') {
            if ($status === 'SUCCESS') {
                return 'success'; // Hijau
            } elseif ($status === 'REJECTED') {
                return 'rejected'; // Merah
            } else {
                return 'pending'; // Kuning (SUBMITTED atau status lain)
            }
        }

        return 'pending';
    }

    private function getPendingData($type, $submission)
    {
        $isPending = $submission->status === 'SUBMITTED';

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
            'response_date' => $submission->updated_at ?? $submission->respond_date ?? now(),
        ];

        if ($type === 'COMPLAINT') {
            return array_merge($base, [
                'title'         => 'Pengaduan Telah Ditanggapi',
                'subTitle'      => 'Tim kami telah menanggapi pengaduan Anda.',
                'image'         => asset('assets/images/Apply.png'),
                'response_text' => $submission->response_text ?? 'Pengaduan telah ditanggapi.',
                'responder'     => $submission->responder ?? 'Tim Helpdesk',
            ]);
        }

        // Logic untuk kredit
        if ($submission->status === 'SUCCESS') {
            // Get office/branch info
            $officeCode = $submission->office_code ?? null;
            $branchInfo = $this->getBranchName($officeCode);

            return array_merge($base, [
                'title'         => 'Pengajuan Kredit Disetujui',
                'subTitle'      => 'Selamat! Pengajuan kredit Anda telah disetujui.',
                'image'         => asset('assets/images/Apply.png'),
                'branch_info'   => $branchInfo,
                'office_code'   => $officeCode,
                'message'       => 'Silakan datang ke ' . $branchInfo . ' untuk melakukan proses lanjutan terkait pelayanan ini.',
            ]);
        }

        if ($submission->status === 'REJECTED') {
            return array_merge($base, [
                'title'         => 'Pengajuan Kredit Ditolak',
                'subTitle'      => 'Mohon maaf, pengajuan kredit Anda belum dapat kami setujui.',
                'image'         => asset('assets/images/reject.png'),
                'response_text' => $submission->response_detail ?? 'Tidak memenuhi persyaratan.',
                'responder'     => $submission->checker['name'] ?? 'Tim Funding Officer',
            ]);
        }

        // Fallback jika ada status lain yang completed
        return array_merge($base, [
            'title'         => 'Status Pengajuan Kredit',
            'subTitle'      => 'Pengajuan kredit Anda telah diproses.',
            'image'         => asset('assets/images/Apply.png'),
            'response_text' => $submission->response_detail ?? 'Status: ' . $submission->status,
        ]);
    }

    /**
     * FUNGSI BARU: Get branch name dari office code
     */
    private function getBranchName($officeCode)
    {
        // Mapping office code ke nama cabang
        // Sesuaikan dengan data kantor cabang yang sebenarnya
        $branches = [
            '001' => 'Kantor Pusat Bank Lampung',
            '002' => 'Kantor Cabang Tanjung Karang',
            '003' => 'Kantor Cabang Teluk Betung',
            '004' => 'Kantor Cabang Metro',
            '005' => 'Kantor Cabang Kotabumi',
            // Tambahkan mapping lainnya sesuai kebutuhan
        ];

        return $branches[$officeCode] ?? 'kantor cabang yang Anda ajukan (Kode: ' . $officeCode . ')';
    }

    private function getDataByResi($resi)
    {
        try {
            if (str_starts_with($resi, 'PO')) {
                $submission = $this->complaintService->getComplaintByResi($resi);
                if ($submission) {
                    Log::info('Complaint found', ['resi' => $resi, 'status' => $submission->status]);
                    return ['type' => 'COMPLAINT', 'submission' => $submission];
                }
            } elseif (str_starts_with($resi, 'CA')) {
                $submission = $this->creditService->getApplicationByResiNumber($resi);
                if ($submission) {
                    Log::info('Credit application found', ['resi' => $resi, 'status' => $submission->status]);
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
            return in_array($status, ['SUCCESS', 'REJECTED']);
        }

        return false;
    }

    private function isValidResiFormat($resi)
    {
        return preg_match('/^(PO|CA)[A-Z0-9]+$/i', $resi);
    }
}
