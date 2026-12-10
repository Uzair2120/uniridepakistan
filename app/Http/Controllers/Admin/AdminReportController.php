<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\AdminModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    public function __construct(private readonly AdminModerationService $moderationService) {}

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', ReportStatus::Open->value);

        $query = Report::query()
            ->with([
                'reporter:id,name,email',
                'reportedUser:id,name,email,is_blocked,role',
                'ride:id,from_location,to_location,ride_date',
                'resolver:id,name',
            ])
            ->latest('id');

        if (in_array($status, [ReportStatus::Open->value, ReportStatus::Resolved->value], true)) {
            $query->where('status', $status);
        } else {
            $status = 'all';
        }

        $reports = $query->paginate(15)->withQueryString();

        return view('admin.reports.index', [
            'reports' => $reports,
            'status' => $status,
        ]);
    }

    public function resolve(Request $request, Report $report): RedirectResponse
    {
        if ($report->status === ReportStatus::Resolved) {
            return back()->with('error', 'This report is already resolved.');
        }

        $report->status = ReportStatus::Resolved;
        $report->resolved_by = $request->user()->id;
        $report->save();

        if ($request->boolean('block_user')) {
            $report->loadMissing('reportedUser');
            if ($report->reportedUser !== null && ! $report->reportedUser->isAdmin() && $report->reportedUser->id !== $request->user()->id) {
                $this->moderationService->blockUser($request->user(), $report->reportedUser);
            }
        }

        Log::info('Admin resolved report', [
            'admin_id' => $request->user()->id,
            'action' => 'resolve_report',
            'target_id' => $report->id,
        ]);

        return back()->with('success', "Report #{$report->id} marked as resolved.");
    }
}
