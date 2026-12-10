<?php

namespace App\Http\Controllers;

use App\Enums\RideStatus;
use App\Enums\UserRole;
use App\Models\City;
use App\Models\Ride;
use App\Models\University;
use App\Models\User;
use App\Services\DirectoryService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PageController extends Controller
{
    public function howItWorks(): View
    {
        return view('pages.how-it-works');
    }

    public function safety(): View
    {
        return view('pages.safety');
    }

    public function campuses(DirectoryService $directoryService): View
    {
        $cities = $directoryService->citiesWithUniversities();
        $provinces = array_values(array_unique(array_map(
            static fn (array $city): string => $city['province'],
            $cities
        )));
        sort($provinces);

        $totalUniversities = array_sum(array_map(
            static fn (array $city): int => count($city['universities']),
            $cities
        ));

        return view('pages.campuses', [
            'cities' => $cities,
            'provinces' => $provinces,
            'totalUniversities' => $totalUniversities,
        ]);
    }

    public function about(): View
    {
        $stats = Cache::remember('stats:landing', now()->addMinutes(10), function (): array {
            return [
                'cities_count' => City::query()->count(),
                'universities_count' => University::query()->count(),
                'students_count' => User::query()->where('role', UserRole::Student)->count(),
                'rides_count' => Ride::query()->whereIn('status', [RideStatus::Open, RideStatus::Full, RideStatus::Completed])->count(),
            ];
        });

        return view('pages.about', ['stats' => $stats]);
    }
}
