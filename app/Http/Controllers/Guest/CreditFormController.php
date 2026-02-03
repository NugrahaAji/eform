<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Services\CreditApplicationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class CreditFormController extends Controller
{
    protected $creditAppService;

    public function __construct(CreditApplicationService $creditAppService)
    {
        $this->creditAppService = $creditAppService;
    }
        public function index()
    {
        $title = 'Kredit Aneka Usaha';
        $heroTitle = 'Kredit Pegawai';
        $subHeroTitle = 'Kredit yang diberikan kepada pengusaha perorangan maupun kelompok untuk membiayai kebutuhan usaha produktif baik investasi maupun kebutuhan modal kerja.';

        return view('guest.businesscredits.index', compact('title', 'heroTitle', 'subHeroTitle'));
    }
    public function showForm()
    {
        $title = 'Kredit Pegawai';
        $subTitle = 'Bank Lampung - Solusi Pembiayaan Usaha Anda';

        return view('guest.credit.creditForm', compact('title', 'subTitle'));
    }

    public function store(Request $request)
    {
        try {
            // 1. Validasi Input dengan pesan error yang jelas
            $validator = Validator::make($request->all(), [
                // Personal Data
                'name' => 'required|string|max:255',
                'nik' => 'required|string|size:16|regex:/^[0-9]+$/',
                'born_place' => 'required|string|max:100',
                'born_date' => 'required|date|before:today',
                'gender' => 'required|in:Laki-laki,Perempuan',
                'marital_status' => 'required|in:Lajang,Menikah,Duda/Janda',
                'phone' => 'required|string|min:10|max:15|regex:/^[0-9]+$/',
                'email' => 'required|email|max:255',
                'religion' => 'required|in:Islam,Kristen,Katholik,Hindu,Budha',
                'address_detail' => 'required|string|max:500',
                'district' => 'required|string|max:100',
                'city' => 'required|string|max:100',
                'province' => 'required|string|max:100',
                'pos_code' => 'required|string|max:10',
                'personal_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:1024',

                // Job Data
                'job_name' => 'required|string|max:255',
                'job_unit' => 'required|string|max:255',
                'job_position' => 'required|string|max:255',
                'job_status' => 'required|in:Tetap,Kontrak,Probation',
                'job_term' => 'required|integer|min:1',
                'job_npwp' => 'nullable|string|size:16|regex:/^[0-9]+$/',
                'job_address_detail' => 'required|string|max:500',
                'job_district' => 'required|string|max:100',
                'job_city' => 'required|string|max:100',
                'job_province' => 'required|string|max:100',
                'job_pos_code' => 'required|string|max:10',

                // Family Data
                'father_name' => 'required|string|max:255',
                'mother_name' => 'required|string|max:255',
                'father_nik' => 'required|string|size:16|regex:/^[0-9]+$/',
                'mother_nik' => 'required|string|size:16|regex:/^[0-9]+$/',
                'family_address_detail' => 'required|string|max:500',
                'family_district' => 'required|string|max:100',
                'family_city' => 'required|string|max:100',
                'family_province' => 'required|string|max:100',
                'family_pos_code' => 'required|string|max:10',
                'emergency_name' => 'required|string|max:255',
                'emergency_status' => 'required|in:Suami,Istri,Ayah,Ibu,Saudara,Lainnya',
                'emergency_phone' => 'required|string|min:10|max:15|regex:/^[0-9]+$/',
                'family_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:1024',

                // Credit Data
                'credit_amount' => 'required|numeric|min:1000000|max:1000000000',
                'credit_term' => 'required|integer|min:1|max:360',
                'income' => 'required|numeric|min:1000000',
                'additional_income' => 'nullable|numeric|min:0',
                'purposes' => 'required|string|max:1000',
                'credit_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:1024',

                'office_code' => 'required|string'
            ], [
                // Custom error messages
                'name.required' => 'Nama lengkap wajib diisi',
                'nik.required' => 'NIK wajib diisi',
                'nik.size' => 'NIK harus 16 digit',
                'nik.regex' => 'NIK hanya boleh berisi angka',
                'born_place.required' => 'Tempat lahir wajib diisi',
                'born_date.required' => 'Tanggal lahir wajib diisi',
                'born_date.before' => 'Tanggal lahir harus sebelum hari ini',
                'gender.required' => 'Jenis kelamin wajib dipilih',
                'marital_status.required' => 'Status perkawinan wajib dipilih',
                'phone.required' => 'Nomor telepon wajib diisi',
                'phone.regex' => 'Nomor telepon hanya boleh berisi angka',
                'phone.min' => 'Nomor telepon minimal 10 digit',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'religion.required' => 'Agama wajib dipilih',
                'address_detail.required' => 'Alamat lengkap wajib diisi',
                'district.required' => 'Kecamatan wajib dipilih',
                'city.required' => 'Kabupaten/Kota wajib dipilih',
                'province.required' => 'Provinsi wajib dipilih',
                'pos_code.required' => 'Kode pos wajib diisi',
                'personal_file.required' => '⚠️ FILE KTP WAJIB DIUPLOAD (Format: JPG/PNG/PDF, Max 1MB)',
                'personal_file.mimes' => 'File KTP harus berformat JPG, PNG, atau PDF',
                'personal_file.max' => 'Ukuran file KTP maksimal 1MB',

                'job_name.required' => 'Nama instansi wajib diisi',
                'job_unit.required' => 'Unit kerja wajib diisi',
                'job_position.required' => 'Jabatan wajib diisi',
                'job_status.required' => 'Status pekerjaan wajib dipilih',
                'job_term.required' => 'Lama bekerja wajib dipilih',
                'job_term.min' => 'Lama bekerja minimal 1 tahun',
                'job_npwp.size' => 'NPWP harus 16 digit',
                'job_npwp.regex' => 'NPWP hanya boleh berisi angka',
                'job_address_detail.required' => 'Alamat tempat kerja wajib diisi',
                'job_district.required' => 'Kecamatan tempat kerja wajib dipilih',
                'job_city.required' => 'Kabupaten/Kota tempat kerja wajib dipilih',
                'job_province.required' => 'Provinsi tempat kerja wajib dipilih',
                'job_pos_code.required' => 'Kode pos tempat kerja wajib diisi',

                'father_name.required' => 'Nama ayah kandung wajib diisi',
                'mother_name.required' => 'Nama ibu kandung wajib diisi',
                'father_nik.required' => 'NIK ayah wajib diisi',
                'father_nik.size' => 'NIK ayah harus 16 digit',
                'mother_nik.required' => 'NIK ibu wajib diisi',
                'mother_nik.size' => 'NIK ibu harus 16 digit',
                'family_address_detail.required' => 'Alamat keluarga wajib diisi',
                'family_district.required' => 'Kecamatan keluarga wajib dipilih',
                'family_city.required' => 'Kabupaten/Kota keluarga wajib dipilih',
                'family_province.required' => 'Provinsi keluarga wajib dipilih',
                'family_pos_code.required' => 'Kode pos keluarga wajib diisi',
                'emergency_name.required' => 'Nama kontak darurat wajib diisi',
                'emergency_status.required' => 'Hubungan dengan nasabah wajib dipilih',
                'emergency_phone.required' => 'Nomor telepon kontak darurat wajib diisi',
                'family_file.required' => '⚠️ FILE KARTU KELUARGA (KK) WAJIB DIUPLOAD (Format: JPG/PNG/PDF, Max 1MB)',
                'family_file.mimes' => 'File KK harus berformat JPG, PNG, atau PDF',
                'family_file.max' => 'Ukuran file KK maksimal 1MB',

                'credit_amount.required' => 'Jumlah pinjaman wajib diisi',
                'credit_amount.min' => 'Jumlah pinjaman minimal Rp 1.000.000',
                'credit_term.required' => 'Tenor pinjaman wajib dipilih',
                'income.required' => 'Penghasilan bulanan wajib diisi',
                'income.min' => 'Penghasilan bulanan minimal Rp 1.000.000',
                'purposes.required' => 'Tujuan pinjaman wajib diisi',
                'credit_file.required' => '⚠️ FILE SLIP GAJI WAJIB DIUPLOAD (Format: JPG/PNG/PDF, Max 1MB)',
                'credit_file.mimes' => 'File slip gaji harus berformat JPG, PNG, atau PDF',
                'credit_file.max' => 'Ukuran file slip gaji maksimal 1MB',

                'office_code.required' => 'Kode kantor diperlukan'
            ]);

            if ($validator->fails()) {
                // Log untuk debugging
                Log::warning('Credit Validation Failed', [
                    'errors' => $validator->errors()->toArray(),
                    'nik' => $request->nik,
                    'email' => $request->email
                ]);

                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('validation_failed', true);
            }

            // 2. Simpan Data via Service
            $result = $this->creditAppService->createApplication($request->all());

            if ($result['success']) {
                // 3. Redirect ke Halaman Stage Review
                return redirect()->route('stage.review', ['resi' => $result['resi_number']])
                    ->with('success', 'Pengajuan kredit berhasil dikirim! Nomor resi Anda: ' . $result['resi_number']);
            } else {
                return redirect()->back()
                    ->with('error', $result['message'])
                    ->withInput();
            }

        } catch (\Exception $e) {
            Log::error('Credit Submission Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['personal_file', 'family_file', 'credit_file'])
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())
                ->withInput();
        }
    }
}
