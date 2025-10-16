<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reporter' => [
                'id' => $this->reporter->id,
                'name' => $this->reporter->name,
                'email' => $this->reporter->email,
                'profile_picture' => $this->reporter->profile_picture,
            ],
            'report_type' => $this->report_type,
            'reportable' => [
                'id' => $this->reportable->id,
                'type' => class_basename($this->reportable_type),
                'name' => $this->getReportableName(),
                'details' => $this->getReportableDetails(),
            ],
            'reason' => $this->reason,
            'reason_label' => $this->reason_label,
            'comment' => $this->comment,
            'description' => $this->description,
            'evidence' => $this->evidence,
            'evidence_count' => $this->evidence_count,
            'has_evidence' => $this->has_evidence,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'admin_notes' => $this->when($this->shouldShowAdminNotes(), $this->admin_notes),
            'resolver' => $this->when($this->resolver, [
                'id' => $this->resolver->id,
                'name' => $this->resolver->name,
                'email' => $this->resolver->email,
            ]),
            'resolved_at' => $this->resolved_at?->toISOString(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            'days_since_reported' => $this->days_since_reported,
            'days_since_resolved' => $this->days_since_resolved,
            'priority' => $this->getPriority(),
            'is_pending' => $this->is_pending,
            'is_investigating' => $this->is_investigating,
            'is_resolved' => $this->is_resolved,
            'is_dismissed' => $this->is_dismissed,
            'is_unresolved' => $this->is_unresolved,
        ];
    }

    /**
     * Get the reportable item name
     */
    private function getReportableName(): string
    {
        if (!$this->reportable) {
            return 'Unknown';
        }

        switch (class_basename($this->reportable_type)) {
            case 'Event':
                return $this->reportable->title;
            case 'Team':
                return $this->reportable->name;
            case 'User':
                return $this->reportable->name;
            default:
                return 'Unknown';
        }
    }

    /**
     * Get additional reportable details
     */
    private function getReportableDetails(): array
    {
        if (!$this->reportable) {
            return [];
        }

        switch (class_basename($this->reportable_type)) {
            case 'Event':
                return [
                    'date' => $this->reportable->date,
                    'location' => $this->reportable->location,
                    'sport_type' => $this->reportable->sportType?->name,
                ];
            case 'Team':
                return [
                    'sport_type' => $this->reportable->sportType?->name,
                    'member_count' => $this->reportable->members()->count(),
                ];
            case 'User':
                return [
                    'email' => $this->reportable->email,
                    'age' => $this->reportable->age,
                    'gender' => $this->reportable->gender,
                ];
            default:
                return [];
        }
    }

    /**
     * Determine if admin notes should be shown
     */
    private function shouldShowAdminNotes(): bool
    {
        // Show admin notes if user is admin or if report is resolved/dismissed
        $user = request()->user();
        
        if (!$user) {
            return false;
        }

        // If user is admin, always show
        if ($user->hasRole('admin')) {
            return true;
        }

        // If report is resolved or dismissed, show to reporter
        if (in_array($this->status, ['resolved', 'dismissed']) && $this->reporter_id === $user->id) {
            return true;
        }

        return false;
    }
}
