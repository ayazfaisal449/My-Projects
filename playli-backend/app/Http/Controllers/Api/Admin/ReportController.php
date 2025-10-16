<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ReportController extends BaseController
{
    /**
     * Get all reports with filters (Admin only)
     */
    public function index(Request $request)
    {
        $reports = Report::with(['reporter', 'reportable', 'resolver'])
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->reason, function ($query, $reason) {
                $query->where('reason', $reason);
            })
            ->when($request->type, function ($query, $type) {
                $query->where('reportable_type', $type);
            })
            ->when($request->reporter_id, function ($query, $reporterId) {
                $query->where('reporter_id', $reporterId);
            })
            ->when($request->resolver_id, function ($query, $resolverId) {
                $query->where('resolved_by', $resolverId);
            })
            ->when($request->date_from, function ($query, $dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($request->date_to, function ($query, $dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            })
            ->when($request->priority, function ($query, $priority) {
                if ($priority === 'high') {
                    $query->whereIn('reason', ['harassment', 'inappropriate_content', 'fake_event']);
                } elseif ($priority === 'medium') {
                    $query->where('reason', 'spam');
                } else {
                    $query->where('reason', 'other');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->paginated($reports, 'Reports retrieved successfully');
    }

    /**
     * Get specific report details (Admin only)
     */
    public function show($id)
    {
        $report = Report::with(['reporter', 'reportable', 'resolver'])
            ->findOrFail($id);

        return $this->success(new ReportResource($report), 'Report retrieved successfully');
    }

    /**
     * Update report status (Admin only)
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,investigating,resolved,dismissed',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $admin = Auth::user();
        $report = Report::findOrFail($id);

        $updateData = [
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ];

        // If resolving or dismissing, set resolver and timestamp
        if (in_array($request->status, ['resolved', 'dismissed'])) {
            $updateData['resolved_by'] = $admin->id;
            $updateData['resolved_at'] = now();
        } else {
            $updateData['resolved_by'] = null;
            $updateData['resolved_at'] = null;
        }

        $report->update($updateData);
        $report->load(['reporter', 'reportable', 'resolver']);

        return $this->updated(new ReportResource($report), 'Report status updated successfully');
    }

    /**
     * Resolve a report (Admin only)
     */
    public function resolve(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $admin = Auth::user();
        $report = Report::findOrFail($id);

        $report->resolve($admin->id, $request->admin_notes);
        $report->load(['reporter', 'reportable', 'resolver']);

        return $this->success(new ReportResource($report), 'Report resolved successfully');
    }

    /**
     * Dismiss a report (Admin only)
     */
    public function dismiss(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $admin = Auth::user();
        $report = Report::findOrFail($id);

        $report->dismiss($admin->id, $request->admin_notes);
        $report->load(['reporter', 'reportable', 'resolver']);

        return $this->success(new ReportResource($report), 'Report dismissed successfully');
    }

    /**
     * Reopen a report (Admin only)
     */
    public function reopen($id)
    {
        $report = Report::findOrFail($id);
        
        if (!$report->canBeReopenedBy(Auth::id())) {
            return $this->error('Report cannot be reopened', null, 400);
        }

        $report->reopen();
        $report->load(['reporter', 'reportable', 'resolver']);

        return $this->success(new ReportResource($report), 'Report reopened successfully');
    }

    /**
     * Bulk update report statuses (Admin only)
     */
    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'report_ids' => 'required|array|min:1',
            'report_ids.*' => 'integer|exists:reports,id',
            'status' => 'required|in:pending,investigating,resolved,dismissed',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $admin = Auth::user();
        $reportIds = $request->report_ids;
        $status = $request->status;
        $notes = $request->admin_notes;

        $updateData = [
            'status' => $status,
            'admin_notes' => $notes,
        ];

        // If resolving or dismissing, set resolver and timestamp
        if (in_array($status, ['resolved', 'dismissed'])) {
            $updateData['resolved_by'] = $admin->id;
            $updateData['resolved_at'] = now();
        }

        $updatedCount = Report::whereIn('id', $reportIds)->update($updateData);

        return $this->success([
            'updated_count' => $updatedCount,
            'status' => $status,
        ], "Successfully updated {$updatedCount} reports");
    }

    /**
     * Get report statistics (Admin only)
     */
    public function statistics()
    {
        $stats = [
            'total_reports' => Report::count(),
            'pending_reports' => Report::pending()->count(),
            'investigating_reports' => Report::investigating()->count(),
            'resolved_reports' => Report::resolved()->count(),
            'dismissed_reports' => Report::dismissed()->count(),
            'recent_reports' => Report::recent(7)->count(),
            'reports_by_reason' => Report::selectRaw('reason, COUNT(*) as count')
                ->groupBy('reason')
                ->pluck('count', 'reason'),
            'reports_by_type' => Report::selectRaw('reportable_type, COUNT(*) as count')
                ->groupBy('reportable_type')
                ->pluck('count', 'reportable_type'),
            'reports_by_status' => Report::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status'),
            'high_priority_reports' => Report::whereIn('reason', ['harassment', 'inappropriate_content', 'fake_event'])
                ->whereIn('status', ['pending', 'investigating'])
                ->count(),
        ];

        return $this->success($stats, 'Report statistics retrieved successfully');
    }

    /**
     * Get reports by priority (Admin only)
     */
    public function getByPriority(Request $request)
    {
        $priority = $request->get('priority', 'all');
        
        $query = Report::with(['reporter', 'reportable', 'resolver'])
            ->whereIn('status', ['pending', 'investigating']);

        switch ($priority) {
            case 'high':
                $query->whereIn('reason', ['harassment', 'inappropriate_content', 'fake_event']);
                break;
            case 'medium':
                $query->where('reason', 'spam');
                break;
            case 'low':
                $query->where('reason', 'other');
                break;
        }

        $reports = $query->orderBy('created_at', 'desc')->paginate(20);

        return $this->paginated($reports, 'Reports retrieved successfully');
    }

    /**
     * Get unresolved reports (Admin only)
     */
    public function getUnresolved(Request $request)
    {
        $reports = Report::with(['reporter', 'reportable', 'resolver'])
            ->unresolved()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->paginated($reports, 'Unresolved reports retrieved successfully');
    }
}
