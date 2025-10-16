<?php
namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Mail\HospitalCredentialsMail;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Lab;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class HospitalController extends Controller
{
    public function index()
    {
        // Fetch hospitals added by the owner also user related to the hospital

        $hospitals = auth()->user()->addedHospitals()
            ->with('user')
            ->get()
            ->map(fn($hospital) => [
                'id'             => encrypt_id($hospital->id),
                'name'           => "{$hospital->user->first_name} {$hospital->user->last_name}",
                'email'          => $hospital->user->email,
                'street_address' => $hospital->street_address,
                'managed_by'     => $hospital->managed_by,
                'status'         => $hospital->status,
                'owner_pic'      => auth()->user()->profile_picture ? asset('portal/assets/upload/profile-images/' . auth()->user()->profile_picture) : asset('portal/assets/images/user.png'),
            ]);

        return view('owner.hospitals.index', compact('hospitals'));
    }
    public function view($encryptedId)
    {
        $id = decrypt_id($encryptedId);

        if (! $id) {
            abort(404);
        }

        // Load only basic hospital info initially
        $hospital = Hospital::with(['user'])
            ->where('id', $id)
            ->firstOrFail();

        return view('owner.hospitals.doctors.index', compact('hospital', 'id'));
    }
    public function loadTabData($id, $tab)
    {
        $id = decrypt_id($id);

        $hospital = Hospital::with(['user'])
            ->where('id', $id)
            ->firstOrFail();

        switch ($tab) {
            case 'doctors':
                $data = $hospital->loadMissing([
                    'doctors.doctor.user',
                    'doctors.doctor.specialty',
                ])->doctors;

                return view('owner.hospitals.partials.doctors', ['doctors' => $data]);

            case 'patients':
                // Following the same logic as index() method but for single hospital

                // Get all doctors of this hospital with their patients and user relation
                $doctors = $hospital->doctors()->with('doctor.patients')->get();

                // Collect unique doctor IDs for this hospital
                $hospitalDoctorIds = $doctors->pluck('doctor.id')->filter();

                // Collect patients directly created by doctors
                $doctorCreatedPatients = collect();
                foreach ($doctors as $doctor) {
                    foreach ($doctor->doctor->patients as $patient) {
                        if ($patient) {
                            $doctorCreatedPatients->push($patient);
                        }
                    }
                }

                // Patients from appointments (non-pending appointments only)
                $appointmentPatientIds = Appointment::whereIn('doctor_id', $hospitalDoctorIds->toArray())
                    ->where('status', '!=', 'Pending')
                    ->pluck('patient_id')
                    ->unique();

                $appointmentPatients = Patient::whereIn('id', $appointmentPatientIds)
                    ->with('user')
                    ->get()
                    ->pluck('user')
                    ->filter();

                // Hospital created patients
                $hospitalCreatedPatients = $hospital->patients()->with('patient')->get();

                // Merge all patient sources and remove duplicates
                $allPatientsUser = $doctorCreatedPatients
                    ->merge($appointmentPatients)
                    ->merge($hospitalCreatedPatients)
                    ->unique('id');
                $patientIds = $allPatientsUser->pluck('id')->unique()->values()->toArray();

                $finalPatients = Patient::whereIn('user_id', $patientIds)
                    ->with(['user', 'appointments'])
                    ->get();

                return view('owner.hospitals.partials.patients', ['patients' => $finalPatients]);

            case 'appointments':
                // Get doctor IDs for this hospital
                $doctors           = $hospital->doctors()->with('doctor')->get();
                $hospitalDoctorIds = $doctors->pluck('doctor.id')->filter()->toArray();

                $appointments = Appointment::with([
                    'doctor.user',
                    'doctor.specialty',
                    'doctor.doctorAvailability',
                    'doctor.doctorCharges',
                    'patient.user',
                ])->whereIn('doctor_id', $hospitalDoctorIds)->paginate(3);

                $doctorsDropdown  = $this->getDoctorsForDropdown($id);
                $patientsDropdown = $this->getPatientsForDropdown($id);

                return view('owner.hospitals.partials.appointments', [
                    'appointments'     => $appointments,
                    'doctorsDropdown'  => $doctorsDropdown,
                    'patientsDropdown' => $patientsDropdown,
                ]);

            case 'pharmacies':
                $data = $hospital->loadMissing(['affiliatedPharmacies.user'])->affiliatedPharmacies;
                return view('owner.hospitals.partials.pharmacies', ['affiliatedPharmacies' => $data]);

            case 'labs':
                $doctors       = $hospital->doctors()->with('doctor')->get();
                $hospitalLabs  = $hospital->labs()->pluck('id');
                $doctorUserIds = $doctors->pluck('doctor.user_id')->filter()->toArray();
                $doctorLabs    = Lab::whereIn('added_by', $doctorUserIds)->pluck('id');
                $allLabIds     = $hospitalLabs->merge($doctorLabs)->unique();
                $labs          = Lab::whereIn('id', $allLabIds->toArray())->get();

                return view('owner.hospitals.partials.labs', ['labs' => $labs]);

            default:
                abort(404);
        }
    }

    public function store(Request $request)
    {

        try {
            $validated = $request->validate([
                'name'           => 'required|string|max:255',
                'street_address' => 'required|string|max:255',
                'managed_by'     => 'required|string|max:255',
                'email'          => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            ]);

            DB::beginTransaction();

            $name      = explode(' ', $validated['name']);
            $firstName = $name[0];
            $lastName  = isset($name[1]) ? $name[1] : '';
            $password  = generateSecurePassword();

            $user = User::create([
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'email'      => strtolower($validated['email']),
                'type'       => 'Hospital',
                'added_by'   => auth()->user()->id,
                'password'   => Hash::make($password),
            ]);

            $user->assignRole('Hospital');

            event(new Registered($user));

            $hospital = Hospital::create([
                'street_address' => $validated['street_address'],
                'managed_by'     => $validated['managed_by'],
                'user_id'        => $user->id,
            ]);

            DB::commit();

            try {
                Mail::to($user->email)->send(new HospitalCredentialsMail([
                    'name'     => $user->first_name . ' ' . $user->last_name,
                    'email'    => $user->email,
                    'password' => $password,
                    'loginUrl' => route('login'), // Make sure you have named your login route
                ]));
            } catch (\Exception $emailException) {
                // Log email error but don't fail the whole operation
                Log::error('Failed to send Hospital credentials email: ' . $emailException->getMessage());
            }

            return response()->json([
                'success'     => true,
                'message'     => 'Hospital created successfully',
                'hospital'    => $hospital,
                'redirectUrl' => route('owner.hospitals.index'),
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }

    }

    public function viewDoctor($encryptedId)
    {
        $doctorId = decrypt_id($encryptedId);
        // dd($doctorId);
        if (! $doctorId) {
            abort(404);
        }

        $doctor = Doctor::with([
            'user',
            'appointments.patient',
            'specialty',
            'doctorAvailability',
            'doctorCharges',

        ])->where('id', $doctorId)->first();
        // dd($doctor);

        return view('owner.hospitals.doctors.view', compact('doctor'));
    }
    public function doctorDestory($encryptedId)
    {
        $doctorId = decrypt_id($encryptedId);

        if (! $doctorId) {
            abort(404);
        }

        $doctor = Doctor::with('user')->find($doctorId);

        $user = $doctor->user;

        if (! $doctor || ! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Doctor not found',
            ], 404);
        }

        // Delete the doctor
        $doctor->delete();
        // Delete the user associated with the doctor
        $user->delete();

        return response()->json([
            'success'     => true,
            'message'     => 'Doctor deleted successfully',
            'redirectUrl' => route('owner.hospitals.index'),
        ]);

    }

    // Add this new method to your controller
    // must be ajax call
    public function getFilteredAppointments($id)
    {
        $id = decrypt_id($id);

        $appointments = Appointment::with([
            'doctor.user',
            'doctor.specialty',
            'doctor.doctorAvailability',
            'doctor.doctorCharges',
            'patient.user',
        ])->where('hospital_id', $id);

        if (request()->has('search')) {
            $search = request('search');
            $appointments->where(function ($query) use ($search) {
                $query->whereHas('doctor.user', function ($q) use ($search) {
                    $q->where('first_name', 'like', "%$search%")
                        ->orWhere('last_name', 'like', "%$search%");
                })
                    ->orWhereHas('patient.user', function ($q) use ($search) {
                        $q->where('first_name', 'like', "%$search%")
                            ->orWhere('last_name', 'like', "%$search%");
                    });
            });
        }

        if (request()->has('filter_type') && request()->has('filter_id')) {
            $filterType = request('filter_type');
            $filterId   = request('filter_id');

            if ($filterType === 'doctor') {
                $appointments->where('doctor_id', $filterId);
            } elseif ($filterType === 'patient') {
                $appointments->where('patient_id', $filterId);
            }
        }

        $appointments = $appointments->paginate(3);

        $doctorsDropdown  = $this->getDoctorsForDropdown($id);
        $patientsDropdown = $this->getPatientsForDropdown($id);
        if (request()->ajax()) {
            return response()->json([
                'html'         => view('owner.hospitals.partials.appointments', [
                    'appointments'     => $appointments,
                    'hospital'         => Hospital::find($id),
                    'search_term'      => request('search', ''),
                    'doctorsDropdown'  => $doctorsDropdown,
                    'patientsDropdown' => $patientsDropdown,
                ])->render(),
                'current_page' => $appointments->currentPage(),
                'last_page'    => $appointments->lastPage(),
            ]);
        }

    }
    protected function getDoctorsForDropdown($hospitalId)
    {
        //  use appointment to get doctors
        $doctors = Appointment::with(['doctor.user'])->where('hospital_id', $hospitalId)->get();

        return $doctors->pluck('doctor')->unique('id');
    }
    protected function getPatientsForDropdown($hospitalId)
    {
        $patients = Appointment::with(['patient.user'])->where('hospital_id', $hospitalId)->get();
        // map array
        return $patients->pluck('patient')->unique('id');

    }

}
