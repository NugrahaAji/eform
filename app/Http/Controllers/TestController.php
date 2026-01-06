<?php

namespace App\Http\Controllers;

use App\Services\ProvinceService;
use Illuminate\Http\Request;

class TestController extends Controller
{
    protected $provinceService;

    public function __construct(ProvinceService $provinceService)
    {
        $this->provinceService = $provinceService;
    }

    /**
     * Display a listing of provinces
     */
    public function index()
    {
        $provinces = $this->provinceService->getAllProvinces();
        $stats = $this->provinceService->getStatistics();

        return view('test.index', [
            'provinces' => $provinces,
            'totalProvinces' => $stats['total_provinces'],
            'totalCities' => $stats['total_cities'],
            'totalDistricts' => $stats['total_districts']
        ]);
    }

    /**
     * Display the specified province with cities
     */
    public function show($id)
    {
        $province = $this->provinceService->getProvinceById($id);

        if (!$province) {
            abort(404);
        }

        return view('test.show', compact('province'));
    }

    /**
     * Display city detail with districts
     */
    public function showCity($provinceId, $cityId)
    {
        $result = $this->provinceService->getCityDetail($provinceId, $cityId);

        if (!$result) {
            abort(404);
        }

        return view('test.kota', [
            'province' => $result['province'],
            'city' => $result['city']
        ]);
    }

    /**
     * API: Get all provinces
     */
    public function apiIndex()
    {
        $provinces = $this->provinceService->getAllProvinces();

        return response()->json([
            'status' => true,
            'data' => $provinces
        ]);
    }

    /**
     * API: Get province by ID
     */
    public function apiShow($id)
    {
        $province = $this->provinceService->getProvinceById($id);

        if (!$province) {
            return response()->json([
                'status' => false,
                'message' => 'Province not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $province
        ]);
    }

    /**
     * API: Get cities in province
     */
    public function apiCities($id)
    {
        $result = $this->provinceService->getCitiesInProvince($id);

        if (!$result) {
            return response()->json([
                'status' => false,
                'message' => 'Province not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $result
        ]);
    }

    /**
     * API: Get city detail
     */
    public function apiCity($provinceId, $cityId)
    {
        $result = $this->provinceService->getCityDetail($provinceId, $cityId);

        if (!$result) {
            return response()->json([
                'status' => false,
                'message' => 'City not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $result
        ]);
    }

    /**
     * API: Get districts in city
     */
    public function apiDistricts($provinceId, $cityId)
    {
        $result = $this->provinceService->getDistrictsInCity($provinceId, $cityId);

        if (!$result) {
            return response()->json([
                'status' => false,
                'message' => 'City not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $result
        ]);
    }

    /**
     * API: Get all districts from province
     */
    public function apiAllDistricts($id)
    {
        $result = $this->provinceService->getAllDistrictsFromProvince($id);

        if (!$result) {
            return response()->json([
                'status' => false,
                'message' => 'Province not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $result
        ]);
    }

    /**
     * API: Search province by name
     */
    public function apiSearch(Request $request)
    {
        $name = $request->input('name');

        if (!$name) {
            return response()->json([
                'status' => false,
                'message' => 'Name parameter is required'
            ], 400);
        }

        $provinces = $this->provinceService->searchProvinces($name);

        return response()->json([
            'status' => true,
            'data' => $provinces
        ]);
    }
}
