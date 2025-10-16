<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vaccine extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'name', 'vaccine_code', 'vaccine_type',
        'date_administered', 'valid_until',
        'hospital_id', 'doctor_id', 'added_by',
    ];
    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id');
    }
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
