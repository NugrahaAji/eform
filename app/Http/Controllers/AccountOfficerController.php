<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applicant;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use App\Models\FormSubmission;
use App\Models\Pengaduan;

class AccountOfficerController extends Controller
{
    //
    public function index()
    {
        // get overall data from database
        return view('accountofficer.index');
    }

    public function incoming()
    {
        $applicant = Applicant::all(); // Data dari tabel Incoming
        return view('accountofficer.incoming', compact('applicant'));
    }

    public function formSubmission()
    {
        $formSubmissions = FormSubmission::all(); // Data dari tabel FormSubmission
        return view('accountofficer.formsubmission', compact('formSubmissions'));
    }

    public function pengaduan()
    {
        $pengaduan = Pengaduan::all(); // Ambil semua data pengaduan dari database
        return view('accountofficer.pengaduan', compact('pengaduan'));
    }
}
