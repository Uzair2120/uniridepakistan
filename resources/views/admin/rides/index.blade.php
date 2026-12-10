@use('App\Enums\RideStatus')

<x-app-layout title="Manage Rides - Admin - UniRide Pakistan">
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative space-y-1.5">
                <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-0.5 text-xs font-bold text-teal-300">
                    Ride Supervision
                </span>
                <h1 class="text-2xl font-black tracking-tight sm:text-3xl">Manage Rides</h1>
                <p class="text-sm text-slate-300">Inspect rides across all universities and cancel single or multiple problematic listings at once.</p>
            </div>
        </section>

        @include('admin._nav')

        <form method="GET" action="{{ route('admin.rides.index') }}" data-no-disable="true" class="grid grid-cols-1 gap-3 rounded-3xl border border-slate-200 bg-white p-5 shadow-xs sm:grid-cols-5 sm:items-end">
            <div>
                <label for="admin_ride_q" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Search</label>
                <input id="admin_ride_q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Route or driver" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
            </div>
            <div>
                <label for="admin_ride_city" class="block text-xs font-bold uppercase tracking-wider text-slate-600">City</label>
                <select id="admin_ride_city" name="city_id" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                    <option value="">All cities</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city->id }}" @selected((string) ($filters['city_id'] ?? '') === (string) $city->id)>{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="admin_ride_date" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Date</label>
                <input id="admin_ride_date" name="date" type="date" value="{{ $filters['date'] ?? '' }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
            </div>
            <div>
                <label for="admin_ride_status" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Status</label>
                <select id="admin_ride_status" name="status" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                    <option value="">All statuses</option>
                    @foreach (RideStatus::cases() as $case)
                        <option value="{{ $case->value }}" @selected(($filters['status'] ?? '') === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:opacity-95">Filter</button>
        </form>

        @if ($rides->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm font-medium text-slate-600">
                No rides match your filters.
            </div>
        @else
            <div data-bulk-container class="space-y-4">
                <form id="admin-bulk-cancel-form" method="POST" action="{{ route('admin.rides.bulk-cancel') }}" data-confirm="Cancel all selected rides and their active bookings?" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-3.5 shadow-xs">
                    @csrf
                    <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-slate-800 cursor-pointer">
                        <input type="checkbox" data-select-all class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                        <span>Select all cancellable rides on this page</span>
                        <span data-bulk-count class="rounded-full bg-teal-50 border border-teal-200 px-2.5 py-0.5 text-xs font-bold text-teal-800">0 selected</span>
                    </label>
                    <button type="submit" data-bulk-submit disabled class="rounded-xl bg-red-600 px-4 py-2 text-xs font-bold text-white opacity-50 cursor-not-allowed transition hover:bg-red-700">
                        Cancel Selected Rides
                    </button>
                </form>

                <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-white shadow-xs">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50/90 text-xs font-bold uppercase tracking-wider text-slate-600">
                            <tr>
                                <th class="w-12 px-5 py-3.5"><span class="sr-only">Select</span></th>
                                <th class="px-5 py-3.5">Route</th>
                                <th class="px-5 py-3.5">Driver</th>
                                <th class="px-5 py-3.5">Schedule</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($rides as $ride)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-4">
                                        @if (in_array($ride->status, [RideStatus::Open, RideStatus::Full], true))
                                            <input
                                                type="checkbox"
                                                form="admin-bulk-cancel-form"
                                                name="ride_ids[]"
                                                value="{{ $ride->id }}"
                                                data-bulk-item
                                                aria-label="Select ride {{ $ride->id }}"
                                                class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-600"
                                            >
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <a href="{{ route('rides.show', $ride) }}" class="font-extrabold text-slate-900 hover:text-teal-700">
                                            {{ $ride->from_location }} &rarr; {{ $ride->to_location }}
                                        </a>
                                        <p class="text-xs text-slate-500">{{ $ride->university->name }} ({{ $ride->university->city->name }})</p>
                                    </td>
                                    <td class="px-5 py-4 font-semibold text-slate-700">{{ $ride->driver->name }}</td>
                                    <td class="px-5 py-4 text-slate-700">
                                        <span class="font-semibold">{{ $ride->formattedDate() }}</span><br>
                                        <span class="text-xs text-slate-500">{{ $ride->formattedTime() }} &middot; PKR {{ number_format($ride->price_per_seat) }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <x-status-badge :status="$ride->status" />
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        @if (in_array($ride->status, [RideStatus::Open, RideStatus::Full], true))
                                            <form method="POST" action="{{ route('admin.rides.cancel', $ride) }}" data-confirm="Cancel this ride and all active bookings?">
                                                @csrf
                                                <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-1.5 text-xs font-bold text-red-700 hover:bg-red-100">
                                                    Cancel Ride
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $rides->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
