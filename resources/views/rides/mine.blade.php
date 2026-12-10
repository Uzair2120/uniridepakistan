@use('App\Enums\RideStatus')

<x-app-layout title="My Rides - UniRide Pakistan">
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-0.5 text-xs font-semibold text-teal-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-teal-400 animate-pulse"></span>
                        Driver Workspace
                    </span>
                    <h1 class="text-2xl font-black tracking-tight sm:text-3xl">My Rides</h1>
                    <p class="text-sm text-slate-300">
                        Manage your single and multi-day/monthly schedules, passenger bookings, bulk cancellations, and private 1-on-1 chats.
                    </p>
                </div>
                <a href="{{ route('rides.create') }}" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-teal-500/25 transition hover:opacity-95">
                    + Offer a Ride
                </a>
            </div>
        </section>

        <div class="inline-flex rounded-2xl border border-slate-200 bg-white p-1.5 shadow-xs">
            <a href="{{ route('rides.mine', ['tab' => 'upcoming']) }}" class="rounded-xl px-5 py-2 text-sm font-bold transition {{ $tab === 'upcoming' ? 'bg-brand-gradient text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                Upcoming Schedules
            </a>
            <a href="{{ route('rides.mine', ['tab' => 'past']) }}" class="rounded-xl px-5 py-2 text-sm font-bold transition {{ $tab === 'past' ? 'bg-brand-gradient text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                Past &amp; Cancelled
            </a>
        </div>

        @if ($rideGroups->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="text-lg font-extrabold text-slate-900">No {{ $tab }} rides found</p>
                <p class="mt-1 text-sm text-slate-600">Offer a ride to start sharing campus seats and splitting commute costs with fellow students.</p>
                <div class="mt-5">
                    <a href="{{ route('rides.create') }}" class="inline-flex rounded-xl bg-brand-gradient px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:opacity-95">
                        + Offer Your First Ride
                    </a>
                </div>
            </div>
        @else
            <div data-bulk-container class="space-y-4">
                @if ($tab === 'upcoming')
                    <form id="driver-bulk-cancel-form" method="POST" action="{{ route('rides.bulk-cancel') }}" data-confirm="Cancel all selected rides and their active bookings?" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-3.5 shadow-xs">
                        @csrf
                        <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-slate-800 cursor-pointer">
                            <input type="checkbox" data-select-all class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                            <span>Select all rides</span>
                            <span data-bulk-count class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-bold text-teal-800 border border-teal-200">0 selected</span>
                        </label>
                        <button type="submit" data-bulk-submit disabled class="rounded-xl bg-red-600 px-4 py-2 text-xs font-bold text-white shadow-xs opacity-50 cursor-not-allowed transition hover:bg-red-700">
                            Cancel Selected Rides
                        </button>
                    </form>
                @endif

                @foreach ($rideGroups as $group)
                    @php
                        /** @var \App\Models\Ride $ride */
                        $ride = $group['primary'];
                        $isSeries = $group['is_series'];
                        $groupKey = $ride->series_id ?? 'single-'.$ride->id;
                    @endphp
                    <article class="card-lift rounded-3xl border border-slate-200 bg-white p-6 shadow-xs space-y-5">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="min-w-0 flex-1 space-y-2.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($tab === 'upcoming')
                                        @if ($isSeries)
                                            <input
                                                type="checkbox"
                                                data-bulk-group="{{ $groupKey }}"
                                                aria-label="Select all days for {{ $ride->from_location }} to {{ $ride->to_location }}"
                                                class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-600"
                                            >
                                        @else
                                            <input
                                                type="checkbox"
                                                form="driver-bulk-cancel-form"
                                                name="ride_ids[]"
                                                value="{{ $ride->id }}"
                                                data-bulk-item
                                                aria-label="Select ride {{ $ride->from_location }} to {{ $ride->to_location }}"
                                                class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-600"
                                            >
                                        @endif
                                    @endif
                                    <x-status-badge :status="$ride->status" />
                                    <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 text-xs font-bold text-slate-700">
                                        {{ $ride->ride_type->label() }}
                                    </span>
                                    @if ($isSeries)
                                        <span class="rounded-full border border-teal-200 bg-teal-50 px-3 py-0.5 text-xs font-bold text-teal-800">
                                            Multi-day &middot; {{ $group['days_count'] }} {{ $group['days_count'] === 1 ? 'day' : 'days' }} ({{ implode(', ', $group['weekdays']) }})
                                        </span>
                                    @endif
                                    @if ($ride->women_only)
                                        <span class="rounded-full border border-pink-200 bg-pink-50 px-2.5 py-0.5 text-xs font-bold text-pink-800">Women-only</span>
                                    @endif
                                </div>

                                <div class="flex items-start gap-3 pt-1">
                                    <div class="mt-1 flex flex-col items-center">
                                        <span class="h-2.5 w-2.5 rounded-full bg-teal-500 ring-4 ring-teal-50"></span>
                                        <span class="my-1 h-5 w-0.5 bg-slate-200"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-slate-900 ring-4 ring-slate-100"></span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h2 class="text-lg font-extrabold text-slate-900 break-words">
                                            {{ $ride->from_location }} &rarr; {{ $ride->to_location }}
                                        </h2>
                                        <p class="mt-1 text-sm text-slate-600">
                                            {{ $group['date_range'] }} at <strong class="text-slate-800">{{ $ride->formattedTime() }}</strong> &middot;
                                            {{ $ride->available_seats }}/{{ $ride->total_seats }} seats left{{ $isSeries ? ' (next day)' : '' }} &middot;
                                            <strong class="text-teal-700">{{ $ride->price_per_seat === 0 ? 'Free' : 'PKR '.number_format($ride->price_per_seat) }}</strong>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-3 pt-1 text-xs text-slate-600">
                                    <span class="rounded-xl bg-amber-50/80 border border-amber-200/80 px-2.5 py-1 font-semibold text-amber-900">
                                        Pending requests: <strong>{{ $group['pending_count'] }}</strong>
                                    </span>
                                    <span class="rounded-xl bg-emerald-50/80 border border-emerald-200/80 px-2.5 py-1 font-semibold text-emerald-900">
                                        Accepted bookings: <strong>{{ $group['accepted_count'] }}</strong>
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('rides.show', $ride) }}" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                                    View Details
                                </a>

                                @if (in_array($ride->status, [RideStatus::Open, RideStatus::Full], true))
                                    <a href="{{ route('rides.edit', $ride) }}" class="rounded-xl border border-teal-200 bg-teal-50/60 px-3.5 py-2 text-xs font-bold text-teal-800 transition hover:bg-teal-100">
                                        {{ $isSeries ? 'Edit / Days' : 'Edit / Add Days' }}
                                    </a>

                                    @if (! $isSeries && $ride->canBeCompleted())
                                        <form method="POST" action="{{ route('rides.complete', $ride) }}" data-confirm="Mark this ride as completed?">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-slate-900 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-slate-800">
                                                Complete
                                            </button>
                                        </form>
                                    @endif

                                    @if ($isSeries)
                                        <form method="POST" action="{{ route('rides.cancel-series', $ride) }}" data-confirm="Cancel all {{ $group['days_count'] }} scheduled days in this ride and their active bookings?">
                                            @csrf
                                            <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                                Cancel All Days
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('rides.cancel', $ride) }}" data-confirm="Cancel this ride and all active bookings?">
                                            @csrf
                                            <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                                Cancel
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>

                        @if (! empty($group['passenger_chats']))
                            <div class="border-t border-slate-100 pt-4">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Private 1-on-1 Passenger Chats</p>
                                <div class="mt-2.5 flex flex-wrap gap-2">
                                    @foreach ($group['passenger_chats'] as $chatItem)
                                        <a
                                            href="{{ route('rides.chat', ['ride' => $chatItem['ride_id'], 'booking' => $chatItem['booking_id']]) }}"
                                            class="inline-flex items-center gap-2 rounded-xl border border-teal-200 bg-teal-50/70 px-3.5 py-2 text-xs font-bold text-teal-900 transition hover:bg-teal-100"
                                        >
                                            <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-teal-600 text-[10px] font-black text-white">
                                                {{ strtoupper(substr($chatItem['passenger_name'], 0, 1)) }}
                                            </span>
                                            <span>Chat: {{ $chatItem['passenger_name'] }}</span>
                                            @if ($isSeries)
                                                <span class="text-teal-700">({{ $chatItem['date'] }})</span>
                                            @endif
                                            <x-status-badge :status="$chatItem['status']" />
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($isSeries)
                            <details class="rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                                <summary class="cursor-pointer select-none text-xs font-extrabold text-slate-800 hover:text-teal-700">
                                    Show &amp; manage all {{ $group['days_count'] }} scheduled days
                                </summary>
                                <div class="mt-3 divide-y divide-slate-200 border-t border-slate-200">
                                    @foreach ($group['rides'] as $dayRide)
                                        <div class="flex flex-wrap items-center justify-between gap-2 py-3 text-xs">
                                            <div class="flex flex-wrap items-center gap-2.5">
                                                @if ($tab === 'upcoming' && in_array($dayRide->status, [RideStatus::Open, RideStatus::Full], true))
                                                    <input
                                                        type="checkbox"
                                                        form="driver-bulk-cancel-form"
                                                        name="ride_ids[]"
                                                        value="{{ $dayRide->id }}"
                                                        data-bulk-item
                                                        data-bulk-member="{{ $groupKey }}"
                                                        aria-label="Select {{ $dayRide->formattedDate() }}"
                                                        class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-600"
                                                    >
                                                @endif
                                                <span class="font-bold text-slate-900">
                                                    {{ $dayRide->ride_date?->format('D, d M Y') }}
                                                </span>
                                                <x-status-badge :status="$dayRide->status" />
                                                <span class="text-slate-600">{{ $dayRide->available_seats }}/{{ $dayRide->total_seats }} seats left</span>
                                                @if ($dayRide->bookings->isNotEmpty())
                                                    <span class="font-bold text-teal-700">
                                                        &middot; {{ $dayRide->bookings->count() }} {{ $dayRide->bookings->count() === 1 ? 'passenger' : 'passengers' }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <a href="{{ route('rides.show', $dayRide) }}" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 font-bold text-slate-700 hover:bg-slate-50">
                                                    View
                                                </a>
                                                @if ($dayRide->bookings->isNotEmpty())
                                                    <a href="{{ route('rides.chat', $dayRide) }}" class="rounded-lg border border-teal-300 bg-teal-50 px-2.5 py-1 font-bold text-teal-800 hover:bg-teal-100">
                                                        Chats ({{ $dayRide->bookings->count() }})
                                                    </a>
                                                @endif
                                                @if (in_array($dayRide->status, [RideStatus::Open, RideStatus::Full], true))
                                                    <a href="{{ route('rides.edit', $dayRide) }}" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 font-bold text-slate-700 hover:bg-slate-50">
                                                        Edit
                                                    </a>
                                                    @if ($dayRide->canBeCompleted())
                                                        <form method="POST" action="{{ route('rides.complete', $dayRide) }}" data-confirm="Mark {{ $dayRide->formattedDate() }} ride as completed?">
                                                            @csrf
                                                            <button type="submit" class="rounded-lg bg-slate-900 px-2.5 py-1 font-bold text-white hover:bg-slate-800">
                                                                Complete
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form method="POST" action="{{ route('rides.cancel', $dayRide) }}" data-confirm="Cancel only {{ $dayRide->formattedDate() }}?">
                                                        @csrf
                                                        <button type="submit" class="rounded-lg border border-red-300 bg-red-50 px-2.5 py-1 font-bold text-red-700 hover:bg-red-100">
                                                            Cancel Day
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </details>
                        @endif
                    </article>
                @endforeach
            </div>

            <div>
                {{ $rideGroups->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
