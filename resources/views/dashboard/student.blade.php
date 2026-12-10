@use('App\Enums\BookingStatus')

<x-app-layout title="Dashboard - UniRide Pakistan">
    <div class="space-y-6">
        {{-- Obsidian-Aurora Command Header --}}
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex flex-wrap items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3.5 py-1 font-mono text-xs font-bold text-emerald-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>{{ $user->university?->name ?? 'Verified Student' }} &middot; {{ $user->university?->city?->name ?? 'Pakistan' }}</span>
                        @if ($user->student_id)
                            <span class="rounded-md bg-white/10 px-2 py-0.5 text-[10px] text-teal-200">{{ $user->student_id }}</span>
                        @endif
                    </div>
                    <h1 class="font-display text-2xl font-bold tracking-tight sm:text-4xl">
                        Assalam-o-Alaikum, {{ $user->name }}
                    </h1>
                    <p class="max-w-xl text-sm text-slate-300">
                        Your campus commute command center — manage offered schedules, incoming seat requests, passenger chats, and live campus departures.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('rides.index') }}" class="rounded-2xl border border-white/15 bg-white/10 px-5 py-3 text-xs font-bold text-white backdrop-blur-md transition hover:bg-white/20">
                        Find a Ride
                    </a>
                    <a href="{{ route('rides.create') }}" class="btn-shimmer rounded-2xl px-6 py-3 text-xs font-bold text-white">
                        + Offer a Ride
                    </a>
                </div>
            </div>
        </section>

        {{-- 4 Bento Telemetry KPI Cards --}}
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <a href="{{ route('rides.mine') }}" class="card-lift group rounded-3xl border border-slate-200/90 bg-white p-5 shadow-xs hover:border-teal-400">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">Offered Rides</span>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-teal-50 font-mono text-xs font-bold text-teal-700 transition group-hover:bg-teal-600 group-hover:text-white">DR</span>
                </div>
                <p class="mt-3 font-mono text-3xl font-bold text-slate-900">{{ number_format($stats['active_rides_offered']) }}</p>
                <p class="mt-1 text-xs font-bold {{ $stats['pending_incoming_requests'] > 0 ? 'text-amber-700' : 'text-teal-700' }}">
                    {{ $stats['pending_incoming_requests'] }} pending {{ $stats['pending_incoming_requests'] === 1 ? 'request' : 'requests' }} &rarr;
                </p>
            </a>

            <a href="{{ route('bookings.mine') }}" class="card-lift group rounded-3xl border border-slate-200/90 bg-white p-5 shadow-xs hover:border-emerald-400">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">Booked Seats</span>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-emerald-50 font-mono text-xs font-bold text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white">BK</span>
                </div>
                <p class="mt-3 font-mono text-3xl font-bold text-slate-900">{{ number_format($stats['active_bookings']) }}</p>
                <p class="mt-1 text-xs font-semibold text-slate-500">Active passenger trips &rarr;</p>
            </a>

            <div class="rounded-3xl border border-slate-200/90 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">Completed Trips</span>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-sky-50 font-mono text-xs font-bold text-sky-700">TR</span>
                </div>
                <p class="mt-3 font-mono text-3xl font-bold text-slate-900">{{ number_format($stats['completed_trips']) }}</p>
                <p class="mt-1 text-xs font-semibold text-slate-500">Driver &amp; passenger total</p>
            </div>

            <a href="{{ route('users.show', $user) }}" class="card-lift group rounded-3xl border border-slate-200/90 bg-white p-5 shadow-xs hover:border-amber-400">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">Trust Score</span>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-amber-50 text-sm font-bold text-amber-600">&#9733;</span>
                </div>
                <p class="mt-3 font-mono text-3xl font-bold text-slate-900">
                    {{ $ratingSummary['count'] === 0 ? 'New' : number_format($ratingSummary['average'], 1) }}
                </p>
                <p class="mt-1 text-xs font-semibold text-slate-500">{{ $ratingSummary['count'] }} {{ $ratingSummary['count'] === 1 ? 'review' : 'reviews' }} received &rarr;</p>
            </a>
        </section>

        {{-- Dual-Column Schedule Control --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Upcoming Drives --}}
            <section class="rounded-3xl border border-slate-200/90 bg-white p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-display text-lg font-bold text-slate-900">Your Next Drives</h2>
                        <p class="text-xs text-slate-500">Upcoming departures where you are driving</p>
                    </div>
                    <a href="{{ route('rides.mine') }}" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-bold text-teal-700 hover:border-teal-300">Manage all &rarr;</a>
                </div>

                @if ($upcomingDriving->isEmpty())
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-7 text-center">
                        <p class="font-display text-sm font-bold text-slate-900">No upcoming drives scheduled</p>
                        <p class="mt-1 text-xs text-slate-500">Driving to campus this week? Publish single or monthly seats to split petrol costs.</p>
                        <a href="{{ route('rides.create') }}" class="btn-shimmer mt-4 inline-flex rounded-xl px-4 py-2 text-xs font-bold text-white">+ Offer a Ride</a>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($upcomingDriving as $ride)
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-slate-50/40 p-4 transition hover:border-teal-400 hover:bg-white">
                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="flex items-center gap-2">
                                        <x-status-badge :status="$ride->status" />
                                        <span class="font-mono text-xs font-semibold text-slate-500">{{ $ride->formattedDate() }} &middot; {{ $ride->formattedTime() }}</span>
                                    </div>
                                    <p class="truncate font-display text-sm font-bold text-slate-900">{{ $ride->from_location }} &rarr; {{ $ride->to_location }}</p>
                                    <p class="text-xs text-slate-600">
                                        <strong class="font-mono">{{ $ride->available_seats }}/{{ $ride->total_seats }}</strong> left &middot;
                                        Pending: <strong class="{{ $ride->pending_bookings_count > 0 ? 'text-amber-700' : '' }}">{{ $ride->pending_bookings_count }}</strong> &middot;
                                        Accepted: <strong class="text-emerald-700">{{ $ride->accepted_bookings_count }}</strong>
                                    </p>
                                </div>
                                <a href="{{ route('rides.show', $ride) }}" class="rounded-xl bg-slate-900 px-3.5 py-2 text-xs font-bold text-white hover:bg-slate-800">
                                    Manage
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Upcoming Passenger Bookings --}}
            <section class="rounded-3xl border border-slate-200/90 bg-white p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-display text-lg font-bold text-slate-900">Your Booked Seats</h2>
                        <p class="text-xs text-slate-500">Seats you have reserved as a passenger</p>
                    </div>
                    <a href="{{ route('bookings.mine') }}" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-bold text-teal-700 hover:border-teal-300">View all &rarr;</a>
                </div>

                @if ($upcomingBookings->isEmpty())
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-7 text-center">
                        <p class="font-display text-sm font-bold text-slate-900">No active seat bookings</p>
                        <p class="mt-1 text-xs text-slate-500">Explore open rides at your university to reserve a comfortable seat.</p>
                        <a href="{{ route('rides.index') }}" class="btn-shimmer mt-4 inline-flex rounded-xl px-4 py-2 text-xs font-bold text-white">Explore Campus Rides</a>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($upcomingBookings as $booking)
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-slate-50/40 p-4 transition hover:border-teal-400 hover:bg-white">
                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="flex items-center gap-2">
                                        <x-status-badge :status="$booking->status" />
                                        <span class="font-mono text-xs font-semibold text-slate-500">{{ $booking->ride->formattedDate() }} &middot; {{ $booking->ride->formattedTime() }}</span>
                                    </div>
                                    <p class="truncate font-display text-sm font-bold text-slate-900">{{ $booking->ride->from_location }} &rarr; {{ $booking->ride->to_location }}</p>
                                    <p class="text-xs text-slate-600">
                                        Driver: <strong>{{ $booking->ride->driver->name }}</strong>
                                        @if ($booking->status === BookingStatus::Accepted && $booking->ride->driver->phone)
                                            &middot; <span class="font-mono font-bold text-emerald-700">{{ $booking->ride->driver->phone }}</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('rides.chat', ['ride' => $booking->ride_id, 'booking' => $booking->id]) }}" class="rounded-xl border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-bold text-teal-800 hover:bg-teal-100">
                                        Chat
                                    </a>
                                    <a href="{{ route('rides.show', $booking->ride) }}" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                        Open
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        {{-- Campus Corridor Feed --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-xl font-bold text-slate-900">Live Departures at Your Campus</h2>
                    <p class="text-xs text-slate-500">Open student seats matching {{ $user->university?->name ?? 'your university' }}</p>
                </div>
                <a href="{{ route('rides.index') }}" class="text-xs font-bold text-teal-700 hover:underline">Full corridor feed &rarr;</a>
            </div>

            @if ($suggestedCampusRides->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-9 text-center">
                    <p class="font-display text-base font-bold text-slate-900">No open campus rides right now</p>
                    <p class="mt-1 text-xs text-slate-500">Check all upcoming dates in Find Rides or be the first driver on your corridor today.</p>
                </div>
            @else
                <div class="space-y-3.5">
                    @foreach ($suggestedCampusRides as $campusRide)
                        <x-ride-card :ride="$campusRide" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
