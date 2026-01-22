<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Services\ComplaintService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ComplaintFormController extends Controller
{
    protected $complaintService;

    public function __construct(ComplaintService $complaintService)
    {
        $this->complaintService = $complaintService;
    }

    public function index()
    {
        $title = 'Portal Pengaduan Online Nasabah Bank Lampung';
        $subTitle = 'Kami siap membantu menyelesaikan permasalahan dengan cepat dan profesional.';
        $cardTitle = 'Form Pengaduan';

        return view('guest.complaint.complaintForm', compact('title', 'subTitle', 'cardTitle'));
    }

    public function store(Request $request)
    {
        try {
            Log::info('=== START COMPLAINT SUBMISSION ===');
            Log::info('Request Data:', $request->all());

            // Validasi input
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|min:10|max:15|regex:/^[0-9]+$/',
                'rekening' => 'nullable|string|max:20',
                'subject' => 'required|string|max:255',
                'detail' => 'required|string',
            ], [
                'name.required' => 'Nama lengkap wajib diisi',
                'name.max' => 'Nama lengkap maksimal 255 karakter',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'phone.required' => 'Nomor telepon wajib diisi',
                'phone.min' => 'Nomor telepon minimal 10 digit',
                'phone.max' => 'Nomor telepon maksimal 15 digit',
                'phone.regex' => 'Nomor telepon hanya boleh berisi angka',
                'subject.required' => 'Subjek pengaduan wajib diisi',
                'detail.required' => 'Detail pengaduan wajib diisi'
            ]);

            if ($validator->fails()) {
                Log::warning('Validation Failed:', $validator->errors()->toArray());
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Mohon periksa kembali data yang Anda masukkan.');
            }

            Log::info('Validation Passed. Creating complaint...');

            // Simpan pengaduan melalui service
            $complaint = $this->complaintService->createComplaint([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'rekening' => $request->rekening,
                'subject' => $request->subject,
                'detail' => $request->detail,
            ]);

            if (!$complaint) {
                Log::error('Complaint object is null after creation');
                throw new \Exception('Gagal membuat pengaduan. Objek complaint tidak terbentuk.');
            }

            Log::info('Complaint Created Successfully:', [
                'id' => $complaint->_id ?? $complaint->id ?? 'NO_ID',
                'resi' => $complaint->resi_number ?? 'NO_RESI'
            ]);

            // Pastikan resi_number ada
            if (empty($complaint->resi_number)) {
                Log::error('Resi number is empty!', ['complaint' => $complaint->toArray()]);
                throw new \Exception('Nomor resi tidak terbentuk.');
            }

            Log::info('Redirecting to review page with resi: ' . $complaint->resi_number);

            return redirect()
                ->route('stage.review', ['resi' => $complaint->resi_number])
                ->with('success', 'Pengaduan Anda berhasil dikirim dengan nomor resi: ' . $complaint->resi_number);

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Database Error in ComplaintFormController@store:', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'sql' => $e->getSql() ?? 'N/A'
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan database: ' . $e->getMessage())
                ->withInput();

        } catch (\Exception $e) {
            Log::error('General Error in ComplaintFormController@store:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage() . ' (Line: ' . $e->getLine() . ')')
                ->withInput();
        } finally {
            Log::info('=== END COMPLAINT SUBMISSION ===');
        }
    }
}
