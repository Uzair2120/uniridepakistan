<?php

namespace App\Observers;

use App\Models\Booking;
use App\Services\RideVersionService;

class BookingObserver
{
    public function __construct(private readonly RideVersionService $rideVersionService) {}

    public function created(Booking $booking): void
    {
        $this->rideVersionService->bumpVersion();
    }

    public function updated(Booking $booking): void
    {
        $this->rideVersionService->bumpVersion();
    }

    public function deleted(Booking $booking): void
    {
        $this->rideVersionService->bumpVersion();
    }
}
