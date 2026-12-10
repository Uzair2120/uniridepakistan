<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\ReportStatus;
use App\Enums\RideStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Report;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = Cache::remember('admin:stats', now()->addMinutes(5), function (): array {
            $now = now();
            $today = $now->toDateString();
            $currentTime = $now->format('H:i:s');

            return [
                'users_count' => User::query()->where('role', UserRole::Student)->count(),
                'upcoming_rides_count' => Ride::query()
                    ->whereIn('status', [RideStatus::Open, RideStatus::Full])
                    ->where(function (Builder $q) use ($today, $currentTime): void {
                        $q->where('ride_date', '>', $today)
                            ->orWhere(function (Builder $sub) use ($today, $currentTime): void {
                                $sub->where('ride_date', '=', $today)
                                    ->where('ride_time', '>=', $currentTime);
                            });
                    })
                    ->count(),
                'accepted_bookings_count' => Booking::query()
                    ->where('status', BookingStatus::Accepted)
                    ->count(),
                'open_reports_count' => Report::query()
                    ->where('status', ReportStatus::Open)
                    ->count(),
            ];
        });

        return view('admin.dashboard', ['stats' => $stats]);
    }
}
