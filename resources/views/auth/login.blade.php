<x-guest-layout title="Log In - UniRide Pakistan">
    <div class="mx-auto w-full max-w-md rounded-3xl border border-slate-200/90 bg-white p-7 shadow-xl shadow-slate-900/5 sm:p-9">
        <div class="space-y-1.5">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-teal-200 bg-teal-50 px-3 py-0.5 text-xs font-bold text-teal-800">
                Student &amp; Admin Portal
            </span>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Welcome back</h1>
            <p class="text-sm text-slate-600">Sign in to access your campus dashboard, rides, and private chats.</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <x-form-field name="email" label="University Email" :required="true">
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="you@university.edu.pk"
                    class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                >
            </x-form-field>

            <x-form-field name="password" label="Password" :required="true">
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                >
            </x-form-field>

            <div class="flex items-center justify-between gap-2 pt-1 text-sm">
                <label for="remember" class="inline-flex items-center gap-2 font-medium text-slate-700 cursor-pointer">
                    <input id="remember" name="remember" type="checkbox" value="1" class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                    <span>Remember me</span>
                </label>

                <a href="{{ route('password.request') }}" class="font-bold text-teal-700 hover:underline">
                    Forgot password?
                </a>
            </div>

            <button type="submit" class="btn-shimmer w-full rounded-xl px-4 py-3 text-sm font-bold text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                Log In &rarr;
            </button>
        </form>

        <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-600">
            New to UniRide?
            <a href="{{ route('register') }}" class="font-bold text-teal-700 hover:underline">Create a student account</a>
        </p>
    </div>
</x-guest-layout>
