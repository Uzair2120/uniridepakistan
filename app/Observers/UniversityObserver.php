<?php

namespace App\Observers;

use App\Models\University;
use App\Services\DirectoryService;

class UniversityObserver
{
    public function __construct(private readonly DirectoryService $directoryService) {}

    public function saved(University $university): void
    {
        $this->directoryService->forgetCities();
        $this->directoryService->forgetCityUniversities($university->city_id);

        $originalCityId = $university->getOriginal('city_id');
        if ($originalCityId !== null && (int) $originalCityId !== $university->city_id) {
            $this->directoryService->forgetCityUniversities((int) $originalCityId);
        }
    }

    public function deleted(University $university): void
    {
        $this->directoryService->forgetCities();
        $this->directoryService->forgetCityUniversities($university->city_id);
    }
}
