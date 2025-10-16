<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorClinic extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'doctor_id',
        'name',
        'phone_number',
        'email',
        'address',
        'latitude',
        'longitude',
    ];
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
