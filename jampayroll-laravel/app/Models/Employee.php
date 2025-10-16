<?php

namespace App\Models;

use App\Models\EmployeeCompensation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id', 
        'created_by',
        'policy_id',
        'trn', 
        'nis_id', 
        'first_name', 
        'last_name', 
        'dob',
        'mobile', 
        'email', 
        'gender', 
        'martial_status', 
        'nationality',
        'comment',
    ]; 

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function address(): HasOne
    {
        return $this->hasOne(EmployeeAddress::class);
    }

    public function companyDetails(): HasOne
    {
        return $this->hasOne(EmployeeCompanyDetail::class);
    }

    public function compensations(): HasMany
    {
        return $this->hasMany(EmployeeCompensation::class);
    }

    public function deductions(): HasMany
    {
        return $this->hasMany(EmployeeDeduction::class);
    }

    public function tax(): HasOne
    {
        return $this->hasOne(EmployeeTax::class);
    }

    public function emergencyContacts(): HasMany
    {
        return $this->hasMany(EmployeeEmergencyContact::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function bank(): HasOne 
    {
        return $this->hasOne(EmployeeBank::class);
    }

    public function leaveRequests(): HasMany 
    {
        return $this->hasMany(LeaveRequest::class, 'employee_id');
    }
    
    public function policy(): BelongsTo 
    {
        return $this->belongsTo(AccuralPolicies::class, 'policy_id', 'id');
    }

    public function leaveBalances(): HasMany
    {
        return $this->hasMany(EmployeeLeaveBalance::class, 'employee_id');
    }

    public function payrollItems(): HasMany 
    {
        return $this->hasMany(PayrollItem::class, 'employee_id');
    }
}
