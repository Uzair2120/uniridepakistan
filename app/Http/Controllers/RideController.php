<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\RideStatus;
use App\Http\Requests\StoreRideRequest;
use App\Http\Requests\UpdateRideRequest;
use App\Models\Booking;
use App\Models\Ride;
use App\Services\DirectoryService;
use App\Services\RideSearchService;
use App\Services\RideService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class RideController extends Controller
{
    public function __construct(
        private readonly RideService $rideService,
        private readonly RideSearchService $rideSearchService,
        private readonly DirectoryService $directoryService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Ride::class);

        $result = $this->rideSearchService->search($request->user(), $request->query());

        return view('rides.index', [
            'rides' => $result['paginator'],
            'filters' => $result['filters'],
            'isDefaultToday' => $result['is_default_today'],
            'cities' => $this->directoryService->citiesWithUniversities(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Ride::class);

        return view('rides.create');
    }

    public function store(StoreRideRequest $request): RedirectResponse
    {
        $this->authorize('create', Ride::class);

        $rides = $this->rideService->create($request->user(), $request->validated());
        $count = $rides->count();

        $message = $count > 1
            ? "Published multi-day ride covering {$count} scheduled days."
            : 'Ride published successfully.';

        return redirect()
            ->route('rides.show', $rides->first())
            ->with('success', $message);
    }

    public function show(Request $request, Ride $ride): View
    {
        $this->authorize('view', $ride);

        $user = $request->user();

        $ride->load([
            'driver' => fn ($q) => $q
                ->withAvg('reviewsReceived', 'rating')
                ->withCount('reviewsReceived'),
            'university.city',
            'bookings' => fn ($q) => $q->with('passenger:id,name,phone,gender,university_id')->latest('id'),
        ]);

        $viewerBooking = $user->isStudent()
            ? $ride->bookings->firstWhere('passenger_id', $user->id)
            : null;

        $isDriver = $user->isStudent() && $ride->driver_id === $user->id;
        $acceptedBookings = $ride->bookings->where('status', BookingStatus::Accepted)->values();
        $pendingBookings = $ride->bookings->where('status', BookingStatus::Pending)->values();

        $canSeeDriverPhone = $isDriver
            || ($viewerBooking !== null && $viewerBooking->status === BookingStatus::Accepted);

        $canAccessChat = $user->can('chat', $ride);

        $existingRevieweeIds = $ride->status === RideStatus::Completed
            ? $ride->reviews()
                ->where('reviewer_id', $user->id)
                ->pluck('reviewee_id')
                ->all()
            : [];

        $seriesRides = $ride->series_id !== null
            ? Ride::query()
                ->where('series_id', $ride->series_id)
                ->where('driver_id', $ride->driver_id)
                ->orderBy('ride_date')
                ->orderBy('ride_time')
                ->get()
            : collect([$ride]);

        return view('rides.show', [
            'ride' => $ride,
            'isDriver' => $isDriver,
            'viewerBooking' => $viewerBooking,
            'acceptedBookings' => $acceptedBookings,
            'pendingBookings' => $pendingBookings,
            'canSeeDriverPhone' => $canSeeDriverPhone,
            'canAccessChat' => $canAccessChat,
            'existingRevieweeIds' => $existingRevieweeIds,
            'seriesRides' => $seriesRides,
        ]);
    }

    public function edit(Ride $ride): View
    {
        $this->authorize('update', $ride);

        $hasAcceptedBookings = $ride->bookings()
            ->where('status', BookingStatus::Accepted)
            ->exists();

        $seriesRides = $ride->series_id !== null
            ? Ride::query()
                ->where('series_id', $ride->series_id)
                ->where('driver_id', $ride->driver_id)
                ->withCount([
                    'bookings as pending_bookings_count' => fn ($q) => $q->where('status', BookingStatus::Pending),
                    'bookings as accepted_bookings_count' => fn ($q) => $q->where('status', BookingStatus::Accepted),
                ])
                ->orderBy('ride_date')
                ->orderBy('ride_time')
                ->get()
            : collect([$ride->loadCount([
                'bookings as pending_bookings_count' => fn ($q) => $q->where('status', BookingStatus::Pending),
                'bookings as accepted_bookings_count' => fn ($q) => $q->where('status', BookingStatus::Accepted),
            ])]);

        return view('rides.edit', [
            'ride' => $ride,
            'hasAcceptedBookings' => $hasAcceptedBookings,
            'seriesRides' => $seriesRides,
        ]);
    }

    public function update(UpdateRideRequest $request, Ride $ride): RedirectResponse
    {
        $this->authorize('update', $ride);

        try {
            if ($request->boolean('apply_to_series') && $ride->series_id !== null) {
                $count = $this->rideService->updateSeries($ride, $request->validated());

                return redirect()
                    ->route('rides.show', $ride)
                    ->with('success', "Updated {$count} scheduled days in this ride.");
            }

            $this->rideService->update($ride, $request->validated());
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('rides.show', $ride)
            ->with('success', 'Ride updated successfully.');
    }

    public function addDay(Request $request, Ride $ride): RedirectResponse
    {
        $this->authorize('update', $ride);

        $validated = $request->validate([
            'new_ride_date' => ['required', 'date_format:Y-m-d'],
        ]);

        try {
            $newRide = $this->rideService->addDayToSeries($ride, (string) $validated['new_ride_date']);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('rides.edit', $ride)
            ->with('success', 'Added '.$newRide->formattedDate().' to this ride schedule.');
    }

    public function cancel(Ride $ride): RedirectResponse
    {
        $this->authorize('cancel', $ride);

        try {
            $this->rideService->cancel($ride);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('rides.mine')
            ->with('success', 'Ride cancelled and associated bookings updated.');
    }

    public function cancelSeries(Ride $ride): RedirectResponse
    {
        $this->authorize('cancel', $ride);

        try {
            $count = $this->rideService->cancelSeries($ride);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('rides.mine')
            ->with('success', "Cancelled all {$count} active days in this ride.");
    }

    public function bulkCancel(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ride_ids' => ['required', 'array', 'min:1'],
            'ride_ids.*' => ['integer'],
        ], [
            'ride_ids.required' => 'Please select at least one ride to cancel.',
        ]);

        try {
            $count = $this->rideService->cancelBulk($validated['ride_ids'], $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('rides.mine')
            ->with('success', "Cancelled {$count} selected ".($count === 1 ? 'ride' : 'rides').'.');
    }

    public function complete(Ride $ride): RedirectResponse
    {
        $this->authorize('complete', $ride);

        try {
            $this->rideService->complete($ride);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('rides.show', $ride)
            ->with('success', 'Ride marked as completed.');
    }

    public function mine(Request $request): View
    {
        $tab = $request->query('tab') === 'past' ? 'past' : 'upcoming';

        $query = Ride::query()
            ->with([
                'university.city',
                'bookings' => fn ($q) => $q
                    ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
                    ->with('passenger:id,name')
                    ->orderBy('id'),
            ])
            ->where('driver_id', $request->user()->id);

        if ($tab === 'past') {
            $query->whereIn('status', [RideStatus::Completed, RideStatus::Cancelled])
                ->orderByDesc('ride_date')
                ->orderByDesc('ride_time');
        } else {
            $query->whereIn('status', [RideStatus::Open, RideStatus::Full])
                ->orderBy('ride_date')
                ->orderBy('ride_time');
        }

        $allRides = $query->get();

        // Group multi-day/monthly series into a single ride entry on My Rides.
        $grouped = $allRides
            ->groupBy(fn (Ride $ride): string => $ride->series_id ?? 'single-'.$ride->id)
            ->map(function (Collection $groupRides): array {
                /** @var Collection<int, Ride> $sorted */
                $sorted = $groupRides->sortBy(fn (Ride $r): string => ($r->ride_date?->format('Y-m-d') ?? '').' '.($r->ride_time ?? ''))->values();
                /** @var Ride $primary */
                $primary = $sorted->first();
                /** @var Ride $last */
                $last = $sorted->last();

                $weekdays = $sorted
                    ->map(fn (Ride $r): string => $r->ride_date?->format('D') ?? '')
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $pendingCount = 0;
                $acceptedCount = 0;
                $passengerChats = [];

                foreach ($sorted as $dayRide) {
                    foreach ($dayRide->bookings as $booking) {
                        /** @var Booking $booking */
                        if ($booking->status === BookingStatus::Pending) {
                            $pendingCount++;
                        } elseif ($booking->status === BookingStatus::Accepted) {
                            $acceptedCount++;
                        }

                        $passengerChats[] = [
                            'ride_id' => $dayRide->id,
                            'booking_id' => $booking->id,
                            'passenger_name' => $booking->passenger->name,
                            'date' => $dayRide->ride_date?->format('d M') ?? '',
                            'status' => $booking->status,
                        ];
                    }
                }

                $dateRange = $sorted->count() > 1
                    ? $primary->formattedDate().' – '.$last->formattedDate()
                    : $primary->formattedDate();

                return [
                    'is_series' => $primary->series_id !== null && $sorted->count() > 1,
                    'primary' => $primary,
                    'rides' => $sorted,
                    'days_count' => $sorted->count(),
                    'weekdays' => $weekdays,
                    'date_range' => $dateRange,
                    'pending_count' => $pendingCount,
                    'accepted_count' => $acceptedCount,
                    'passenger_chats' => $passengerChats,
                ];
            })
            ->values();

        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $rideGroups = new LengthAwarePaginator(
            $grouped->forPage($page, $perPage)->values(),
            $grouped->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('rides.mine', [
            'rideGroups' => $rideGroups,
            'tab' => $tab,
        ]);
    }
}
