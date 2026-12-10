<x-app-layout title="My Profile - UniRide Pakistan">
    <div class="mx-auto max-w-4xl space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-gradient text-xl font-black text-white shadow-lg">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                    <div>
                        <h1 class="text-2xl font-black tracking-tight">{{ $user->name }}</h1>
                        <p class="text-sm text-slate-300">
                            {{ $user->university?->name ?? 'Administrator' }}
                            @if ($user->university?->city)
                                &middot; {{ $user->university->city->name }}
                            @endif
                        </p>
                    </div>
                </div>

                @if ($user->isStudent())
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="rounded-xl border border-white/15 bg-white/10 px-3.5 py-2 backdrop-blur-sm">
                            <x-rating-stars :rating="$ratingSummary['average']" :count="$ratingSummary['count']" class="text-white" />
                        </div>
                        <a href="{{ route('users.show', $user) }}" class="rounded-xl bg-white px-4 py-2 text-xs font-bold text-slate-900 hover:bg-slate-100">
                            View Public Profile &rarr;
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-900">Verified Campus Identity (Read-Only)</h2>

            <div class="mt-4 grid grid-cols-1 gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4 text-sm sm:grid-cols-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Email</p>
                    <p class="mt-0.5 font-semibold text-slate-900">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Gender</p>
                    <p class="mt-0.5 font-semibold text-slate-900">{{ $user->gender?->label() ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">University</p>
                    <p class="mt-0.5 font-semibold text-slate-900">{{ $user->university?->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">City &amp; Student ID</p>
                    <p class="mt-0.5 font-semibold text-slate-900">
                        {{ $user->university?->city?->name ?? 'N/A' }}
                        @if ($user->student_id)
                            &middot; {{ $user->student_id }}
                        @endif
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="update_type" value="profile">

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-form-field name="name" label="Full Name" :required="true">
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $user->name) }}"
                            required
                            minlength="2"
                            maxlength="100"
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </x-form-field>

                    <x-form-field name="phone" label="Mobile Number" :required="$user->isStudent()" hint="03XXXXXXXXX or +923XXXXXXXXX">
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone', $user->phone) }}"
                            @required($user->isStudent())
                            maxlength="20"
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </x-form-field>
                </div>

                <x-form-field name="vehicle_details" label="Vehicle Details (Optional)" hint="e.g. White Honda City 2021 (shown to riders when you offer a ride)">
                    <input
                        id="vehicle_details"
                        name="vehicle_details"
                        type="text"
                        value="{{ old('vehicle_details', $user->vehicle_details) }}"
                        maxlength="255"
                        class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                </x-form-field>

                <div class="flex justify-end pt-1">
                    <button type="submit" class="rounded-xl bg-brand-gradient px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:opacity-95">
                        Save Profile
                    </button>
                </div>
            </form>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-900">Change Password</h2>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="update_type" value="password">

                <x-form-field name="current_password" label="Current Password" :required="true">
                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                </x-form-field>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-form-field name="password" label="New Password" :required="true" hint="At least 10 characters with mixed case and numbers.">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            minlength="10"
                            autocomplete="new-password"
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </x-form-field>

                    <x-form-field name="password_confirmation" label="Confirm New Password" :required="true">
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            minlength="10"
                            autocomplete="new-password"
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </x-form-field>
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit" class="rounded-xl bg-slate-900 px-6 py-2.5 text-sm font-bold text-white hover:bg-slate-800">
                        Update Password
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>
