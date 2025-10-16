<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorService extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'doctor_id',
        'service',
    ];
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
