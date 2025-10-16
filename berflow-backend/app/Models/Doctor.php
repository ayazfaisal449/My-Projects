<?php
namespace App\Models;

use App\Models\DoctorAvailability;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id',
        'gender',
        'phone_number',
        'specialty_id',
        'department',
        'services',
        'specialty_area_expertise',
        'street_address',
        'city',
        'state',
        'zip_code',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }
    public function doctorAvailability()
    {
        return $this->hasOne(DoctorAvailability::class, 'doctor_id');
    }
    public function doctorCharges()
    {
        return $this->hasOne(DoctorCharge::class, 'doctor_id');
    }
    public function doctorQualifications()
    {
        return $this->hasMany(DoctorQualification::class, 'doctor_id');
    }
    public function affiliatedHospital()
    {
        return $this->belongsTo(Hospital::class, 'user.added_by', 'id');
    }
    public function vaccines()
    {
        return $this->hasMany(Vaccine::class);
    }
    
    public function patients()
    {
        return $this->hasMany(User::class, 'added_by', 'user_id')->where('type', 'Patient');
    }


    // public function appointmentHospitals()
    // {
    //     return $this->hasManyThrough(
    //         Hospital::class,
    //         Appointment::class,
    //         'doctor_id',
    //         'id',
    //         'id',
    //         'hospital_id'
    //     );
    // }
    // public function delete(){
    //     // Soft delete the doctor and related models
    //     $this->appointments()->delete();
    //     $this->doctorAvailability()->delete();
    //     $this->doctorCharges()->delete();
    //     return parent::delete();
    // }
    public function getIsAffiliatedAttribute()
    {
        return ! is_null($this->user->added_by);
    }
    public function labs()
    {
        return $this->hasMany(Lab::class, 'added_by', 'user_id');
    }
    public function doctorServices()
    {
        return $this->hasMany(DoctorService::class);
    }
    public function doctorClinics()
    {
        return $this->hasOne(DoctorClinic::class, 'doctor_id');
    }

}
