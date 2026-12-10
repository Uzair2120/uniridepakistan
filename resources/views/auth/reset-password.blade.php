<x-guest-layout title="Set New Password - UniRide Pakistan">
    <div class="mx-auto w-full max-w-md rounded-3xl border border-slate-200/90 bg-white p-7 shadow-xl shadow-slate-900/5 sm:p-9">
        <div class="space-y-1.5">
            <span class="inline-flex items-center rounded-full border border-teal-200 bg-teal-50 px-3 py-0.5 text-xs font-bold text-teal-800">
                Update Credentials
            </span>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Choose a new password</h1>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <x-form-field name="email" label="Email Address" :required="true">
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $request->email) }}"
                    required
                    autocomplete="email"
                    class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                >
            </x-form-field>

            <x-form-field name="password" label="New Password" :required="true" hint="At least 10 characters with uppercase, lowercase, and numbers.">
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

            <button type="submit" class="w-full rounded-xl bg-brand-gradient px-4 py-3 text-sm font-bold text-white shadow-lg shadow-teal-500/20 transition hover:opacity-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                Reset Password
            </button>
        </form>
    </div>
</x-guest-layout>
