<x-guest-layout title="Forgot Password - UniRide Pakistan">
    <div class="mx-auto w-full max-w-md rounded-3xl border border-slate-200/90 bg-white p-7 shadow-xl shadow-slate-900/5 sm:p-9">
        <div class="space-y-1.5">
            <span class="inline-flex items-center rounded-full border border-teal-200 bg-teal-50 px-3 py-0.5 text-xs font-bold text-teal-800">
                Account Recovery
            </span>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Reset your password</h1>
            <p class="text-sm text-slate-600">Enter your registered email address and we will send you a secure password reset link.</p>
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
            @csrf

            <x-form-field name="email" label="Email Address" :required="true">
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                >
            </x-form-field>

            <button type="submit" class="w-full rounded-xl bg-brand-gradient px-4 py-3 text-sm font-bold text-white shadow-lg shadow-teal-500/20 transition hover:opacity-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                Email Password Reset Link
            </button>
        </form>

        <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-600">
            <a href="{{ route('login') }}" class="font-bold text-teal-700 hover:underline">&larr; Back to log in</a>
        </p>
    </div>
</x-guest-layout>
