<x-guest-layout title="Verify Email - UniRide Pakistan">
    <div class="mx-auto w-full max-w-md rounded-3xl border border-slate-200/90 bg-white p-7 shadow-xl shadow-slate-900/5 sm:p-9">
        <div class="space-y-2">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-teal-200 bg-teal-50 px-3 py-0.5 text-xs font-bold text-teal-800">
                <span class="h-1.5 w-1.5 rounded-full bg-teal-500 animate-pulse"></span>
                Inbox Verification
            </span>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Verify your email address</h1>
            <p class="text-sm leading-relaxed text-slate-600">
                Thanks for signing up! Please click the verification link we sent to your email inbox before accessing UniRide.
            </p>
        </div>

        @if (session('status') === 'verification-link-sent')
            <div role="status" class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                A fresh verification link has been sent to your email address.
            </div>
        @endif

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="rounded-xl bg-brand-gradient px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:opacity-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                    Resend Verification Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
