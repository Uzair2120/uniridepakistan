<?php

namespace App\Policies;

use App\Enums\BookingStatus;
use App\Enums\Gender;
use App\Enums\RideStatus;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RidePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Ride $ride): Response
    {
        if ($user->isStudent() && $ride->women_only && $user->gender !== Gender::Female) {
            return Response::denyAsNotFound();
        }

        return Response::allow();
    }

    public function create(User $user): bool
    {
        return $user->isStudent();
    }

    public function update(User $user, Ride $ride): bool
    {
        return $user->isStudent()
            && $ride->driver_id === $user->id
            && in_array($ride->status, [RideStatus::Open, RideStatus::Full], true);
    }

    public function cancel(User $user, Ride $ride): bool
    {
        return $user->isStudent()
            && $ride->driver_id === $user->id
            && in_array($ride->status, [RideStatus::Open, RideStatus::Full], true);
    }

    public function complete(User $user, Ride $ride): bool
    {
        return $user->isStudent()
            && $ride->driver_id === $user->id
            && in_array($ride->status, [RideStatus::Open, RideStatus::Full], true);
    }

    public function chat(User $user, Ride $ride): Response
    {
        if ($user->isStudent() && $ride->women_only && $user->gender !== Gender::Female) {
            return Response::denyAsNotFound();
        }

        if (! $user->isStudent()) {
            return Response::deny('Only ride participants can access chat.');
        }

        if ($ride->driver_id === $user->id) {
            return Response::allow();
        }

        $isParticipant = $ride->bookings()
            ->where('passenger_id', $user->id)
            ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
            ->exists();

        return $isParticipant
            ? Response::allow()
            : Response::deny('Only the driver and pending or accepted passengers can access ride chat.');
    }
}
