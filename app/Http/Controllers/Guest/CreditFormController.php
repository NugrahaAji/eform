<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CreditFormController extends Controller
{
    public function showForm()
    {
        return view('guest.businessCredits.individual');
    }

    public function store(Request $request)
    {
    $request->validate([
        'name' => 'required|min:3'
    ]);

    // kalau lolos validasi → lanjut simpan database nanti
    return back()->with('success', 'Data berhasil disimpan');
    }

}
