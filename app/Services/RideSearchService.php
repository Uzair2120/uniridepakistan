<?php

namespace App\Services;

use App\Enums\Gender;
use App\Enums\RideStatus;
use App\Enums\RideType;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

class RideSearchService
{
    public function __construct(private readonly RideVersionService $rideVersionService) {}

    /**
     * Search upcoming open rides with versioned database cache and viewer gender isolation.
     *
     * @param  array<string, mixed>  $rawQuery
     * @return array{paginator: LengthAwarePaginator<int, array<string, mixed>>, filters: array<string, mixed>, is_default_today: bool}
     */
    public function search(User $viewer, array $rawQuery): array
    {
        $filterKeys = ['city_id', 'university_id', 'date', 'ride_type', 'from', 'to', 'max_price', 'seats', 'women_only', 'filtered'];
        $hasFilters = Arr::hasAny($rawQuery, $filterKeys);

        if (! $hasFilters) {
            $filters = [
                'city_id' => $viewer->university?->city_id,
                'university_id' => $viewer->university_id,
                'date' => now()->toDateString(),
                'ride_type' => null,
                'from' => null,
                'to' => null,
                'max_price' => null,
                'seats' => 1,
                'women_only' => false,
            ];
            $isDefaultToday = true;
        } else {
            $filters = $this->normalizeFilters($viewer, $rawQuery);
            $isDefaultToday = false;
        }

        $page = max(1, (int) ($rawQuery['page'] ?? 1));
        $viewerGender = $viewer->gender === Gender::Female ? 'female' : 'male';
        $version = $this->rideVersionService->currentVersion();

        $hashPayload = json_encode([
            'filters' => $filters,
            'page' => $page,
            'gender' => $viewerGender,
        ], JSON_THROW_ON_ERROR);
        $cacheKey = sprintf('rides:search:%d:%s', $version, hash('sha256', $hashPayload));

        $cached = Cache::remember($cacheKey, now()->addMinutes(2), function () use ($filters, $page, $viewerGender): array {
            $now = now();
            $today = $now->toDateString();
            $currentTime = $now->format('H:i:s');

            $query = Ride::query()
                ->with([
                    'driver' => fn ($q) => $q
                        ->select(['id', 'name'])
                        ->withAvg('reviewsReceived', 'rating')
                        ->withCount('reviewsReceived'),
                    'university:id,city_id,name',
                    'university.city:id,name',
                ])
                ->where('status', RideStatus::Open)
                ->where('available_seats', '>=', $filters['seats'])
                ->where(function (Builder $q) use ($today, $currentTime): void {
                    $q->where('ride_date', '>', $today)
                        ->orWhere(function (Builder $sub) use ($today, $currentTime): void {
                            $sub->where('ride_date', '=', $today)
                                ->where('ride_time', '>', $currentTime);
                        });
                });

            if ($viewerGender !== 'female') {
                $query->where('women_only', false);
            } elseif ($filters['women_only']) {
                $query->where('women_only', true);
            }

            if ($filters['city_id'] !== null) {
                $cityId = $filters['city_id'];
                $query->whereHas('university', fn (Builder $q) => $q->where('city_id', $cityId));
            }

            if ($filters['university_id'] !== null) {
                $query->where('university_id', $filters['university_id']);
            }

            if ($filters['date'] !== null) {
                $query->where('ride_date', $filters['date']);
            }

            if ($filters['ride_type'] !== null) {
                $query->where('ride_type', $filters['ride_type']);
            }

            if ($filters['from'] !== null) {
                $escaped = $this->escapeLike($filters['from']);
                $query->whereRaw("from_location LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
            }

            if ($filters['to'] !== null) {
                $escaped = $this->escapeLike($filters['to']);
                $query->whereRaw("to_location LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
            }

            if ($filters['max_price'] !== null) {
                $query->where('price_per_seat', '<=', $filters['max_price']);
            }

            $paginator = $query
                ->orderBy('ride_date')
                ->orderBy('ride_time')
                ->orderBy('id')
                ->paginate(10, ['*'], 'page', $page);

            $items = $paginator->getCollection()->map(fn (Ride $ride): array => [
                'id' => $ride->id,
                'driver_id' => $ride->driver_id,
                'driver_name' => $ride->driver->name,
                'driver_avg_rating' => (float) ($ride->driver->reviews_received_avg_rating ?? 0),
                'driver_reviews_count' => (int) ($ride->driver->reviews_received_count ?? 0),
                'university_name' => $ride->university->name,
                'city_name' => $ride->university->city->name,
                'from_location' => $ride->from_location,
                'to_location' => $ride->to_location,
                'ride_type' => $ride->ride_type->value,
                'formatted_date' => $ride->formattedDate(),
                'formatted_time' => $ride->formattedTime(),
                'total_seats' => $ride->total_seats,
                'available_seats' => $ride->available_seats,
                'price_per_seat' => $ride->price_per_seat,
                'women_only' => $ride->women_only,
                'status' => $ride->status->value,
            ])->values()->all();

            return [
                'items' => $items,
                'total' => $paginator->total(),
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
            ];
        });

        // Hide the viewer's own rides without poisoning the gender-scoped shared cache.
        $visibleItems = collect($cached['items'])
            ->reject(fn (array $item): bool => (int) $item['driver_id'] === $viewer->id)
            ->values();

        $paginator = new LengthAwarePaginator(
            $visibleItems,
            $cached['total'],
            $cached['per_page'],
            $cached['current_page'],
            [
                'path' => request()->url(),
                'query' => Arr::except($rawQuery, ['page']),
            ]
        );

        return [
            'paginator' => $paginator,
            'filters' => $filters,
            'is_default_today' => $isDefaultToday,
        ];
    }

    /**
     * @param  array<string, mixed>  $rawQuery
     * @return array<string, mixed>
     */
    private function normalizeFilters(User $viewer, array $rawQuery): array
    {
        $cityId = isset($rawQuery['city_id']) && $rawQuery['city_id'] !== '' ? max(1, (int) $rawQuery['city_id']) : null;
        $universityId = isset($rawQuery['university_id']) && $rawQuery['university_id'] !== '' ? max(1, (int) $rawQuery['university_id']) : null;

        $date = null;
        if (! empty($rawQuery['date']) && is_string($rawQuery['date'])) {
            $parsed = \DateTimeImmutable::createFromFormat('Y-m-d', trim($rawQuery['date']));
            if ($parsed !== false && $parsed->format('Y-m-d') === trim($rawQuery['date'])) {
                $date = $parsed->format('Y-m-d');
            }
        }

        $rideType = isset($rawQuery['ride_type']) && in_array($rawQuery['ride_type'], [RideType::Local->value, RideType::Intercity->value], true)
            ? (string) $rawQuery['ride_type']
            : null;

        $from = isset($rawQuery['from']) && trim((string) $rawQuery['from']) !== ''
            ? mb_substr(trim((string) $rawQuery['from']), 0, 150)
            : null;

        $to = isset($rawQuery['to']) && trim((string) $rawQuery['to']) !== ''
            ? mb_substr(trim((string) $rawQuery['to']), 0, 150)
            : null;

        $maxPrice = isset($rawQuery['max_price']) && $rawQuery['max_price'] !== '' && is_numeric($rawQuery['max_price'])
            ? max(0, (int) $rawQuery['max_price'])
            : null;

        $seats = isset($rawQuery['seats']) && is_numeric($rawQuery['seats'])
            ? min(6, max(1, (int) $rawQuery['seats']))
            : 1;

        $womenOnly = $viewer->gender === Gender::Female
            && filter_var($rawQuery['women_only'] ?? false, FILTER_VALIDATE_BOOLEAN);

        return [
            'city_id' => $cityId,
            'university_id' => $universityId,
            'date' => $date,
            'ride_type' => $rideType,
            'from' => $from,
            'to' => $to,
            'max_price' => $maxPrice,
            'seats' => $seats,
            'women_only' => $womenOnly,
        ];
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $value);
    }
}
