<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ReportController extends Controller
{
    public function store(StoreReportRequest $request, User $user): RedirectResponse
    {
        $this->authorize('create', [Report::class, $user]);

        $validated = $request->validated();

        $report = new Report([
            'reason' => $validated['reason'],
        ]);
        $report->reporter_id = $request->user()->id;
        $report->reported_user_id = $user->id;
        $report->ride_id = isset($validated['ride_id']) ? (int) $validated['ride_id'] : null;
        $report->status = ReportStatus::Open;
        $report->save();

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'Report submitted for administrator review.');
    }
}
