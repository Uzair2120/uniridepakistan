<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\Gender;
use App\Enums\RideStatus;
use App\Models\Booking;
use App\Models\Ride;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function requestSeat(User $passenger, Ride $ride, int $seats): Booking
    {
        return DB::transaction(function () use ($passenger, $ride, $seats): Booking {
            /** @var Ride $lockedRide */
            $lockedRide = Ride::query()->whereKey($ride->id)->lockForUpdate()->firstOrFail();

            if ($lockedRide->women_only && $passenger->gender !== Gender::Female) {
                abort(404);
            }

            if ($lockedRide->driver_id === $passenger->id) {
                throw new DomainException('You cannot request a seat on your own ride.');
            }

            if ($lockedRide->status !== RideStatus::Open) {
                throw new DomainException('This ride is not open for bookings.');
            }

            if ($lockedRide->isPast()) {
                throw new DomainException('You cannot book a ride that has already departed.');
            }

            if ($seats < 1 || $seats > 3 || $seats > $lockedRide->available_seats) {
                throw new DomainException('Requested seats exceed available seats on this ride.');
            }

            /** @var Booking|null $existing */
            $existing = Booking::query()
                ->where('ride_id', $lockedRide->id)
                ->where('passenger_id', $passenger->id)
                ->lockForUpdate()
                ->first();

            if ($existing !== null) {
                if (in_array($existing->status, [BookingStatus::Pending, BookingStatus::Accepted], true)) {
                    throw new DomainException('You already have an active booking on this ride.');
                }

                if ($existing->status === BookingStatus::Rejected) {
                    throw new DomainException('Your previous booking request for this ride was rejected.');
                }

                $existing->seats = $seats;
                $existing->status = BookingStatus::Pending;
                $existing->save();

                return $existing;
            }

            $booking = new Booking(['seats' => $seats]);
            $booking->ride_id = $lockedRide->id;
            $booking->passenger_id = $passenger->id;
            $booking->status = BookingStatus::Pending;
            $booking->save();

            return $booking;
        });
    }

    public function accept(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking): Booking {
            /** @var Booking $lockedBooking */
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            /** @var Ride $lockedRide */
            $lockedRide = Ride::query()->whereKey($lockedBooking->ride_id)->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status !== BookingStatus::Pending) {
                throw new DomainException('Only pending bookings can be accepted.');
            }

            if ($lockedRide->status !== RideStatus::Open || $lockedRide->isPast()) {
                throw new DomainException('This ride is no longer accepting bookings.');
            }

            if ($lockedRide->available_seats < $lockedBooking->seats) {
                throw new DomainException('Not enough seats remaining on this ride.');
            }

            $lockedRide->available_seats -= $lockedBooking->seats;
            if ($lockedRide->available_seats === 0) {
                $lockedRide->status = RideStatus::Full;
            }
            $lockedRide->save();

            $lockedBooking->status = BookingStatus::Accepted;
            $lockedBooking->save();

            return $lockedBooking;
        });
    }

    public function reject(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking): Booking {
            /** @var Booking $lockedBooking */
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status !== BookingStatus::Pending) {
                throw new DomainException('Only pending bookings can be rejected.');
            }

            $lockedBooking->status = BookingStatus::Rejected;
            $lockedBooking->save();

            return $lockedBooking;
        });
    }

    public function cancel(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking): Booking {
            /** @var Booking $lockedBooking */
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            /** @var Ride $lockedRide */
            $lockedRide = Ride::query()->whereKey($lockedBooking->ride_id)->lockForUpdate()->firstOrFail();

            if ($lockedRide->isPast() || ! in_array($lockedRide->status, [RideStatus::Open, RideStatus::Full], true)) {
                throw new DomainException('Bookings can only be cancelled while the ride is upcoming.');
            }

            if (! in_array($lockedBooking->status, [BookingStatus::Pending, BookingStatus::Accepted], true)) {
                throw new DomainException('Only pending or accepted bookings can be cancelled.');
            }

            $wasAccepted = $lockedBooking->status === BookingStatus::Accepted;

            $lockedBooking->status = BookingStatus::Cancelled;
            $lockedBooking->save();

            if ($wasAccepted) {
                $lockedRide->available_seats = min(
                    $lockedRide->total_seats,
                    $lockedRide->available_seats + $lockedBooking->seats
                );

                if ($lockedRide->status === RideStatus::Full && $lockedRide->available_seats > 0) {
                    $lockedRide->status = RideStatus::Open;
                }

                $lockedRide->save();
            }

            return $lockedBooking;
        });
    }
}
