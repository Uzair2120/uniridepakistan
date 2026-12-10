<x-marketing-layout title="Supported Campuses & Cities — UniRide Pakistan">
    <section class="relative overflow-hidden pt-10 pb-14 sm:pt-16 sm:pb-18">
        <div class="bg-perspective-grid pointer-events-none absolute inset-0"></div>
        <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8 animate-fade-up">
            <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-4 py-1 font-mono text-xs font-bold uppercase tracking-widest text-teal-300">
                Nationwide Campus Directory
            </span>
            <h1 class="mt-4 font-display text-4xl font-bold tracking-tight text-white sm:text-6xl">
                <span class="font-mono" data-counter="{{ count($cities) }}">{{ count($cities) }}</span> Cities &middot; <span class="text-brand-gradient font-mono" data-counter="{{ $totalUniversities }}">{{ $totalUniversities }}</span> Universities
            </h1>
            <p class="mt-4 text-base text-slate-300">
                Filter live across every supported Pakistani province, territory, and HEC university campus.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-24 sm:px-6 lg:px-8" data-campus-directory data-directory-theme="dark">
        <div class="glass-obsidian flex flex-col gap-4 rounded-3xl p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative flex-1">
                <label for="campus_search" class="sr-only">Search city or university</label>
                <input
                    id="campus_search"
                    type="search"
                    data-campus-search
                    placeholder="Type a university or city (e.g. NUST, LUMS, FAST, IBA, Karachi)..."
                    class="block w-full rounded-2xl border border-white/12 bg-slate-950/80 px-4 py-3 text-sm text-white placeholder-slate-400 focus:border-teal-400 focus:outline-none"
                >
            </div>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" data-province-filter="all" class="rounded-xl border border-transparent bg-brand-gradient px-3.5 py-2 text-xs font-bold text-white transition">
                    All ({{ count($cities) }})
                </button>
                @foreach ($provinces as $province)
                    <button type="button" data-province-filter="{{ strtolower($province) }}" class="rounded-xl border border-white/10 bg-white/5 px-3.5 py-2 text-xs font-bold text-slate-300 hover:border-teal-400/40 hover:text-white transition">
                        {{ $province }}
                    </button>
                @endforeach
            </div>
        </div>

        <div data-campus-empty class="glass-obsidian mt-8 hidden rounded-3xl p-12 text-center">
            <p class="font-display text-lg font-bold text-white">No matching city or university found</p>
            <p class="mt-1 text-sm text-slate-400">Try another keyword or reset the province filter.</p>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($cities as $city)
                @php
                    $uniNames = implode(' ', array_map(static fn (array $u): string => $u['name'], $city['universities']));
                @endphp
                <article
                    data-city-card
                    data-province="{{ strtolower($city['province']) }}"
                    data-search-text="{{ $city['name'].' '.$city['province'].' '.$uniNames }}"
                    class="glass-obsidian glass-obsidian-hover flex flex-col justify-between rounded-3xl p-6"
                >
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h2 class="font-display text-xl font-bold text-white">{{ $city['name'] }}</h2>
                                <p class="font-mono text-xs font-semibold text-teal-300">{{ $city['province'] }}</p>
                            </div>
                            <span class="rounded-full border border-white/12 bg-white/5 px-3 py-1 font-mono text-[11px] font-bold text-slate-200">
                                {{ count($city['universities']) }} {{ count($city['universities']) === 1 ? 'campus' : 'campuses' }}
                            </span>
                        </div>

                        <ul class="mt-4 space-y-2 border-t border-white/10 pt-4 text-xs text-slate-300">
                            @foreach ($city['universities'] as $uni)
                                <li class="flex items-start gap-2">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-teal-400"></span>
                                    <span>{{ $uni['name'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-5 border-t border-white/10 pt-3.5">
                        <a href="{{ auth()->check() ? route('rides.index', ['filtered' => 1, 'city_id' => $city['id']]) : route('register') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-teal-300 hover:text-white transition">
                            <span>{{ auth()->check() ? "Explore {$city['name']} rides" : "Join {$city['name']} network" }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-marketing-layout>
