<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ComplaintService;

class HelpdeskController extends Controller
{
    protected $complaintService;

    public function __construct(ComplaintService $complaintService)
    {
        $this->complaintService = $complaintService;
    }
    public function index()
    {
        $complaintTotals = $this->complaintService->getAllComplaints()->count();
        $complaintCompleteds = $this->complaintService->getRespondedComplaints()->count();
        $complaintSubmittedes = $this->complaintService->getPendingComplaints()->count();
        $complaintTodaySubmittedes = $this->complaintService->getTodaysPendingComplaints()->count();
        $complaintTodayCompleteds = $this->complaintService->getTodaysRespondedComplaints()->count();
        return view('officer.helpdesk.index', compact('complaintTotals', 'complaintCompleteds', 'complaintSubmittedes', 'complaintTodaySubmittedes', 'complaintTodayCompleteds'));
    }

}
