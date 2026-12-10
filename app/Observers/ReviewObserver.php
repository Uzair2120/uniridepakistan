<?php

namespace App\Observers;

use App\Models\Review;
use Illuminate\Support\Facades\Cache;

class ReviewObserver
{
    public function created(Review $review): void
    {
        Cache::forget("user:{$review->reviewee_id}:rating");
    }

    public function updated(Review $review): void
    {
        Cache::forget("user:{$review->reviewee_id}:rating");
    }

    public function deleted(Review $review): void
    {
        Cache::forget("user:{$review->reviewee_id}:rating");
    }
}
