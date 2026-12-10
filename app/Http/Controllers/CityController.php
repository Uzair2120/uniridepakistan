<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Services\DirectoryService;
use Illuminate\Http\JsonResponse;

class CityController extends Controller
{
    public function universities(City $city, DirectoryService $directoryService): JsonResponse
    {
        return response()->json($directoryService->universitiesForCity($city->id));
    }
}
