<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;

class EmployeeEmergencyContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'emergency_name',
        'emergency_relation',
        'emergency_phone',
    ];

    public function employees()
    {
        return $this->belongsTo(Employee ::class);
    }
}
