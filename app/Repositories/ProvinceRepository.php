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


    public function all()
    {
        return $this->model->orderBy('name', 'asc')->get();
    }

    public function findById(string $id): ?Province
    {
        return $this->model->where('province_id', $id)->first();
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
