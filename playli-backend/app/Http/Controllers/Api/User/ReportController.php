<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use App\Models\Event;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ReportController extends BaseController
{
    /**
     * Get user's reports
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $reports = Report::where('reporter_id', $user->id)
            ->with(['reportable', 'resolver'])
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->reason, function ($query, $reason) {
                $query->where('reason', $reason);
            })
            ->when($request->type, function ($query, $type) {
                $query->where('reportable_type', $type);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->paginated($reports, 'Reports retrieved successfully');
    }

    /**
     * Get specific report details
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $report = Report::where('reporter_id', $user->id)
            ->with(['reportable', 'resolver'])
            ->findOrFail($id);

        return $this->success(new ReportResource($report), 'Report retrieved successfully');
    }

    /**
     * Submit a new report
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'report_type' => 'required|in:event,team,user,organizer',
            'reportable_type' => 'required|in:App\Models\Event,App\Models\Team,App\Models\User',
            'reportable_id' => 'required|integer',
            'reason' => 'required|in:inappropriate_content,spam,harassment,fake_event,other',
            'comment' => 'required|string|max:1000',
            'description' => 'nullable|string|max:1000',
            'evidence' => 'nullable|array',
            'evidence.*' => 'string|max:500', // URLs or file paths
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $user = Auth::user();

        // Verify the reportable item exists
        $reportableClass = $request->reportable_type;
        $reportable = $reportableClass::findOrFail($request->reportable_id);

        // Check if user already reported this item
        $existingReport = Report::where('reporter_id', $user->id)
            ->where('reportable_type', $request->reportable_type)
            ->where('reportable_id', $request->reportable_id)
            ->whereIn('status', ['pending', 'investigating'])
            ->first();

        if ($existingReport) {
            return $this->error('You have already reported this item', null, 409);
        }

        // Create the report
        $report = Report::create([
            'reporter_id' => $user->id,
            'report_type' => $request->report_type,
            'reportable_type' => $request->reportable_type,
            'reportable_id' => $request->reportable_id,
            'reason' => $request->reason,
            'comment' => $request->comment,
            'description' => $request->description,
            'evidence' => $request->evidence ?? [],
            'status' => 'pending',
        ]);

        $report->load(['reportable', 'resolver']);

        return $this->created(new ReportResource($report), 'Report submitted successfully');
    }

    /**
     * Update a report (only if pending)
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'sometimes|in:inappropriate_content,spam,harassment,fake_event,other',
            'comment' => 'sometimes|string|max:1000',
            'description' => 'sometimes|string|max:1000',
            'evidence' => 'nullable|array',
            'evidence.*' => 'string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $user = Auth::user();
        
        $report = Report::where('reporter_id', $user->id)
            ->where('status', 'pending')
            ->findOrFail($id);

        $report->update($request->only(['reason', 'comment', 'description', 'evidence']));
        $report->load(['reportable', 'resolver']);

        return $this->updated(new ReportResource($report), 'Report updated successfully');
    }

    /**
     * Delete a report (only if pending)
     */
    public function destroy($id)
    {
        $user = Auth::user();
        
        $report = Report::where('reporter_id', $user->id)
            ->where('status', 'pending')
            ->findOrFail($id);

        $report->delete();

        return $this->deleted('Report deleted successfully');
    }

    /**
     * Get report statistics for user
     */
    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'total_reports' => Report::where('reporter_id', $user->id)->count(),
            'pending_reports' => Report::where('reporter_id', $user->id)->pending()->count(),
            'resolved_reports' => Report::where('reporter_id', $user->id)->resolved()->count(),
            'dismissed_reports' => Report::where('reporter_id', $user->id)->dismissed()->count(),
            'recent_reports' => Report::where('reporter_id', $user->id)
                ->recent(7)
                ->count(),
        ];

        return $this->success($stats, 'Report statistics retrieved successfully');
    }

    /**
     * Get available reportable items for reporting
     */
    public function getReportableItems(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:event,team,user',
            'search' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $user = Auth::user();
        $search = $request->search;

        switch ($request->type) {
            case 'event':
                $items = Event::where('created_by', '!=', $user->id) // Can't report own events
                    ->when($search, function ($query, $search) {
                        $query->where('title', 'like', "%{$search}%");
                    })
                    ->select('id', 'title', 'date', 'location', 'created_by')
                    ->with(['creator:id,name'])
                    ->limit(20)
                    ->get();
                break;

            case 'team':
                $items = Team::where('created_by', '!=', $user->id) // Can't report own teams
                    ->when($search, function ($query, $search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->select('id', 'name', 'sport_type_id')
                    ->with('sportType:id,name')
                    ->limit(20)
                    ->get();
                break;

            case 'user':
                $items = User::where('id', '!=', $user->id) // Can't report yourself
                    ->when($search, function ($query, $search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->select('id', 'name', 'email')
                    ->limit(20)
                    ->get();
                break;

            case 'organizer':
                // Get users who have created events (organizers)
                $items = User::where('id', '!=', $user->id)
                    ->whereHas('events')
                    ->when($search, function ($query, $search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->select('id', 'name', 'email')
                    ->withCount('events')
                    ->limit(20)
                    ->get();
                break;

            default:
                return $this->error('Invalid reportable type');
        }

        return $this->success($items, 'Reportable items retrieved successfully');
    }
}
