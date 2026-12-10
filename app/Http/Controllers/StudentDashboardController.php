<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\Gender;
use App\Enums\RideStatus;
use App\Models\Booking;
use App\Models\Ride;
use App\Services\ReviewService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function __construct(private readonly ReviewService $reviewService) {}

    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $user->load('university.city');

        $activeRidesOfferedCount = Ride::query()
            ->where('driver_id', $user->id)
            ->whereIn('status', [RideStatus::Open, RideStatus::Full])
            ->count();

        $pendingIncomingRequests = Booking::query()
            ->where('status', BookingStatus::Pending)
            ->whereHas('ride', fn (Builder $q) => $q
                ->where('driver_id', $user->id)
                ->whereIn('status', [RideStatus::Open, RideStatus::Full]))
            ->count();

        $activeBookingsCount = Booking::query()
            ->where('passenger_id', $user->id)
            ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
            ->whereHas('ride', fn (Builder $q) => $q->whereIn('status', [RideStatus::Open, RideStatus::Full]))
            ->count();

        $completedAsDriver = Ride::query()
            ->where('driver_id', $user->id)
            ->where('status', RideStatus::Completed)
            ->count();

        $completedAsPassenger = Booking::query()
            ->where('passenger_id', $user->id)
            ->where('status', BookingStatus::Accepted)
            ->whereHas('ride', fn (Builder $q) => $q->where('status', RideStatus::Completed))
            ->count();

        $ratingSummary = $this->reviewService->summaryForUser($user->id);

        $upcomingDriving = Ride::query()
            ->with('university.city')
            ->withCount([
                'bookings as pending_bookings_count' => fn ($q) => $q->where('status', BookingStatus::Pending),
                'bookings as accepted_bookings_count' => fn ($q) => $q->where('status', BookingStatus::Accepted),
            ])
            ->where('driver_id', $user->id)
            ->whereIn('status', [RideStatus::Open, RideStatus::Full])
            ->orderBy('ride_date')
            ->orderBy('ride_time')
            ->take(4)
            ->get();

        $upcomingBookings = Booking::query()
            ->with(['ride.driver:id,name,phone', 'ride.university.city'])
            ->where('passenger_id', $user->id)
            ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
            ->whereHas('ride', fn (Builder $q) => $q->whereIn('status', [RideStatus::Open, RideStatus::Full]))
            ->latest('id')
            ->take(4)
            ->get();

        $now = now();
        $today = $now->toDateString();
        $currentTime = $now->format('H:i:s');

        $campusRidesQuery = Ride::query()
            ->with([
                'driver' => fn ($q) => $q
                    ->select(['id', 'name'])
                    ->withAvg('reviewsReceived', 'rating')
                    ->withCount('reviewsReceived'),
                'university.city',
            ])
            ->where('status', RideStatus::Open)
            ->where('driver_id', '!=', $user->id)
            ->where('available_seats', '>=', 1)
            ->where(function (Builder $q) use ($today, $currentTime): void {
                $q->where('ride_date', '>', $today)
                    ->orWhere(function (Builder $sub) use ($today, $currentTime): void {
                        $sub->where('ride_date', '=', $today)
                            ->where('ride_time', '>', $currentTime);
                    });
            });

        if ($user->university_id !== null) {
            $campusRidesQuery->where('university_id', $user->university_id);
        }

        if ($user->gender !== Gender::Female) {
            $campusRidesQuery->where('women_only', false);
        }

        $suggestedCampusRides = $campusRidesQuery
            ->orderBy('ride_date')
            ->orderBy('ride_time')
            ->take(3)
            ->get();

        return view('dashboard.student', [
            'user' => $user,
            'stats' => [
                'active_rides_offered' => $activeRidesOfferedCount,
                'pending_incoming_requests' => $pendingIncomingRequests,
                'active_bookings' => $activeBookingsCount,
                'completed_trips' => $completedAsDriver + $completedAsPassenger,
            ],
            'ratingSummary' => $ratingSummary,
            'upcomingDriving' => $upcomingDriving,
            'upcomingBookings' => $upcomingBookings,
            'suggestedCampusRides' => $suggestedCampusRides,
        ]);
    }
}
