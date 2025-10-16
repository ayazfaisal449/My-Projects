<?php
namespace App\Models;

use App\Models\Appointment;
use App\Models\Pharmacy;
use App\Models\PharmacyAffiliatedHospital;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hospital extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'added_by',
        'street_address',
        'managed_by',
        'user_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctors()
    {
        return $this->hasMany(User::class, 'added_by', 'user_id')->where('type', 'Doctor');
    }
    public function patients()
    {
        return $this->hasMany(User::class, 'added_by', 'user_id')->where('type', 'Patient');
    }
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function pharmacyAffiliations()
    {
        return $this->hasMany(PharmacyAffiliatedHospital::class, 'hospital_id');
    }

    public function affiliatedPharmacies()
    {
        return $this->belongsToMany(
            Pharmacy::class,
            'pharmacy_affiliated_hospitals',
            'hospital_id',
            'pharmacy_id',
            'id',
            'id'
        )->wherePivotNull('deleted_at');
    }

    public function labs()
    {
        return $this->hasMany(Lab::class, 'added_by', 'user_id');
    }

    public function vaccines()
    {
        return $this->hasMany(Vaccine::class);
    }

}
