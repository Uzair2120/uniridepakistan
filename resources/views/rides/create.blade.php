@php
    $days = [
        'mon' => 'Mon',
        'tue' => 'Tue',
        'wed' => 'Wed',
        'thu' => 'Thu',
        'fri' => 'Fri',
        'sat' => 'Sat',
        'sun' => 'Sun',
    ];
    $oldDays = old('repeat_days', []);
    $selectedType = old('ride_type', 'local');
@endphp

<x-app-layout title="Offer a Ride - UniRide Pakistan">
    <div class="space-y-6" data-ride-composer>
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative space-y-1.5">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-0.5 font-mono text-xs font-bold text-emerald-300">
                    LIVE RIDE COMPOSER
                </span>
                <h1 class="font-display text-2xl font-bold tracking-tight sm:text-3xl">Offer a Ride</h1>
                <p class="text-sm text-slate-300">
                    Share empty seats for {{ auth()->user()->university?->name ?? 'your university' }} — watch your passenger boarding pass &amp; monthly fuel recovery update live on the right.
                </p>
            </div>
        </section>

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            {{-- Left Column: Interactive Form --}}
            <div class="rounded-3xl border border-slate-200/90 bg-white p-6 shadow-xs sm:p-8 lg:col-span-7">
                <form method="POST" action="{{ route('rides.store') }}" class="space-y-6">
                    @csrf

                    {{-- Visual Ride Type Selector --}}
                    <div class="space-y-2">
                        <span class="block text-sm font-bold text-slate-800">Trip Category <span class="text-red-600">*</span></span>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="choice-pill-card cursor-pointer rounded-2xl border border-slate-200 p-3.5">
                                <input type="radio" name="ride_type" value="local" @checked($selectedType === 'local') class="sr-only">
                                <span class="block font-display text-sm font-bold text-slate-900">Local Commute</span>
                                <span class="mt-0.5 block text-xs text-slate-500">Sector &harr; Campus Gate</span>
                            </label>
                            <label class="choice-pill-card cursor-pointer rounded-2xl border border-slate-200 p-3.5">
                                <input type="radio" name="ride_type" value="intercity" @checked($selectedType === 'intercity') class="sr-only">
                                <span class="block font-display text-sm font-bold text-slate-900">Intercity Trip</span>
                                <span class="mt-0.5 block text-xs text-slate-500">Weekend / Hostel Travel</span>
                            </label>
                        </div>
                        @error('ride_type')
                            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-form-field name="from_location" label="Pickup Location (From)" :required="true">
                            <input
                                id="from_location"
                                name="from_location"
                                type="text"
                                value="{{ old('from_location') }}"
                                required
                                maxlength="150"
                                placeholder="e.g. DHA Phase 5 / Kalma Chowk"
                                class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                            >
                        </x-form-field>

                        <x-form-field name="to_location" label="Drop-off Location (To)" :required="true">
                            <input
                                id="to_location"
                                name="to_location"
                                type="text"
                                value="{{ old('to_location') }}"
                                required
                                maxlength="150"
                                placeholder="e.g. LUMS Main Gate"
                                class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                            >
                        </x-form-field>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-form-field name="ride_date" label="Start Date" :required="true">
                            <input
                                id="ride_date"
                                name="ride_date"
                                type="date"
                                value="{{ old('ride_date', now()->toDateString()) }}"
                                required
                                class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                            >
                        </x-form-field>

                        <x-form-field name="ride_time" label="Departure Time" :required="true" hint="At least 15 mins from now">
                            <input
                                id="ride_time"
                                name="ride_time"
                                type="time"
                                value="{{ old('ride_time') }}"
                                required
                                class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                            >
                        </x-form-field>
                    </div>

                    {{-- Tactile Seat Stepper + PKR Fare Preset Chips --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <x-form-field name="total_seats" label="Available Seats (1–6)" :required="true">
                            <div class="flex items-center gap-2">
                                <button type="button" data-seat-step="-1" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-slate-50 font-mono text-base font-bold text-slate-700 hover:bg-slate-100">-</button>
                                <input
                                    id="total_seats"
                                    name="total_seats"
                                    type="number"
                                    min="1"
                                    max="6"
                                    value="{{ old('total_seats', 3) }}"
                                    required
                                    class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-center font-mono text-sm font-bold text-slate-900 focus:border-teal-600 focus:outline-none"
                                >
                                <button type="button" data-seat-step="1" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-slate-50 font-mono text-base font-bold text-slate-700 hover:bg-slate-100">+</button>
                            </div>
                        </x-form-field>

                        <x-form-field name="price_per_seat" label="Price per Seat (PKR)" :required="true">
                            <input
                                id="price_per_seat"
                                name="price_per_seat"
                                type="number"
                                min="0"
                                max="10000"
                                value="{{ old('price_per_seat', 250) }}"
                                required
                                class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-mono text-sm font-bold text-slate-900 focus:border-teal-600 focus:outline-none"
                            >
                        </x-form-field>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-xs font-bold text-slate-500 mr-1">Quick PKR Presets:</span>
                        @foreach ([0 => 'Free', 150 => '150', 250 => '250', 400 => '400', 800 => '800', 1500 => '1,500'] as $val => $label)
                            <button type="button" data-price-chip="{{ $val }}" class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 font-mono text-xs font-bold text-slate-700 transition hover:border-teal-500 hover:bg-teal-50 hover:text-teal-800">
                                {{ $val === 0 ? $label : 'PKR '.$label }}
                            </button>
                        @endforeach
                    </div>

                    @if (auth()->user()->isFemale())
                        <div class="rounded-2xl border border-pink-200 bg-pink-50/70 p-4">
                            <label for="women_only" class="inline-flex items-center gap-2.5 text-sm font-bold text-pink-900 cursor-pointer">
                                <input id="women_only" name="women_only" type="checkbox" value="1" @checked((bool) old('women_only', false)) class="h-4 w-4 rounded border-pink-300 text-pink-600 focus:ring-pink-600">
                                <span>Enable Women-Only 404 Shield (visible strictly to verified female students)</span>
                            </label>
                        </div>
                    @endif

                    {{-- Multi-day / Monthly Grouped Schedule --}}
                    <div class="rounded-2xl border border-teal-200/90 bg-teal-50/40 p-5 space-y-4">
                        <label for="is_repeat" class="inline-flex items-center gap-2.5 text-sm font-extrabold text-slate-900 cursor-pointer">
                            <input
                                id="is_repeat"
                                name="is_repeat"
                                type="checkbox"
                                value="1"
                                data-repeat-toggle
                                @checked((bool) old('is_repeat', false))
                                class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-600"
                            >
                            <span>Multi-day / Monthly schedule (grouped into one series)</span>
                        </label>

                        <div data-repeat-fields class="hidden space-y-4 border-t border-teal-200/70 pt-4">
                            <div class="space-y-2">
                                <span class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-600">Select Lecture Weekdays (Click to Toggle)</span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($days as $key => $label)
                                        <label class="choice-pill cursor-pointer rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-700">
                                            <input type="checkbox" name="repeat_days[]" value="{{ $key }}" @checked(in_array($key, (array) $oldDays, true)) class="sr-only">
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('repeat_days')
                                    <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <x-form-field name="repeat_weeks" label="Schedule Duration (1 to 4 Weeks)">
                                <select id="repeat_weeks" name="repeat_weeks" class="block w-full max-w-xs rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-900">
                                    @for ($w = 1; $w <= 4; $w++)
                                        <option value="{{ $w }}" @selected((int) old('repeat_weeks', 1) === $w)>
                                            {{ $w === 4 ? '4 weeks (Full Month)' : ($w === 1 ? '1 week' : "{$w} weeks") }}
                                        </option>
                                    @endfor
                                </select>
                            </x-form-field>
                        </div>
                    </div>

                    <x-form-field name="notes" label="Pickup Landmarks & Notes (Optional)" hint="Max 500 characters">
                        <textarea id="notes" name="notes" rows="2" maxlength="500" placeholder="e.g. Leaving right on time from Gate 2 metro bridge, AC on." class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none">{{ old('notes') }}</textarea>
                    </x-form-field>

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-4">
                        <a href="{{ route('rides.mine') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">
                            Cancel
                        </a>
                        <button type="submit" class="btn-shimmer rounded-xl px-7 py-2.5 text-sm font-bold text-white">
                            Publish Ride &rarr;
                        </button>
                    </div>
                </form>
            </div>

            {{-- Right Column: Sticky Live Boarding Pass & Earnings Estimator --}}
            <aside class="lg:sticky lg:top-24 lg:col-span-5 space-y-4">
                <div class="rounded-3xl bg-hero-aurora p-6 text-white shadow-xl space-y-5">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <span class="font-mono text-xs font-bold uppercase tracking-wider text-teal-300">Live Boarding Pass Preview</span>
                        <span data-preview-days-count class="rounded-full bg-white/10 px-2.5 py-0.5 font-mono text-[11px] font-bold text-emerald-300">Single departure</span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="flex flex-col items-center">
                                <span class="h-2.5 w-2.5 rounded-full bg-teal-400"></span>
                                <span class="my-1 h-5 w-0.5 bg-white/20"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                            </div>
                            <div class="min-w-0 flex-1 space-y-1">
                                <p data-preview-from class="truncate font-display text-base font-bold text-white">Pickup Sector / Landmark</p>
                                <p data-preview-to class="truncate text-sm font-medium text-slate-300">University Main Gate</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 rounded-2xl border border-white/10 bg-white/[0.04] p-4">
                        <div>
                            <p class="font-mono text-[10px] uppercase text-slate-400">Seats Offered</p>
                            <p data-preview-seats class="mt-0.5 font-mono text-lg font-bold text-white">3 seats</p>
                        </div>
                        <div>
                            <p class="font-mono text-[10px] uppercase text-slate-400">Per-Seat Share</p>
                            <p data-preview-price class="mt-0.5 font-mono text-lg font-bold text-teal-300">PKR 250</p>
                        </div>
                    </div>

                    <div class="border-t border-white/10 pt-4 space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-300">
                            <span>Full-Car Fuel Recovery / Trip</span>
                            <span data-preview-trip-total class="font-mono font-bold text-white">PKR 750</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-bold uppercase text-emerald-300">Total Schedule Recovery</span>
                            <span data-preview-series-total class="font-mono text-2xl font-bold text-brand-gradient">PKR 750</span>
                        </div>
                        <p class="text-[11px] text-slate-400">100% paid directly by co-riders &middot; PKR 0 commission</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
