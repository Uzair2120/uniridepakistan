<x-app-layout title="{{ $profileUser->name }} - UniRide Pakistan">
    <div class="mx-auto max-w-4xl space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="inline-flex h-15 w-15 items-center justify-center rounded-2xl bg-brand-gradient text-2xl font-black text-white shadow-lg">
                        {{ strtoupper(mb_substr($profileUser->name, 0, 1)) }}
                    </span>
                    <div class="space-y-1">
                        <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-2.5 py-0.5 text-[11px] font-bold text-teal-300">
                            Verified Student
                        </span>
                        <h1 class="text-2xl font-black tracking-tight">{{ $profileUser->name }}</h1>
                        <p class="text-sm text-slate-300">
                            {{ $profileUser->university?->name ?? 'University Student' }}
                            @if ($profileUser->university?->city)
                                &middot; {{ $profileUser->university->city->name }}
                            @endif
                        </p>
                        @if ($profileUser->vehicle_details)
                            <p class="text-xs text-teal-300">Vehicle: {{ $profileUser->vehicle_details }}</p>
                        @endif
                    </div>
                </div>

                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 text-right backdrop-blur-sm space-y-1">
                    <div class="rounded-lg bg-white px-3 py-1">
                        <x-rating-stars :rating="$ratingSummary['average']" :count="$ratingSummary['count']" />
                    </div>
                    <p class="text-xs font-medium text-slate-200">{{ $completedRidesCount }} completed {{ $completedRidesCount === 1 ? 'ride' : 'rides' }} offered</p>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 space-y-4">
            <h2 class="text-lg font-extrabold text-slate-900">Recent Rider Reviews</h2>

            @if ($reviews->isEmpty())
                <p class="text-sm text-slate-600">No reviews received yet.</p>
            @else
                <div class="space-y-3">
                    @foreach ($reviews as $review)
                        <article class="rounded-2xl border border-slate-200/80 bg-slate-50/50 p-4 space-y-1.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-sm font-bold text-slate-900">{{ $review->reviewer->name }}</span>
                                <x-rating-stars :rating="$review->rating" />
                            </div>
                            <p class="text-xs text-slate-500">
                                {{ $review->ride->from_location }} &rarr; {{ $review->ride->to_location }}
                                ({{ $review->ride->formattedDate() }})
                            </p>
                            @if ($review->comment)
                                <p class="pt-1 text-sm text-slate-700">{{ $review->comment }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        @if ($canReport)
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 space-y-4">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Report User</h2>
                    <p class="text-sm text-slate-600">If this student violated community safety or ride rules, submit a confidential report for administrator review.</p>
                </div>

                <form method="POST" action="{{ route('reports.store', $profileUser) }}" class="space-y-4">
                    @csrf
                    <x-form-field name="reason" label="Reason (10 to 1000 characters)" :required="true">
                        <textarea
                            id="reason"
                            name="reason"
                            rows="3"
                            required
                            minlength="10"
                            maxlength="1000"
                            placeholder="Describe what happened clearly..."
                            class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >{{ old('reason') }}</textarea>
                    </x-form-field>

                    <div class="flex justify-end">
                        <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-5 py-2 text-sm font-bold text-red-700 hover:bg-red-100">
                            Submit Report
                        </button>
                    </div>
                </form>
            </section>
        @endif
    </div>
</x-app-layout>
