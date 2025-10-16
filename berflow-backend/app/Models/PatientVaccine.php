<?php

namespace App\Models;

use App\Models\Patient;
use App\Models\Hospital;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PatientVaccine extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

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
