<?php

namespace App\Repositories;

use App\Models\Province;
use Illuminate\Support\Collection;

class ProvinceRepository
{
    protected $model;

    public function __construct(Province $model)
    {
        $this->model = $model;
    }


    public function getAll(): Collection
    {
        return $this->model->orderBy('name', 'asc')->get();
    }

    public function findById(string $id): ?Province
    {
        return $this->model->find($id);
    }

    public function findByProvinceId(string $provinceId): ?Province
    {
        return $this->model->where('province_id', $provinceId)->first();
    }

    public function searchByName(string $name): Collection
    {
        return $this->model
            ->where('name', 'like', "%{$name}%")
            ->orderBy('name', 'asc')
            ->get();
    }

    public function getAllWithCitiesCount(): Collection
    {
        return $this->model->get()->map(function ($province) {
            return [
                '_id' => $province->_id,
                'province_id' => $province->province_id,
                'name' => $province->name,
                'cities_count' => count($province->cities ?? [])
            ];
        });
    }

    public function getStatistics(): array
    {
        $provinces = $this->getAll();

        $totalProvinces = $provinces->count();
        $totalCities = 0;
        $totalDistricts = 0;
        $totalVillages = 0;

        foreach ($provinces as $province) {
            $cities = $province->cities ?? [];
            $totalCities += count($cities);

            foreach ($cities as $city) {
                $districts = $city['districts'] ?? [];
                $totalDistricts += count($districts);

                foreach ($districts as $district) {
                    $villages = $district['villages'] ?? [];
                    $totalVillages += count($villages);
                }
            }
        }

        return [
            'total_provinces' => $totalProvinces,
            'total_cities' => $totalCities,
            'total_districts' => $totalDistricts,
            'total_villages' => $totalVillages
        ];
    }

    public function findCity(string $provinceId, string $cityId): ?array
    {
        $province = $this->findById($provinceId);

        if (!$province) {
            return null;
        }

        return $province->findCity($cityId);
    }

    public function findCityById(string $cityId): ?array
    {
        $provinces = $this->getAll();

        foreach ($provinces as $province) {
            $city = $province->findCity($cityId);
            if ($city) {
                return [
                    'province' => [
                        '_id' => $province->_id,
                        'province_id' => $province->province_id,
                        'name' => $province->name
                    ],
                    'city' => $city
                ];
            }
        }

        return null;
    }

    public function findDistrict(string $provinceId, string $districtId): ?array
    {
        $province = $this->findById($provinceId);

        if (!$province) {
            return null;
        }

        return $province->findDistrict($districtId);
    }

    public function getCitiesWithDistrictCount(string $provinceId): ?Collection
    {
        $province = $this->findById($provinceId);

        if (!$province) {
            return null;
        }

        return $province->getCitiesWithDistrictCount();
    }

    public function getAllDistrictsFromProvince(string $provinceId): ?Collection
    {
        $province = $this->findById($provinceId);

        if (!$province) {
            return null;
        }

        return $province->getAllDistricts();
    }
}


// ============================================
// Updated Controller using Service
// app/Http/Controllers/ProvinceController.php
// ============================================

namespace App\Http\Controllers;

use App\Services\ProvinceService;
use Illuminate\Http\Request;

class ProvinceController extends Controller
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

        return view('provinces.index', [
            'provinces' => $provinces,
            'totalProvinces' => $stats['total_provinces'],
            'totalCities' => $stats['total_cities'],
            'totalDistricts' => $stats['total_districts']
        ]);
    }

    /**
     * Display the specified province
     */
    public function show($id)
    {
        $province = $this->provinceService->getProvinceById($id);

        if (!$province) {
            abort(404);
        }

        return view('provinces.show', compact('province'));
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
