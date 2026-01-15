<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ComplaintFormController extends Controller
{
    public function index()
    {
        $title = 'Portal Pengaduan Online Nasabah Bank Lampung';
        $subTitle = 'Kredit yang diberikan kepada pengusaha perorangan maupun kelompok untuk membiayai kebutuhan usaha produktif baik investasi maupun kebutuhan modal kerja.';
        $cardTitle = 'Form Pengaduan';

        return view('guest.complaint.complaintForm', compact('title', 'subTitle', 'cardTitle'));
    }
}
