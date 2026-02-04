<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BoardingController extends Controller
{
    public function home()
    {
        $title          = 'Homepage';
        $heroTitle      = 'Ajukan Kredit & Pinjaman Usaha Secara Online';
        $subHeroTitle   = 'Solusi keuangan terpercaya untuk bisnis dan kebutuhan Anda.';

        return view('guest.homepage', compact('title', 'heroTitle', 'subHeroTitle'));
    }
    public function kredit()
    {
        $title          = 'Kredit Aneka Usaha';
        $heroTitle      = 'Kredit Pegawai';
        $subHeroTitle   = 'Kredit yang diberikan kepada pengusaha perorangan maupun kelompok untuk membiayai kebutuhan usaha produktif baik investasi maupun kebutuhan modal kerja.';

        return view('guest.credit.index', compact('title', 'heroTitle', 'subHeroTitle'));
    }
}
