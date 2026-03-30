<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

/**
 * PHP Philippine Address Selector Controller
 * Place this in: app/Http/Controllers/AddressController.php
 */
class AddressController extends Controller
{
    private $dataPath = 'storage/ph-json/';

    /**
     * Get all regions
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRegions()
    {
        try {
            $data = $this->loadJson('region');
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get provinces by region code
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProvinces(Request $request)
    {
        try {
            $regionCode = $request->query('region_code');

            if (!$regionCode) {
                return response()->json(['error' => 'region_code is required'], 400);
            }

            $data = $this->loadJson('province');
            $filtered = $this->filterByCode($data, 'region_code', $regionCode);
            $sorted = $this->sortByKey($filtered, 'province_name');

            return response()->json(['data' => $sorted]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get cities by province code
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCities(Request $request)
    {
        try {
            $provinceCode = $request->query('province_code');

            if (!$provinceCode) {
                return response()->json(['error' => 'province_code is required'], 400);
            }

            $data = $this->loadJson('city');
            $filtered = $this->filterByCode($data, 'province_code', $provinceCode);
            $sorted = $this->sortByKey($filtered, 'city_name');

            return response()->json(['data' => $sorted]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get barangays by city code
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBarangays(Request $request)
    {
        try {
            $cityCode = $request->query('city_code');

            if (!$cityCode) {
                return response()->json(['error' => 'city_code is required'], 400);
            }

            $data = $this->loadJson('barangay');
            $filtered = $this->filterByCode($data, 'city_code', $cityCode);
            $sorted = $this->sortByKey($filtered, 'brgy_name');

            return response()->json(['data' => $sorted]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get full address by codes
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFullAddress(Request $request)
    {
        try {
            $regionCode = $request->query('region_code');
            $provinceCode = $request->query('province_code');
            $cityCode = $request->query('city_code');
            $barangayCode = $request->query('barangay_code');

            $address = [];

            if ($regionCode) {
                $regions = $this->loadJson('region');
                $region = collect($regions)->firstWhere('region_code', $regionCode);
                if ($region) {
                    $address['region'] = $region;
                }
            }

            if ($provinceCode) {
                $provinces = $this->loadJson('province');
                $province = collect($provinces)->firstWhere('province_code', $provinceCode);
                if ($province) {
                    $address['province'] = $province;
                }
            }

            if ($cityCode) {
                $cities = $this->loadJson('city');
                $city = collect($cities)->firstWhere('city_code', $cityCode);
                if ($city) {
                    $address['city'] = $city;
                }
            }

            if ($barangayCode) {
                $barangays = $this->loadJson('barangay');
                $barangay = collect($barangays)->firstWhere('brgy_code', $barangayCode);
                if ($barangay) {
                    $address['barangay'] = $barangay;
                }
            }

            return response()->json(['data' => $address]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Load JSON file from storage
     * @param string $filename
     * @return array
     */
    private function loadJson($filename)
    {
        $filepath = storage_path("ph-json/{$filename}.json");

        if (!file_exists($filepath)) {
            throw new \Exception("File not found: {$filepath}");
        }

        $json = file_get_contents($filepath);
        return json_decode($json, true);
    }

    /**
     * Filter array by code
     * @param array $data
     * @param string $key
     * @param string $value
     * @return array
     */
    private function filterByCode($data, $key, $value)
    {
        return array_filter($data, function ($item) use ($key, $value) {
            return isset($item[$key]) && $item[$key] === $value;
        });
    }

    /**
     * Sort array by key
     * @param array $data
     * @param string $key
     * @return array
     */
    private function sortByKey($data, $key)
    {
        usort($data, function ($a, $b) use ($key) {
            return strcmp($a[$key] ?? '', $b[$key] ?? '');
        });

        return array_values($data);
    }
}
