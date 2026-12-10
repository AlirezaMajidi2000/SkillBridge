<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\City;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{

    public function provinces(): JsonResponse
    {
        $provinces = Province::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json($provinces);
    }


    public function cities(int $provinceId): JsonResponse
    {
        $cities = City::query()
            ->select('id', 'province_id', 'name')
            ->where('province_id', $provinceId)
            ->orderBy('name')
            ->get();

        return response()->json($cities);
    }
}
