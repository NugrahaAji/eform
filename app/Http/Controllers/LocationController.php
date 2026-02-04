<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ProvinceService;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    protected $provinceService;

    public function __construct(ProvinceService $provinceService)
    {
        $this->provinceService = $provinceService;
    }

    public function getProvinces()
    {
        $provinces = $this->provinceService->getProvince();
        return response()->json($provinces);
    }

    public function getCities($provinceId)
    {
        $cities = $this->provinceService->getCityByProvince($provinceId);
        return response()->json($cities);
    }

    public function getDistricts($cityId)
    {
        $districts = $this->provinceService->getDistrictByCity($cityId);
        return response()->json($districts);
    }
}
