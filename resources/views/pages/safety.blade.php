<x-marketing-layout title="Trust & Safety — UniRide Pakistan">
    <section class="relative overflow-hidden pt-10 pb-16 sm:pt-16 sm:pb-20">
        <div class="bg-perspective-grid pointer-events-none absolute inset-0"></div>
        <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8 animate-fade-up">
            <span class="inline-flex rounded-full border border-emerald-400/30 bg-emerald-400/10 px-4 py-1 font-mono text-xs font-bold uppercase tracking-widest text-emerald-300">
                Zero-Trust Mobility Security
            </span>
            <h1 class="mt-4 font-display text-4xl font-bold tracking-tight text-white sm:text-6xl">
                Safety engineered into <span class="text-brand-gradient">every request.</span>
            </h1>
            <p class="mt-4 text-base text-slate-300 sm:text-lg">
                Unlike public WhatsApp groups where phone numbers and schedules are exposed to strangers, UniRide enforces cryptographic session security, Women-Only 404 isolation, and accepted-only contact sharing.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-24 sm:px-6 lg:px-8 space-y-14">
        {{-- Interactive Women-Only Shield Simulator --}}
        <div id="women-only" data-reveal data-shield-sim class="glass-obsidian grid grid-cols-1 items-center gap-8 rounded-3xl p-8 sm:p-12 lg:grid-cols-12">
            <div class="space-y-4 lg:col-span-7">
                <span class="inline-flex rounded-full border border-pink-400/35 bg-pink-500/15 px-3 py-1 font-mono text-xs font-bold text-pink-300">Women-Only Isolation</span>
                <h2 class="font-display text-2xl font-bold text-white sm:text-4xl">Server-Level Women-Only 404 Shield</h2>
                <p class="text-sm leading-relaxed text-slate-300">
                    When a female student marks her ride as <strong>Women-only</strong>, visibility is restricted at the Eloquent query, authorization policy, and gender-partitioned cache layer:
                </p>
                <ul class="space-y-2 text-sm text-slate-300">
                    <li class="flex items-center gap-2.5"><span class="h-2 w-2 rounded-full bg-pink-400"></span> Completely excluded from male search queries and cache keys.</li>
                    <li class="flex items-center gap-2.5"><span class="h-2 w-2 rounded-full bg-pink-400"></span> Direct URLs, booking POSTs, and chat endpoints return HTTP <code>404</code> to male accounts.</li>
                    <li class="flex items-center gap-2.5"><span class="h-2 w-2 rounded-full bg-pink-400"></span> Test the live server response simulator on the right:</li>
                </ul>
                <div class="flex flex-wrap gap-2 pt-2">
                    <button type="button" data-shield-mode="female" class="rounded-xl border border-pink-400/50 bg-pink-500/25 px-4 py-2 text-xs font-bold text-pink-200 transition">
                        Simulate Verified Female Student
                    </button>
                    <button type="button" data-shield-mode="male" class="rounded-xl border border-white/10 px-4 py-2 text-xs font-bold text-slate-400 transition">
                        Simulate Male Account Request
                    </button>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div data-shield-view="female" class="rounded-2xl border border-pink-400/35 bg-slate-950/90 p-6 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-emerald-500/20 px-2.5 py-0.5 font-mono text-xs font-bold text-emerald-300">200 OK</span>
                        <span class="rounded-full bg-pink-500/20 px-2.5 py-0.5 text-xs font-bold text-pink-200">Women-only</span>
                    </div>
                    <p class="font-display text-lg font-bold text-white">F-10 Markaz &rarr; NUST H-12 Gate 1</p>
                    <p class="text-xs text-slate-400">09:00 AM &middot; 3 seats &middot; PKR 200/seat &middot; Verified Female Driver</p>
                    <div class="rounded-xl border border-pink-400/20 bg-pink-500/10 p-3 text-xs text-pink-200">
                        Visible &amp; bookable exclusively by verified female peers.
                    </div>
                </div>

                <div data-shield-view="male" class="hidden rounded-2xl border border-red-400/40 bg-slate-950/90 p-6 text-center space-y-2.5">
                    <span class="inline-flex rounded-full bg-red-500/20 px-3 py-1 font-mono text-xs font-bold text-red-300">404 NOT FOUND</span>
                    <p class="font-display text-lg font-bold text-white">Listing Masked at Kernel Level</p>
                    <p class="text-xs text-slate-400">Male accounts cannot view, guess the URL, request seats, or access chat.</p>
                </div>
            </div>
        </div>

        <div id="privacy" class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach ([
                ['tag' => 'IDENTITY', 'title' => 'Globally Unique Student ID', 'desc' => 'Case-insensitive database uniqueness + real inbox email verification stop impersonators and duplicate accounts.'],
                ['tag' => 'CONTACT PRIVACY', 'title' => 'Accepted-Only Phone Numbers', 'desc' => 'Public profiles never expose your email or mobile number. Phone contact unlocks strictly after a booking is Accepted.'],
                ['tag' => 'ISOLATED CHAT', 'title' => '1-on-1 Passenger Threads', 'desc' => 'Every passenger gets a private thread with the driver that automatically closes 48 hours after ride completion.'],
                ['tag' => 'REPUTATION', 'title' => 'Verified Mutual Ratings', 'desc' => 'Only confirmed riders and drivers of a completed trip can submit 1–5 star reviews — zero fake ratings.'],
                ['tag' => 'MODERATION', 'title' => 'Instant Session Kill & Purge', 'desc' => 'Admins can block or permanently delete abusive accounts, immediately invalidating sessions and restoring seats.'],
                ['tag' => 'DEFENSE', 'title' => 'Strict CSP & Rate Limiting', 'desc' => 'Hardened with Content-Security-Policy headers, encrypted sessions, CSRF protection, and endpoint rate limiters.'],
            ] as $item)
                <div data-reveal class="glass-obsidian glass-obsidian-hover rounded-3xl p-7">
                    <span class="font-mono text-[11px] font-bold text-teal-300">{{ $item['tag'] }}</span>
                    <h3 class="mt-2.5 font-display text-lg font-bold text-white">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-marketing-layout>
