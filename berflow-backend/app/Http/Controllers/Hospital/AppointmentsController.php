<?php
namespace App\Http\Controllers\Hospital;

use App\Facades\Twilio;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentDiagnose;
use App\Models\AppointmentLabTest;
use App\Models\AppointmentNote;
use App\Models\AppointmentPrescription;
use App\Models\AppointmentReason;
use App\Models\AppointmentSymptom;
use App\Models\AppointmentVital;
use App\Models\Prescription;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AppointmentsController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hospital) {

            $id = auth()->user()->hospital?->id;

        } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

            $id = auth()->user()->addedBy->hospital->id;
        }

        $query = Appointment::with([
            'specialty',
            'doctor.user',
            'patient.user',
        ])->where('hospital_id', $id);

        if ($request->isMethod('post')) {
            if ($request->filled('search')) {
                $query->whereHas('patient.user', function ($q) use ($request) {
                    $search = $request->search;
                    $q->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
                });
            }

            if ($request->filled('from_date') && $request->filled('to_date')) {
                $query->whereBetween('date', [$request->from_date, $request->to_date]);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
        }

        $allAppointments = $query->latest()->get();

        $pendingAppointments = $allAppointments->where('status', 'Pending');
        $patients            = $allAppointments->pluck('patient')->filter()->unique('id')->values();

        return view('hospital.appointments.index', [
            'allAppointments'     => $allAppointments,
            'pendingAppointments' => $pendingAppointments,
            'patients'            => $patients,
            'appointmentCounts'   => [
                'total'   => $allAppointments->count(),
                'pending' => $pendingAppointments->count(),
            ],
        ]);
    }

    public function create($id)
    {
        if (auth()->user()->hospital) {

            $user = auth()->user();

        } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

            $user = auth()->user()->addedBy;
        }

        $labs = auth()->user()->hospital->labs;

        $id          = decrypt_id($id);
        $appointment = Appointment::find($id);

// check status of apointment if start allow otherwise redirect to index
        if ($appointment->status !== 'Start') {
            return redirect()->route('hospital.appointments.index');
        }
        // if ($appointment->isVirtual()) {
        //     return redirect()->route('hospital.appointments.initiate-call', encrypt_id($id))
        //         ->with('info', 'Please complete your call first');
        // }
        // $appointment->status = 'In-progress';

        // $appointment->save();
        return view('hospital.appointments.create', compact('id', 'labs', 'user', 'appointment'));
    }

    public function store(Request $request)
    {
        // Custom validation rules
        $validator = Validator::make($request->all(), [
            'appointment_id'                   => 'required',

            // Vitals validation
            'vitals.*.name'                    => 'required|string|max:255',
            'vitals.*.value'                   => 'required|string|max:255',

            // Symptoms validation
            'symptoms.*'                       => 'required|string|max:255',

            // Reasons validation
            'reasons'                          => 'nullable|string',

            // Diagnosis validation
            'diagnosis'                        => 'nullable|string',

            // Notes validation
            'notes'                            => 'nullable|string',

            // Prescriptions validation
            'prescriptions.*.medicine_name'    => 'required|string|max:255',
            'prescriptions.*.medicine_type'    => 'required|string|max:255',
            'prescriptions.*.dosage'           => 'required|string|max:255',
            'prescriptions.*.length_treatment' => 'required|string|max:255',
            'prescriptions.*.warning'          => 'nullable|string',
            'prescriptions.*.description'      => 'nullable|string',

            // Lab tests validation
            'lab_tests.*.test_name'            => 'required|string|max:255',
            'lab_tests.*.test_type'            => 'nullable|string|max:255',
            'lab_tests.*.instructions'         => 'nullable|string|max:255',
            'lab_tests.*.lab_id'               => 'nullable|integer',
            'lab_tests.*.notes'                => 'nullable|string',
        ], [
            // Custom error messages
            'vitals.*.name.required'                    => 'Vital name is required',
            'vitals.*.value.required'                   => 'Vital value is required',
            'symptoms.*.required'                       => 'Symptom description is required',
            'prescriptions.*.medicine_name.required'    => 'Medicine name is required',
            'prescriptions.*.medicine_type.required'    => 'Medicine type is required',
            'prescriptions.*.dosage.required'           => 'Dosage is required',
            'prescriptions.*.length_treatment.required' => 'Length of treatment is required',
            'lab_tests.*.test_name.required'            => 'Test name is required',
        ]);

        if ($validator->fails()) {
            // dd($validator->errors());
            return redirect()->back()
                ->withError('Please fill in all the required fields.')
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $appointmentId = decrypt_id($request->appointment_id);
            $addedBy       = Auth::id();

            // Save Vitals
            if ($request->has('vitals') && is_array($request->vitals)) {
                foreach ($request->vitals as $vital) {
                    if (! empty($vital['name']) && ! empty($vital['value'])) {
                        AppointmentVital::create([
                            'appointment_id' => $appointmentId,
                            'name'           => $vital['name'],
                            'value'          => $vital['value'],
                            'added_by'       => $addedBy,
                        ]);
                    }
                }
            }

            // Save Symptoms
            if ($request->has('symptoms') && is_array($request->symptoms)) {
                foreach ($request->symptoms as $symptom) {
                    if (! empty($symptom)) {
                        AppointmentSymptom::create([
                            'appointment_id' => $appointmentId,
                            'symptom'        => $symptom,
                            'added_by'       => $addedBy,
                        ]);
                    }
                }
            }

            // Save Reasons
            if (! empty($request->reasons)) {
                AppointmentReason::create([
                    'appointment_id' => $appointmentId,
                    'reasons'        => $request->reasons,
                    'added_by'       => $addedBy,
                ]);
            }

            // Save Diagnosis
            if (! empty($request->diagnosis)) {
                AppointmentDiagnose::create([
                    'appointment_id' => $appointmentId,
                    'diagnosis'      => $request->diagnosis,
                    'added_by'       => $addedBy,
                ]);
            }

            // Save Notes
            if (! empty($request->notes)) {
                AppointmentNote::create([
                    'appointment_id' => $appointmentId,
                    'notes'          => $request->notes,
                    'added_by'       => $addedBy,
                ]);
            }

            // Save Prescriptions
            if ($request->has('prescriptions') && is_array($request->prescriptions)) {
                foreach ($request->prescriptions as $prescription) {
                    if (! empty($prescription['medicine_name'])) {
                        AppointmentPrescription::create([
                            'appointment_id'   => $appointmentId,
                            'medicine_name'    => $prescription['medicine_name'],
                            'medicine_type'    => $prescription['medicine_type'],
                            'dosage'           => $prescription['dosage'],
                            'length_treatment' => $prescription['length_treatment'],
                            'warning'          => $prescription['warning'] ?? null,
                            'description'      => $prescription['description'] ?? null,
                            'added_by'         => $addedBy,
                        ]);
                    }
                }
            }

            if ($request->has('prescriptions') && is_array($request->prescriptions)) {

                Prescription::create([
                    'appointment_id' => $appointmentId,
                    'status'         => 'Pending',
                ]);
            }

            // Save Lab Tests
            if ($request->has('lab_tests') && is_array($request->lab_tests)) {
                foreach ($request->lab_tests as $labTest) {
                    if (! empty($labTest['test_name'])) {
                        AppointmentLabTest::create([
                            'appointment_id' => $appointmentId,
                            'test_name'      => $labTest['test_name'],
                            'test_type_id'   => $labTest['test_type'] ?? null,
                            'instructions'   => $labTest['instructions'] ?? null,
                            'lab_id'         => $labTest['lab_id'] ?? null,
                            'notes'          => $labTest['notes'] ?? null,
                            'added_by'       => $addedBy,
                        ]);
                    }
                }
            }
            Appointment::where('id', $appointmentId)->update(['status' => 'Completed']);
            DB::commit();

            return redirect()->route('hospital.appointments.index', $appointmentId)
                ->with('success', 'Appointment data saved successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred while saving the appointment data. Please try again.');
        }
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

        return view('hospital.appointments.view', compact('appointment'));
    }

    public function approve($encryptedId)
    {
        try {
            $id          = decrypt_id($encryptedId);
            $appointment = Appointment::findOrFail($id);

            $appointment->update(['status' => 'Start']);

            return response()->json([
                'message' => 'Appointment approved successfully',
                'status'  => 'approved',
            ]);

        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json(['message' => 'Invalid appointment'], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Approval failed'], 500);
        }
    }

    public function reject($encryptedId)
    {
        try {
            $id          = decrypt_id($encryptedId);
            $appointment = Appointment::findOrFail($id);

            $appointment->update(['status' => 'Cancelled']);

            return response()->json([
                'message' => 'Appointment rejected successfully',
                'status'  => 'rejected',
            ]);

        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json(['message' => 'Invalid appointment'], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Rejection failed'], 500);
        }
    }

    public function reschedule(Request $request)
    {
        try {
            // Validation
            $validator = Validator::make($request->all(), [
                'id'   => 'required',
                'date' => 'required|date|after_or_equal:today',
            ], [
                'date.after_or_equal' => 'The appointment date must be today or a future date.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $id          = $request->input('id');
            $decryptedId = decrypt_id($id);
            $date        = $request->input('date');

            DB::beginTransaction();

            // Find the appointment
            $existingAppointment = Appointment::where('id', $decryptedId)
                ->first(['id', 'patient_id', 'hospital_id', 'doctor_id', 'specialty_id', 'date', 'time', 'symptoms_and_condition', 'type', 'status']);

            if (! $existingAppointment) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Appointment not found.',
                ], 404);
            }

            $today        = Carbon::today();
            $existingDate = Carbon::parse($existingAppointment->date);
            $newDate      = Carbon::parse($date);

            // Check if the new date is different from current date
            if ($existingDate->format('Y-m-d') === $newDate->format('Y-m-d')) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Please select a different date than the current appointment date.',
                ], 400);
            }

            // Check doctor availability (optional enhancement)
            $conflictingAppointment = Appointment::where('doctor_id', $existingAppointment->doctor_id)
                ->where('date', $date)
                ->where('time', $existingAppointment->time)
                ->where('id', '!=', $decryptedId)
                ->where('status', '!=', 'Cancelled')
                ->first();

            if ($conflictingAppointment) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'The selected date and time slot is already booked. Please choose a different date.',
                ], 400);
            }

            if ($existingDate->isFuture() || $existingDate->isToday()) {
                // If current date is not passed, just update it
                $existingAppointment->update([
                    'date'       => $date,
                    'status'     => 'Pending',
                    'updated_at' => now(),
                ]);

                $updatedAppointment = $existingAppointment;
            } else {
                // If current date is passed, create a new appointment
                $newData               = $existingAppointment->toArray();
                $newData['date']       = $date;
                $newData['status']     = 'Pending';
                $newData['created_at'] = now();
                $newData['updated_at'] = now();
                unset($newData['id']); // Remove id for creation

                $updatedAppointment = Appointment::create($newData);

                // Optionally, you might want to mark the old appointment as 'Rescheduled'
                $existingAppointment->update(['status' => 'Pending']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Appointment has been rescheduled successfully!',
                'data'    => [
                    'appointment_id' => $updatedAppointment->id,
                    'new_date'       => $date,
                    'status'         => $updatedAppointment->status,
                    'doctor_name'    => $updatedAppointment->doctor->name ?? 'N/A', // Assuming relationship exists
                ],
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            // Log the error
            Log::error('Appointment reschedule failed: ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'user_id'      => auth()->id(),
                'trace'        => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while rescheduling the appointment. Please try again.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
    public function getAppointmentDetails($id)
    {
        try {
            $decryptedId = decrypt_id($id);

            $appointment = Appointment::with(['doctor.user', 'hospital.user', 'specialty'])
                ->where('id', $decryptedId)
                ->first();
            // dd($appointment);
            if (! $appointment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Appointment not found.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data'    => [
                    'doctor_name' => $appointment->doctor?->user?->first_name . ' ' . $appointment->doctor?->user?->last_name ?? 'N/A',
                    'location'    => $appointment->hospital ? $appointment->hospital->street_address . ', ' . $appointment->hospital->city . ', ' . $appointment->hospital->state . ' ' . $appointment->hospital->zip_code : 'N/A',
                    'symptoms'    => $appointment->symptoms_and_condition,
                    'date'        => $appointment->date,
                    'time'        => $appointment->time,
                    'status'      => $appointment->status,
                ],
            ]);

        } catch (\Exception $e) {
            // dd($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching appointment details.',
            ], 500);
        }
    }

    public function initiateCall($id)
    {
        $id          = decrypt_id($id);
        $appointment = Appointment::findOrFail($id);

        if ($appointment->isPhysical()) {
            return redirect()->route('hospital.appointments.create', encrypt_id($id));
        }

        // Your Twilio setup logic here
        $roomName = "appt_{$appointment->id}_" . Str::random(6);

        return view('hospital.appointments.virtual_call', [
            'roomName' => $roomName,
            'type'     => $appointment->type,
            'token'    => Twilio::generateVideoToken($roomName),
        ]);
    }

}
