<?php
namespace App\Models;

use App\Models\PharmacyAffiliatedHospital;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pharmacy extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function affiliatedHospitals()
    {
        return $this->hasMany(PharmacyAffiliatedHospital::class, 'pharmacy_id');
    }
    public function pharmacyPrescriptions()
    {
        return $this->hasMany(PharmacyPrescription::class, 'pharmacy_id');
    }
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'pharmacy_id');
    }
}
