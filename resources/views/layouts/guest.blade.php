<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'UniRide Pakistan' }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-aurora-deep font-sans text-slate-900 antialiased flex flex-col selection:bg-teal-400 selection:text-slate-950">
    <header class="px-3 pt-3 sm:px-6 sm:pt-4">
        <div class="glass-obsidian mx-auto flex h-16 max-w-7xl items-center justify-between rounded-2xl px-4 sm:px-6 text-white">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-lg font-extrabold tracking-tight text-white">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-brand-gradient text-sm font-black text-white shadow-lg shadow-teal-500/25">U</span>
                <span class="font-display text-xl">Uni<span class="text-brand-gradient">Ride</span></span>
            </a>

            <div class="hidden sm:flex sm:items-center sm:gap-5 text-xs font-bold text-slate-300">
                <a href="{{ route('pages.how-it-works') }}" class="hover:text-white transition">How It Works</a>
                <a href="{{ route('pages.safety') }}" class="hover:text-white transition">Safety Shield</a>
                <a href="{{ route('pages.campuses') }}" class="hover:text-white transition">81+ Campuses</a>
            </div>

            <div class="flex items-center gap-2 text-xs font-bold">
                @if(!request()->routeIs('login'))
                    <a href="{{ route('login') }}" class="rounded-xl border border-white/15 bg-white/5 px-3.5 py-2 text-white hover:bg-white/10 transition">Log In</a>
                @endif
                @if(!request()->routeIs('register'))
                    <a href="{{ route('register') }}" class="btn-shimmer rounded-xl px-4 py-2 text-white">Register &rarr;</a>
                @endif
            </div>
        </div>
    </header>

    <main class="relative flex-1">
        <div class="bg-perspective-grid pointer-events-none absolute inset-0"></div>
        <div class="relative mx-auto grid min-h-[calc(100vh-8rem)] max-w-7xl grid-cols-1 items-center gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="hidden lg:col-span-5 lg:block text-white space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3.5 py-1 font-mono text-xs font-bold text-emerald-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    VERIFIED CAMPUS NETWORK
                </span>
                <h2 class="font-display text-4xl font-bold leading-tight tracking-tight text-white">
                    Smarter daily university rides across <span class="text-brand-gradient">Pakistan.</span>
                </h2>
                <p class="text-sm leading-relaxed text-slate-300">
                    Connect with verified peers from LUMS, NUST, FAST, IBA, UET &amp; 75+ campuses — share empty seats in whole PKR with 0% commission.
                </p>

                <div class="glass-obsidian rounded-3xl p-5 animate-float-slow space-y-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-mono font-bold text-teal-300">LIVE SERIES &middot; MON/WED/FRI</span>
                        <span class="rounded-full bg-emerald-500/20 px-2.5 py-0.5 font-mono text-[11px] font-bold text-emerald-300">3 seats left</span>
                    </div>
                    <p class="font-display text-base font-bold text-white">DHA Phase 5 &rarr; LUMS Main Gate</p>
                    <p class="font-mono text-xs text-slate-400">08:30 AM &middot; PKR 250/seat &middot; Women-Only Ready</p>
                </div>

                <div class="grid grid-cols-3 gap-3 pt-2 text-center">
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                        <p class="font-mono text-xl font-bold text-teal-300">22+</p>
                        <p class="text-[11px] text-slate-400">Cities</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                        <p class="font-mono text-xl font-bold text-emerald-300">81+</p>
                        <p class="text-[11px] text-slate-400">Campuses</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                        <p class="font-mono text-xl font-bold text-cyan-300">0%</p>
                        <p class="text-[11px] text-slate-400">Platform Fee</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <x-flash-messages />
                {{ $slot }}
            </div>
        </div>
    </main>
</body>
</html>
