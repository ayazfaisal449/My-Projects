<?php
namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Specialty;
use DB;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['user'] = auth()->user()->load('patient');
        if (! $data['user']->patient) {
            return redirect()->route('patient.profile.index')->with('error', 'Please complete your profile first.');
        }
        $data['appointmentRequests'] = Appointment::where('patient_id', $data['user']->patient->id)
            ->where('status', 'Pending')
            ->with('patient.user')->get();

        $data['allAppointments'] = Appointment::where('patient_id', $data['user']->patient->id)->with('patient')->get();

        return view('patient.appointments.index', $data);
    }

    public function create(Request $request)
    {
        $data['user'] = auth()->user()->load('patient');

        $doctorIds = Appointment::where('patient_id', $data['user']->patient->id)
            ->distinct()
            ->pluck('doctor_id');

        $myDoctorsQuery   = Doctor::with('user', 'doctorAvailability')->whereIn('doctors.id', $doctorIds);
        $specialistsQuery = Doctor::with('user', 'doctorAvailability');

        if ($request->isMethod('post')) {

            $request->validate([
                'date' => 'required|date',
                'time' => 'required',
                'type' => 'required',
            ]);

            if ($request->filled('doctor_id')) {
                $myDoctorsQuery->where('id', $request->input('doctor_id'));
                $specialistsQuery->where('id', $request->input('doctor_id'));
            }

            if ($request->filled('specialty_id')) {
                $myDoctorsQuery->where('specialty_id', $request->input('specialty_id'));
                $specialistsQuery->where('specialty_id', $request->input('specialty_id'));
            }

            if ($request->filled('hospital_id')) {

                $myDoctorsQuery->whereHas('user', function ($query) use ($request) {
                    $query->where('added_by', $request->input('hospital_id'));
                });

                $specialistsQuery->whereHas('user', function ($query) use ($request) {
                    $query->where('added_by', $request->input('hospital_id'));
                });
            }

            if ($request->filled('date')) {
                $dayNumber = \Carbon\Carbon::parse($request->input('date'))->isoFormat('E'); // 1 (Mon) to 7 (Sun)

                $myDoctorsQuery->whereHas('doctorAvailability', function ($query) use ($dayNumber) {
                    $query->where(function ($q) use ($dayNumber) {
                        $q->whereRaw('? BETWEEN day_start AND day_end', [$dayNumber])
                            ->orWhereRaw('day_start > day_end AND (? >= day_start OR ? <= day_end)', [$dayNumber, $dayNumber]);
                    });
                });

                $specialistsQuery->whereHas('doctorAvailability', function ($query) use ($dayNumber) {
                    $query->where(function ($q) use ($dayNumber) {
                        $q->whereRaw('? BETWEEN day_start AND day_end', [$dayNumber])
                            ->orWhereRaw('day_start > day_end AND (? >= day_start OR ? <= day_end)', [$dayNumber, $dayNumber]);
                    });
                });
            }

            //  if ($request->filled('time')) {
            //     $time = \Carbon\Carbon::parse($request->input('time'))->format('H:i:s');

            //     // Apply time filtering with a JOIN
            //     $myDoctorsQuery->join('doctor_availabilities', 'doctors.id', '=', 'doctor_availabilities.doctor_id')
            //         ->whereRaw('? BETWEEN doctor_availabilities.time_start AND doctor_availabilities.time_end', [$time])
            //         ->select('doctors.*');

            //     $specialistsQuery->join('doctor_availabilities', 'doctors.id', '=', 'doctor_availabilities.doctor_id')
            //         ->whereRaw('? BETWEEN doctor_availabilities.time_start AND doctor_availabilities.time_end', [$time])
            //         ->select('doctors.*');
            // }

            if ($request->filled('time')) {
                $time = \Carbon\Carbon::parse($request->input('time'))->format('H:i:s');

                $myDoctorsQuery->whereHas('doctorAvailability', function ($query) use ($time) {
                    $query->whereTime('time_start', '<=', $time)
                        ->whereTime('time_end', '>=', $time);
                });

                $specialistsQuery->whereHas('doctorAvailability', function ($query) use ($time) {
                    $query->whereTime('time_start', '<=', $time)
                        ->whereTime('time_end', '>=', $time);
                });
                // dd($specialistsQuery->dd());
            }

            // if ($request->filled('time')) {

            //     $time = \Carbon\Carbon::parse($request->input('time'))->format('H:i:s');

            //     $myDoctorsQuery->whereHas('doctorAvailability', function ($query) use ($time) {
            //         $query->whereRaw('? BETWEEN time_start AND time_end', [$time]);
            //     });

            //     $specialistsQuery->whereHas('doctorAvailability', function ($query) use ($time) {
            //         $query->whereRaw('? BETWEEN time_start AND time_end', [$time]);
            //     });
            //     // dd($specialistsQuery->get());
            // }
        }

        $data['date'] = $request->input('date') ?? '';
        $data['time'] = $request->input('time') ?? '';
        $data['type'] = $request->input('type') ?? '';

        // $data['specialists']  = $specialistsQuery->whereNotNull('specialty_id')->get();
        if ($request->isMethod('post')) {
            $data['myDoctors']   = $myDoctorsQuery->get();
            $data['specialists'] = $specialistsQuery->get();
        } else {
            $data['myDoctors']   = collect();
            $data['specialists'] = collect();
        }

        $data['hospitals']    = Hospital::with('user')->get();
        $data['doctors']      = Doctor::with('user')->get();
        $data['specialities'] = Specialty::get();
        $data['old']          = $request->all();

        return view('patient.appointments.create', $data);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'hospital_id'  => 'nullable',
                'doctor_id'    => 'nullable',
                'specialty_id' => 'nullable|string|max:255',
                'date'         => 'nullable|date',
                'type'         => 'nullable|string|max:255',
            ]);
            DB::beginTransaction();

            if ($request->input('id')) {
                $existingAppointment = Appointment::where('id', $request->input('id'))
                    ->first(['patient_id', 'hospital_id', 'doctor_id', 'specialty_id', 'date', 'time', 'symptoms_and_condition', 'type', 'status']);

                if ($existingAppointment) {
                    $newData           = $existingAppointment->toArray();
                    $newData['date']   = $request->input('date');
                    $newData['status'] = 'Pending';

                    Appointment::create($newData);
                }

                DB::commit();
                return redirect()->route('patient.appointments.index')->with('success', 'Appointment rescheduled successfully.');
            } else {
                Appointment::query()->create($request->all());

                DB::commit();
                return redirect()->route('patient.appointments.index')->with('success', 'request created successfully');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('patient.appointments.index')->with('error', $e->getMessage());
        }
    }

    public function getDoctorsByHospital($id)
    {
        $doctors = Doctor::whereHas('user', function ($query) use ($id) {
            $query->where('added_by', $id);
        })->get()
            ->map(function ($doctor) {
                return [
                    'id'   => $doctor->id,
                    'name' => $doctor->user->first_name . ' ' . $doctor->user->last_name,
                ];
            });

        return response()->json(['doctors' => $doctors]);
    }
    public function getAllDoctors()
    {
        $doctors = Doctor::with('user')->get();

        return response()->json(['doctors' => $doctors]);
    }

    public function view($encryptedId)
    {

        $appointmentId = decrypt_id($encryptedId);

        $appointment = Appointment::with([
            'patient.user',
            'vitals',
            'symptoms',
            'reasons',
            'diagnosis',
            'notes',
            'prescriptions',
            'labTests',
            'pharmacyPrescription.pharmacy.user',
        ])->findOrFail($appointmentId);

        // dd($data);

        return view('patient.appointments.view', compact('appointment'));
    }

}
