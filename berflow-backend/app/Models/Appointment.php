<?php
namespace App\Models;

use App\Models\AppointmentDiagnose;
use App\Models\AppointmentLabTest;
use App\Models\AppointmentNote;
use App\Models\AppointmentPrescription;
use App\Models\AppointmentReason;
use App\Models\AppointmentSymptom;
use App\Models\AppointmentVital;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\LabReport;
use App\Models\Patient;
use App\Models\PatientAllergy;
use App\Models\PharmacyPrescription;
use App\Models\Prescription;
use App\Models\Specialty;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];
    protected $appends = ['formatted_date_time'];
    protected $casts   = [
        'google_event_id'   => 'array',
        'google_event_link' => 'array',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    public function appointmentLabTests()
    {
        return $this->hasMany(AppointmentLabTest::class);
    }
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function prescription()
    {
        return $this->hasOne(Prescription::class, 'appointment_id');
    }

    public function pharmacyPrescription()
    {
        return $this->hasOne(PharmacyPrescription::class, 'appointment_id');
    }
    public function appointmentPrescriptions()
    {
        return $this->hasMany(AppointmentPrescription::class, 'appointment_id');
    }

    public function vitals()
    {
        return $this->hasMany(AppointmentVital::class);
    }

    public function symptoms()
    {
        return $this->hasMany(AppointmentSymptom::class);
    }

    public function reasons()
    {
        return $this->hasOne(AppointmentReason::class);
    }

    public function diagnosis()
    {
        return $this->hasOne(AppointmentDiagnose::class);
    }

    public function notes()
    {
        return $this->hasOne(AppointmentNote::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(AppointmentPrescription::class);
    }

    public function labTests()
    {
        return $this->hasMany(AppointmentLabTest::class);
    }

    public function alergies()
    {
        return $this->hasMany(PatientAllergy::class);
    }
    // In your Appointment model
    public function isVirtual()
    {
        return in_array($this->type, ['Video Call', 'Audio Call']);
    }

    public function isPhysical()
    {
        return $this->type === 'Physical';
    }

    public function labReport()
    {
        return $this->hasOne(LabReport::class);
    }
    public function getFormattedDateTimeAttribute()
    {
        return Carbon::parse($this->date . ' ' . $this->time)->format('Y-m-d H:i:s');
    }
}
