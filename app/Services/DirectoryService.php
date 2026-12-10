<?php

namespace App\Services;

use App\Models\City;
use App\Models\University;
use Illuminate\Support\Facades\Cache;

class DirectoryService
{
    public const CITIES_CACHE_KEY = 'directory:cities';

    public static function universitiesCacheKey(int $cityId): string
    {
        return "directory:universities:{$cityId}";
    }

    /**
     * Get all cities with their universities from forever cache.
     *
     * @return list<array{id: int, name: string, province: string, universities: list<array{id: int, name: string}>}>
     */
    public function citiesWithUniversities(): array
    {
        return Cache::rememberForever(self::CITIES_CACHE_KEY, function (): array {
            return City::query()
                ->with(['universities' => fn ($query) => $query->select(['id', 'city_id', 'name'])->orderBy('name')])
                ->orderBy('name')
                ->get(['id', 'name', 'province'])
                ->map(fn (City $city): array => [
                    'id' => $city->id,
                    'name' => $city->name,
                    'province' => $city->province,
                    'universities' => $city->universities->map(fn (University $university): array => [
                        'id' => $university->id,
                        'name' => $university->name,
                    ])->values()->all(),
                ])
                ->values()
                ->all();
        });
    }

    /**
     * Get universities for a single city from forever cache.
     *
     * @return list<array{id: int, name: string}>
     */
    public function universitiesForCity(int $cityId): array
    {
        return Cache::rememberForever(self::universitiesCacheKey($cityId), function () use ($cityId): array {
            return University::query()
                ->where('city_id', $cityId)
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (University $university): array => [
                    'id' => $university->id,
                    'name' => $university->name,
                ])
                ->values()
                ->all();
        });
    }

    public function forgetCities(): void
    {
        Cache::forget(self::CITIES_CACHE_KEY);
    }

    public function forgetCityUniversities(int $cityId): void
    {
        Cache::forget(self::universitiesCacheKey($cityId));
    }
}
