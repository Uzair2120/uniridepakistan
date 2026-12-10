<?php

namespace App\Observers;

use App\Models\City;
use App\Services\DirectoryService;

class CityObserver
{
    public function __construct(private readonly DirectoryService $directoryService) {}

    public function saved(City $city): void
    {
        $this->directoryService->forgetCities();
    }

    public function deleted(City $city): void
    {
        $this->directoryService->forgetCities();
        $this->directoryService->forgetCityUniversities($city->id);
    }
}
