<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentPrescription extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'appointment_id',
        'medicine_name',
        'medicine_type',
        'dosage',
        'length_treatment',
        'warning',
        'description',
        'added_by',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
