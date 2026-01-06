<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        $title = 'Homepage';
        $heroTitle = 'Ajukan Kredit & Pinjaman Usaha Secara Online';
        $subHeroTitle = 'Solusi keuangan terpercaya untuk bisnis dan kebutuhan Anda.';

        return view('guest.homepage', compact('title', 'heroTitle', 'subHeroTitle'));
    }
}
