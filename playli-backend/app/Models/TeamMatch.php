<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'opponent_team_name',
        'match_date',
        'match_time',
        'team_score',
        'opponent_score',
        'result',
        'created_by',
    ];

    protected $casts = [
        'match_date' => 'datetime',
        'match_time' => 'time',
        'team_score' => 'integer',
        'opponent_score' => 'integer',
    ];

    // Relationships
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // Scopes
    public function scopeByTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    public function scopeByResult($query, $result)
    {
        return $query->where('result', $result);
    }

    public function scopeWins($query)
    {
        return $query->where('result', 'win');
    }

    public function scopeLosses($query)
    {
        return $query->where('result', 'loss');
    }

    public function scopeDraws($query)
    {
        return $query->where('result', 'draw');
    }

    public function scopePending($query)
    {
        return $query->where('result', 'pending');
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('match_date', $date);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('match_date', [$startDate, $endDate]);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('match_date', '>=', now()->subDays($days));
    }

    public function scopeUpcoming($query)
    {
        return $query->where('match_date', '>', now());
    }

    public function scopePast($query)
    {
        return $query->where('match_date', '<', now());
    }

    public function scopeByCreator($query, $creatorId)
    {
        return $query->where('created_by', $creatorId);
    }

    // Accessors
    public function getResultAttribute()
    {
        return $this->attributes['result'];
    }

    public function getIsWinAttribute()
    {
        return $this->result === 'win';
    }

    public function getIsLossAttribute()
    {
        return $this->result === 'loss';
    }

    public function getIsDrawAttribute()
    {
        return $this->result === 'draw';
    }

    public function getIsPendingAttribute()
    {
        return $this->result === 'pending';
    }

    public function getResultLabelAttribute()
    {
        return ucfirst($this->result);
    }

    public function getScoreDisplayAttribute()
    {
        return "{$this->team_score} - {$this->opponent_score}";
    }

    public function getGoalDifferenceAttribute()
    {
        return $this->team_score - $this->opponent_score;
    }

    public function getIsHighScoringAttribute()
    {
        $totalGoals = $this->team_score + $this->opponent_score;
        return $totalGoals >= 5;
    }

    public function getIsLowScoringAttribute()
    {
        $totalGoals = $this->team_score + $this->opponent_score;
        return $totalGoals <= 2;
    }

    public function getMatchDateTimeAttribute()
    {
        if ($this->match_time) {
            return $this->match_date->setTimeFrom($this->match_time);
        }
        return $this->match_date;
    }

    public function getIsUpcomingAttribute()
    {
        return $this->match_date->isFuture();
    }

    public function getIsPastAttribute()
    {
        return $this->match_date->isPast();
    }

    public function getDaysUntilMatchAttribute()
    {
        if ($this->is_upcoming) {
            return now()->diffInDays($this->match_date, false);
        }
        return null;
    }

    public function getDaysSinceMatchAttribute()
    {
        if ($this->is_past) {
            return $this->match_date->diffInDays(now());
        }
        return null;
    }

    // Methods
    public function calculateResult()
    {
        if ($this->team_score > $this->opponent_score) {
            $this->update(['result' => 'win']);
        } elseif ($this->team_score < $this->opponent_score) {
            $this->update(['result' => 'loss']);
        } else {
            $this->update(['result' => 'draw']);
        }
    }

    public function updateScore($teamScore, $opponentScore)
    {
        $this->update([
            'team_score' => $teamScore,
            'opponent_score' => $opponentScore,
        ]);
        
        $this->calculateResult();
    }

    public function canBeEditedBy($userId)
    {
        return $this->created_by === $userId || $this->team->canEdit($userId);
    }

    public function canBeDeletedBy($userId)
    {
        return $this->created_by === $userId || $this->team->canEdit($userId);
    }

    public function getTeamPerformance()
    {
        if ($this->is_win) {
            return 'excellent';
        } elseif ($this->is_draw) {
            return 'good';
        } elseif ($this->is_loss) {
            if ($this->goal_difference >= -2) {
                return 'decent';
            } else {
                return 'poor';
            }
        }
        return 'unknown';
    }

    public function isCloseMatch()
    {
        return abs($this->goal_difference) <= 1;
    }

    public function isOneSided()
    {
        return abs($this->goal_difference) >= 3;
    }

    public function getMatchSummary()
    {
        if ($this->is_pending) {
            return "Upcoming match against {$this->opponent_team_name}";
        }
        
        $result = $this->result_label;
        $score = $this->score_display;
        $opponent = $this->opponent_team_name;
        
        return "{$result} against {$opponent} ({$score})";
    }
}
