<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PatientAllergy extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];
    protected $table = 'patient_allergies';

    public function patient()
    {
        return $this->belongsTo( Patient::class,'patient_id');
    }
    public function doctor()
    {
        return $this->belongsTo( Doctor::class,'doctor_id');
    }
    public function hospital()
    {
        return $this->belongsTo( Hospital::class,'hospital_id');
    }
}
