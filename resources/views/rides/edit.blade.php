@use('App\Enums\RideStatus')

<x-app-layout title="Edit Ride - UniRide Pakistan">
    <div class="mx-auto max-w-3xl space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative space-y-1.5">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-0.5 text-xs font-semibold text-teal-300">
                    Schedule Editor
                </span>
                <h1 class="text-2xl font-black tracking-tight sm:text-3xl">Edit Ride</h1>
                <p class="text-sm text-slate-300">
                    Editing {{ $ride->formattedDate() }} at {{ $ride->formattedTime() }}
                    @if ($seriesRides->count() > 1)
                        &middot; Part of a {{ $seriesRides->count() }}-day ride schedule
                    @endif
                </p>
            </div>
        </section>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            @if ($hasAcceptedBookings)
                <div class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3.5 text-sm font-medium text-amber-900">
                    This date already has accepted bookings. Only the price per seat and notes can be modified on this date.
                </div>
            @endif

            <form method="POST" action="{{ route('rides.update', $ride) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-form-field name="from_location" label="From" :required="!$hasAcceptedBookings">
                        <input
                            id="from_location"
                            name="from_location"
                            type="text"
                            value="{{ old('from_location', $ride->from_location) }}"
                            @disabled($hasAcceptedBookings)
                            required
                            maxlength="150"
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 disabled:bg-slate-100 disabled:text-slate-500 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </x-form-field>

                    <x-form-field name="to_location" label="To" :required="!$hasAcceptedBookings">
                        <input
                            id="to_location"
                            name="to_location"
                            type="text"
                            value="{{ old('to_location', $ride->to_location) }}"
                            @disabled($hasAcceptedBookings)
                            required
                            maxlength="150"
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 disabled:bg-slate-100 disabled:text-slate-500 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </x-form-field>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <x-form-field name="ride_type" label="Ride Type" :required="!$hasAcceptedBookings">
                        <select
                            id="ride_type"
                            name="ride_type"
                            @disabled($hasAcceptedBookings)
                            required
                            class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 disabled:bg-slate-100 disabled:text-slate-500 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                            <option value="local" @selected(old('ride_type', $ride->ride_type->value) === 'local')>Local</option>
                            <option value="intercity" @selected(old('ride_type', $ride->ride_type->value) === 'intercity')>Intercity</option>
                        </select>
                    </x-form-field>

                    <x-form-field name="ride_date" label="Date" :required="!$hasAcceptedBookings">
                        <input
                            id="ride_date"
                            name="ride_date"
                            type="date"
                            value="{{ old('ride_date', $ride->ride_date?->format('Y-m-d')) }}"
                            @disabled($hasAcceptedBookings)
                            required
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 disabled:bg-slate-100 disabled:text-slate-500 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </x-form-field>

                    <x-form-field name="ride_time" label="Time" :required="!$hasAcceptedBookings">
                        <input
                            id="ride_time"
                            name="ride_time"
                            type="time"
                            value="{{ old('ride_time', substr((string) $ride->ride_time, 0, 5)) }}"
                            @disabled($hasAcceptedBookings)
                            required
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 disabled:bg-slate-100 disabled:text-slate-500 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </x-form-field>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-form-field name="total_seats" label="Total Seats" :required="!$hasAcceptedBookings">
                        <input
                            id="total_seats"
                            name="total_seats"
                            type="number"
                            min="1"
                            max="6"
                            value="{{ old('total_seats', $ride->total_seats) }}"
                            @disabled($hasAcceptedBookings)
                            required
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 disabled:bg-slate-100 disabled:text-slate-500 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </x-form-field>

                    <x-form-field name="price_per_seat" label="Price per Seat (PKR)" :required="true">
                        <input
                            id="price_per_seat"
                            name="price_per_seat"
                            type="number"
                            min="0"
                            max="10000"
                            value="{{ old('price_per_seat', $ride->price_per_seat) }}"
                            required
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </x-form-field>
                </div>

                @if (auth()->user()->isFemale())
                    <div class="rounded-2xl border border-pink-200 bg-pink-50/60 p-4">
                        <label for="women_only" class="inline-flex items-center gap-2.5 text-sm font-bold text-pink-900 cursor-pointer">
                            <input
                                id="women_only"
                                name="women_only"
                                type="checkbox"
                                value="1"
                                @checked((bool) old('women_only', $ride->women_only))
                                @disabled($hasAcceptedBookings)
                                class="h-4 w-4 rounded border-pink-300 text-pink-600 focus:ring-pink-600"
                            >
                            <span>Women-only ride</span>
                        </label>
                    </div>
                @endif

                <x-form-field name="notes" label="Notes (Optional)">
                    <textarea
                        id="notes"
                        name="notes"
                        rows="3"
                        maxlength="500"
                        class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >{{ old('notes', $ride->notes) }}</textarea>
                </x-form-field>

                @if ($seriesRides->count() > 1)
                    <div class="rounded-2xl border border-teal-200 bg-teal-50/70 p-4">
                        <label for="apply_to_series" class="inline-flex items-center gap-2.5 text-sm font-bold text-teal-950 cursor-pointer">
                            <input
                                id="apply_to_series"
                                name="apply_to_series"
                                type="checkbox"
                                value="1"
                                @checked((bool) old('apply_to_series', true))
                                class="h-4 w-4 rounded border-teal-400 text-teal-600 focus:ring-teal-600"
                            >
                            <span>Apply changes to all upcoming active days in this multi-day ride</span>
                        </label>
                    </div>
                @endif

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-4">
                    <a href="{{ route('rides.show', $ride) }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        Back
                    </a>
                    <button type="submit" class="rounded-xl bg-brand-gradient px-6 py-2.5 text-sm font-bold text-white shadow-sm transition hover:opacity-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs space-y-5 sm:p-8">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Manage Scheduled Days ({{ $seriesRides->count() }})</h2>
                <p class="text-sm text-slate-600">Add extra dates to keep them grouped inside this same ride, or remove individual days.</p>
            </div>

            <form method="POST" action="{{ route('rides.days.store', $ride) }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                @csrf
                <x-form-field name="new_ride_date" label="Add Another Day" :required="true">
                    <input
                        id="new_ride_date"
                        name="new_ride_date"
                        type="date"
                        value="{{ old('new_ride_date', now()->addDay()->toDateString()) }}"
                        required
                        class="block rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                </x-form-field>
                <button type="submit" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-xs transition hover:opacity-95">
                    + Add Day to Ride
                </button>
            </form>

            <div class="divide-y divide-slate-200 overflow-hidden rounded-2xl border border-slate-200">
                @foreach ($seriesRides as $dayRide)
                    <div class="flex flex-wrap items-center justify-between gap-2 bg-white px-4 py-3.5 text-sm">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-bold text-slate-900">{{ $dayRide->ride_date?->format('D, d M Y') }}</span>
                            <x-status-badge :status="$dayRide->status" />
                            <span class="text-xs text-slate-500">
                                {{ $dayRide->available_seats }}/{{ $dayRide->total_seats }} seats &middot;
                                {{ $dayRide->accepted_bookings_count ?? 0 }} accepted
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('rides.show', $dayRide) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                View
                            </a>
                            @if (in_array($dayRide->status, [RideStatus::Open, RideStatus::Full], true))
                                <form method="POST" action="{{ route('rides.cancel', $dayRide) }}" data-confirm="Cancel {{ $dayRide->formattedDate() }}?">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700 hover:bg-red-100">
                                        Remove Day
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-app-layout>
