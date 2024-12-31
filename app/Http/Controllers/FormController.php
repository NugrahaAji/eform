<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\WilayahPengajuan;

class FormController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        echo view('form.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|max:16',
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'no_tlp' => 'required|string|max:15',
            'email' => 'required|email',
            'alamat_tinggal' => 'required|string',
            'provinsi_tinggal' => 'required|exists:provinsi,nama',
            'kabupaten_tinggal' => 'required|exists:kabupaten,nama',
            'kecamatan_tinggal' => 'required|exists:kecamatan,nama',
            'nama_perusahaan' => 'nullable|string',
            'alamat_usaha' => 'nullable|string',
            'provinsi_usaha' => 'required|exists:provinsi,nama',
            'kabupaten_usaha' => 'required|exists:kabupaten,nama',
            'kecamatan_usaha' => 'required|exists:kecamatan,nama',
            'status_tempat_usaha' => 'nullable|string',
            'bidang_usaha' => 'nullable|string',
            'jumlah_kredit' => 'nullable|numeric',
            'jangka_waktu' => 'nullable|numeric',
            'keterangan_pengguna_kredit' => 'nullable|string',
            'jaminan_kredit' => 'nullable|string',
            'nama_pasangan' => 'nullable|string',
            'pekerjaan_pasangan' => 'nullable|string',
            'alamat_pekerjaan' => 'nullable|string',
            'jumlah_anak' => 'nullable|numeric',
            'nama_ibu_kandung' => 'nullable|string',
            'rekening_bank' => 'nullable|string',
            'pinjaman_bank_lain' => 'nullable|string',
            'wilayah_pengajuan' => 'required|exists:wilayah_pengajuan,wilayah',
        ]);

        // Simpan data ke database
        Applicant::create($request->all());

        return redirect()->route('success.page');
    }

    public function create()
    {
        $provinsi = Provinsi::all();
        $kabupaten = Kabupaten::all();
        $kecamatan = Kecamatan::all();
        $wilayah = WilayahPengajuan::all();

        return view('form.form', compact('provinsi', 'kabupaten', 'kecamatan', 'wilayah'));
    }
}
