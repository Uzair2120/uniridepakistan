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

class LandingController extends Controller
{
    public function __invoke(DirectoryService $directoryService): View
    {
        $stats = Cache::remember('stats:landing', now()->addMinutes(10), function (): array {
            return [
                'cities_count' => City::query()->count(),
                'universities_count' => University::query()->count(),
                'students_count' => User::query()->where('role', UserRole::Student)->count(),
                'rides_count' => Ride::query()->whereIn('status', [RideStatus::Open, RideStatus::Full, RideStatus::Completed])->count(),
            ];
        });

        return view('landing', [
            'stats' => $stats,
            'cities' => $directoryService->citiesWithUniversities(),
        ]);
    }
}
