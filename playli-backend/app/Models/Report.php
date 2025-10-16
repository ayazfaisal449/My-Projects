<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_id',
        'report_type',
        'reportable_id',
        'reportable_type',
        'reason',
        'comment',
        'description',
        'evidence',
        'status',
        'admin_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'evidence' => 'array',
        'resolved_at' => 'datetime',
    ];

    protected $hidden = [
        'evidence',
        'admin_notes',
    ];

    // Relationships
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportable()
    {
        return $this->morphTo();
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInvestigating($query)
    {
        return $query->where('status', 'investigating');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeDismissed($query)
    {
        return $query->where('status', 'dismissed');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByReason($query, $reason)
    {
        return $query->where('reason', $reason);
    }

    public function scopeByReporter($query, $reporterId)
    {
        return $query->where('reporter_id', $reporterId);
    }

    public function scopeByResolver($query, $resolverId)
    {
        return $query->where('resolved_by', $resolverId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('reportable_type', $type);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeUnresolved($query)
    {
        return $query->whereIn('status', ['pending', 'investigating']);
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return ucfirst($this->status);
    }

    public function getReasonLabelAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->reason));
    }

    public function getIsPendingAttribute()
    {
        return $this->status === 'pending';
    }

    public function getIsInvestigatingAttribute()
    {
        return $this->status === 'investigating';
    }

    public function getIsResolvedAttribute()
    {
        return $this->status === 'resolved';
    }

    public function getIsDismissedAttribute()
    {
        return $this->status === 'dismissed';
    }

    public function getIsUnresolvedAttribute()
    {
        return in_array($this->status, ['pending', 'investigating']);
    }

    public function getReportableTypeLabelAttribute()
    {
        return ucfirst(class_basename($this->reportable_type));
    }

    public function getEvidenceCountAttribute()
    {
        return is_array($this->evidence) ? count($this->evidence) : 0;
    }

    public function getHasEvidenceAttribute()
    {
        return $this->evidence_count > 0;
    }

    public function getDaysSinceReportedAttribute()
    {
        return $this->created_at->diffInDays(now());
    }

    public function getDaysSinceResolvedAttribute()
    {
        if (!$this->resolved_at) {
            return null;
        }
        return $this->resolved_at->diffInDays(now());
    }

    // Methods
    public function markAsInvestigating()
    {
        $this->update(['status' => 'investigating']);
    }

    public function resolve($resolverId, $notes = null)
    {
        $this->update([
            'status' => 'resolved',
            'resolved_by' => $resolverId,
            'resolved_at' => now(),
            'admin_notes' => $notes,
        ]);
    }

    public function dismiss($resolverId, $notes = null)
    {
        $this->update([
            'status' => 'dismissed',
            'resolved_by' => $resolverId,
            'resolved_at' => now(),
            'admin_notes' => $notes,
        ]);
    }

    public function reopen()
    {
        $this->update([
            'status' => 'pending',
            'resolved_by' => null,
            'resolved_at' => null,
        ]);
    }

    public function addEvidence($type, $data)
    {
        $evidence = $this->evidence ?? [];
        $evidence[] = [
            'type' => $type,
            'data' => $data,
            'added_at' => now()->toISOString(),
        ];
        $this->update(['evidence' => $evidence]);
    }

    public function getEvidenceByType($type)
    {
        if (!is_array($this->evidence)) {
            return collect();
        }
        
        return collect($this->evidence)->where('type', $type);
    }

    public function canBeResolvedBy($userId)
    {
        return $this->is_unresolved;
    }

    public function canBeReopenedBy($userId)
    {
        return $this->is_resolved || $this->is_dismissed;
    }

    public function getPriority()
    {
        $priority = 1; // Base priority

        // Increase priority based on reason
        switch ($this->reason) {
            case 'harassment':
                $priority += 3;
                break;
            case 'inappropriate_content':
                $priority += 2;
                break;
            case 'fake_event':
                $priority += 2;
                break;
            case 'spam':
                $priority += 1;
                break;
        }

        // Increase priority if unresolved for long time
        if ($this->days_since_reported > 7) {
            $priority += 2;
        } elseif ($this->days_since_reported > 3) {
            $priority += 1;
        }

        return $priority;
    }
}
