<x-marketing-layout title="About UniRide Pakistan">
    <section class="relative overflow-hidden pt-10 pb-16 sm:pt-16 sm:pb-20">
        <div class="bg-perspective-grid pointer-events-none absolute inset-0"></div>
        <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8 animate-fade-up">
            <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-4 py-1 font-mono text-xs font-bold uppercase tracking-widest text-teal-300">
                Our Mission
            </span>
            <h1 class="mt-4 font-display text-4xl font-bold tracking-tight text-white sm:text-6xl">
                Making Pakistani campuses <span class="text-brand-gradient">closer &amp; cleaner.</span>
            </h1>
            <p class="mt-4 text-base text-slate-300 sm:text-lg">
                Every morning, thousands of half-empty student cars drive the exact same sectors while classmates overpay on surge-priced apps. UniRide connects them safely with zero middleman fees.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-24 sm:px-6 lg:px-8 space-y-12">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3" data-reveal>
            <div class="glass-obsidian glass-obsidian-hover rounded-3xl p-8">
                <p class="font-mono text-4xl font-bold text-teal-300">0% Cut</p>
                <h2 class="mt-3 font-display text-lg font-bold text-white">Pure Student Cost-Splitting</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">No platform commission or booking markup — 100% of contributed PKR goes directly toward petrol and tolls.</p>
            </div>
            <div class="glass-obsidian glass-obsidian-hover rounded-3xl p-8">
                <p class="font-mono text-4xl font-bold text-emerald-300">{{ number_format(max(81, $stats['universities_count'])) }}+</p>
                <h2 class="mt-3 font-display text-lg font-bold text-white">Nationwide Campus Graph</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">Connecting public &amp; private universities across Punjab, Sindh, KPK, Balochistan, ICT, AJK, and Gilgit-Baltistan.</p>
            </div>
            <div class="glass-obsidian glass-obsidian-hover rounded-3xl p-8">
                <p class="font-mono text-4xl font-bold text-cyan-300">PKR Native</p>
                <h2 class="mt-3 font-display text-lg font-bold text-white">Engineered for Local Reality</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">Built natively for Asia/Karachi timetables, 03XX/+923XX mobile formats, women-only privacy norms, and hostel weekends.</p>
            </div>
        </div>

        <div data-reveal class="glass-obsidian rounded-3xl p-8 sm:p-12 space-y-5">
            <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">Why UniRide Replaces Campus WhatsApp Groups</h2>
            <p class="text-sm leading-relaxed text-slate-300">
                Informal campus carpooling typically happens inside chaotic WhatsApp groups where ride posts vanish in minutes, mobile numbers are exposed to hundreds of strangers, and recurring Mon/Wed/Fri schedules have to be spammed every night.
            </p>
            <p class="text-sm leading-relaxed text-slate-300">
                UniRide transforms student commuting into a structured mobility operating system: searchable routes, grouped full-month schedules, 1-on-1 private chat per passenger, globally unique Student IDs, and strict Women-Only 404 isolation.
            </p>
            <div class="pt-3">
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn-shimmer inline-flex items-center gap-2 rounded-2xl px-7 py-3.5 text-sm font-bold text-white">
                    <span>{{ auth()->check() ? 'Return to Dashboard' : 'Create Your Student Account' }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </section>
</x-marketing-layout>
