<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BusinessCreditController extends Controller
{
    public function index()
    {
        $title = 'Kredit Aneka Usaha';
        $heroTitle = 'Kredit Aneka Usaha';
        $subHeroTitle = 'Kredit yang diberikan kepada pengusaha perorangan maupun kelompok untuk membiayai kebutuhan usaha produktif baik investasi maupun kebutuhan modal kerja.';

        return view('guest.businessCredit', compact('title', 'heroTitle', 'subHeroTitle'));
    }
}
