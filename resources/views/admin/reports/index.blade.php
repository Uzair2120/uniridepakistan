@use('App\Enums\ReportStatus')

<x-app-layout title="Manage Reports - Admin - UniRide Pakistan">
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative space-y-1.5">
                <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-0.5 text-xs font-bold text-teal-300">
                    Trust &amp; Safety Queue
                </span>
                <h1 class="text-2xl font-black tracking-tight sm:text-3xl">Manage Reports</h1>
                <p class="text-sm text-slate-300">Review student incident reports, mark them resolved, and block offenders when warranted.</p>
            </div>
        </section>

        @include('admin._nav')

        <div class="inline-flex flex-wrap gap-1.5 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-xs">
            @foreach (['open' => 'Open', 'resolved' => 'Resolved', 'all' => 'All'] as $key => $label)
                <a href="{{ route('admin.reports.index', ['status' => $key]) }}" class="rounded-xl px-4 py-2 text-xs font-bold transition {{ $status === $key ? 'bg-brand-gradient text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($reports->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm font-medium text-slate-600">
                No reports found for this filter.
            </div>
        @else
            <div class="space-y-4">
                @foreach ($reports as $report)
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-status-badge :status="$report->status" />
                                    <span class="text-xs font-medium text-slate-500">Report #{{ $report->id }} &middot; {{ $report->created_at?->format('d M Y, g:i A') }}</span>
                                </div>
                                <p class="text-sm text-slate-800">
                                    <strong>Reported User:</strong> {{ $report->reportedUser->name }} ({{ $report->reportedUser->email }})
                                    @if ($report->reportedUser->is_blocked)
                                        <span class="ml-1 rounded-full border border-red-200 bg-red-50 px-2 py-0.5 text-xs font-bold text-red-700">Blocked</span>
                                    @endif
                                </p>
                                <p class="text-xs text-slate-600">
                                    Reported by {{ $report->reporter->name }} ({{ $report->reporter->email }})
                                    @if ($report->ride)
                                        &middot; Ride: {{ $report->ride->from_location }} &rarr; {{ $report->ride->to_location }}
                                    @endif
                                </p>
                            </div>

                            @if ($report->status === ReportStatus::Resolved && $report->resolver)
                                <span class="rounded-xl bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Resolved by {{ $report->resolver->name }}</span>
                            @endif
                        </div>

                        <p class="rounded-2xl border border-slate-100 bg-slate-50 p-4 text-sm leading-relaxed text-slate-800 whitespace-pre-wrap">{{ $report->reason }}</p>

                        @if ($report->status === ReportStatus::Open)
                            <form method="POST" action="{{ route('admin.reports.resolve', $report) }}" class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                @csrf
                                <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="block_user" value="1" class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-600">
                                    <span>Also block {{ $report->reportedUser->name }}</span>
                                </label>
                                <button type="submit" class="rounded-xl bg-brand-gradient px-5 py-2 text-xs font-bold text-white shadow-sm hover:opacity-95">
                                    Mark Resolved
                                </button>
                            </form>
                        @endif
                    </article>
                @endforeach
            </div>

            <div>
                {{ $reports->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
