<?php
namespace App\Models;

use App\Models\Appointment;
use App\Models\Lab;
use App\Models\LabReport;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentLabTest extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'appointment_id',
        'test_name',
        'test_type_id',
        'instructions',
        'lab_id',
        'notes',
        'attachments',
        'added_by',
    ];
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
    public function report()
    {
        return $this->belongsTo(LabReport::class, 'lab_id');
    }
    public function lab()
    {
        return $this->belongsTo(Lab::class, 'lab_id');
    }
    public function appointmentLabTests()
    {
        return $this->belongsTo(Lab::class, 'lab_id');
    }
    public function appointmentLabTestReport()
    {
        return $this->belongsTo(LabReport::class, 'id','appointment_lab_test_id');
    }

}
