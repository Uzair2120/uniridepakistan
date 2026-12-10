<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\RideStatus;
use App\Models\Booking;
use App\Models\Message;
use App\Models\Report;
use App\Models\Review;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AdminModerationService
{
    public function __construct(private readonly RideVersionService $rideVersionService) {}

    public function blockUser(User $admin, User $target): void
    {
        if ($target->id === $admin->id || $target->isAdmin()) {
            abort(403, 'Administrators cannot be blocked.');
        }

        DB::transaction(function () use ($admin, $target): void {
            /** @var User $lockedTarget */
            $lockedTarget = User::query()->whereKey($target->id)->lockForUpdate()->firstOrFail();

            if ($lockedTarget->isAdmin()) {
                abort(403, 'Administrators cannot be blocked.');
            }

            $lockedTarget->is_blocked = true;
            $lockedTarget->save();

            // Cancel all upcoming open/full rides offered by the blocked user and their active bookings.
            $now = now();
            $today = $now->toDateString();
            $currentTime = $now->format('H:i:s');

            $upcomingRideIds = Ride::query()
                ->where('driver_id', $lockedTarget->id)
                ->whereIn('status', [RideStatus::Open, RideStatus::Full])
                ->where(function ($q) use ($today, $currentTime): void {
                    $q->where('ride_date', '>', $today)
                        ->orWhere(function ($sub) use ($today, $currentTime): void {
                            $sub->where('ride_date', '=', $today)
                                ->where('ride_time', '>=', $currentTime);
                        });
                })
                ->pluck('id');

            if ($upcomingRideIds->isNotEmpty()) {
                Ride::query()
                    ->whereIn('id', $upcomingRideIds)
                    ->update(['status' => RideStatus::Cancelled->value]);

                Booking::query()
                    ->whereIn('ride_id', $upcomingRideIds)
                    ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
                    ->update(['status' => BookingStatus::Cancelled->value]);
            }

            // Cancel all pending/accepted bookings held by the blocked user and restore seats on accepted ones.
            $userBookings = Booking::query()
                ->where('passenger_id', $lockedTarget->id)
                ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
                ->lockForUpdate()
                ->get();

            foreach ($userBookings as $booking) {
                $wasAccepted = $booking->status === BookingStatus::Accepted;
                $booking->status = BookingStatus::Cancelled;
                $booking->save();

                if ($wasAccepted) {
                    /** @var Ride|null $ride */
                    $ride = Ride::query()->whereKey($booking->ride_id)->lockForUpdate()->first();
                    if ($ride !== null && in_array($ride->status, [RideStatus::Open, RideStatus::Full], true)) {
                        $ride->available_seats = min($ride->total_seats, $ride->available_seats + $booking->seats);
                        if ($ride->status === RideStatus::Full && $ride->available_seats > 0) {
                            $ride->status = RideStatus::Open;
                        }
                        $ride->save();
                    }
                }
            }

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $lockedTarget->id)->delete();
            }

            $this->rideVersionService->bumpVersion();

            Log::info('Admin blocked user', [
                'admin_id' => $admin->id,
                'action' => 'block_user',
                'target_id' => $lockedTarget->id,
            ]);
        });
    }

    public function unblockUser(User $admin, User $target): void
    {
        if ($target->isAdmin()) {
            abort(403, 'Administrator accounts cannot be modified here.');
        }

        $target->is_blocked = false;
        $target->save();

        Log::info('Admin unblocked user', [
            'admin_id' => $admin->id,
            'action' => 'unblock_user',
            'target_id' => $target->id,
        ]);
    }

    public function deleteUser(User $admin, User $target): void
    {
        if ($target->id === $admin->id || $target->isAdmin()) {
            abort(403, 'Administrators cannot be deleted.');
        }

        DB::transaction(function () use ($admin, $target): void {
            /** @var User $lockedTarget */
            $lockedTarget = User::query()->whereKey($target->id)->lockForUpdate()->firstOrFail();

            if ($lockedTarget->isAdmin()) {
                abort(403, 'Administrators cannot be deleted.');
            }

            // Restore seats on any active rides where the deleted user had an accepted booking.
            $acceptedBookings = Booking::query()
                ->where('passenger_id', $lockedTarget->id)
                ->where('status', BookingStatus::Accepted)
                ->lockForUpdate()
                ->get();

            foreach ($acceptedBookings as $booking) {
                /** @var Ride|null $ride */
                $ride = Ride::query()->whereKey($booking->ride_id)->lockForUpdate()->first();
                if ($ride !== null && $ride->driver_id !== $lockedTarget->id && in_array($ride->status, [RideStatus::Open, RideStatus::Full], true)) {
                    $ride->available_seats = min($ride->total_seats, $ride->available_seats + $booking->seats);
                    if ($ride->status === RideStatus::Full && $ride->available_seats > 0) {
                        $ride->status = RideStatus::Open;
                    }
                    $ride->save();
                }
            }

            // Invalidate cached ratings for users reviewed by the deleted user.
            $affectedRevieweeIds = Review::query()
                ->where('reviewer_id', $lockedTarget->id)
                ->pluck('reviewee_id')
                ->unique()
                ->all();

            Report::query()
                ->where('reporter_id', $lockedTarget->id)
                ->orWhere('reported_user_id', $lockedTarget->id)
                ->delete();

            Review::query()
                ->where('reviewer_id', $lockedTarget->id)
                ->orWhere('reviewee_id', $lockedTarget->id)
                ->delete();

            Message::query()
                ->where('sender_id', $lockedTarget->id)
                ->delete();

            Booking::query()
                ->where('passenger_id', $lockedTarget->id)
                ->delete();

            // Deleting driver's rides cascades remaining bookings, messages, and reviews on those rides.
            Ride::query()
                ->where('driver_id', $lockedTarget->id)
                ->delete();

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $lockedTarget->id)->delete();
            }

            if (Schema::hasTable('password_reset_tokens')) {
                DB::table('password_reset_tokens')->where('email', $lockedTarget->email)->delete();
            }

            $targetId = $lockedTarget->id;
            $lockedTarget->delete();

            Cache::forget("user:{$targetId}:rating");
            foreach ($affectedRevieweeIds as $revieweeId) {
                Cache::forget("user:{$revieweeId}:rating");
            }
            Cache::forget('admin:stats');
            Cache::forget('stats:landing');
            $this->rideVersionService->bumpVersion();

            Log::info('Admin deleted user', [
                'admin_id' => $admin->id,
                'action' => 'delete_user',
                'target_id' => $targetId,
            ]);
        });
    }
}
