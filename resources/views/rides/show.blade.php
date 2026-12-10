@use('App\Enums\BookingStatus')
@use('App\Enums\RideStatus')

<x-app-layout title="Ride Details - UniRide Pakistan">
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative flex flex-wrap items-start justify-between gap-6">
                <div class="min-w-0 flex-1 space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status-badge :status="$ride->status" />
                        <span class="inline-flex items-center rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-0.5 text-xs font-bold text-teal-300">
                            {{ $ride->ride_type->label() }}
                        </span>
                        @if ($ride->women_only)
                            <span class="inline-flex items-center rounded-full border border-pink-400/40 bg-pink-500/20 px-3 py-0.5 text-xs font-bold text-pink-200">
                                Women-only
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl font-black tracking-tight break-words sm:text-3xl">
                        {{ $ride->from_location }} &rarr; {{ $ride->to_location }}
                    </h1>
                    <p class="text-sm text-slate-300">
                        {{ $ride->university->name }} &middot; {{ $ride->university->city->name }}
                    </p>
                </div>

                <div class="rounded-2xl border border-white/15 bg-white/10 px-5 py-3.5 text-right backdrop-blur-md">
                    <p class="text-2xl font-black text-teal-300 sm:text-3xl">
                        {{ $ride->price_per_seat === 0 ? 'Free' : 'PKR '.number_format($ride->price_per_seat) }}
                    </p>
                    <p class="text-xs font-medium text-slate-300">per seat &middot; 0% fee</p>
                </div>
            </div>
        </section>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-7">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Departure Schedule</p>
                    <p class="mt-1.5 text-base font-extrabold text-slate-900">{{ $ride->formattedDate() }}</p>
                    <p class="text-sm font-semibold text-teal-700">at {{ $ride->formattedTime() }}</p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Seat Availability</p>
                    <p class="mt-1.5 text-base font-extrabold text-slate-900">{{ $ride->available_seats }} of {{ $ride->total_seats }} available</p>
                    <p class="text-xs text-slate-500">Verified campus co-riders</p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Student Driver</p>
                    <div class="mt-1.5 flex flex-wrap items-center gap-2">
                        <a href="{{ route('users.show', $ride->driver_id) }}" class="text-base font-extrabold text-teal-700 hover:underline">
                            {{ $ride->driver->name }}
                        </a>
                        <x-rating-stars :rating="$ride->driver->reviews_received_avg_rating ?? 0" :count="$ride->driver->reviews_received_count ?? 0" />
                    </div>
                    @if ($ride->driver->vehicle_details)
                        <p class="mt-1 text-xs text-slate-600">Vehicle: <strong class="text-slate-800">{{ $ride->driver->vehicle_details }}</strong></p>
                    @endif
                    @if ($canSeeDriverPhone && $ride->driver->phone)
                        <p class="mt-1 text-xs font-bold text-emerald-700">Phone: {{ $ride->driver->phone }}</p>
                    @endif
                </div>
            </div>

            @if ($ride->notes)
                <div class="mt-5 rounded-2xl border border-slate-200/80 bg-slate-50 p-4 text-sm text-slate-700">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Driver Notes &amp; Pickup Landmarks</p>
                    <p class="mt-1.5 whitespace-pre-wrap leading-relaxed text-slate-800">{{ $ride->notes }}</p>
                </div>
            @endif

            <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                @if ($canAccessChat)
                    @if ($isDriver)
                        <a href="{{ route('rides.chat', $ride) }}" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:opacity-95">
                            Passenger Chats ({{ $pendingBookings->count() + $acceptedBookings->count() }})
                        </a>
                    @elseif ($viewerBooking !== null)
                        <a href="{{ route('rides.chat', ['ride' => $ride, 'booking' => $viewerBooking->id]) }}" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:opacity-95">
                            Chat with Driver
                        </a>
                    @endif
                @endif

                @if ($isDriver && in_array($ride->status, [RideStatus::Open, RideStatus::Full], true))
                    <a href="{{ route('rides.edit', $ride) }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        Edit / Manage Days
                    </a>

                    @if ($ride->canBeCompleted())
                        <form method="POST" action="{{ route('rides.complete', $ride) }}" data-confirm="Mark this ride as completed? Pending bookings will be cancelled.">
                            @csrf
                            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                                Mark Completed
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('rides.cancel', $ride) }}" data-confirm="Cancel this ride and all active bookings?">
                        @csrf
                        <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-bold text-red-700 transition hover:bg-red-100">
                            Cancel {{ $seriesRides->count() > 1 ? 'This Day' : 'Ride' }}
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if ($seriesRides->count() > 1)
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold text-slate-900">
                        Scheduled Days in This Multi-Day Ride ({{ $seriesRides->count() }})
                    </h2>
                    <span class="text-xs font-medium text-slate-500">Select any date to inspect or book that day</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($seriesRides as $dayRide)
                        @php
                            $isCurrent = $dayRide->id === $ride->id;
                        @endphp
                        <a
                            href="{{ route('rides.show', $dayRide) }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-2 text-xs font-bold transition {{ $isCurrent ? 'border-teal-600 bg-brand-gradient text-white shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-teal-400 hover:bg-white' }}"
                        >
                            <span>{{ $dayRide->ride_date?->format('D, d M') }}</span>
                            <span class="{{ $isCurrent ? 'text-teal-100' : 'text-slate-500' }}">
                                ({{ $dayRide->status === RideStatus::Open ? $dayRide->available_seats.' left' : $dayRide->status->label() }})
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if (auth()->user()->isStudent() && !$isDriver)
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-7">
                <h2 class="text-lg font-extrabold text-slate-900">Your Seat Booking</h2>

                @if ($viewerBooking !== null && $viewerBooking->status !== BookingStatus::Cancelled)
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                        <div class="space-y-1.5 text-sm text-slate-700">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-800">Status:</span>
                                <x-status-badge :status="$viewerBooking->status" />
                            </div>
                            <p>Seats requested: <strong>{{ $viewerBooking->seats }}</strong></p>
                            @if ($viewerBooking->status === BookingStatus::Accepted && $ride->driver->phone)
                                <p class="text-emerald-800">Driver Phone: <strong>{{ $ride->driver->phone }}</strong></p>
                            @endif
                        </div>

                        @if (in_array($viewerBooking->status, [BookingStatus::Pending, BookingStatus::Accepted], true) && !$ride->isPast() && in_array($ride->status, [RideStatus::Open, RideStatus::Full], true))
                            <form method="POST" action="{{ route('bookings.cancel', $viewerBooking) }}" data-confirm="Cancel your booking on this ride?">
                                @csrf
                                <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-sm font-bold text-red-700 transition hover:bg-red-100">
                                    Cancel Booking
                                </button>
                            </form>
                        @endif
                    </div>

                    @if ($ride->status === RideStatus::Completed && $viewerBooking->status === BookingStatus::Accepted && !in_array($ride->driver_id, $existingRevieweeIds, true))
                        <form method="POST" action="{{ route('reviews.store', $ride) }}" class="mt-6 space-y-4 border-t border-slate-100 pt-5">
                            @csrf
                            <input type="hidden" name="reviewee_id" value="{{ $ride->driver_id }}">
                            <h3 class="text-base font-extrabold text-slate-900">Rate Driver ({{ $ride->driver->name }})</h3>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <x-form-field name="rating" label="Rating (1 to 5)" :required="true">
                                    <select id="rating" name="rating" required class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm">
                                        @for ($r = 5; $r >= 1; $r--)
                                            <option value="{{ $r }}" @selected((int) old('rating', 5) === $r)>{{ $r }} {{ $r === 1 ? 'Star' : 'Stars' }}</option>
                                        @endfor
                                    </select>
                                </x-form-field>
                                <div class="sm:col-span-2">
                                    <x-form-field name="comment" label="Comment (Optional)">
                                        <input id="comment" name="comment" type="text" maxlength="500" value="{{ old('comment') }}" placeholder="Punctual, clean ride, smooth coordination..." class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                                    </x-form-field>
                                </div>
                            </div>
                            <button type="submit" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:opacity-95">
                                Submit Review
                            </button>
                        </form>
                    @endif
                @elseif ($ride->status === RideStatus::Open && !$ride->isPast())
                    <form method="POST" action="{{ route('bookings.store', $ride) }}" class="mt-4 flex flex-wrap items-end gap-4">
                        @csrf
                        <x-form-field name="seats" label="Seats to Request (1 to 3)" :required="true">
                            <input
                                id="seats"
                                name="seats"
                                type="number"
                                min="1"
                                max="{{ min(3, $ride->available_seats) }}"
                                value="{{ old('seats', 1) }}"
                                required
                                class="block w-36 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                            >
                        </x-form-field>
                        <button type="submit" class="rounded-xl bg-brand-gradient px-6 py-2.5 text-sm font-bold text-white shadow-sm transition hover:opacity-95">
                            Request Seat
                        </button>
                    </form>
                @else
                    <p class="mt-2 text-sm text-slate-600">This ride is currently not accepting new bookings.</p>
                @endif
            </section>
        @endif

        @if ($isDriver)
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs space-y-6 sm:p-7">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Booking Requests</h2>
                    <p class="text-xs text-slate-500">Review incoming passenger seat requests or open a private chat before accepting.</p>
                </div>

                @if ($pendingBookings->isEmpty())
                    <p class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 p-4 text-sm text-slate-600">No pending booking requests right now.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($pendingBookings as $booking)
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50/40 p-4">
                                <div>
                                    <a href="{{ route('users.show', $booking->passenger_id) }}" class="text-sm font-extrabold text-slate-900 hover:text-teal-700">
                                        {{ $booking->passenger->name }}
                                    </a>
                                    <p class="text-xs text-slate-600">Requested <strong>{{ $booking->seats }}</strong> {{ $booking->seats === 1 ? 'seat' : 'seats' }}</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('rides.chat', ['ride' => $ride, 'booking' => $booking->id]) }}" class="rounded-xl border border-teal-300 bg-teal-50 px-3.5 py-1.5 text-xs font-bold text-teal-800 hover:bg-teal-100">
                                        Chat
                                    </a>
                                    <form method="POST" action="{{ route('bookings.accept', $booking) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl bg-brand-gradient px-4 py-1.5 text-xs font-bold text-white shadow-xs hover:opacity-95">
                                            Accept
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('bookings.reject', $booking) }}" data-confirm="Reject this booking request?">
                                        @csrf
                                        <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-1.5 text-xs font-bold text-red-700 hover:bg-red-100">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="border-t border-slate-100 pt-5">
                    <h3 class="text-base font-extrabold text-slate-900">Accepted Passengers</h3>
                    @if ($acceptedBookings->isEmpty())
                        <p class="mt-2 text-sm text-slate-600">No accepted passengers yet.</p>
                    @else
                        <div class="mt-3 space-y-3">
                            @foreach ($acceptedBookings as $booking)
                                <div class="rounded-2xl border border-slate-200 p-4 space-y-3">
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <div>
                                            <a href="{{ route('users.show', $booking->passenger_id) }}" class="text-sm font-extrabold text-slate-900 hover:text-teal-700">
                                                {{ $booking->passenger->name }}
                                            </a>
                                            <p class="text-xs text-slate-600">
                                                {{ $booking->seats }} {{ $booking->seats === 1 ? 'seat' : 'seats' }}
                                                @if ($booking->passenger->phone)
                                                    &middot; Phone: <strong class="text-emerald-800">{{ $booking->passenger->phone }}</strong>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('rides.chat', ['ride' => $ride, 'booking' => $booking->id]) }}" class="rounded-xl border border-teal-300 bg-teal-50 px-3.5 py-1.5 text-xs font-bold text-teal-800 hover:bg-teal-100">
                                                Chat
                                            </a>
                                            <x-status-badge :status="$booking->status" />
                                        </div>
                                    </div>

                                    @if ($ride->status === RideStatus::Completed && !in_array($booking->passenger_id, $existingRevieweeIds, true))
                                        <form method="POST" action="{{ route('reviews.store', $ride) }}" class="grid grid-cols-1 gap-3 border-t border-slate-100 pt-3 sm:grid-cols-4 sm:items-end">
                                            @csrf
                                            <input type="hidden" name="reviewee_id" value="{{ $booking->passenger_id }}">
                                            <div>
                                                <label for="rating_{{ $booking->passenger_id }}" class="block text-xs font-bold text-slate-700">Rating</label>
                                                <select id="rating_{{ $booking->passenger_id }}" name="rating" required class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                                                    @for ($r = 5; $r >= 1; $r--)
                                                        <option value="{{ $r }}">{{ $r }} Stars</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="sm:col-span-2">
                                                <label for="comment_{{ $booking->passenger_id }}" class="block text-xs font-bold text-slate-700">Comment (Optional)</label>
                                                <input id="comment_{{ $booking->passenger_id }}" name="comment" type="text" maxlength="500" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                            </div>
                                            <button type="submit" class="rounded-xl bg-brand-gradient px-3.5 py-2 text-sm font-bold text-white hover:opacity-95">
                                                Rate Passenger
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
