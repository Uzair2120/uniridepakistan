<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\RideStatus;
use App\Models\Review;
use App\Models\Ride;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\Cache;

class ReviewService
{
    /**
     * Get cached rating summary for a user.
     *
     * @return array{average: float, count: int}
     */
    public function summaryForUser(int $userId): array
    {
        return Cache::remember("user:{$userId}:rating", now()->addMinutes(15), function () use ($userId): array {
            $aggregate = Review::query()
                ->where('reviewee_id', $userId)
                ->selectRaw('COUNT(*) as aggregate_count, AVG(rating) as aggregate_avg')
                ->first();

            $count = (int) ($aggregate?->aggregate_count ?? 0);
            $average = $count > 0 ? round((float) $aggregate?->aggregate_avg, 2) : 0.0;

            return [
                'average' => $average,
                'count' => $count,
            ];
        });
    }

    /**
     * Submit a rating between completed ride participants.
     *
     * @param  array<string, mixed>  $data
     */
    public function createReview(User $reviewer, Ride $ride, array $data): Review
    {
        if ($ride->status !== RideStatus::Completed) {
            throw new DomainException('Reviews can only be submitted after the ride is completed.');
        }

        $revieweeId = (int) $data['reviewee_id'];
        if ($reviewer->id === $revieweeId) {
            throw new DomainException('You cannot review yourself.');
        }

        $isDriverReviewingAcceptedPassenger = $reviewer->id === $ride->driver_id
            && $ride->bookings()
                ->where('passenger_id', $revieweeId)
                ->where('status', BookingStatus::Accepted)
                ->exists();

        $isAcceptedPassengerReviewingDriver = $revieweeId === $ride->driver_id
            && $ride->bookings()
                ->where('passenger_id', $reviewer->id)
                ->where('status', BookingStatus::Accepted)
                ->exists();

        if (! $isDriverReviewingAcceptedPassenger && ! $isAcceptedPassengerReviewingDriver) {
            throw new DomainException('Only the driver and accepted passengers of this ride can rate each other.');
        }

        $alreadyExists = Review::query()
            ->where('ride_id', $ride->id)
            ->where('reviewer_id', $reviewer->id)
            ->where('reviewee_id', $revieweeId)
            ->exists();

        if ($alreadyExists) {
            throw new DomainException('You have already rated this user for this ride.');
        }

        $review = new Review([
            'rating' => (int) $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);
        $review->ride_id = $ride->id;
        $review->reviewer_id = $reviewer->id;
        $review->reviewee_id = $revieweeId;
        $review->save();

        return $review;
    }
}
