<?php

namespace App\Providers;

use App\Enums\BookingStatus;
use App\Enums\ReportStatus;
use App\Enums\RideStatus;
use App\Models\Booking;
use App\Models\City;
use App\Models\Report;
use App\Models\Review;
use App\Models\Ride;
use App\Models\University;
use App\Observers\BookingObserver;
use App\Observers\CityObserver;
use App\Observers\ReviewObserver;
use App\Observers\RideObserver;
use App\Observers\UniversityObserver;
use Illuminate\Auth\Events\Failed;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        Vite::createAssetPathsUsing(static fn (string $path): string => '/'.ltrim($path, '/'));

        $trustedProxies = config('uniride.trusted_proxies');
        if (is_string($trustedProxies) && trim($trustedProxies) !== '') {
            $proxies = trim($trustedProxies) === '*'
                ? '*'
                : array_values(array_filter(array_map('trim', explode(',', $trustedProxies))));

            TrustProxies::at($proxies);
        }

        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        Password::defaults(function (): Password {
            $rule = Password::min(10)->mixedCase()->numbers();

            return app()->isProduction() ? $rule->uncompromised() : $rule;
        });

        City::observe(CityObserver::class);
        University::observe(UniversityObserver::class);
        Ride::observe(RideObserver::class);
        Booking::observe(BookingObserver::class);
        Review::observe(ReviewObserver::class);

        View::composer('layouts.app', function (\Illuminate\View\View $view): void {
            $user = Auth::user();
            if ($user === null) {
                $view->with([
                    'navBadges' => ['pending_requests' => 0, 'active_bookings' => 0, 'open_reports' => 0],
                    'navUniversityName' => null,
                ]);

                return;
            }

            $universityName = $user->university_id !== null
                ? University::query()->whereKey($user->university_id)->value('name')
                : null;

            if ($user->isAdmin()) {
                $view->with([
                    'navBadges' => [
                        'pending_requests' => 0,
                        'active_bookings' => 0,
                        'open_reports' => Report::query()->where('status', ReportStatus::Open)->count(),
                    ],
                    'navUniversityName' => 'Platform Admin',
                ]);

                return;
            }

            $pendingRequests = Booking::query()
                ->where('status', BookingStatus::Pending)
                ->whereHas('ride', fn (Builder $q) => $q
                    ->where('driver_id', $user->id)
                    ->whereIn('status', [RideStatus::Open, RideStatus::Full]))
                ->count();

            $activeBookings = Booking::query()
                ->where('passenger_id', $user->id)
                ->whereIn('status', [BookingStatus::Pending, BookingStatus::Accepted])
                ->whereHas('ride', fn (Builder $q) => $q->whereIn('status', [RideStatus::Open, RideStatus::Full]))
                ->count();

            $view->with([
                'navBadges' => [
                    'pending_requests' => $pendingRequests,
                    'active_bookings' => $activeBookings,
                    'open_reports' => 0,
                ],
                'navUniversityName' => $universityName,
            ]);
        });

        Event::listen(Failed::class, function (Failed $event): void {
            Log::warning('Authentication failed', [
                'user_id' => $event->user?->getAuthIdentifier(),
                'ip' => request()->ip(),
            ]);
        });
    }
}
