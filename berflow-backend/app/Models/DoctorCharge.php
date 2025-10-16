<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorCharge extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'doctor_id',
        'doctor_service_id',
        'audio_call_appointment',
        'status_audio_call_appointment',
        'video_call_appointment',
        'status_video_call_appointment',
        'physical_appointment',
        'status_physical_appointment',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

}
