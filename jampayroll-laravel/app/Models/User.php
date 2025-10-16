<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Company;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasApiTokens, HasRoles, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
        'verify'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

     /**
     * Relationship: A user has one company
     */
    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'user_id');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(User::class, 'company_id', 'id');
    }

    public function associatedCompany(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'company_id', 'id');
    }

    public function employee(): HasOne 
    {
        return $this->hasOne(Employee::class, 'user_id');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function employeeDetails(): HasOne
    {
        return $this->hasOne(Employee::class, 'user_id');
    }

    public function leaveRequests(): HasMany 
    {
        return $this->hasMany(LeaveRequest::class, 'user_id');
    }

    public function jobs(): HasMany 
    {
        return $this->hasMany(JobPost::class, 'created_by');
    }

    public function applicantTrackings(): HasMany 
    {
        return $this->hasMany(ApplicantTracking::class, 'user_id');
    }

    public function timeTrackings(): HasMany 
    {
        return $this->hasMany(TimeTracking::class, 'user_id');
    }

    public function checklists(): HasMany 
    {
        return $this->hasMany(Checklist::class, 'created_by');
    }

    public function assignedSelfEvaluations(): BelongsToMany
    {
        return $this->belongsToMany(AssignEvaluation::class, 'assign_self_evaluations')
                ->withPivot(['due_date', 'status','id']);
    }

    public function assignedForEvaluations(): BelongsToMany
    {
        return $this->belongsToMany(AssignEvaluation::class, 'assign_for_evaluations')
                ->withPivot(['status', 'due_date', 'id'])
                ->withTimestamps();
    }

    public function assignedToEvaluations(): BelongsToMany
    {
        return $this->belongsToMany(AssignForEvaluation::class, 'assign_to_evaluations')
                ->withTimestamps();
    }
}
