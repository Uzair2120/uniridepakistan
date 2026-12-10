<x-marketing-layout title="How It Works — UniRide Pakistan">
    <section class="relative overflow-hidden pt-10 pb-16 sm:pt-16 sm:pb-20">
        <div class="bg-perspective-grid pointer-events-none absolute inset-0"></div>
        <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8 animate-fade-up">
            <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-4 py-1 font-mono text-xs font-bold uppercase tracking-widest text-teal-300">
                How It Works
            </span>
            <h1 class="mt-4 font-display text-4xl font-bold tracking-tight text-white sm:text-6xl">
                Built around your <span class="text-brand-gradient">semester timetable.</span>
            </h1>
            <p class="mt-4 text-base text-slate-300 sm:text-lg">
                Switch effortlessly between offering seats when you bring a car and booking seats when you commute with peers — all from one verified student account.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-20 sm:px-6 lg:px-8" data-tabs data-tabs-theme="dark">
        <div class="flex flex-col items-center space-y-5 text-center" data-reveal>
            <div class="inline-flex rounded-2xl border border-white/12 bg-slate-950/80 p-1.5" role="tablist">
                <button type="button" role="tab" aria-selected="true" data-tab-target="driver" class="rounded-xl bg-brand-gradient px-6 py-2.5 text-xs font-bold text-white shadow-lg transition">
                    For Student Drivers
                </button>
                <button type="button" role="tab" aria-selected="false" data-tab-target="passenger" class="rounded-xl px-6 py-2.5 text-xs font-bold text-slate-400 transition hover:text-white">
                    For Passengers
                </button>
            </div>
        </div>

        <div data-tab-panel="driver" class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="glass-obsidian glass-obsidian-hover rounded-3xl p-7">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-gradient font-mono text-sm font-bold text-white">01</span>
                <h3 class="mt-5 font-display text-xl font-bold text-white">Publish Single or Monthly Series</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">Set pickup landmark, campus gate, departure time, 1–6 seats, and whole-PKR fuel share. Toggle Multi-day to schedule up to 4 weeks at once.</p>
            </div>
            <div class="glass-obsidian glass-obsidian-hover rounded-3xl p-7">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-gradient font-mono text-sm font-bold text-white">02</span>
                <h3 class="mt-5 font-display text-xl font-bold text-white">Vet Peers &amp; Chat 1-on-1</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">Inspect student profiles and star ratings before clicking Accept. Coordinate exact pickup points inside isolated 1-on-1 passenger threads.</p>
            </div>
            <div class="glass-obsidian glass-obsidian-hover rounded-3xl p-7">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-gradient font-mono text-sm font-bold text-white">03</span>
                <h3 class="mt-5 font-display text-xl font-bold text-white">Recover Petrol with 0% Cut</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">Mark trips completed after arrival, settle PKR directly with co-riders with zero platform fee, and build your verified campus rating.</p>
            </div>
        </div>

        <div data-tab-panel="passenger" class="mt-10 hidden grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="glass-obsidian glass-obsidian-hover rounded-3xl p-7">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-500/30 border border-emerald-400/40 font-mono text-sm font-bold text-emerald-200">01</span>
                <h3 class="mt-5 font-display text-xl font-bold text-white">Open Pre-Filtered Campus Feed</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">Your ride feed opens pre-filtered to your university and today's date. Filter by pickup sector, max PKR budget, seats, or women-only shield.</p>
            </div>
            <div class="glass-obsidian glass-obsidian-hover rounded-3xl p-7">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-500/30 border border-emerald-400/40 font-mono text-sm font-bold text-emerald-200">02</span>
                <h3 class="mt-5 font-display text-xl font-bold text-white">Reserve 1–3 Seats &amp; Message</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">Send a booking request in one click and message the driver privately. Once accepted, your seat locks and verified phone numbers unlock.</p>
            </div>
            <div class="glass-obsidian glass-obsidian-hover rounded-3xl p-7">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-500/30 border border-emerald-400/40 font-mono text-sm font-bold text-emerald-200">03</span>
                <h3 class="mt-5 font-display text-xl font-bold text-white">Skip Surge Fares &amp; Review</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">Commute comfortably in AC with fellow university students at a fraction of ride-hailing surge prices, then rate your driver.</p>
            </div>
        </div>
    </section>

    {{-- Interactive PKR Fuel Savings Estimator --}}
    <section id="calculator" class="mx-auto max-w-6xl px-4 pb-24 sm:px-6 lg:px-8">
        <div class="glass-obsidian rounded-3xl p-7 sm:p-12" data-savings-calc data-reveal>
            <div class="text-center max-w-2xl mx-auto">
                <span class="font-mono text-xs font-bold uppercase tracking-widest text-teal-300">Interactive Fuel Estimator</span>
                <h2 class="mt-2 font-display text-3xl font-bold text-white sm:text-4xl">Calculate Your Monthly PKR Commute Savings</h2>
                <p class="mt-2 text-sm text-slate-400">Compare solo driving, ride-hailing apps, and shared campus carpooling in real time.</p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="space-y-6 lg:col-span-7">
                    <div>
                        <div class="flex justify-between text-sm font-bold text-slate-200">
                            <label for="calc_distance">One-Way Distance to Campus</label>
                            <span data-calc-distance-val class="font-mono text-teal-300">18 km</span>
                        </div>
                        <input id="calc_distance" type="range" min="5" max="60" value="18" data-calc-distance class="slider-glow mt-2.5 w-full">
                    </div>

                    <div>
                        <div class="flex justify-between text-sm font-bold text-slate-200">
                            <label for="calc_days">Campus Days per Month</label>
                            <span data-calc-days-val class="font-mono text-teal-300">20 days</span>
                        </div>
                        <input id="calc_days" type="range" min="4" max="26" value="20" data-calc-days class="slider-glow mt-2.5 w-full">
                    </div>

                    <div>
                        <div class="flex justify-between text-sm font-bold text-slate-200">
                            <label for="calc_seats">Co-Riders Sharing the Car</label>
                            <span data-calc-seats-val class="font-mono text-teal-300">3 co-riders</span>
                        </div>
                        <input id="calc_seats" type="range" min="1" max="4" value="3" data-calc-seats class="slider-glow mt-2.5 w-full">
                    </div>
                </div>

                <div class="flex flex-col justify-between rounded-2xl border border-white/12 bg-slate-950/85 p-6 lg:col-span-5 space-y-5">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span>Monthly Cab App Estimate</span>
                            <span data-calc-cab class="font-mono font-bold text-red-300 line-through">PKR 33,120</span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-300">
                            <span>Solo Monthly Petrol</span>
                            <span data-calc-solo class="font-mono font-bold text-white">PKR 17,280</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl border border-teal-400/25 bg-teal-500/10 px-3.5 py-2.5 text-xs">
                            <span class="font-bold text-teal-200">Per-Student Shared Cost</span>
                            <span data-calc-shared class="font-mono text-lg font-bold text-teal-300">PKR 4,320</span>
                        </div>
                        <div class="border-t border-white/10 pt-4">
                            <div class="flex items-center justify-between">
                                <p class="font-mono text-xs uppercase tracking-wider text-emerald-300">Driver Petrol Recovered</p>
                                <span data-calc-co2 class="font-mono text-[11px] text-emerald-300">302 kg CO₂</span>
                            </div>
                            <p data-calc-savings class="mt-1 font-mono text-3xl font-bold text-brand-gradient">PKR 12,960</p>
                        </div>
                    </div>

                    <a href="{{ auth()->check() ? route('rides.create') : route('register') }}" class="btn-shimmer inline-flex items-center justify-center rounded-xl px-5 py-3 text-xs font-bold text-white">
                        {{ auth()->check() ? 'Offer Your First Ride →' : 'Start Saving Today →' }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-marketing-layout>
