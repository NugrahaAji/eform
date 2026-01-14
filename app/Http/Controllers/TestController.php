<?php

namespace App\Http\Controllers;

use App\Services\ProvinceService;
use Illuminate\Http\Request;

class TestController extends Controller
{
    protected $serv;

    public function __construct(ProvinceService $serv)
    {
        $this->serv = $serv;
    }

    /**
     * Display a listing of provinces
     */
    public function index()
    {
        // $this->serv->deleteOffice('381');
        dd($this->serv->getProvince());
    }
}
