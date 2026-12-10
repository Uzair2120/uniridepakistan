<x-marketing-layout title="UniRide Pakistan — Smart University Carpooling OS">
    {{-- =====================================================================
         SECTION 1: CINEMATIC HERO + LIVE SVG RADAR MAP + INSTANT ROUTE BAR
         ===================================================================== --}}
    <section class="relative overflow-hidden pt-8 pb-20 sm:pt-14 sm:pb-28">
        <div class="bg-perspective-grid pointer-events-none absolute inset-0"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                {{-- Hero Copy --}}
                <div class="space-y-7 lg:col-span-7 animate-fade-up">
                    <div class="inline-flex flex-wrap items-center gap-2.5 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-4 py-1.5 text-xs font-bold text-emerald-300">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                        </span>
                        <span>Pakistan's #1 Verified University Commute Network</span>
                        <span class="rounded-full bg-white/10 px-2 py-0.5 font-mono text-[10px] text-teal-200">0% FEE</span>
                    </div>

                    <h1 class="font-display text-4xl font-bold tracking-tight text-white sm:text-6xl lg:text-[4.1rem] lg:leading-[1.04]">
                        Turn empty campus seats into <span class="text-brand-gradient">shared savings.</span>
                    </h1>

                    <p class="max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        Stop burning <span class="font-mono font-semibold text-white">PKR 22,000+/month</span> driving solo or battling surge-priced cabs. UniRide pairs verified students from the same university with grouped monthly schedules, 1-on-1 encrypted chats, and strict women-only safety shields.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-shimmer inline-flex items-center gap-2.5 rounded-2xl px-7 py-4 text-sm font-bold text-white">
                                <span>Launch Student Dashboard</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="{{ route('rides.index') }}" class="inline-flex items-center gap-2 rounded-2xl border border-white/15 bg-white/5 px-6 py-4 text-sm font-bold text-white backdrop-blur-md transition hover:border-teal-400/40 hover:bg-white/10">
                                <span>Explore Live Rides</span>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn-shimmer inline-flex items-center gap-2.5 rounded-2xl px-7 py-4 text-sm font-bold text-white">
                                <span>Start Riding Free</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="#interactive-os" class="inline-flex items-center gap-2 rounded-2xl border border-white/15 bg-white/5 px-6 py-4 text-sm font-bold text-white backdrop-blur-md transition hover:border-teal-400/40 hover:bg-white/10">
                                <span>Try Interactive Demo</span>
                                <span class="text-teal-300">&darr;</span>
                            </a>
                        @endauth
                    </div>

                    {{-- Live Telemetry KPI Strip --}}
                    <div class="grid grid-cols-2 gap-4 border-t border-white/10 pt-7 sm:grid-cols-4">
                        <div class="rounded-2xl border border-white/8 bg-white/[0.03] p-3.5">
                            <p class="font-mono text-2xl font-bold text-white sm:text-3xl" data-counter="{{ max(22, $stats['cities_count']) }}">{{ number_format(max(22, $stats['cities_count'])) }}</p>
                            <p class="mt-0.5 text-xs font-medium text-slate-400">Pakistani Cities</p>
                        </div>
                        <div class="rounded-2xl border border-white/8 bg-white/[0.03] p-3.5">
                            <p class="font-mono text-2xl font-bold text-teal-300 sm:text-3xl" data-counter="{{ max(81, $stats['universities_count']) }}">{{ number_format(max(81, $stats['universities_count'])) }}</p>
                            <p class="mt-0.5 text-xs font-medium text-slate-400">HEC Campuses</p>
                        </div>
                        <div class="rounded-2xl border border-white/8 bg-white/[0.03] p-3.5">
                            <p class="font-mono text-2xl font-bold text-emerald-300 sm:text-3xl" data-counter="75" data-counter-suffix="%">75%</p>
                            <p class="mt-0.5 text-xs font-medium text-slate-400">Max Fuel Saved</p>
                        </div>
                        <div class="rounded-2xl border border-white/8 bg-white/[0.03] p-3.5">
                            <p class="font-mono text-2xl font-bold text-cyan-300 sm:text-3xl">PKR 0</p>
                            <p class="mt-0.5 text-xs font-medium text-slate-400">Platform Fee</p>
                        </div>
                    </div>
                </div>

                {{-- Custom Animated Campus Mobility Radar & Telemetry Stack --}}
                <div class="relative lg:col-span-5">
                    <div class="glass-obsidian relative overflow-hidden rounded-3xl p-6">
                        <div class="flex items-center justify-between border-b border-white/10 pb-4">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span class="font-mono text-xs font-bold uppercase tracking-wider text-teal-300">Live Corridor Radar</span>
                            </div>
                            <span class="rounded-full border border-white/10 bg-slate-950/70 px-2.5 py-0.5 font-mono text-[11px] text-slate-300">08:15 PKT &middot; Morning Wave</span>
                        </div>

                        {{-- Animated Vector Campus Highway Radar SVG --}}
                        <div class="relative my-4 overflow-hidden rounded-2xl border border-white/10 bg-slate-950/80 p-3">
                            <svg class="h-56 w-full" viewBox="0 0 420 220" fill="none" aria-label="Animated campus route map">
                                {{-- Concentric Radar Rings --}}
                                <circle cx="210" cy="110" r="95" stroke="rgba(45,212,191,0.10)" stroke-width="1"/>
                                <circle cx="210" cy="110" r="62" stroke="rgba(45,212,191,0.14)" stroke-width="1"/>
                                <circle cx="210" cy="110" r="28" stroke="rgba(45,212,191,0.20)" stroke-width="1"/>

                                {{-- Rotating Radar Sweep Line --}}
                                <g class="animate-radar-spin">
                                    <line x1="210" y1="110" x2="210" y2="15" stroke="rgba(52,211,153,0.45)" stroke-width="1.5"/>
                                </g>

                                {{-- Curved Highway Routes --}}
                                <path d="M 38 176 Q 130 150 210 110 T 376 48" stroke="rgba(255,255,255,0.12)" stroke-width="3" stroke-linecap="round"/>
                                <path d="M 38 176 Q 130 150 210 110 T 376 48" stroke="#2dd4bf" stroke-width="2.5" stroke-linecap="round" class="animate-route-dash"/>

                                <path d="M 52 52 Q 145 65 210 110 T 365 172" stroke="rgba(255,255,255,0.10)" stroke-width="3" stroke-linecap="round"/>
                                <path d="M 52 52 Q 145 65 210 110 T 365 172" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round" class="animate-route-dash"/>

                                {{-- Origin Node 1: DHA --}}
                                <circle cx="38" cy="176" r="6" fill="#10b981"/>
                                <circle cx="38" cy="176" r="12" stroke="#10b981" stroke-opacity="0.4" stroke-width="2"/>
                                <text x="22" y="200" fill="#cbd5e1" font-size="10" font-family="monospace">DHA Ph-5</text>

                                {{-- Origin Node 2: F-10 --}}
                                <circle cx="52" cy="52" r="5" fill="#38bdf8"/>
                                <text x="30" y="38" fill="#cbd5e1" font-size="10" font-family="monospace">F-10 Markaz</text>

                                {{-- Central Campus Hub --}}
                                <circle cx="210" cy="110" r="9" fill="#0d9488"/>
                                <circle cx="210" cy="110" r="17" stroke="#2dd4bf" stroke-opacity="0.55" stroke-width="2"/>
                                <text x="174" y="138" fill="#5eead4" font-size="10" font-weight="bold" font-family="monospace">CAMPUS HUB</text>

                                {{-- Destination 1: LUMS --}}
                                <circle cx="376" cy="48" r="6" fill="#34d399"/>
                                <text x="336" y="34" fill="#ecfdf5" font-size="10" font-weight="bold" font-family="monospace">LUMS Gate</text>

                                {{-- Destination 2: NUST --}}
                                <circle cx="365" cy="172" r="6" fill="#f472b6"/>
                                <text x="322" y="196" fill="#fbcfe8" font-size="10" font-weight="bold" font-family="monospace">NUST H-12</text>
                            </svg>
                        </div>

                        {{-- Live Floating Boarding Pass Card Inside Radar --}}
                        <div class="rounded-2xl border border-white/12 bg-white/[0.05] p-4 animate-float-slow">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-bold text-emerald-300">
                                    Monthly Series &middot; Mon/Wed/Fri
                                </span>
                                <span class="font-mono text-base font-bold text-teal-300">PKR 250<span class="text-[11px] font-normal text-slate-400">/seat</span></span>
                            </div>
                            <p class="mt-2.5 font-display text-sm font-bold text-white">DHA Phase 5 &rarr; LUMS Main In-Gate</p>
                            <div class="mt-3 flex items-center justify-between border-t border-white/10 pt-2.5 text-xs">
                                <span class="text-slate-300">Hamza Tariq &middot; <strong class="text-amber-300">4.9 &#9733;</strong> &middot; Honda City</span>
                                <span class="rounded-lg bg-teal-500/20 px-2.5 py-1 font-mono text-[11px] font-bold text-teal-200">2/3 Seats Open</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- INSTANT INTERACTIVE ROUTE FINDER BAR --}}
            <div class="mt-12" data-reveal>
                <form method="GET" action="{{ auth()->check() ? route('rides.index') : route('register') }}" data-no-disable="true" class="glass-obsidian rounded-3xl p-4 sm:p-5">
                    @auth
                        <input type="hidden" name="filtered" value="1">
                    @endauth
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2 px-1">
                        <span class="font-mono text-xs font-bold uppercase tracking-wider text-teal-300">
                            &#9889; Instant Campus Route Explorer
                        </span>
                        <span class="text-xs text-slate-400">Select your city &amp; university to inspect live departures</span>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
                        <div class="lg:col-span-3">
                            <label for="hero_city_id" class="sr-only">City</label>
                            <select
                                id="hero_city_id"
                                name="city_id"
                                data-city-select
                                data-university-target="hero_university_id"
                                data-universities-url-template="/cities/__CITY__/universities"
                                class="block w-full rounded-2xl border border-white/12 bg-slate-950/80 px-4 py-3 text-sm font-medium text-white focus:border-teal-400 focus:outline-none"
                            >
                                <option value="">Select City (22+ Cities)</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city['id'] }}">{{ $city['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="lg:col-span-4">
                            <label for="hero_university_id" class="sr-only">University</label>
                            <select
                                id="hero_university_id"
                                name="university_id"
                                data-allow-empty="true"
                                data-empty-label="All Campuses in City"
                                class="block w-full rounded-2xl border border-white/12 bg-slate-950/80 px-4 py-3 text-sm font-medium text-white focus:border-teal-400 focus:outline-none"
                            >
                                <option value="">Select University (81+ Campuses)</option>
                            </select>
                        </div>

                        <div class="lg:col-span-3">
                            <label for="hero_date" class="sr-only">Date</label>
                            <input
                                id="hero_date"
                                name="date"
                                type="date"
                                value="{{ now()->toDateString() }}"
                                class="block w-full rounded-2xl border border-white/12 bg-slate-950/80 px-4 py-3 text-sm font-medium text-white focus:border-teal-400 focus:outline-none"
                            >
                        </div>

                        <div class="lg:col-span-2">
                            <button type="submit" class="btn-shimmer flex h-full w-full items-center justify-center gap-2 rounded-2xl px-5 py-3 text-sm font-bold text-white">
                                <span>{{ auth()->check() ? 'Find Rides' : 'Find Seats' }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         SECTION 2: DUAL-DIRECTION INFINITE CAMPUS & STUDENT REVIEW MARQUEE
         ===================================================================== --}}
    <section class="overflow-hidden border-y border-white/10 bg-slate-950/70 py-6 space-y-4">
        <div class="animate-marquee flex items-center gap-8 text-xs font-bold uppercase tracking-widest text-slate-300">
            @foreach ([
                'NUST H-12 Islamabad', 'LUMS DHA Lahore', 'FAST NUCES', 'IBA Karachi', 'UET Lahore', 'NED University',
                'COMSATS Campuses', 'Quaid-i-Azam University', 'Aga Khan University', 'GIKI / KPK Network',
                'Habib University', 'BZU Multan', 'BUITEMS Quetta', 'KKU Gilgit',
                'NUST H-12 Islamabad', 'LUMS DHA Lahore', 'FAST NUCES', 'IBA Karachi', 'UET Lahore', 'NED University',
                'COMSATS Campuses', 'Quaid-i-Azam University', 'Aga Khan University', 'GIKI / KPK Network',
                'Habib University', 'BZU Multan', 'BUITEMS Quetta', 'KKU Gilgit',
            ] as $uniName)
                <span class="inline-flex items-center gap-2.5 rounded-full border border-white/10 bg-white/[0.04] px-4 py-1.5 whitespace-nowrap">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                    {{ $uniName }}
                </span>
            @endforeach
        </div>

        <div class="animate-marquee-reverse flex items-center gap-5 text-xs text-slate-300">
            @foreach ([
                ['quote' => 'Recovered PKR 14,400/month driving from Bahria to NUST!', 'who' => 'Zainab A. · CS \'26 · 5.0 ★'],
                ['quote' => 'Grouped monthly series schedules my entire Mon/Wed/Fri semester in 20 seconds.', 'who' => 'Bilal K. · LUMS · 4.9 ★'],
                ['quote' => 'Women-Only 404 shield gave my family total peace of mind for daily morning classes.', 'who' => 'Mahnoor S. · IBA Karachi · 5.0 ★'],
                ['quote' => '1-on-1 private passenger threads beat chaotic 500-member WhatsApp groups.', 'who' => 'Usman R. · FAST Lahore · 4.8 ★'],
                ['quote' => 'Recovered PKR 14,400/month driving from Bahria to NUST!', 'who' => 'Zainab A. · CS \'26 · 5.0 ★'],
                ['quote' => 'Grouped monthly series schedules my entire Mon/Wed/F semester in 20 seconds.', 'who' => 'Bilal K. · LUMS · 4.9 ★'],
                ['quote' => 'Women-Only 404 shield gave my family total peace of mind for daily morning classes.', 'who' => 'Mahnoor S. · IBA Karachi · 5.0 ★'],
                ['quote' => '1-on-1 private passenger threads beat chaotic 500-member WhatsApp groups.', 'who' => 'Usman R. · FAST Lahore · 4.8 ★'],
            ] as $story)
                <div class="inline-flex items-center gap-3 rounded-2xl border border-white/8 bg-white/[0.03] px-4 py-2 whitespace-nowrap">
                    <span class="text-slate-200">"{{ $story['quote'] }}"</span>
                    <span class="font-mono text-[11px] font-bold text-teal-300">&mdash; {{ $story['who'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         SECTION 3: INTERACTIVE 4-TAB PRODUCT OS SIMULATOR
         ===================================================================== --}}
    <section id="interactive-os" class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8" data-tabs data-tabs-theme="dark">
        <div class="mx-auto max-w-3xl text-center" data-reveal>
            <span class="font-mono text-xs font-bold uppercase tracking-widest text-teal-300">Interactive Product Tour</span>
            <h2 class="mt-2 font-display text-3xl font-bold text-white sm:text-5xl">
                Experience the <span class="text-brand-gradient">UniRide OS</span> live.
            </h2>
            <p class="mt-3 text-base text-slate-400">
                Click through our four core systems below — every widget is interactive right here on the page.
            </p>

            <div class="mt-7 inline-flex flex-wrap justify-center gap-1.5 rounded-2xl border border-white/12 bg-slate-950/80 p-1.5" role="tablist">
                <button type="button" role="tab" aria-selected="true" data-tab-target="sim-monthly" class="rounded-xl bg-brand-gradient px-4 py-2.5 text-xs font-bold text-white shadow-lg transition">
                    1. Monthly Schedule Engine
                </button>
                <button type="button" role="tab" aria-selected="false" data-tab-target="sim-shield" class="rounded-xl px-4 py-2.5 text-xs font-bold text-slate-400 transition hover:text-white">
                    2. Women-Only 404 Shield
                </button>
                <button type="button" role="tab" aria-selected="false" data-tab-target="sim-chat" class="rounded-xl px-4 py-2.5 text-xs font-bold text-slate-400 transition hover:text-white">
                    3. 1-on-1 Encrypted Chat
                </button>
                <button type="button" role="tab" aria-selected="false" data-tab-target="sim-calc" class="rounded-xl px-4 py-2.5 text-xs font-bold text-slate-400 transition hover:text-white">
                    4. PKR Savings Simulator
                </button>
            </div>
        </div>

        <div class="mt-10">
            {{-- Panel 1: Monthly Schedule Engine --}}
            <div data-tab-panel="sim-monthly" class="glass-obsidian grid grid-cols-1 items-center gap-8 rounded-3xl p-7 sm:p-10 lg:grid-cols-12">
                <div class="space-y-4 lg:col-span-6">
                    <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-1 font-mono text-xs font-bold text-teal-300">GROUPED SERIES ENGINE</span>
                    <h3 class="font-display text-2xl font-bold text-white sm:text-3xl">Schedule your whole month as one unified ride.</h3>
                    <p class="text-sm leading-relaxed text-slate-300">
                        Why post 16 separate rides every month? Pick your lecture weekdays (try toggling the pills on the right!), select 1–4 weeks, and manage the entire semester block from a single card: edit all upcoming days at once, add makeup-lecture days, or bulk-cancel exam holidays in two clicks.
                    </p>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-400"></span> Grouped into a single card on <strong>My Rides</strong></li>
                        <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-400"></span> Multi-select checkboxes for instant bulk cancellation</li>
                        <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-400"></span> Passengers can inspect &amp; book individual dates</li>
                    </ul>
                </div>

                <div class="rounded-2xl border border-white/12 bg-slate-950/80 p-6 space-y-5 lg:col-span-6">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs font-bold text-slate-300">INTERACTIVE WEEKDAY PICKER</span>
                        <span class="rounded-full bg-teal-500/20 px-2.5 py-0.5 font-mono text-xs font-bold text-teal-300">4 Weeks (Full Month)</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['Mon' => true, 'Tue' => false, 'Wed' => true, 'Thu' => false, 'Fri' => true, 'Sat' => false] as $d => $checked)
                            <label class="choice-pill cursor-pointer rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-xs font-bold text-slate-300">
                                <input type="checkbox" class="sr-only" @checked($checked)>
                                <span>{{ $d }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-4 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-white">Gulberg III &rarr; FAST Lahore</span>
                            <span class="rounded-full border border-teal-400/30 bg-teal-400/15 px-2.5 py-0.5 font-mono text-[11px] text-teal-200">Multi-day &middot; 12 days</span>
                        </div>
                        <p class="text-xs text-slate-400">08:00 AM &middot; 3 seats/day &middot; One-click series edit &amp; bulk cancel ready</p>
                    </div>
                </div>
            </div>

            {{-- Panel 2: Interactive Women-Only 404 Shield Simulator --}}
            <div data-tab-panel="sim-shield" class="hidden glass-obsidian grid grid-cols-1 items-center gap-8 rounded-3xl p-7 sm:p-10 lg:grid-cols-12" data-shield-sim>
                <div class="space-y-4 lg:col-span-6">
                    <span class="inline-flex rounded-full border border-pink-400/30 bg-pink-500/15 px-3 py-1 font-mono text-xs font-bold text-pink-300">SERVER-LEVEL ISOLATION</span>
                    <h3 class="font-display text-2xl font-bold text-white sm:text-3xl">Women-Only rides return HTTP 404 to male accounts.</h3>
                    <p class="text-sm leading-relaxed text-slate-300">
                        Not a superficial UI badge. Toggle between viewer identities on the right to see how UniRide isolates women-only listings across database queries, gender-partitioned cache keys, direct URLs, booking POSTs, and chat endpoints.
                    </p>
                    <div class="flex flex-wrap gap-2 pt-2">
                        <button type="button" data-shield-mode="female" class="rounded-xl border border-pink-400/50 bg-pink-500/25 px-4 py-2 text-xs font-bold text-pink-200 transition">
                            View as Verified Female Student
                        </button>
                        <button type="button" data-shield-mode="male" class="rounded-xl border border-white/10 px-4 py-2 text-xs font-bold text-slate-400 transition">
                            View as Male Account
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div data-shield-view="female" class="rounded-2xl border border-pink-400/35 bg-slate-950/85 p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-emerald-500/20 px-3 py-0.5 font-mono text-xs font-bold text-emerald-300">HTTP 200 OK &middot; AUTHORIZED</span>
                            <span class="rounded-full bg-pink-500/20 px-3 py-0.5 text-xs font-bold text-pink-200">Women-only</span>
                        </div>
                        <p class="font-display text-lg font-bold text-white">F-11 Markaz &rarr; NUST Gate 1</p>
                        <p class="text-xs text-slate-300">Driver: Ayesha Malik (4.9 &#9733;) &middot; 08:30 AM &middot; PKR 200/seat</p>
                        <div class="rounded-xl border border-pink-400/20 bg-pink-500/10 p-3 text-xs text-pink-200">
                            Seat booking &amp; 1-on-1 private chat unlocked for verified female co-riders.
                        </div>
                    </div>

                    <div data-shield-view="male" class="hidden rounded-2xl border border-red-400/40 bg-slate-950/90 p-6 text-center space-y-3">
                        <span class="inline-flex rounded-full bg-red-500/20 px-3 py-1 font-mono text-xs font-bold text-red-300">HTTP 404 NOT FOUND</span>
                        <p class="font-display text-xl font-bold text-white">Ride Completely Invisible</p>
                        <p class="text-xs leading-relaxed text-slate-400">
                            Excluded from search feeds, cache buckets, and direct <code>/rides/{id}</code> links so male accounts cannot even detect that the listing exists.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Panel 3: 1-on-1 Encrypted Chat --}}
            <div data-tab-panel="sim-chat" class="hidden glass-obsidian grid grid-cols-1 items-center gap-8 rounded-3xl p-7 sm:p-10 lg:grid-cols-12">
                <div class="space-y-4 lg:col-span-6">
                    <span class="inline-flex rounded-full border border-cyan-400/30 bg-cyan-400/10 px-3 py-1 font-mono text-xs font-bold text-cyan-300">PRIVATE 1-ON-1 THREADS</span>
                    <h3 class="font-display text-2xl font-bold text-white sm:text-3xl">Separate private chat per passenger — zero phone leaks.</h3>
                    <p class="text-sm leading-relaxed text-slate-300">
                        Even if 4 passengers book seats on the same ride, each student gets their own isolated 1-on-1 real-time thread with the driver. Mobile numbers remain hidden until the driver explicitly clicks <strong>Accept</strong>.
                    </p>
                </div>

                <div class="rounded-2xl border border-white/12 bg-slate-950/85 p-5 space-y-3 lg:col-span-6">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3 text-xs">
                        <span class="font-bold text-white">Thread: Sara Ahmed &harr; Driver</span>
                        <span class="rounded-full bg-emerald-500/20 px-2.5 py-0.5 font-mono text-[11px] text-emerald-300">Accepted &middot; Phone Unlocked</span>
                    </div>
                    <div class="space-y-2.5 text-xs">
                        <div class="max-w-[80%] rounded-2xl rounded-bl-sm border border-white/10 bg-white/5 px-3.5 py-2.5 text-slate-200">
                            Assalam-o-Alaikum! Main Kalma Chowk metro station ke paas 8:15 AM ready milungi.
                        </div>
                        <div class="ml-auto max-w-[80%] rounded-2xl rounded-br-sm bg-brand-gradient px-3.5 py-2.5 text-white">
                            Walaikum Assalam! Done, silver Cultus hai — 2 mins away.
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel 4: Live PKR Savings Simulator --}}
            <div data-tab-panel="sim-calc" class="hidden glass-obsidian rounded-3xl p-7 sm:p-10" data-savings-calc>
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                    <div class="space-y-6 lg:col-span-7">
                        <div>
                            <span class="font-mono text-xs font-bold uppercase tracking-wider text-teal-300">LIVE PKR FUEL RECOVERY</span>
                            <h3 class="mt-1 font-display text-2xl font-bold text-white">Drag the sliders to calculate your monthly savings</h3>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm font-bold text-slate-200">
                                <label for="home_calc_distance">One-Way Campus Distance</label>
                                <span data-calc-distance-val class="font-mono text-teal-300">18 km</span>
                            </div>
                            <input id="home_calc_distance" type="range" min="5" max="60" value="18" data-calc-distance class="slider-glow mt-2.5 w-full">
                        </div>

                        <div>
                            <div class="flex justify-between text-sm font-bold text-slate-200">
                                <label for="home_calc_days">Lecture Days per Month</label>
                                <span data-calc-days-val class="font-mono text-teal-300">20 days</span>
                            </div>
                            <input id="home_calc_days" type="range" min="4" max="26" value="20" data-calc-days class="slider-glow mt-2.5 w-full">
                        </div>

                        <div>
                            <div class="flex justify-between text-sm font-bold text-slate-200">
                                <label for="home_calc_seats">Verified Co-Riders Sharing Car</label>
                                <span data-calc-seats-val class="font-mono text-teal-300">3 co-riders</span>
                            </div>
                            <input id="home_calc_seats" type="range" min="1" max="4" value="3" data-calc-seats class="slider-glow mt-2.5 w-full">
                        </div>
                    </div>

                    <div class="flex flex-col justify-between rounded-2xl border border-white/12 bg-slate-950/85 p-6 lg:col-span-5 space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl border border-white/8 bg-white/[0.03] p-3">
                                <p class="text-[11px] text-slate-400">Ride-Hailing Apps</p>
                                <p data-calc-cab class="mt-1 font-mono text-base font-bold text-red-300 line-through">PKR 33,120</p>
                            </div>
                            <div class="rounded-xl border border-white/8 bg-white/[0.03] p-3">
                                <p class="text-[11px] text-slate-400">Solo Car Petrol</p>
                                <p data-calc-solo class="mt-1 font-mono text-base font-bold text-slate-200">PKR 17,280</p>
                            </div>
                        </div>

                        <div class="rounded-xl border border-teal-400/25 bg-teal-500/10 p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-teal-200">Per-Student Shared Cost</span>
                                <span data-calc-co2 class="rounded-full bg-emerald-500/20 px-2 py-0.5 font-mono text-[10px] font-bold text-emerald-300">302 kg CO₂</span>
                            </div>
                            <p data-calc-shared class="mt-1 font-mono text-2xl font-bold text-white">PKR 4,320</p>
                        </div>

                        <div class="border-t border-white/10 pt-3">
                            <p class="font-mono text-xs uppercase tracking-wider text-emerald-300">Monthly Petrol Recovered by Driver</p>
                            <p data-calc-savings class="font-mono text-3xl font-bold text-brand-gradient">PKR 12,960</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         SECTION 4: LUMINOUS BENTO ARCHITECTURE GRID
         ===================================================================== --}}
    <section class="mx-auto max-w-7xl px-4 pb-24 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <div data-reveal class="glass-obsidian glass-obsidian-hover rounded-3xl p-8 md:col-span-2">
                <span class="font-mono text-xs font-bold text-teal-300">01 // UNIQUE STUDENT ID LOCK</span>
                <h3 class="mt-3 font-display text-2xl font-bold text-white">Zero duplicate roll numbers. Real Gmail / Campus verification.</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">
                    Every account is bound to a globally unique normalized Student ID and a live SMTP-verified inbox link — preventing banned users from re-registering with the same roll number and keeping campus communities authentic.
                </p>
            </div>

            <div data-reveal class="glass-obsidian glass-obsidian-hover reveal-delay-1 rounded-3xl p-8">
                <span class="font-mono text-xs font-bold text-emerald-300">02 // INTERCITY + LOCAL</span>
                <h3 class="mt-3 font-display text-xl font-bold text-white">Daily Gates &amp; Hostel Weekends</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">
                    Filter seamlessly between daily morning/evening sector rides and Friday/Sunday intercity trips (Lahore &harr; Islamabad, Peshawar &harr; Abbottabad).
                </p>
            </div>

            <div data-reveal class="glass-obsidian glass-obsidian-hover rounded-3xl p-8">
                <span class="font-mono text-xs font-bold text-cyan-300">03 // ROW-LEVEL SEAT LOCK</span>
                <h3 class="mt-3 font-display text-xl font-bold text-white">Zero Overbooking Race Conditions</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">
                    Database-level <code>lockForUpdate()</code> seat allocation guarantees accurate seat counts even during 8 AM campus rush hour.
                </p>
            </div>

            <div data-reveal class="glass-obsidian glass-obsidian-hover reveal-delay-1 rounded-3xl p-8 md:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="max-w-xl">
                        <span class="font-mono text-xs font-bold text-amber-300">04 // FULL ADMIN MODERATION SUITE</span>
                        <h3 class="mt-3 font-display text-2xl font-bold text-white">Incident resolution, bulk ride cancellation &amp; permanent account deletion.</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-300">
                            Dedicated Trust &amp; Safety console lets admins audit student reports, bulk-cancel problematic rides, block sessions instantaneously, or permanently purge abusive accounts while restoring booked seats cleanly.
                        </p>
                    </div>
                    <a href="{{ route('pages.safety') }}" class="rounded-2xl border border-white/15 bg-white/5 px-5 py-3 text-xs font-bold text-white transition hover:border-teal-400/50 hover:bg-white/10">
                        Inspect Safety Specs &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         SECTION 5: LAUNCHPAD CTA
         ===================================================================== --}}
    <section class="mx-auto max-w-6xl px-4 pb-24 sm:px-6 lg:px-8" data-reveal>
        <div class="glass-obsidian relative overflow-hidden rounded-3xl p-10 text-center sm:p-16">
            <div class="bg-perspective-grid pointer-events-none absolute inset-0"></div>
            <div class="relative mx-auto max-w-2xl space-y-6">
                <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-3.5 py-1 font-mono text-xs font-bold text-teal-300">
                    READY IN 90 SECONDS
                </span>
                <h2 class="font-display text-3xl font-bold text-white sm:text-5xl">
                    Upgrade your campus commute starting tomorrow morning.
                </h2>
                <p class="text-sm text-slate-300 sm:text-base">
                    Join verified peers from your university — offer empty seats or book a comfortable ride in whole PKR with zero platform commission.
                </p>
                <div class="flex flex-wrap justify-center gap-3.5 pt-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-shimmer rounded-2xl px-8 py-4 text-sm font-bold text-white">
                            Open Your Dashboard &rarr;
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-shimmer rounded-2xl px-8 py-4 text-sm font-bold text-white">
                            Create Verified Student Account &rarr;
                        </a>
                    @endauth
                    <a href="{{ route('pages.campuses') }}" class="rounded-2xl border border-white/15 bg-white/5 px-7 py-4 text-sm font-bold text-white transition hover:bg-white/10">
                        Explore 81+ Campuses
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-marketing-layout>
