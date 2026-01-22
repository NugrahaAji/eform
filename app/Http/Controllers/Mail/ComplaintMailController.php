<?php

namespace App\Http\Controllers\Mail;

use App\Mail\ResponseMail;
use Illuminate\Http\Request;
use App\Services\ComplaintService;
use App\Http\Controllers\Controller;

class ComplaintMailController extends Controller
{
    public function show(){
        return view('mail.complaintResponse');
    }
}
