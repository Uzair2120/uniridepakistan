<div data-cmd-modal class="fixed inset-0 z-50 hidden">
    <div data-cmd-close class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm"></div>

    <div class="relative mx-auto mt-16 w-full max-w-xl px-4 sm:mt-24">
        <div class="glass-obsidian overflow-hidden rounded-3xl text-white shadow-2xl">
            <div class="flex items-center gap-3 border-b border-white/10 px-4 py-3.5">
                <svg class="h-5 w-5 shrink-0 text-teal-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <label for="global-cmd-input" class="sr-only">Quick navigation search</label>
                <input
                    id="global-cmd-input"
                    type="text"
                    data-cmd-input
                    placeholder="Jump to rides, dashboard, offer ride, campuses, calculator..."
                    class="w-full bg-transparent text-sm text-white placeholder-slate-400 focus:outline-none"
                >
                <button type="button" data-cmd-close class="rounded-lg border border-white/15 bg-white/5 px-2 py-0.5 font-mono text-[11px] text-slate-300 hover:bg-white/10">
                    ESC
                </button>
            </div>

            <div class="max-h-80 overflow-y-auto p-2 space-y-1">
                @auth
                    @if(auth()->user()->isStudent())
                        <a href="{{ route('dashboard') }}" data-cmd-item data-cmd-keywords="dashboard home stats overview student" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                            <span class="font-semibold">Student Command Dashboard</span>
                            <span class="font-mono text-xs text-teal-300">/dashboard</span>
                        </a>
                        <a href="{{ route('rides.create') }}" data-cmd-item data-cmd-keywords="offer publish create ride monthly schedule driver" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                            <span class="font-semibold">Offer a Ride (Single or Monthly)</span>
                            <span class="font-mono text-xs text-emerald-300">+ New</span>
                        </a>
                        <a href="{{ route('rides.mine') }}" data-cmd-item data-cmd-keywords="my rides bulk cancel schedule driver chats" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                            <span class="font-semibold">My Offered Rides &amp; Passenger Chats</span>
                            <span class="font-mono text-xs text-slate-400">/my-rides</span>
                        </a>
                        <a href="{{ route('bookings.mine') }}" data-cmd-item data-cmd-keywords="my bookings passenger seats status" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                            <span class="font-semibold">My Seat Bookings</span>
                            <span class="font-mono text-xs text-slate-400">/my-bookings</span>
                        </a>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" data-cmd-item data-cmd-keywords="admin console moderation overview" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                            <span class="font-semibold">Admin Operations Console</span>
                            <span class="font-mono text-xs text-teal-300">/admin</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}" data-cmd-item data-cmd-keywords="admin users block delete students" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                            <span class="font-semibold">Moderate &amp; Delete Users</span>
                            <span class="font-mono text-xs text-slate-400">/admin/users</span>
                        </a>
                        <a href="{{ route('admin.rides.index') }}" data-cmd-item data-cmd-keywords="admin rides bulk cancel inspect" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                            <span class="font-semibold">Moderate &amp; Bulk-Cancel Rides</span>
                            <span class="font-mono text-xs text-slate-400">/admin/rides</span>
                        </a>
                    @endif
                    <a href="{{ route('rides.index') }}" data-cmd-item data-cmd-keywords="find search rides campus feed today" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                        <span class="font-semibold">Find Campus Rides</span>
                        <span class="font-mono text-xs text-slate-400">/rides</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" data-cmd-item data-cmd-keywords="profile vehicle phone settings account" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                        <span class="font-semibold">Profile &amp; Vehicle Settings</span>
                        <span class="font-mono text-xs text-slate-400">/profile</span>
                    </a>
                @else
                    <a href="{{ route('register') }}" data-cmd-item data-cmd-keywords="register signup create student account join" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                        <span class="font-semibold">Create Verified Student Account</span>
                        <span class="font-mono text-xs text-emerald-300">Join Free</span>
                    </a>
                    <a href="{{ route('login') }}" data-cmd-item data-cmd-keywords="login sign in account" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                        <span class="font-semibold">Sign In to UniRide</span>
                        <span class="font-mono text-xs text-slate-400">/login</span>
                    </a>
                @endauth

                <a href="{{ route('home') }}" data-cmd-item data-cmd-keywords="website home landing page overview" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                    <span class="font-semibold">UniRide Homepage</span>
                    <span class="font-mono text-xs text-slate-400">/</span>
                </a>
                <a href="{{ route('pages.how-it-works') }}#calculator" data-cmd-item data-cmd-keywords="how it works pkr fuel savings calculator tour" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                    <span class="font-semibold">How It Works &amp; PKR Fuel Calculator</span>
                    <span class="font-mono text-xs text-slate-400">/how-it-works</span>
                </a>
                <a href="{{ route('pages.safety') }}" data-cmd-item data-cmd-keywords="trust safety women only shield privacy 404" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                    <span class="font-semibold">Trust, Safety &amp; Women-Only Shield</span>
                    <span class="font-mono text-xs text-slate-400">/safety</span>
                </a>
                <a href="{{ route('pages.campuses') }}" data-cmd-item data-cmd-keywords="campuses universities cities directory nust lums fast iba" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                    <span class="font-semibold">81+ Supported Campuses &amp; Cities</span>
                    <span class="font-mono text-xs text-slate-400">/campuses</span>
                </a>
                <a href="{{ route('pages.about') }}" data-cmd-item data-cmd-keywords="about mission zero commission uniride pakistan" class="flex items-center justify-between rounded-2xl border border-transparent px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10">
                    <span class="font-semibold">About UniRide &amp; 0% Fee Economics</span>
                    <span class="font-mono text-xs text-slate-400">/about</span>
                </a>

                <p data-cmd-empty class="hidden py-6 text-center text-xs text-slate-400">
                    No matching page or command found.
                </p>
            </div>

            <div class="flex items-center justify-between border-t border-white/10 bg-slate-950/60 px-4 py-2.5 text-[11px] text-slate-400">
                <span>Use <kbd class="rounded border border-white/15 px-1.5 py-0.5 font-mono text-slate-300">&uarr;</kbd> <kbd class="rounded border border-white/15 px-1.5 py-0.5 font-mono text-slate-300">&darr;</kbd> to navigate &middot; <kbd class="rounded border border-white/15 px-1.5 py-0.5 font-mono text-slate-300">Enter</kbd> to open</span>
                <span class="font-mono text-teal-400">UniRide OS</span>
            </div>
        </div>
    </div>
</div>
