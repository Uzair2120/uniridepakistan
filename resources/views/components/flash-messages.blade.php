@if (session('success'))
    <div data-alert-box role="status" class="mb-6 flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/95 px-4 py-3.5 text-sm font-semibold text-emerald-900 shadow-sm animate-fade-up">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-black text-white">&#10003;</span>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" data-alert-close aria-label="Dismiss alert" class="rounded-lg px-2 py-0.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100">
            &#10005;
        </button>
    </div>
@endif

@if (session('error'))
    <div data-alert-box role="alert" class="mb-6 flex items-center justify-between gap-3 rounded-2xl border border-red-200 bg-red-50/95 px-4 py-3.5 text-sm font-semibold text-red-900 shadow-sm animate-fade-up">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-600 text-xs font-black text-white">!</span>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" data-alert-close aria-label="Dismiss alert" class="rounded-lg px-2 py-0.5 text-xs font-bold text-red-700 hover:bg-red-100">
            &#10005;
        </button>
    </div>
@endif

@if (session('status') && session('status') !== 'verification-link-sent')
    <div data-alert-box role="status" class="mb-6 flex items-center justify-between gap-3 rounded-2xl border border-teal-200 bg-teal-50/95 px-4 py-3.5 text-sm font-semibold text-teal-900 shadow-sm animate-fade-up">
        <span>{{ session('status') }}</span>
        <button type="button" data-alert-close aria-label="Dismiss alert" class="rounded-lg px-2 py-0.5 text-xs font-bold text-teal-700 hover:bg-teal-100">
            &#10005;
        </button>
    </div>
@endif
