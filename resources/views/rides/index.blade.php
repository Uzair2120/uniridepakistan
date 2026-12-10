@php
    $selectedCity = collect($cities)->firstWhere('id', (int) ($filters['city_id'] ?? 0));
    $universitiesForSelectedCity = $selectedCity ? ($selectedCity['universities'] ?? []) : [];
    $hasAdvancedFilter = !empty($filters['from'])
        || !empty($filters['to'])
        || !empty($filters['ride_type'])
        || ($filters['max_price'] ?? '') !== ''
        || (int) ($filters['seats'] ?? 1) > 1
        || !empty($filters['women_only']);
@endphp

<x-app-layout title="Find Rides - UniRide Pakistan">
    <div class="space-y-6">
        {{-- Compact Header --}}
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-0.5 font-mono text-xs font-bold text-emerald-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        LIVE CAMPUS CORRIDOR
                    </span>
                    <h1 class="font-display text-2xl font-bold tracking-tight sm:text-3xl">
                        {{ $isDefaultToday ? "Today's Rides" : 'Find a Ride' }}
                    </h1>
                    <p class="text-sm text-slate-300">
                        {{ $isDefaultToday ? 'Open departures leaving today for your campus. Switch to All Upcoming Dates anytime.' : 'Filtered verified student rides across Pakistan.' }}
                    </p>
                </div>
                @if (auth()->user()->isStudent())
                    <a href="{{ route('rides.create') }}" class="btn-shimmer rounded-2xl px-5 py-3 text-xs font-bold text-white">
                        + Offer a Ride
                    </a>
                @endif
            </div>
        </section>

        {{-- Streamlined Search Bar + Collapsible Advanced Filters --}}
        <form method="GET" action="{{ route('rides.index') }}" data-no-disable="true" class="rounded-3xl border border-slate-200/90 bg-white p-4 shadow-xs sm:p-5 space-y-4">
            <input type="hidden" name="filtered" value="1">

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-3">
                    <label for="filter_city_id" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">City</label>
                    <select
                        id="filter_city_id"
                        name="city_id"
                        data-city-select
                        data-university-target="filter_university_id"
                        data-universities-url-template="/cities/__CITY__/universities"
                        class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm font-medium text-slate-900 focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                        <option value="">All cities</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city['id'] }}" @selected((string) ($filters['city_id'] ?? '') === (string) $city['id'])>
                                {{ $city['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-4">
                    <label for="filter_university_id" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">University</label>
                    <select
                        id="filter_university_id"
                        name="university_id"
                        data-allow-empty="true"
                        data-empty-label="All universities"
                        data-selected="{{ $filters['university_id'] }}"
                        class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm font-medium text-slate-900 focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                        <option value="">All universities</option>
                        @foreach ($universitiesForSelectedCity as $uni)
                            <option value="{{ $uni['id'] }}" @selected((string) ($filters['university_id'] ?? '') === (string) $uni['id'])>
                                {{ $uni['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="filter_date" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">Departure Date</label>
                    <input
                        id="filter_date"
                        name="date"
                        type="date"
                        value="{{ $filters['date'] ?? '' }}"
                        class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm font-medium text-slate-900 focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                </div>

                <div class="lg:col-span-2">
                    <button type="submit" class="btn-shimmer w-full rounded-xl px-5 py-2.5 text-sm font-bold text-white">
                        Search
                    </button>
                </div>
            </div>

            {{-- 1-Click Smart Filter Chips + Expandable More Filters --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                <div class="flex flex-wrap items-center gap-1.5 text-xs">
                    <a href="{{ route('rides.index') }}" class="rounded-full border px-3 py-1 font-bold transition {{ $isDefaultToday ? 'border-teal-600 bg-teal-600 text-white' : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-teal-400' }}">
                        Today's Campus
                    </a>
                    <a href="{{ route('rides.index', ['filtered' => 1]) }}" class="rounded-full border px-3 py-1 font-bold transition {{ !$isDefaultToday && empty($filters['date']) && empty($filters['ride_type']) && ($filters['max_price'] ?? '') === '' ? 'border-teal-600 bg-teal-600 text-white' : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-teal-400' }}">
                        All Upcoming Dates
                    </a>
                    <a href="{{ route('rides.index', ['filtered' => 1, 'max_price' => 0]) }}" class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 font-bold text-slate-700 hover:border-teal-400">
                        Free Rides
                    </a>
                    <a href="{{ route('rides.index', ['filtered' => 1, 'max_price' => 300]) }}" class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 font-bold text-slate-700 hover:border-teal-400">
                        Under PKR 300
                    </a>
                    <a href="{{ route('rides.index', ['filtered' => 1, 'ride_type' => 'intercity']) }}" class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 font-bold text-slate-700 hover:border-teal-400">
                        Intercity Trips
                    </a>
                    @if (auth()->user()->isFemale())
                        <a href="{{ route('rides.index', ['filtered' => 1, 'women_only' => 1]) }}" class="rounded-full border border-pink-200 bg-pink-50 px-3 py-1 font-bold text-pink-800 hover:border-pink-400">
                            Women-Only
                        </a>
                    @endif
                </div>
            </div>

            <details @if($hasAdvancedFilter) open @endif class="group rounded-2xl border border-slate-200/80 bg-slate-50/70 p-3.5">
                <summary class="flex cursor-pointer list-none items-center justify-between text-xs font-bold text-slate-700 hover:text-teal-700">
                    <span>Advanced Route, Fare &amp; Seat Filters</span>
                    <span class="font-mono text-teal-700 group-open:rotate-180 transition">&darr;</span>
                </summary>

                <div class="mt-4 grid grid-cols-1 gap-3 border-t border-slate-200/80 pt-4 sm:grid-cols-2 lg:grid-cols-5">
                    <div>
                        <label for="filter_from" class="block text-xs font-bold text-slate-600">Pickup Sector</label>
                        <input id="filter_from" name="from" type="text" value="{{ $filters['from'] ?? '' }}" maxlength="150" placeholder="e.g. DHA, F-10" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label for="filter_to" class="block text-xs font-bold text-slate-600">Destination</label>
                        <input id="filter_to" name="to" type="text" value="{{ $filters['to'] ?? '' }}" maxlength="150" placeholder="Campus gate or city" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label for="filter_ride_type" class="block text-xs font-bold text-slate-600">Ride Type</label>
                        <select id="filter_ride_type" name="ride_type" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                            <option value="">Any type</option>
                            <option value="local" @selected(($filters['ride_type'] ?? '') === 'local')>Local</option>
                            <option value="intercity" @selected(($filters['ride_type'] ?? '') === 'intercity')>Intercity</option>
                        </select>
                    </div>

                    <div>
                        <label for="filter_max_price" class="block text-xs font-bold text-slate-600">Max Fare (PKR)</label>
                        <input id="filter_max_price" name="max_price" type="number" min="0" max="10000" value="{{ $filters['max_price'] ?? '' }}" placeholder="e.g. 400" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label for="filter_seats" class="block text-xs font-bold text-slate-600">Seats Needed</label>
                        <input id="filter_seats" name="seats" type="number" min="1" max="6" value="{{ $filters['seats'] ?? 1 }}" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>
                </div>

                @if (auth()->user()->isFemale())
                    <div class="mt-3 pt-2">
                        <label for="filter_women_only" class="inline-flex items-center gap-2 rounded-xl border border-pink-200 bg-pink-50 px-3 py-1.5 text-xs font-bold text-pink-800 cursor-pointer">
                            <input id="filter_women_only" name="women_only" type="checkbox" value="1" @checked((bool) ($filters['women_only'] ?? false)) class="rounded border-pink-300 text-pink-600 focus:ring-pink-600">
                            <span>Show women-only rides exclusively</span>
                        </label>
                    </div>
                @endif
            </details>
        </form>

        @if ($rides->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700 font-display font-bold text-lg">0</div>
                <p class="mt-3 font-display text-xl font-bold text-slate-900">No rides available right now</p>
                <p class="mt-1 text-sm text-slate-600">Switch to All Upcoming Dates or publish your own route to start sharing seats.</p>
                <div class="mt-5 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('rides.index', ['filtered' => 1]) }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">
                        Browse All Upcoming Dates
                    </a>
                    @if (auth()->user()->isStudent())
                        <a href="{{ route('rides.create') }}" class="btn-shimmer rounded-xl px-5 py-2.5 text-xs font-bold text-white">
                            + Offer a Ride
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($rides as $ride)
                    <x-ride-card :ride="$ride" />
                @endforeach
            </div>

            <div>
                {{ $rides->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
