<x-app-layout title="Admin Dashboard - UniRide Pakistan">
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-0.5 text-xs font-bold text-teal-300">
                        Operations &amp; Trust Console
                    </span>
                    <h1 class="mt-1.5 text-2xl font-black tracking-tight sm:text-3xl">Admin Dashboard</h1>
                    <p class="mt-1 text-sm text-slate-300">Monitor student growth, active campus rides, directory listings, and safety reports.</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="rounded-xl bg-brand-gradient px-4 py-2.5 text-xs font-bold text-white shadow-lg">
                    Review Open Reports ({{ number_format($stats['open_reports_count']) }}) &rarr;
                </a>
            </div>
        </section>

        @include('admin._nav')

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('admin.users.index') }}" class="card-lift rounded-3xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Registered Students</p>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-teal-50 text-xs font-black text-teal-700">ST</span>
                </div>
                <p class="mt-3 text-3xl font-black text-slate-900">{{ number_format($stats['users_count']) }}</p>
                <p class="mt-1 text-xs font-semibold text-teal-700">Manage &amp; moderate accounts &rarr;</p>
            </a>

            <a href="{{ route('admin.rides.index') }}" class="card-lift rounded-3xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Upcoming Rides</p>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-xs font-black text-emerald-700">RD</span>
                </div>
                <p class="mt-3 text-3xl font-black text-slate-900">{{ number_format($stats['upcoming_rides_count']) }}</p>
                <p class="mt-1 text-xs font-semibold text-emerald-700">Inspect or bulk-cancel rides &rarr;</p>
            </a>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Accepted Bookings</p>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-xs font-black text-sky-700">BK</span>
                </div>
                <p class="mt-3 text-3xl font-black text-slate-900">{{ number_format($stats['accepted_bookings_count']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Confirmed student seats</p>
            </div>

            <a href="{{ route('admin.reports.index') }}" class="card-lift rounded-3xl border border-amber-200 bg-amber-50/40 p-6 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-800">Open Safety Reports</p>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-xs font-black text-amber-800">RP</span>
                </div>
                <p class="mt-3 text-3xl font-black text-amber-700">{{ number_format($stats['open_reports_count']) }}</p>
                <p class="mt-1 text-xs font-semibold text-amber-800">Resolve or block offenders &rarr;</p>
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs space-y-3">
                <h2 class="text-base font-extrabold text-slate-900">Campus Directory Management</h2>
                <p class="text-sm text-slate-600">Add or edit Pakistani cities and universities. Directory caches refresh automatically on every save.</p>
                <div class="flex flex-wrap gap-2 pt-1">
                    <a href="{{ route('admin.cities.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-800 hover:bg-slate-50">Manage Cities</a>
                    <a href="{{ route('admin.universities.index') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800">Manage Universities</a>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs space-y-3">
                <h2 class="text-base font-extrabold text-slate-900">Safety &amp; Moderation Controls</h2>
                <p class="text-sm text-slate-600">Block or permanently delete abusive student accounts, bulk-cancel problematic rides, and audit user reports.</p>
                <div class="flex flex-wrap gap-2 pt-1">
                    <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-800 hover:bg-slate-50">Moderate Users</a>
                    <a href="{{ route('admin.rides.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-800 hover:bg-slate-50">Moderate Rides</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
