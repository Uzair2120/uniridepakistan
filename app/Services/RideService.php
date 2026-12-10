<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\RideStatus;
use App\Models\Booking;
use App\Models\Ride;
use App\Models\User;
use Carbon\Carbon;
use DomainException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RideService
{
    /**
     * Create a single ride or a repeat series in one transaction.
     *
     * @param  array<string, mixed>  $data
     * @return Collection<int, Ride>
     */
    public function create(User $driver, array $data): Collection
    {
        $isRepeat = (bool) ($data['is_repeat'] ?? false);
        $dates = $this->resolveScheduleDates(
            (string) $data['ride_date'],
            $isRepeat,
            (array) ($data['repeat_days'] ?? []),
            (int) ($data['repeat_weeks'] ?? 1),
        );

        $seriesId = $isRepeat ? (string) Str::uuid() : null;
        $totalSeats = (int) $data['total_seats'];

        return DB::transaction(function () use ($driver, $data, $dates, $seriesId, $totalSeats): Collection {
            $rides = new Collection;

            foreach ($dates as $date) {
                $ride = new Ride([
                    'from_location' => $data['from_location'],
                    'to_location' => $data['to_location'],
                    'ride_type' => $data['ride_type'],
                    'ride_date' => $date,
                    'ride_time' => $data['ride_time'],
                    'total_seats' => $totalSeats,
                    'available_seats' => $totalSeats,
                    'price_per_seat' => (int) $data['price_per_seat'],
                    'women_only' => (bool) ($data['women_only'] ?? false),
                    'notes' => $data['notes'] ?? null,
                    'status' => RideStatus::Open,
                ]);
                $ride->driver_id = $driver->id;
                $ride->university_id = (int) $driver->university_id;
                $ride->series_id = $seriesId;
                $ride->save();

                $rides->push($ride);
            }

            return $rides;
        });
    }

    /**
     * Update an open or full ride respecting accepted-booking restrictions.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Ride $ride, array $data): Ride
    {
        return DB::transaction(function () use ($ride, $data): Ride {
            /** @var Ride $lockedRide */
            $lockedRide = Ride::query()->whereKey($ride->id)->lockForUpdate()->firstOrFail();

            $acceptedSeats = (int) $lockedRide->bookings()
                ->where('status', BookingStatus::Accepted)
                ->sum('seats');

            if ($acceptedSeats > 0) {
                $lockedRide->fill([
                    'price_per_seat' => (int) $data['price_per_seat'],
                    'notes' => $data['notes'] ?? null,
                ]);
                $lockedRide->save();

                return $lockedRide;
            }

            $totalSeats = (int) $data['total_seats'];
            if ($totalSeats < $acceptedSeats) {
                throw new DomainException('Total seats cannot be fewer than accepted seats.');
            }

            $availableSeats = $totalSeats - $acceptedSeats;

            $lockedRide->fill([
                'from_location' => $data['from_location'],
                'to_location' => $data['to_location'],
                'ride_type' => $data['ride_type'],
                'ride_date' => $data['ride_date'],
                'ride_time' => $data['ride_time'],
                'total_seats' => $totalSeats,
                'available_seats' => $availableSeats,
                'price_per_seat' => (int) $data['price_per_seat'],
                'women_only' => (bool) ($data['women_only'] ?? false),
                'notes' => $data['notes'] ?? null,
                'status' => $availableSeats === 0 ? RideStatus::Full : RideStatus::Open,
            ]);
            $lockedRide->save();

            return $lockedRide;
        });
    }

    /**
     * Update all upcoming open/full rides in the same series in one transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateSeries(Ride $ride, array $data): int
    {
        if ($ride->series_id === null) {
            $this->update($ride, $data);

            return 1;
        }

        return DB::transaction(function () use ($ride, $data): int {
            $seriesRides = Ride::query()
                ->where('driver_id', $ride->driver_id)
                ->where('series_id', $ride->series_id)
                ->whereIn('status', [RideStatus::Open, RideStatus::Full])
                ->lockForUpdate()
                ->get();

            $updated = 0;

            foreach ($seriesRides as $item) {
                $acceptedSeats = (int) $item->bookings()
                    ->where('status', BookingStatus::Accepted)
                    ->sum('seats');

                if ($acceptedSeats > 0 || ! isset($data['from_location'])) {
                    $item->fill([
                        'price_per_seat' => (int) $data['price_per_seat'],
                        'notes' => $data['notes'] ?? null,
                    ]);
                    $item->save();
                    $updated++;

                    continue;
                }

                $totalSeats = (int) $data['total_seats'];
                $availableSeats = max(0, $totalSeats - $acceptedSeats);

                $item->fill([
                    'from_location' => $data['from_location'],
                    'to_location' => $data['to_location'],
                    'ride_type' => $data['ride_type'],
                    'ride_time' => $data['ride_time'],
                    'total_seats' => $totalSeats,
                    'available_seats' => $availableSeats,
                    'price_per_seat' => (int) $data['price_per_seat'],
                    'women_only' => (bool) ($data['women_only'] ?? false),
                    'notes' => $data['notes'] ?? null,
                    'status' => $availableSeats === 0 ? RideStatus::Full : RideStatus::Open,
                ]);
                $item->save();
                $updated++;
            }

            return $updated;
        });
    }

    /**
     * Add an additional date to a ride, grouping it under one shared series_id.
     */
    public function addDayToSeries(Ride $ride, string $newDate): Ride
    {
        $departure = Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $newDate.' '.($ride->ride_time ?? '00:00:00'),
            config('app.timezone')
        );

        if ($departure === false || $departure->lt(now()->startOfMinute()->addMinutes(15))) {
            throw new DomainException('The added day and departure time must be at least 15 minutes in the future.');
        }

        return DB::transaction(function () use ($ride, $newDate): Ride {
            /** @var Ride $lockedRide */
            $lockedRide = Ride::query()->whereKey($ride->id)->lockForUpdate()->firstOrFail();

            if (! in_array($lockedRide->status, [RideStatus::Open, RideStatus::Full], true)) {
                throw new DomainException('Days can only be added to an active ride.');
            }

            $seriesId = $lockedRide->series_id ?? (string) Str::uuid();

            if ($lockedRide->series_id === null) {
                $lockedRide->series_id = $seriesId;
                $lockedRide->save();
            }

            $existingCount = Ride::query()
                ->where('driver_id', $lockedRide->driver_id)
                ->where('series_id', $seriesId)
                ->count();

            if ($existingCount >= 31) {
                throw new DomainException('A multi-day ride can have at most 31 scheduled days.');
            }

            $alreadyScheduled = Ride::query()
                ->where('driver_id', $lockedRide->driver_id)
                ->where('series_id', $seriesId)
                ->where('ride_date', $newDate)
                ->whereIn('status', [RideStatus::Open, RideStatus::Full])
                ->exists();

            if ($alreadyScheduled) {
                throw new DomainException('This date is already scheduled in this ride.');
            }

            $newRide = new Ride([
                'from_location' => $lockedRide->from_location,
                'to_location' => $lockedRide->to_location,
                'ride_type' => $lockedRide->ride_type,
                'ride_date' => $newDate,
                'ride_time' => $lockedRide->ride_time,
                'total_seats' => $lockedRide->total_seats,
                'available_seats' => $lockedRide->total_seats,
                'price_per_seat' => $lockedRide->price_per_seat,
                'women_only' => $lockedRide->women_only,
                'notes' => $lockedRide->notes,
                'status' => RideStatus::Open,
            ]);
            $newRide->driver_id = $lockedRide->driver_id;
            $newRide->university_id = $lockedRide->university_id;
            $newRide->series_id = $seriesId;
            $newRide->save();

            return $newRide;
        });
    }

    /**
     * Cancel all upcoming open/full rides belonging to the same series.
     */
    public function cancelSeries(Ride $ride): int
    {
        if ($ride->series_id === null) {
            $this->cancel($ride);

            return 1;
        }

        return DB::transaction(function () use ($ride): int {
            $rides = Ride::query()
                ->where('driver_id', $ride->driver_id)
                ->where('series_id', $ride->series_id)
                ->whereIn('status', [RideStatus::Open, RideStatus::Full])
                ->lockForUpdate()
                ->get();

            if ($rides->isEmpty()) {
                throw new DomainException('No active days remain to cancel in this ride series.');
            }

            $ids = $rides->pluck('id');

            foreach ($rides as $item) {
                $item->status = RideStatus::Cancelled;
                $item->save();
            }

            Booking::query()
                ->whereIn('ride_id', $ids)
                ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
                ->update(['status' => BookingStatus::Cancelled->value]);

            return $rides->count();
        });
    }

    /**
     * Cancel multiple selected open/full rides and their active bookings in one transaction.
     *
     * @param  array<int, int>  $rideIds
     */
    public function cancelBulk(array $rideIds, ?User $driver = null): int
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $rideIds), static fn (int $id): bool => $id > 0)));

        if ($ids === []) {
            throw new DomainException('Please select at least one ride to cancel.');
        }

        return DB::transaction(function () use ($ids, $driver): int {
            $query = Ride::query()
                ->whereIn('id', $ids)
                ->whereIn('status', [RideStatus::Open, RideStatus::Full])
                ->lockForUpdate();

            if ($driver !== null) {
                $query->where('driver_id', $driver->id);
            }

            $rides = $query->get();

            if ($rides->isEmpty()) {
                throw new DomainException('No cancellable rides were found among your selection.');
            }

            $cancelledIds = $rides->pluck('id');

            foreach ($rides as $ride) {
                $ride->status = RideStatus::Cancelled;
                $ride->save();
            }

            Booking::query()
                ->whereIn('ride_id', $cancelledIds)
                ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
                ->update(['status' => BookingStatus::Cancelled->value]);

            return $rides->count();
        });
    }

    /**
     * Cancel a ride and all its pending/accepted bookings.
     */
    public function cancel(Ride $ride): Ride
    {
        return DB::transaction(function () use ($ride): Ride {
            /** @var Ride $lockedRide */
            $lockedRide = Ride::query()->whereKey($ride->id)->lockForUpdate()->firstOrFail();

            if (! in_array($lockedRide->status, [RideStatus::Open, RideStatus::Full], true)) {
                throw new DomainException('Only open or full rides can be cancelled.');
            }

            $lockedRide->status = RideStatus::Cancelled;
            $lockedRide->save();

            Booking::query()
                ->where('ride_id', $lockedRide->id)
                ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
                ->update(['status' => BookingStatus::Cancelled->value]);

            return $lockedRide;
        });
    }

    /**
     * Mark a ride completed once its scheduled time has arrived, cancelling pending bookings.
     */
    public function complete(Ride $ride): Ride
    {
        return DB::transaction(function () use ($ride): Ride {
            /** @var Ride $lockedRide */
            $lockedRide = Ride::query()->whereKey($ride->id)->lockForUpdate()->firstOrFail();

            if (! in_array($lockedRide->status, [RideStatus::Open, RideStatus::Full], true)) {
                throw new DomainException('Only open or full rides can be completed.');
            }

            if ($lockedRide->departureAt()->gt(now())) {
                throw new DomainException('A ride can only be completed at or after its departure time.');
            }

            $lockedRide->status = RideStatus::Completed;
            $lockedRide->save();

            Booking::query()
                ->where('ride_id', $lockedRide->id)
                ->where('status', BookingStatus::Pending)
                ->update(['status' => BookingStatus::Cancelled->value]);

            return $lockedRide;
        });
    }

    /**
     * Compute unique sorted dates from chosenDate through (weeks * 7 - 1) days later.
     *
     * @param  array<int, string>  $repeatDays
     * @return list<string>
     */
    private function resolveScheduleDates(string $startDate, bool $isRepeat, array $repeatDays, int $weeks): array
    {
        $base = Carbon::createFromFormat('Y-m-d', $startDate, config('app.timezone'))->startOfDay();

        if (! $isRepeat) {
            return [$base->format('Y-m-d')];
        }

        $allowedDays = array_map('strtolower', $repeatDays);
        $totalDays = min(28, max(1, $weeks) * 7);
        $dates = [];

        for ($offset = 0; $offset < $totalDays; $offset++) {
            $candidate = $base->copy()->addDays($offset);
            $daySlug = strtolower($candidate->format('D'));

            if ($offset === 0 || in_array($daySlug, $allowedDays, true)) {
                $dates[] = $candidate->format('Y-m-d');
            }

            if (count($dates) >= 28) {
                break;
            }
        }

        return $dates;
    }
}
