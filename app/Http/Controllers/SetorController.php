<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\WilayahPengajuan;
use App\Models\KantorOperasional;

class SetorController extends Controller
{
    public function __invoke()
    {
        $kantor = KantorOperasional::all();
        $provinsi = Provinsi::all();
        $kabupaten = Kabupaten::all();
        $kecamatan = Kecamatan::all();
        $wilayah = WilayahPengajuan::all();

        return view('form.form_setor_tunai', compact('kantor','provinsi', 'kabupaten', 'kecamatan', 'wilayah'));
    }
    
}