@use('App\Enums\BookingStatus')
@use('App\Enums\RideStatus')

<x-app-layout title="My Bookings - UniRide Pakistan">
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-0.5 text-xs font-semibold text-teal-300">
                        Passenger Workspace
                    </span>
                    <h1 class="mt-1.5 text-2xl font-black tracking-tight sm:text-3xl">My Bookings</h1>
                    <p class="mt-1 text-sm text-slate-300">Track seat requests, open private chats with drivers, and view accepted contacts.</p>
                </div>
                <a href="{{ route('rides.index') }}" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-lg">
                    Find More Rides &rarr;
                </a>
            </div>
        </section>

        <div class="flex flex-wrap gap-2">
            @foreach (['all' => 'All Bookings', 'pending' => 'Pending', 'accepted' => 'Accepted', 'rejected' => 'Rejected', 'cancelled' => 'Cancelled'] as $key => $label)
                <a href="{{ route('bookings.mine', $key === 'all' ? [] : ['status' => $key]) }}" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ $statusFilter === $key ? 'bg-slate-900 text-white shadow-xs' : 'bg-white text-slate-700 border border-slate-200 hover:border-teal-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($bookings->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="text-base font-extrabold text-slate-900">No bookings found</p>
                <p class="mt-1 text-sm text-slate-600">Browse available campus rides to reserve your seat.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($bookings as $booking)
                    @php
                        $ride = $booking->ride;
                    @endphp
                    <article class="card-lift rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-status-badge :status="$booking->status" />
                                    <x-status-badge :status="$ride->status" />
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                        {{ $booking->seats }} {{ $booking->seats === 1 ? 'seat' : 'seats' }}
                                    </span>
                                </div>
                                <h2 class="text-lg font-extrabold text-slate-900">
                                    {{ $ride->from_location }} &rarr; {{ $ride->to_location }}
                                </h2>
                                <p class="text-sm text-slate-600">
                                    {{ $ride->formattedDate() }} at {{ $ride->formattedTime() }} &middot;
                                    {{ $ride->university->name }} &middot;
                                    <strong class="text-teal-700">PKR {{ number_format($ride->price_per_seat) }}/seat</strong>
                                </p>
                                <p class="text-xs text-slate-600">
                                    Driver:
                                    <a href="{{ route('users.show', $ride->driver_id) }}" class="font-bold text-teal-700 hover:underline">
                                        {{ $ride->driver->name }}
                                    </a>
                                    @if ($booking->status === BookingStatus::Accepted && $ride->driver->phone)
                                        &middot; Phone: <strong class="text-slate-900">{{ $ride->driver->phone }}</strong>
                                    @endif
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('rides.show', $ride) }}" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                    View Ride
                                </a>

                                @if (in_array($booking->status, [BookingStatus::Pending, BookingStatus::Accepted], true))
                                    <a href="{{ route('rides.chat', ['ride' => $ride, 'booking' => $booking->id]) }}" class="rounded-xl bg-brand-gradient px-3.5 py-2 text-xs font-bold text-white shadow-xs">
                                        Chat with Driver
                                    </a>

                                    @if (!$ride->isPast() && in_array($ride->status, [RideStatus::Open, RideStatus::Full], true))
                                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}" data-confirm="Cancel this booking?">
                                            @csrf
                                            <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-bold text-red-700 hover:bg-red-100">
                                                Cancel
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div>
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
