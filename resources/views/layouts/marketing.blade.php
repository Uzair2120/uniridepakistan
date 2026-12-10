<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'UniRide Pakistan — Campus Mobility OS' }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-aurora-deep font-sans text-white antialiased flex flex-col selection:bg-teal-400 selection:text-slate-950">
    {{-- Floating Glass Capsule Navigation --}}
    <header class="sticky top-0 z-40 px-3 pt-3 sm:px-6 sm:pt-4">
        <nav class="glass-obsidian mx-auto max-w-7xl rounded-2xl px-4 sm:px-6" aria-label="Marketing navigation">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-lg font-extrabold tracking-tight text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-400 rounded-xl">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-brand-gradient text-white shadow-lg shadow-teal-500/30">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2.2-5.2A2 2 0 0014.96 5.5H9.04a2 2 0 00-1.84 1.3L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01m8.99 0h.01"/>
                        </svg>
                    </span>
                    <span class="font-display text-xl">Uni<span class="text-brand-gradient">Ride</span></span>
                    <span class="hidden lg:inline-flex rounded-full border border-emerald-400/30 bg-emerald-400/10 px-2 py-0.5 font-mono text-[10px] font-bold uppercase tracking-wider text-emerald-300">PK &middot; v2</span>
                </a>

                <div class="hidden md:flex md:items-center md:gap-1 rounded-xl border border-white/10 bg-slate-950/50 p-1">
                    @foreach ([
                        ['route' => 'home', 'label' => 'Overview'],
                        ['route' => 'pages.how-it-works', 'label' => 'How It Works'],
                        ['route' => 'pages.safety', 'label' => 'Safety Shield'],
                        ['route' => 'pages.campuses', 'label' => 'Campuses'],
                        ['route' => 'pages.about', 'label' => 'Mission'],
                    ] as $item)
                        <a href="{{ route($item['route']) }}" class="rounded-lg px-3.5 py-1.5 text-xs font-bold transition {{ request()->routeIs($item['route']) ? 'bg-white/12 text-white shadow-xs' : 'text-slate-300 hover:text-white' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

                <div class="hidden md:flex md:items-center md:gap-2.5">
                    <button type="button" data-cmd-open class="inline-flex items-center gap-2 rounded-xl border border-white/12 bg-white/5 px-3 py-1.5 text-xs font-semibold text-slate-300 transition hover:border-teal-400/40 hover:text-white">
                        <svg class="h-3.5 w-3.5 text-teal-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Quick Jump</span>
                        <kbd class="rounded border border-white/15 bg-slate-950/70 px-1.5 py-0.5 font-mono text-[10px] text-slate-400">Ctrl K</kbd>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-shimmer rounded-xl px-4 py-2 text-xs font-bold text-white">
                            Open Workspace &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl px-3.5 py-2 text-xs font-bold text-slate-200 transition hover:bg-white/10 hover:text-white">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="btn-shimmer rounded-xl px-4 py-2 text-xs font-bold text-white">
                            Join Free &rarr;
                        </a>
                    @endauth
                </div>

                <div class="flex items-center gap-2 md:hidden">
                    <button type="button" data-cmd-open aria-label="Search site" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 p-2 text-slate-200">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                    <button type="button" data-nav-toggle data-nav-target="#marketing-mobile-menu" aria-expanded="false" aria-label="Toggle menu" class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 p-2 text-slate-200">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div id="marketing-mobile-menu" data-nav-menu class="hidden border-t border-white/10 py-4 md:hidden">
                <div class="flex flex-col gap-1.5">
                    <a href="{{ route('home') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-200 hover:bg-white/10">Overview</a>
                    <a href="{{ route('pages.how-it-works') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-200 hover:bg-white/10">How It Works</a>
                    <a href="{{ route('pages.safety') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-200 hover:bg-white/10">Safety Shield</a>
                    <a href="{{ route('pages.campuses') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-200 hover:bg-white/10">Campuses</a>
                    <a href="{{ route('pages.about') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-200 hover:bg-white/10">Mission</a>
                    <div class="mt-2 flex flex-col gap-2 border-t border-white/10 pt-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-shimmer rounded-xl px-4 py-2.5 text-center text-sm font-bold text-white">Open Workspace &rarr;</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-xl border border-white/15 px-4 py-2 text-center text-sm font-bold text-white">Sign In</a>
                            <a href="{{ route('register') }}" class="btn-shimmer rounded-xl px-4 py-2.5 text-center text-sm font-bold text-white">Create Student Account</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t border-white/10 bg-obsidian text-slate-400">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-12">
                <div class="space-y-4 md:col-span-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-lg font-extrabold text-white">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-brand-gradient text-xs font-black text-white">U</span>
                        <span class="font-display text-xl">Uni<span class="text-brand-gradient">Ride</span> Pakistan</span>
                    </a>
                    <p class="max-w-sm text-sm leading-relaxed text-slate-400">
                        Pakistan's verified university carpooling operating system — built around semester schedules, women-only privacy shields, 1-on-1 encrypted chats, and zero-commission PKR fuel sharing.
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-1 font-mono text-[11px] text-slate-400">
                        <span class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1">Asia/Karachi</span>
                        <span class="rounded-lg border border-emerald-400/25 bg-emerald-400/10 px-2.5 py-1 text-emerald-300">0% Platform Cut</span>
                        <span class="rounded-lg border border-cyan-400/25 bg-cyan-400/10 px-2.5 py-1 text-cyan-300">Whole PKR</span>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <h3 class="font-display text-xs font-bold uppercase tracking-widest text-white">Product</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('pages.how-it-works') }}" class="hover:text-teal-300 transition">How It Works</a></li>
                        <li><a href="{{ route('pages.how-it-works') }}#calculator" class="hover:text-teal-300 transition">PKR Calculator</a></li>
                        <li><a href="{{ route('pages.campuses') }}" class="hover:text-teal-300 transition">81+ Universities</a></li>
                        <li><a href="{{ route('rides.index') }}" class="hover:text-teal-300 transition">Live Ride Feed</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <h3 class="font-display text-xs font-bold uppercase tracking-widest text-white">Security</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('pages.safety') }}" class="hover:text-teal-300 transition">Student ID Lock</a></li>
                        <li><a href="{{ route('pages.safety') }}#women-only" class="hover:text-teal-300 transition">Women-Only 404</a></li>
                        <li><a href="{{ route('pages.safety') }}#privacy" class="hover:text-teal-300 transition">Phone Masking</a></li>
                        <li><a href="{{ route('pages.about') }}" class="hover:text-teal-300 transition">Our Mission</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h3 class="font-display text-xs font-bold uppercase tracking-widest text-white">Launch Workspace</h3>
                    <p class="mt-4 text-sm text-slate-400">Cut monthly petrol bills by up to 75% with students on your exact campus route.</p>
                    <div class="mt-4 flex flex-col gap-2.5">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-shimmer inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-xs font-bold text-white">Go to Student Dashboard &rarr;</a>
                        @else
                            <a href="{{ route('register') }}" class="btn-shimmer inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-xs font-bold text-white">Create Verified Account &rarr;</a>
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-white/12 bg-white/5 px-4 py-2 text-xs font-bold text-slate-200 hover:bg-white/10">Sign In</a>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6 text-xs text-slate-500">
                <p>&copy; {{ now()->year }} UniRide Pakistan. Engineered for verified university commuters.</p>
                <p class="font-mono">Karachi &middot; Lahore &middot; Islamabad &middot; Peshawar &middot; Quetta &amp; 17+ Cities</p>
            </div>
        </div>
    </footer>

    <x-command-palette />
</body>
</html>
