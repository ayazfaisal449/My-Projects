<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lab extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    public function appointmentLabTests()
    {
        return $this->hasMany(AppointmentLabTest::class);
    }
    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'added_by');
    }

}
