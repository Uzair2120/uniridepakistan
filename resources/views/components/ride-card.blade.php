@props([
    'ride',
])

@php
    $isArray = is_array($ride);
    $id = $isArray ? $ride['id'] : $ride->id;
    $from = $isArray ? $ride['from_location'] : $ride->from_location;
    $to = $isArray ? $ride['to_location'] : $ride->to_location;
    $rideType = $isArray ? $ride['ride_type'] : $ride->ride_type->value;
    $dateLabel = $isArray ? $ride['formatted_date'] : $ride->formattedDate();
    $timeLabel = $isArray ? $ride['formatted_time'] : $ride->formattedTime();
    $availableSeats = (int) ($isArray ? $ride['available_seats'] : $ride->available_seats);
    $totalSeats = max(1, (int) ($isArray ? $ride['total_seats'] : $ride->total_seats));
    $price = (int) ($isArray ? $ride['price_per_seat'] : $ride->price_per_seat);
    $womenOnly = (bool) ($isArray ? $ride['women_only'] : $ride->women_only);
    $status = $isArray ? $ride['status'] : $ride->status;
    $driverId = $isArray ? $ride['driver_id'] : $ride->driver_id;
    $driverName = $isArray ? $ride['driver_name'] : $ride->driver->name;
    $driverRating = $isArray ? $ride['driver_avg_rating'] : ($ride->driver->reviews_received_avg_rating ?? 0);
    $driverReviews = $isArray ? $ride['driver_reviews_count'] : ($ride->driver->reviews_received_count ?? 0);
    $universityName = $isArray ? $ride['university_name'] : $ride->university->name;
    $cityName = $isArray ? $ride['city_name'] : $ride->university->city->name;
@endphp

<article class="card-lift group relative overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-5 shadow-xs hover:border-teal-400/80 sm:p-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0 flex-1 space-y-3.5">
            <div class="flex flex-wrap items-center gap-2">
                <x-status-badge :status="$status" />
                <span class="inline-flex items-center rounded-full border border-teal-200 bg-teal-50/90 px-2.5 py-0.5 font-mono text-[11px] font-bold uppercase tracking-wide text-teal-800">
                    {{ ucfirst($rideType) }}
                </span>
                @if ($womenOnly)
                    <span class="inline-flex items-center gap-1 rounded-full border border-pink-200 bg-pink-50 px-2.5 py-0.5 text-xs font-bold text-pink-800">
                        Women-only
                    </span>
                @endif
                <span class="text-xs font-semibold text-slate-500">
                    {{ $universityName }} &middot; {{ $cityName }}
                </span>
            </div>

            {{-- Boarding Pass Route Timeline --}}
            <div class="flex items-center gap-3.5">
                <div class="flex flex-col items-center py-1" aria-hidden="true">
                    <span class="h-3 w-3 rounded-full border-2 border-teal-600 bg-white ring-4 ring-teal-50"></span>
                    <span class="my-1 h-6 w-0.5 bg-slate-200 transition group-hover:bg-teal-400"></span>
                    <span class="h-3 w-3 rounded-full bg-slate-900 ring-4 ring-slate-100"></span>
                </div>
                <div class="min-w-0 flex-1 space-y-1.5">
                    <p class="truncate font-display text-lg font-bold text-slate-900">{{ $from }}</p>
                    <p class="truncate text-sm font-semibold text-slate-600">{{ $to }}</p>
                </div>
            </div>
        </div>

        {{-- Ticket Fare Block --}}
        <div class="rounded-2xl border border-slate-200/90 bg-slate-950 px-4 py-2.5 text-right text-white shadow-sm">
            <p class="font-mono text-lg font-bold tracking-tight text-teal-300 sm:text-xl">
                {{ $price === 0 ? 'Free' : 'PKR '.number_format($price) }}
            </p>
            <p class="font-mono text-[10px] uppercase tracking-wider text-slate-400">per seat &middot; 0% fee</p>
        </div>
    </div>

    {{-- Perforated Boarding Pass Footer --}}
    <div class="ticket-divider mt-4 flex flex-wrap items-center justify-between gap-3 pt-4 text-sm">
        <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-slate-700">
            <span class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 font-mono text-slate-800">
                <svg class="h-3.5 w-3.5 text-teal-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M5.75 2a.75.75 0 01.75.75V4h7V2.75a.75.75 0 011.5 0V4h.25A2.75 2.75 0 0118 6.75v8.5A2.75 2.75 0 0115.25 18H4.75A2.75 2.75 0 012 15.25v-8.5A2.75 2.75 0 014.75 4H5V2.75A.75.75 0 015.75 2zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75z" clip-rule="evenodd"/>
                </svg>
                {{ $dateLabel }} &middot; {{ $timeLabel }}
            </span>

            {{-- Visual Seat Dots --}}
            <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5">
                <span class="flex items-center gap-1" aria-hidden="true">
                    @for ($s = 1; $s <= min(6, $totalSeats); $s++)
                        <span class="h-2 w-2 rounded-full {{ $s <= $availableSeats ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                    @endfor
                </span>
                <span><strong>{{ $availableSeats }}/{{ $totalSeats }}</strong> seats left</span>
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('users.show', $driverId) }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-800 hover:text-teal-700">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-xl bg-slate-900 font-display text-xs font-bold text-white">
                    {{ strtoupper(mb_substr($driverName, 0, 1)) }}
                </span>
                <span>{{ $driverName }}</span>
            </a>
            <x-rating-stars :rating="$driverRating" :count="$driverReviews" />
            <a href="{{ route('rides.show', $id) }}" class="btn-shimmer rounded-xl px-4 py-2 text-xs font-bold text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                View Ride &rarr;
            </a>
        </div>
    </div>
</article>
