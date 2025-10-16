<?php
namespace App\Models;

use App\Models\Tax;
use App\Models\User;
use App\Models\Shift;
use App\Models\Employee;
use App\Models\Location;
use App\Models\JobCarrer;
use App\Models\Deducation;
use App\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\CompanySalary;

class Company extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'company_name',
        'rep_name',
        'company_trn',
        'company_rep_name',
        'company_nis',
        'company_phone',
        'company_address',
        'company_city',
        'company_post_office',
        'company_parish',
    ];

    /**
     * Relationship: A company belongs to a user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'company_id');
    }

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }

    public function jobsCarer(): HasMany
    {
        return $this->hasMany(JobCarrer::class, 'company_id');
    }

    public function paytypes(): HasMany
    {
        return $this->hasMany(PayType::class);
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class);
    }

    public function deductions(): HasMany
    {
        return $this->hasMany(Deducation::class);
    }

    public function taxes(): HasMany
    {
        return $this->hasMany(Tax::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function companySalary(): HasOne 
    {
        return $this->hasOne(CompanySalary::class, 'company_id');
    }

    public function paySchedule(): HasOne
    {
        return $this->hasOne(PaySchedule::class, 'company_id');
    }

    public function leaveTypes(): HasMany 
    {
        return $this->hasMany(LeaveType::class, 'company_id');
    }

    public function checklists(): HasMany 
    {
        return $this->hasMany(Checklist::class, 'company_id');
    }

    public function jobs(): HasMany 
    {
        return $this->hasMany(JobPost::class, 'company_id');
    }

    public function scales(): HasMany 
    {
        return $this->hasMany(Scale::class, 'company_id');
    }

    public function evaluationTemplates(): HasMany 
    {
        return $this->hasMany(EvaluationTemplate::class, 'company_id');
    }

    public function payrolls(): HasMany 
    {
        return $this->hasMany(Payroll::class, 'company_id');
    }

    public function defaultPayroll() 
    {
        return $this->payrolls()->where('type','default');
    }

    public function conversations(): HasMany 
    {
        return $this->hasMany(Conversation::class,'company_id');
    }
}
