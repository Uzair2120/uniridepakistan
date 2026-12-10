<?php

namespace App\Observers;

use App\Models\Ride;
use App\Services\RideVersionService;

class RideObserver
{
    public function __construct(private readonly RideVersionService $rideVersionService) {}

    public function created(Ride $ride): void
    {
        $this->rideVersionService->bumpVersion();
    }

    public function updated(Ride $ride): void
    {
        $this->rideVersionService->bumpVersion();
    }

    public function deleted(Ride $ride): void
    {
        $this->rideVersionService->bumpVersion();
    }
}
