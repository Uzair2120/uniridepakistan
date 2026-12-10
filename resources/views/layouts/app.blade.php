<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'UniRide Pakistan — Workspace' }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-subtle-grid font-sans text-slate-900 antialiased selection:bg-teal-500 selection:text-white">
    {{-- Mobile Sidebar Backdrop --}}
    <div data-sidebar-backdrop class="fixed inset-0 z-40 hidden bg-slate-950/70 backdrop-blur-xs lg:hidden"></div>

    {{-- Obsidian Left SaaS Navigation Rail --}}
    <aside
        data-sidebar-panel
        aria-label="Workspace sidebar"
        class="fixed inset-y-0 left-0 z-50 flex w-68 -translate-x-full flex-col border-r border-slate-800/90 bg-obsidian text-white transition-transform duration-300 ease-out lg:translate-x-0"
    >
        {{-- Brand Header --}}
        <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-brand-gradient text-white shadow-lg shadow-teal-500/25">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2.2-5.2A2 2 0 0014.96 5.5H9.04a2 2 0 00-1.84 1.3L5 12v5zm0 0v2m14-2v2"/>
                    </svg>
                </span>
                <div>
                    <span class="font-display text-lg font-bold tracking-tight text-white">Uni<span class="text-brand-gradient">Ride</span></span>
                    <span class="ml-1 rounded-md border border-teal-400/30 bg-teal-400/10 px-1.5 py-0.5 font-mono text-[10px] font-bold text-teal-300">OS</span>
                </div>
            </a>

            <button type="button" data-sidebar-close aria-label="Close sidebar" class="rounded-lg border border-white/10 p-1.5 text-slate-400 hover:text-white lg:hidden">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        @auth
            {{-- Primary Quick CTA --}}
            <div class="p-4">
                @if(auth()->user()->isStudent())
                    <a href="{{ route('rides.create') }}" class="btn-shimmer flex w-full items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-bold text-white">
                        <span class="text-base leading-none">+</span>
                        <span>Offer a Campus Ride</span>
                    </a>
                @else
                    <a href="{{ route('admin.reports.index') }}" class="btn-shimmer flex w-full items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-bold text-white">
                        <span>Safety Reports ({{ $navBadges['open_reports'] ?? 0 }})</span>
                    </a>
                @endif
            </div>

            {{-- Scrollable Navigation Groups --}}
            <nav class="flex-1 overflow-y-auto px-3 py-1 space-y-6" aria-label="Main navigation">
                @if(auth()->user()->isStudent())
                    <div class="space-y-1">
                        <p class="px-3 font-mono text-[10px] font-bold uppercase tracking-widest text-slate-500">Commute Workspace</p>

                        <a href="{{ route('dashboard') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-white/12 text-white shadow-xs' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-4.5 w-4.5 {{ request()->routeIs('dashboard') ? 'text-teal-400' : 'text-slate-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span>Dashboard</span>
                            </span>
                        </a>

                        <a href="{{ route('rides.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('rides.index') ? 'bg-white/12 text-white shadow-xs' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-4.5 w-4.5 {{ request()->routeIs('rides.index') ? 'text-teal-400' : 'text-slate-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span>Find Rides</span>
                            </span>
                            <span class="rounded-full bg-emerald-500/20 px-2 py-0.5 font-mono text-[10px] font-bold text-emerald-300">LIVE</span>
                        </a>

                        <a href="{{ route('rides.mine') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('rides.mine') ? 'bg-white/12 text-white shadow-xs' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-4.5 w-4.5 {{ request()->routeIs('rides.mine') ? 'text-teal-400' : 'text-slate-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>My Rides</span>
                            </span>
                            @if(($navBadges['pending_requests'] ?? 0) > 0)
                                <span class="rounded-full bg-amber-500/25 border border-amber-400/40 px-2 py-0.5 font-mono text-[10px] font-bold text-amber-300">
                                    {{ $navBadges['pending_requests'] }} req
                                </span>
                            @endif
                        </a>

                        <a href="{{ route('bookings.mine') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('bookings.mine') ? 'bg-white/12 text-white shadow-xs' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-4.5 w-4.5 {{ request()->routeIs('bookings.mine') ? 'text-teal-400' : 'text-slate-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                </svg>
                                <span>My Bookings</span>
                            </span>
                            @if(($navBadges['active_bookings'] ?? 0) > 0)
                                <span class="rounded-full bg-teal-500/20 px-2 py-0.5 font-mono text-[10px] font-bold text-teal-300">
                                    {{ $navBadges['active_bookings'] }}
                                </span>
                            @endif
                        </a>
                    </div>
                @endif

                @if(auth()->user()->isAdmin())
                    <div class="space-y-1">
                        <p class="px-3 font-mono text-[10px] font-bold uppercase tracking-widest text-slate-500">Admin Console</p>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-white/12 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span>Overview</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.users.*') ? 'bg-white/12 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span>Users &amp; Bans</span>
                        </a>
                        <a href="{{ route('admin.rides.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.rides.*') ? 'bg-white/12 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span>Moderate Rides</span>
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.reports.*') ? 'bg-white/12 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span>Safety Reports</span>
                            @if(($navBadges['open_reports'] ?? 0) > 0)
                                <span class="rounded-full bg-amber-500/25 px-2 py-0.5 font-mono text-[10px] font-bold text-amber-300">{{ $navBadges['open_reports'] }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.cities.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.cities.*') ? 'bg-white/12 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span>Cities</span>
                        </a>
                        <a href="{{ route('admin.universities.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.universities.*') ? 'bg-white/12 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                            <span>Universities</span>
                        </a>
                    </div>
                @endif

                <div class="space-y-1">
                    <p class="px-3 font-mono text-[10px] font-bold uppercase tracking-widest text-slate-500">Account &amp; Network</p>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('profile.*') ? 'bg-white/12 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-4.5 w-4.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Profile &amp; Vehicle</span>
                    </a>
                    <a href="{{ route('users.show', auth()->id()) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('users.show') ? 'bg-white/12 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-4.5 w-4.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        <span>Public Reputation</span>
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-400 transition hover:bg-white/5 hover:text-white">
                        <svg class="h-4.5 w-4.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/>
                        </svg>
                        <span>Public Website</span>
                    </a>
                </div>
            </nav>

            {{-- Docked User Card --}}
            <div class="border-t border-white/10 p-4 space-y-3">
                <div class="flex items-center gap-3 rounded-2xl border border-white/8 bg-white/[0.04] p-3">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-gradient font-display text-sm font-bold text-white">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-[11px] text-teal-300">{{ $navUniversityName ?? 'Verified Member' }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/[0.03] px-3 py-2 text-xs font-bold text-slate-300 transition hover:border-red-400/40 hover:bg-red-500/15 hover:text-red-200">
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        @endauth
    </aside>

    {{-- Main Workspace Column --}}
    <div class="flex min-h-screen flex-col lg:pl-68">
        {{-- Sticky Glass Command Topbar --}}
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur-xl">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" data-sidebar-open aria-label="Open navigation menu" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white p-2 text-slate-700 shadow-2xs hover:bg-slate-50 lg:hidden">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <button type="button" data-cmd-open class="flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-slate-50/90 px-3.5 py-2 text-xs font-medium text-slate-500 transition hover:border-teal-400 hover:bg-white sm:w-80">
                        <svg class="h-4 w-4 text-teal-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span class="flex-1 text-left truncate">Search rides, pages, settings...</span>
                        <kbd class="hidden sm:inline-block rounded-md border border-slate-200 bg-white px-1.5 py-0.5 font-mono text-[10px] font-bold text-slate-500">Ctrl K</kbd>
                    </button>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="hidden md:inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 font-mono text-[11px] font-bold text-emerald-800">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        0% Fee &middot; PKR
                    </span>
                    <a href="{{ route('pages.how-it-works') }}#calculator" class="hidden sm:inline-flex rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:border-teal-300 hover:text-teal-800">
                        Fuel Calculator
                    </a>
                    @auth
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-800 shadow-2xs transition hover:border-teal-300">
                            <span class="inline-flex h-5 w-5 items-center justify-center rounded-md bg-brand-gradient text-[10px] font-black text-white">
                                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden sm:inline max-w-28 truncate">{{ auth()->user()->name }}</span>
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-7 sm:px-6 lg:px-8">
            <x-flash-messages />
            {{ $slot }}
        </main>

        <footer class="mt-10 border-t border-slate-200/80 bg-white/80 py-5 text-xs text-slate-500">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                <span class="font-semibold text-slate-700">UniRide Mobility OS &middot; <span class="font-normal text-slate-500">Verified Student Carpooling</span></span>
                <div class="flex flex-wrap items-center gap-4 font-semibold text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-teal-700">Website</a>
                    <a href="{{ route('pages.how-it-works') }}" class="hover:text-teal-700">How It Works</a>
                    <a href="{{ route('pages.safety') }}" class="hover:text-teal-700">Safety</a>
                    <a href="{{ route('pages.campuses') }}" class="hover:text-teal-700">Campuses</a>
                </div>
            </div>
        </footer>
    </div>

    <x-command-palette />
</body>
</html>
