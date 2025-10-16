<?php
namespace App\Http\Controllers\Hospital;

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
    // public function index()
    // {

    //     if(auth()->user()->hospital){

    //         $user = auth()->user();

    //     }elseif(auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User'){

    //         $user = auth()->user()->addedBy;
    //     }

    //     // Fetch all patients for the hospital
    //     $patientsUser = $user->hospital?->patients()?->with('patient')?->get();

    //     return view('hospital.patients.index', compact('patientsUser'));
    // }


    public function index()
    {
        if (auth()->user()->hospital) {
            $hospital = auth()->user()->hospital;
        } elseif (in_array(auth()->user()->type, ['Hospital Nurse', 'Hospital User'])) {
            $hospital = auth()->user()->addedBy->hospital;
        } else {
            $hospital = null;
        }

        $patientsUser = collect();

        if ($hospital) {
            // Get all doctors of this hospital with their patients and user relation
            $doctors = $hospital->doctors()->with('doctor.patients')->get();

            // Collect patients directly created by doctors
            $doctorCreatedPatients = collect();
            foreach ($doctors as $doctor) {
                foreach ($doctor->doctor->patients as $patient) {
                    if ($patient) {
                        $doctorCreatedPatients->push($patient);
                    }
                }
            }
            // Patients from appointments

            $doctorIds = $hospital->doctors()
                ->with('doctor')
                ->get()
                ->pluck('doctor.id')
                ->filter()
                ->toArray();


            $appointmentPatientIds = Appointment::whereIn('doctor_id', $doctorIds)
                ->where('status', '!=', 'Pending')
                ->pluck('patient_id')
                ->unique();

            $appointmentPatients = Patient::whereIn('id', $appointmentPatientIds)
                ->with('user')
                ->get()
                ->pluck('user')
                ->filter();


            $hospitalCreatedPatients = $hospital?->patients()?->with('patient')?->get();
            // Merge and remove duplicates
            $patientsUser = $doctorCreatedPatients
                ->merge($appointmentPatients)->merge($hospitalCreatedPatients)
                ->unique('id')
                ->values();
        }
        
        return view('hospital.patients.index', compact('patientsUser'));
    }




    public function create()
    {
        $vaccine_types = VaccineType::all();
        $doctors       = Doctor::all();
        $hospitals     = Hospital::all();

        return view('hospital.patients.create', compact('doctors', 'hospitals'));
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

        return view('hospital.patients.view', compact(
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
            'patientVisits'
        ));

    }

}
