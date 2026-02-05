<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Services\ComplaintService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ComplaintFormController extends Controller
{
    protected $complaintService;

    public function __construct(ComplaintService $complaintService)
    {
        $this->complaintService = $complaintService;
    }

    public function index()
    {
        $title              = 'Portal Pengaduan Online Nasabah Bank Lampung';
        $subTitle           = 'Kami siap membantu menyelesaikan permasalahan dengan cepat dan profesional.';
        $cardTitle          = 'Form Pengaduan';

        return view('guest.complaint.complaintForm', compact('title', 'subTitle', 'cardTitle'));
    }

    public function store(Request $request)
    {
        try {
            $validator      = Validator::make($request->all(), [
                'name'              => 'required|string|max:255',
                'email'             => 'required|email|max:255',
                'phone'             => 'required|string|min:10|max:15|regex:/^[0-9]+$/',
                'rekening'          => 'nullable|string|max:20',
                'subject'           => 'required|string|max:255',
                'detail'            => 'required|string',
            ], [
                'name.required'     => 'Nama lengkap wajib diisi',
                'name.max'          => 'Nama lengkap maksimal 255 karakter',
                'email.required'    => 'Email wajib diisi',
                'email.email'       => 'Format email tidak valid',
                'phone.required'    => 'Nomor telepon wajib diisi',
                'phone.min'         => 'Nomor telepon minimal 10 digit',
                'phone.max'         => 'Nomor telepon maksimal 15 digit',
                'phone.regex'       => 'Nomor telepon hanya boleh berisi angka',
                'subject.required'  => 'Subjek pengaduan wajib diisi',
                'detail.required'   => 'Detail pengaduan wajib diisi'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Mohon periksa kembali data yang Anda masukkan.');
            }

            // Simpan pengaduan melalui service
            $complaint      = $this->complaintService->createComplaint([
                'name'             => $request->name,
                'email'            => $request->email,
                'phone'            => $request->phone,
                'rekening'         => $request->rekening,
                'subject'          => $request->subject,
                'detail'           => $request->detail,
            ]);

            if (!$complaint) {
                throw new \Exception('Gagal membuat pengaduan. Objek complaint tidak terbentuk.');
            }

            // Pastikan resi_number ada
            if (empty($complaint->resi_number)) {
                throw new \Exception('Nomor resi tidak terbentuk.');
            }

            return redirect()
                ->route('stage.checkResi', ['resi' => $complaint->resi_number])
                ->with('success', 'Pengaduan Anda berhasil dikirim dengan nomor resi: ' . $complaint->resi_number);

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan database: ' . $e->getMessage())
                ->withInput();

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage() . ' (Line: ' . $e->getLine() . ')')
                ->withInput();
        }
    }
}
