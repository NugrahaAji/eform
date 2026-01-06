<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class Province extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'provinces';

    protected $fillable = [
        'name',
        'cities',
    ];

    public function findCity($cityId)
    {
        $cities = $this->cities ?? [];

        foreach ($cities as $city) {
            if ($city['id'] === $cityId) {
                return $city;
            }
        }

        return null;
    }

    public function findCityByName($cityName)
    {
        $cities = $this->cities ?? [];

        foreach ($cities as $city) {
            if (strtolower($city['name']) === strtolower($cityName)) {
                return $city;
            }
        }

        return null;
    }

    public function findDistrict($districtId)
    {
        $cities = $this->cities ?? [];

        foreach ($cities as $city) {
            $districts = $city['districts'] ?? [];

            foreach ($districts as $district) {
                if ($district['id'] === $districtId) {
                    return [
                        'city' => $city,
                        'district' => $district
                    ];
                }
            }
        }

        return null;
    }

    public function findDistrictByName($cityId, $districtName)
    {
        $cities = $this->cities ?? [];

        foreach ($cities as $city) {
            if ($city['id'] === $cityId) {
                $districts = $city['districts'] ?? [];

                foreach ($districts as $district) {
                    if (strtolower($district['name']) === strtolower($districtName)) {
                        return $district;
                    }
                }
            }
        }

        return null;
    }

    public function getAllDistricts()
    {
        $allDistricts = [];
        $cities = $this->cities ?? [];

        foreach ($cities as $city) {
            $districts = $city['districts'] ?? [];

            foreach ($districts as $district) {
                $allDistricts[] = array_merge($district, [
                    'province_id' => (string) $this->_id,
                    'province_name' => $this->name,
                    'city_id' => $city['id'],
                    'city_name' => $city['name']
                ]);
            }
        }

        return collect($allDistricts);
    }

    public function getCitiesWithDistrictCount()
    {
        $cities = $this->cities ?? [];

        return collect($cities)->map(function($city) {
            return [
                'id' => $city['id'],
                'name' => $city['name'],
                'district_count' => count($city['districts'] ?? [])
            ];
        });
    }
}
