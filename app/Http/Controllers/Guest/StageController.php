<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ComplaintService;
use App\Services\CreditApplicationService;

class StageController extends Controller
{
    protected $complaintService;
    protected $creditService;

    public function __construct(
        ComplaintService $complaintService,
        CreditApplicationService $creditService = null
    ) {
        $this->complaintService = $complaintService;
        $this->creditService = $creditService;
    }

    public function review($resi)
    {
        $resi = strtoupper($resi);

        // Auto detect type from resi prefix
        $type = $this->determineTypeByResi($resi);

        if (!$type) {
            return redirect()->route('homepage')
                ->with('error', 'Format nomor resi tidak valid.');
        }

        // Get submission data based on type
        $submission = $this->getSubmissionByType($type, $resi);

        if (!$submission) {
            return $this->handleNotFound($type);
        }

        // Determine stage/status
        $stage = $this->determineStage($submission->status);

        // If already completed, redirect to completed page
        if ($stage === 'completed') {
            return redirect()->route('stage.completed', ['resi' => $resi]);
        }

        // Get view data
        $viewData = $this->getViewData($type, $resi, $stage, $submission);

        return view('guest.stage.review', $viewData);
    }

    public function completed($resi)
    {
        $resi = strtoupper($resi);

        // Auto detect type from resi prefix
        $type = $this->determineTypeByResi($resi);

        if (!$type) {
            return redirect()->route('homepage')
                ->with('error', 'Format nomor resi tidak valid.');
        }

        $submission = $this->getSubmissionByType($type, $resi);

        if (!$submission) {
            return $this->handleNotFound($type);
        }

        // Check if submission is actually completed
        if (!in_array($submission->status, ['RESPONDED', 'CLOSED', 'APPROVED', 'COMPLETED'])) {
            return redirect()->route('stage.review', ['resi' => $resi])
                ->with('info', 'Pengajuan Anda masih dalam proses.');
        }

        $viewData = $this->getCompletedViewData($type, $resi, $submission);

        return view('guest.stage.completed', $viewData);
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            'resi' => 'required|string'
        ], [
            'resi.required' => 'Nomor resi wajib diisi'
        ]);

        $resi = strtoupper(trim($request->resi));

        // Determine type by resi prefix
        $type = $this->determineTypeByResi($resi);

        if (!$type) {
            return back()->with('error', 'Format nomor resi tidak valid. Pastikan nomor resi benar.');
        }

        $submission = $this->getSubmissionByType($type, $resi);

        if (!$submission) {
            return back()->with('error', 'Nomor resi tidak ditemukan di sistem kami.');
        }

        // Redirect to appropriate stage
        if (in_array($submission->status, ['RESPONDED', 'CLOSED', 'APPROVED', 'COMPLETED'])) {
            return redirect()->route('stage.completed', ['resi' => $resi]);
        }

        return redirect()->route('stage.review', ['resi' => $resi]);
    }

    private function getSubmissionByType($type, $resi)
    {
        switch ($type) {
            case 'complaint':
                return $this->complaintService->getComplaintByResi($resi);

            case 'credit':
                return $this->creditService ? $this->creditService->getCreditByResi($resi) : null;

            default:
                return null;
        }
    }

    private function determineStage($status)
    {
        $reviewStatuses = ['SUBMITTED', 'PENDING', 'IN_REVIEW', 'PROCESSING'];
        $completedStatuses = ['RESPONDED', 'CLOSED', 'APPROVED', 'COMPLETED', 'REJECTED'];

        if (in_array($status, $reviewStatuses)) {
            return 'review'; // Sedang Peninjauan
        }

        if (in_array($status, $completedStatuses)) {
            return 'completed'; // Sudah Selesai
        }

        return 'review'; // Default
    }

    private function determineTypeByResi($resi)
    {
        // PO = Pengaduan Online
        if (strpos($resi, 'PO') === 0) {
            return 'complaint';
        }

        // KR = Kredit
        if (strpos($resi, 'KR') === 0) {
            return 'credit';
        }

        return null;
    }

    private function getViewData($type, $resi, $stage, $submission)
    {
        $data = [
            'type' => $type,
            'resi' => $resi,
            'stage' => $stage,
            'submission' => $submission,
            'status' => $submission->status
        ];

        // Customize content based on type
        if ($type === 'complaint') {
            $data['title'] = 'Pengaduanmu Sedang Ditinjau';
            $data['subtitle'] = 'Proses membutuhkan 1x24 jam kerja, kami akan mengirimkan hasil peninjauan melalui email.';
            $data['image'] = 'Review.png';
            $data['checkUrl'] = route('pengaduan.form');
            $data['typeName'] = 'Pengaduan';
        } elseif ($type === 'credit') {
            $data['title'] = 'Pengajuan Kredit Sedang Diproses';
            $data['subtitle'] = 'Tim kami sedang meninjau dokumen Anda. Proses verifikasi membutuhkan waktu 3-5 hari kerja.';
            $data['image'] = 'Credit-Review.png';
            $data['checkUrl'] = route('kredit');
            $data['typeName'] = 'Pengajuan Kredit';
        }

        return $data;
    }

    private function getCompletedViewData($type, $resi, $submission)
    {
        $data = [
            'type' => $type,
            'resi' => $resi,
            'submission' => $submission,
            'status' => $submission->status
        ];

        if ($type === 'complaint') {
            $isResponded = $submission->status === 'RESPONDED';

            $data['title'] = $isResponded ? 'Pengaduan Telah Ditanggapi' : 'Pengaduan Telah Selesai';
            $data['subtitle'] = $isResponded
                ? 'Terima kasih atas laporan Anda. Kami telah mengirimkan tanggapan melalui email.'
                : 'Pengaduan Anda telah kami proses dan diselesaikan.';
            $data['image'] = 'Success.png';
            $data['typeName'] = 'Pengaduan';
            $data['responseData'] = [
                'responder' => $submission->responder[0] ?? null,
                'response_text' => $submission->response_text,
                'response_date' => $submission->response_date
            ];
        } elseif ($type === 'credit') {
            $isApproved = $submission->status === 'APPROVED';

            $data['title'] = $isApproved ? 'Pengajuan Kredit Disetujui' : 'Pengajuan Kredit Selesai Diproses';
            $data['subtitle'] = $isApproved
                ? 'Selamat! Pengajuan kredit Anda telah disetujui. Tim kami akan menghubungi Anda segera.'
                : 'Proses pengajuan kredit Anda telah selesai.';
            $data['image'] = 'Credit-Success.png';
            $data['typeName'] = 'Pengajuan Kredit';
        }

        return $data;
    }

    private function handleNotFound($type)
    {
        $route = $type === 'complaint' ? 'pengaduan.form' : 'kredit';
        $message = $type === 'complaint'
            ? 'Nomor resi pengaduan tidak ditemukan di sistem kami.'
            : 'Nomor resi pengajuan kredit tidak ditemukan di sistem kami.';

        return redirect()->route($route)->with('error', $message);
    }
}
