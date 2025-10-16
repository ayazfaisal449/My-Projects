<?php
namespace App\Models;

use App\Models\User;
use App\Models\Appointment;
use App\Models\PatientAllergy;
use App\Models\PatientVaccine;
use App\Models\PatientInsurance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');

    }

    public function insurance()
    {
        return $this->hasOne(PatientInsurance::class, 'patient_id');
    }
    public function allergies()
    {
        return $this->belongsTo(PatientAllergy::class, 'patient_id');
    }
    public function allAllergies()
    {
        return $this->hasMany(PatientAllergy::class, 'patient_id');
    }

    public function vaccines()
    {
        return $this->hasMany(PatientVaccine::class, 'patient_id');

    }
    public function surgeries()
    {
        return $this->hasMany(PatientSurgery::class, 'patient_id');

    }
}
