@php
    $selectedCityId = old('city_id');
    $selectedCity = collect($cities)->firstWhere('id', (int) $selectedCityId);
    $preloadedUniversities = $selectedCity ? ($selectedCity['universities'] ?? []) : [];
@endphp

<x-guest-layout title="Register - UniRide Pakistan">
    <div class="mx-auto w-full max-w-xl rounded-3xl border border-slate-200/90 bg-white p-7 shadow-xl shadow-slate-900/5 sm:p-9">
        <div class="space-y-1.5">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-teal-200 bg-teal-50 px-3 py-0.5 text-xs font-bold text-teal-800">
                Verified Campus Onboarding
            </span>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Create your student account</h1>
            <p class="text-sm text-slate-600">Verify your email and unique student ID to join your university carpool network.</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-form-field name="name" label="Full Name" :required="true">
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        minlength="2"
                        maxlength="100"
                        placeholder="e.g. Ayesha Khan"
                        autocomplete="name"
                        class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                </x-form-field>

                <x-form-field name="phone" label="Mobile Number" :required="true" hint="Format: 03XXXXXXXXX or +923XXXXXXXXX">
                    <input
                        id="phone"
                        name="phone"
                        type="tel"
                        value="{{ old('phone') }}"
                        required
                        maxlength="20"
                        placeholder="03001234567"
                        autocomplete="tel"
                        class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                </x-form-field>
            </div>

            <x-form-field name="email" label="Email Address" :required="true" hint="We will send an instant verification link to this email.">
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    maxlength="255"
                    placeholder="you@gmail.com or university email"
                    autocomplete="email"
                    class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                >
            </x-form-field>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-form-field name="city_id" label="City" :required="true">
                    <select
                        id="city_id"
                        name="city_id"
                        required
                        data-city-select
                        data-university-target="university_id"
                        data-universities-url-template="/cities/__CITY__/universities"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                        <option value="">Select a city</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city['id'] }}" @selected((string) old('city_id') === (string) $city['id'])>
                                {{ $city['name'] }}
                            </option>
                        @endforeach
                    </select>
                </x-form-field>

                <x-form-field name="university_id" label="University" :required="true">
                    <select
                        id="university_id"
                        name="university_id"
                        required
                        data-selected="{{ old('university_id') }}"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                        <option value="">{{ $selectedCityId ? 'Select a university' : 'Select city first' }}</option>
                        @foreach ($preloadedUniversities as $uni)
                            <option value="{{ $uni['id'] }}" @selected((string) old('university_id') === (string) $uni['id'])>
                                {{ $uni['name'] }}
                            </option>
                        @endforeach
                    </select>
                </x-form-field>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-form-field name="student_id" label="Unique Student ID" :required="true" hint="Globally unique roll/registration ID">
                    <input
                        id="student_id"
                        name="student_id"
                        type="text"
                        value="{{ old('student_id') }}"
                        required
                        maxlength="30"
                        placeholder="e.g. FA24-BCS-001"
                        class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                </x-form-field>

                <x-form-field name="gender" label="Gender" :required="true">
                    <select
                        id="gender"
                        name="gender"
                        required
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                        <option value="">Select gender</option>
                        <option value="male" @selected(old('gender') === 'male')>Male</option>
                        <option value="female" @selected(old('gender') === 'female')>Female</option>
                    </select>
                </x-form-field>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-form-field name="password" label="Password" :required="true" hint="10+ chars with uppercase, lowercase & numbers.">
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

                <x-form-field name="password_confirmation" label="Confirm Password" :required="true">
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

            <button type="submit" class="btn-shimmer w-full rounded-xl px-4 py-3 text-sm font-bold text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                Create Account &rarr;
            </button>
        </form>

        <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-600">
            Already registered?
            <a href="{{ route('login') }}" class="font-bold text-teal-700 hover:underline">Log in</a>
        </p>
    </div>
</x-guest-layout>
