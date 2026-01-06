<?php
namespace App\Services;

use App\Repositories\ProvinceRepository;
use Illuminate\Support\Collection;

class ProvinceService
{
    protected $provinceRepository;

    public function __construct(ProvinceRepository $provinceRepository)
    {
        $this->provinceRepository = $provinceRepository;
    }

    public function getAllProvinces(): Collection
    {
        return $this->provinceRepository->getAll();
    }

    public function getProvinceById(string $id): ?array
    {
        $province = $this->provinceRepository->findById($id);

        if (!$province) {
            return null;
        }

        return [
            '_id' => (string) $province->_id,
            'province_id' => $province->province_id,
            'name' => $province->name,
            'cities_count' => count($province->cities ?? []),
            'cities' => $province->cities ?? []
        ];
    }

    public function searchProvinces(string $name): Collection
    {
        return $this->provinceRepository->searchByName($name);
    }

    public function getStatistics(): array
    {
        return $this->provinceRepository->getStatistics();
    }

    public function getCitiesInProvince(string $provinceId): ?array
    {
        $province = $this->provinceRepository->findById($provinceId);

        if (!$province) {
            return null;
        }

        $citiesWithCount = $this->provinceRepository->getCitiesWithDistrictCount($provinceId);

        return [
            'province' => [
                '_id' => (string) $province->_id,
                'province_id' => $province->province_id,
                'name' => $province->name
            ],
            'cities' => $citiesWithCount
        ];
    }

    public function getCityDetail(string $provinceId, string $cityId): ?array
    {
        $province = $this->provinceRepository->findById($provinceId);

        if (!$province) {
            return null;
        }

        $city = $province->findCity($cityId);

        if (!$city) {
            return null;
        }

        return [
            'province' => [
                '_id' => (string) $province->_id,
                'province_id' => $province->province_id,
                'name' => $province->name
            ],
            'city' => [
                'id' => $city['id'],
                'name' => $city['name'],
                'districts_count' => count($city['districts'] ?? []),
                'districts' => $city['districts'] ?? []
            ]
        ];
    }

    public function getDistrictsInCity(string $provinceId, string $cityId): ?array
    {
        $cityDetail = $this->getCityDetail($provinceId, $cityId);

        if (!$cityDetail) {
            return null;
        }

        return [
            'province' => $cityDetail['province'],
            'city' => [
                'id' => $cityDetail['city']['id'],
                'name' => $cityDetail['city']['name']
            ],
            'districts' => $cityDetail['city']['districts']
        ];
    }

    public function getAllDistrictsFromProvince(string $provinceId): ?array
    {
        $province = $this->provinceRepository->findById($provinceId);

        if (!$province) {
            return null;
        }

        $districts = $this->provinceRepository->getAllDistrictsFromProvince($provinceId);

        return [
            'province' => [
                '_id' => (string) $province->_id,
                'province_id' => $province->province_id,
                'name' => $province->name
            ],
            'total' => $districts->count(),
            'districts' => $districts
        ];
    }

    public function getDistrictDetail(string $provinceId, string $cityId, string $districtId): ?array
    {
        $province = $this->provinceRepository->findById($provinceId);

        if (!$province) {
            return null;
        }

        $city = $province->findCity($cityId);

        if (!$city) {
            return null;
        }

        $districts = $city['districts'] ?? [];
        $district = null;

        foreach ($districts as $dist) {
            if ($dist['id'] === $districtId) {
                $district = $dist;
                break;
            }
        }

        if (!$district) {
            return null;
        }

        return [
            'province' => [
                '_id' => (string) $province->_id,
                'province_id' => $province->province_id,
                'name' => $province->name
            ],
            'city' => [
                'id' => $city['id'],
                'name' => $city['name']
            ],
            'district' => [
                'id' => $district['id'],
                'name' => $district['name'],
                'villages_count' => count($district['villages'] ?? []),
                'villages' => $district['villages'] ?? []
            ]
        ];
    }

    public function findLocationByCityId(string $cityId): ?array
    {
        return $this->provinceRepository->findCityById($cityId);
    }
}
