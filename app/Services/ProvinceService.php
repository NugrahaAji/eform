<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ProvinceService
{
    protected $baseUrl = 'https://www.emsifa.com/api-wilayah-indonesia/api';

    public function searchProvince($keyword)
    {
        $data = $this->getProvince();

        if ($keyword) {
            return array_filter($data, function($item) use ($keyword) {
                return stripos($item['name'], $keyword) !== false;
            });
        }

        return $data;
    }

    public function getProvince()
    {
        return Cache::remember('province', 86400, function () {
            $response = Http::get("{$this->baseUrl}/provinces.json");
            return $response->successful() ? $response->json() : [];
        });
    }

    public function getCityByProvince($ProvinceId)
    {
        return Cache::remember("city_{$ProvinceId}", 86400, function () use ($ProvinceId) {
            $response = Http::get("{$this->baseUrl}/regencies/{$ProvinceId}.json");
            return $response->successful() ? $response->json() : [];
        });
    }

    public function getDistrictByCity($CityId)
    {
        return Cache::remember("district_{$CityId}", 86400, function () use ($CityId) {
            $response = Http::get("{$this->baseUrl}/districts/{$CityId}.json");
            return $response->successful() ? $response->json() : [];
        });
    }
}
