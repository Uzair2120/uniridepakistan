<x-app-layout title="Manage Users - Admin - UniRide Pakistan">
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative space-y-1.5">
                <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-0.5 text-xs font-bold text-teal-300">
                    Account Moderation
                </span>
                <h1 class="text-2xl font-black tracking-tight sm:text-3xl">Manage Users</h1>
                <p class="text-sm text-slate-300">Search students by name, email, or unique student ID — block, unblock, or permanently delete accounts.</p>
            </div>
        </section>

        @include('admin._nav')

        <form method="GET" action="{{ route('admin.users.index') }}" data-no-disable="true" class="flex flex-wrap items-end gap-3 rounded-3xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="min-w-52 flex-1">
                <label for="user_search" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Search</label>
                <input id="user_search" name="q" type="text" value="{{ $search }}" placeholder="Name, email, or student ID" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
            </div>
            <div>
                <label for="user_status" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Status</label>
                <select id="user_status" name="status" class="mt-1.5 block rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                    <option value="all" @selected($status === 'all')>All</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="blocked" @selected($status === 'blocked')>Blocked</option>
                </select>
            </div>
            <button type="submit" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:opacity-95">
                Filter
            </button>
        </form>

        @if ($users->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm font-medium text-slate-600">
                No users match your search.
            </div>
        @else
            <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-white shadow-xs">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50/90 text-xs font-bold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-5 py-3.5">User</th>
                            <th class="px-5 py-3.5">University</th>
                            <th class="px-5 py-3.5">Role</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $listedUser)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-5 py-4">
                                    <p class="font-extrabold text-slate-900">{{ $listedUser->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $listedUser->email }}</p>
                                    @if ($listedUser->student_id)
                                        <p class="mt-0.5 inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-700">ID: {{ $listedUser->student_id }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-slate-700">
                                    {{ $listedUser->university?->name ?? '—' }}
                                </td>
                                <td class="px-5 py-4 font-medium text-slate-700">
                                    {{ $listedUser->role->label() }}
                                </td>
                                <td class="px-5 py-4">
                                    @if ($listedUser->is_blocked)
                                        <span class="inline-flex rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-xs font-bold text-red-700">Blocked</span>
                                    @else
                                        <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-800">Active</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                    @if (!$listedUser->isAdmin() && $listedUser->id !== auth()->id())
                                        @if ($listedUser->is_blocked)
                                            <form method="POST" action="{{ route('admin.users.unblock', $listedUser) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="rounded-xl border border-teal-300 bg-teal-50 px-3.5 py-1.5 text-xs font-bold text-teal-800 hover:bg-teal-100">
                                                    Unblock
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.block', $listedUser) }}" data-confirm="Block {{ $listedUser->name }} and cancel their upcoming rides and bookings?" class="inline">
                                                @csrf
                                                <button type="submit" class="rounded-xl border border-amber-300 bg-amber-50 px-3.5 py-1.5 text-xs font-bold text-amber-800 hover:bg-amber-100">
                                                    Block
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.users.destroy', $listedUser) }}" data-confirm="Permanently delete {{ $listedUser->name }} and all their rides, bookings, messages, and reviews? This cannot be undone." class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl bg-red-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-red-700">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
