<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Patient;
use App\Models\PatientAllergy;
use App\Models\PatientDoctorNote;
use App\Models\PatientSurgery;
use App\Models\PatientVaccine;
use App\Models\VaccineType;
use App\Services\PatientService;
use Illuminate\Support\Facades\Log;

class PatientsController extends Controller
{
    private PatientService $patientService;
    public function __construct(PatientService $patientService)
    {
        $this->patientService = $patientService;
    }
    public function index()
    {
        if (auth()->user()->doctor) {
            $doctor = auth()->user()->doctor;
        } elseif (in_array(auth()->user()->type, ['Doctor Nurse', 'Doctor User'])) {
            $doctor = auth()->user()->addedBy->doctor;
        } else {
            $doctor = null;
        }

        $patientsUser = collect();

        if ($doctor) {

            $createdPatients = $doctor->patients()->with('patient')->get();

            $appointmentPatientIds = Appointment::where('doctor_id', $doctor->id)
                ->where('status', '!=', 'Pending')
                ->pluck('patient_id')
                ->unique();

            $patients = Patient::whereIn('id', $appointmentPatientIds)->with('user')->get();

            $appointmentPatients = collect();

            foreach ($patients as $patient) {
                if ($patient->user) {
                    $appointmentPatients->push($patient->user);
                }
            }

            $patientsUser = $createdPatients
                ->merge($appointmentPatients)
                ->unique('id')
                ->values();
        }
        return view('doctor.patients.index', compact('patientsUser'));
    }
    public function create()
    {
        $vaccine_types = VaccineType::all();
        $doctors       = Doctor::all();
        $hospitals     = Hospital::all();

        return view('doctor.patients.create', compact('doctors', 'hospitals'));
    }
    public function store(StorePatientRequest $request)
    {
        try {
            $data = $request->validated();

            // Insurance (flat)
            $data['insurances'] = [
                'provider'               => $request->input('provider'),
                'number'                 => $request->input('number'),
                'coverage_type'          => $request->input('coverage_type'),
                'send_bill_to_insurance' => $request->input('send_bill_to_insurance'),
            ];
            if ($request->hasFile('attachments')) {
                $data['insurances']['attachments'] = $request->file('attachments');
            }

            // Surgeries
            if ($request->has('surgeries')) {
                foreach ($request->surgeries as $index => $surgery) {
                    $data['surgeries'][$index] = $surgery;
                    if ($request->hasFile("surgeries.$index.attachments")) {
                        $data['surgeries'][$index]['attachments'] = $request->file("surgeries.$index.attachments");
                    }
                }
            }

            // Treatments
            if ($request->has('treatments')) {
                foreach ($request->treatments as $index => $treatment) {
                    $data['treatments'][$index] = $treatment;
                    if ($request->hasFile("treatments.$index.attachments")) {
                        $data['treatments'][$index]['attachments'] = $request->file("treatments.$index.attachments");
                    }
                }
            }

            $this->patientService->createPatient($data);

            return response()->json([
                'success' => true,
                'message' => 'Patient created successfully',
            ], 201);

        } catch (\Exception $e) {
            Log::error('Patient creation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->except(['password']),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create patient. Please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function view($id)
    {
        $patientId = decrypt_id($id);

        $patient   = Patient::findOrFail($patientId);
        $user      = $patient->user;

        $vaccineTypes = VaccineType::all();
        $doctors      = Doctor::with('user')->get();
        $hospitals    = Hospital::with('user')->get();

        $patientVaccines = PatientVaccine::with('doctor.user', 'hospital.user')
            ->where('patient_id', $patientId)
            ->get();

        $patientAllergies = PatientAllergy::with('doctor.user', 'hospital.user')
            ->where('patient_id', $patientId)
            ->get();

        $patientSurgery = PatientSurgery::with('doctor.user', 'hospital.user')
            ->where('patient_id', $patientId)
            ->get();

        $patientDoctorNotes = PatientDoctorNote::with('doctor.user', 'hospital.user')
            ->where('patient_id', $patientId)
            ->get();

        $patientDiagnoses = Patient::with('appointments.diagnosis')
            ->where('id', $patientId)
            ->first();

        $patientVisits = Patient::where('id', $patientId)
            ->whereHas('appointments', function ($query) {
                $query->where('type', 'Physical');
            })
            ->with('appointments.hospital.user', 'appointments.doctor.user')
            ->first();
        $allAppointments = Appointment::where('patient_id', $patientId)->with('patient')->get();

        return view('doctor.patients.view', compact(
            'user',
            'vaccineTypes',
            'doctors',
            'hospitals',
            'patientVaccines',
            'patientAllergies',
            'patientSurgery',
            'patientDoctorNotes',
            'allAppointments',
            'patientDiagnoses',
            'patientVisits',
        ));

    }

}
