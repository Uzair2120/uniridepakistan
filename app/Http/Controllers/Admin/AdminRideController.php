<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RideStatus;
use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Ride;
use App\Services\RideService;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AdminRideController extends Controller
{
    public function __construct(private readonly RideService $rideService) {}

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $cityId = $request->query('city_id');
        $date = $request->query('date');
        $search = trim((string) $request->query('q', ''));

        $query = Ride::query()
            ->with(['driver:id,name,email', 'university.city'])
            ->orderByDesc('ride_date')
            ->orderByDesc('ride_time');

        $validStatuses = array_map(static fn (RideStatus $s): string => $s->value, RideStatus::cases());
        if (in_array($status, $validStatuses, true)) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        if (is_numeric($cityId) && (int) $cityId > 0) {
            $query->whereHas('university', fn (Builder $q) => $q->where('city_id', (int) $cityId));
        }

        if (is_string($date) && $date !== '') {
            $query->where('ride_date', $date);
        }

        if ($search !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
            $pattern = "%{$escaped}%";
            $query->where(function (Builder $q) use ($pattern): void {
                $q->whereRaw("from_location LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("to_location LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereHas('driver', fn (Builder $dq) => $dq->whereRaw("name LIKE ? ESCAPE '!'", [$pattern]));
            });
        }

        $rides = $query->paginate(15)->withQueryString();
        $cities = City::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.rides.index', [
            'rides' => $rides,
            'cities' => $cities,
            'filters' => [
                'status' => $status,
                'city_id' => $cityId,
                'date' => $date,
                'q' => $search,
            ],
        ]);
    }

    public function cancel(Request $request, Ride $ride): RedirectResponse
    {
        try {
            $this->rideService->cancel($ride);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        Log::info('Admin cancelled ride', [
            'admin_id' => $request->user()->id,
            'action' => 'cancel_ride',
            'target_id' => $ride->id,
        ]);

        return back()->with('success', "Ride #{$ride->id} cancelled.");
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
            $count = $this->rideService->cancelBulk($validated['ride_ids']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        Log::info('Admin bulk cancelled rides', [
            'admin_id' => $request->user()->id,
            'action' => 'bulk_cancel_rides',
            'target_id' => implode(',', $validated['ride_ids']),
            'count' => $count,
        ]);

        return back()->with('success', "Cancelled {$count} selected ".($count === 1 ? 'ride' : 'rides').'.');
    }
}
