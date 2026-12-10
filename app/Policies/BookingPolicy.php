<?php

namespace App\Policies;

use App\Enums\Gender;
use App\Models\Booking;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BookingPolicy
{
    public function create(User $user, Ride $ride): Response
    {
        if ($user->isStudent() && $ride->women_only && $user->gender !== Gender::Female) {
            return Response::denyAsNotFound();
        }

        if (! $user->isStudent()) {
            return Response::deny('Only students can request seats.');
        }

        if ($ride->driver_id === $user->id) {
            return Response::deny('You cannot book seats on your own ride.');
        }

        return Response::allow();
    }

    public function accept(User $user, Booking $booking): bool
    {
        return $user->isStudent() && $booking->ride->driver_id === $user->id;
    }

    public function reject(User $user, Booking $booking): bool
    {
        return $user->isStudent() && $booking->ride->driver_id === $user->id;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->isStudent() && $booking->passenger_id === $user->id;
    }
}
