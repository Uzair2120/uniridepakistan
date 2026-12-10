<nav aria-label="Admin navigation" class="flex flex-wrap gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-2xs">
    <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
        Overview
    </a>
    <a href="{{ route('admin.users.index') }}" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ request()->routeIs('admin.users.*') ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
        Users
    </a>
    <a href="{{ route('admin.cities.index') }}" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ request()->routeIs('admin.cities.*') ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
        Cities
    </a>
    <a href="{{ route('admin.universities.index') }}" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ request()->routeIs('admin.universities.*') ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
        Universities
    </a>
    <a href="{{ route('admin.rides.index') }}" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ request()->routeIs('admin.rides.*') ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
        Rides
    </a>
    <a href="{{ route('admin.reports.index') }}" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ request()->routeIs('admin.reports.*') ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
        Reports
    </a>
</nav>
