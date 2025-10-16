<?php
namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Lab;
use App\Models\Patient;
use App\Models\PharmacyAffiliatedHospital;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get all hospitals owned by this user
        $hospitals = $user->addedHospitals()
            ->with(['doctors', 'patients'])
            ->get();

        // Initialize collections to track unique items across all hospitals
        $allPatientsUser   = collect();
        $allDoctorIds      = collect();
        $allAppointmentIds = collect();
        $allLabIds         = collect();
        $allPharmacyIds    = collect();

        foreach ($hospitals as $hospital) {
            // Get all doctors of this hospital with their patients and user relation
            $doctors = $hospital->doctors()->with('doctor.patients')->get();

            // Collect unique doctor IDs
            $hospitalDoctorIds = $doctors->pluck('doctor.id')->filter();
            $allDoctorIds      = $allDoctorIds->merge($hospitalDoctorIds);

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

            // Merge hospital patients and add to global collection
            $hospitalPatientsUser = $doctorCreatedPatients
                ->merge($appointmentPatients)
                ->merge($hospitalCreatedPatients)
                ->unique('id');

            $allPatientsUser = $allPatientsUser->merge($hospitalPatientsUser);

            // Collect unique appointment IDs
            $hospitalAppointmentIds = Appointment::whereIn('doctor_id', $hospitalDoctorIds->toArray())
                ->pluck('id');
            $allAppointmentIds = $allAppointmentIds->merge($hospitalAppointmentIds);

            // Collect unique lab IDs
            $hospitalLabs   = $hospital->labs()->pluck('id');
            $doctorUserIds  = $doctors->pluck('doctor.user_id')->filter()->toArray();
            $doctorLabs     = Lab::whereIn('added_by', $doctorUserIds)->pluck('id');
            $hospitalLabIds = $hospitalLabs->merge($doctorLabs);
            $allLabIds      = $allLabIds->merge($hospitalLabIds);

            // Collect unique pharmacy IDs
            $hospitalPharmacyIds = PharmacyAffiliatedHospital::where('hospital_id', $hospital->id)
                ->pluck('pharmacy_id');
            $allPharmacyIds = $allPharmacyIds->merge($hospitalPharmacyIds);
        }

        // Remove duplicates and get final counts
        $totalPatients     = $allPatientsUser->unique('id')->count();
        $totalAppointments = $allAppointmentIds->unique()->count();
        $totalDoctors      = $allDoctorIds->unique()->count();
        $totalLabs         = $allLabIds->unique()->count();
        $totalPharmacies   = $allPharmacyIds->unique()->count();

        // Get overall appointment statistics for pie chart (all time, all hospitals)
        $overallDoctorIds = $allDoctorIds->unique()->values()->toArray();

        // Calculate overall appointment type statistics for pie chart (independent of filters)
        $overallAppointmentStats = [
            'Physical'   => 0,
            'Audio Call' => 0,
            'Video Call' => 0,
        ];

        $allAppointments = Appointment::whereIn('doctor_id', $overallDoctorIds)->get();

        foreach ($allAppointments as $appointment) {
            $type = $appointment->type ?? 'Physical';
            if (isset($overallAppointmentStats[$type])) {
                $overallAppointmentStats[$type]++;
            }
        }

        // Calculate overall percentages
        $totalOverallAppointments      = array_sum($overallAppointmentStats);
        $overallAppointmentPercentages = [];

        if ($totalOverallAppointments > 0) {
            foreach ($overallAppointmentStats as $type => $count) {
                $overallAppointmentPercentages[$type] = round(($count / $totalOverallAppointments) * 100, 1);
            }
        } else {
            $overallAppointmentPercentages = [
                'Physical'   => 0,
                'Audio Call' => 0,
                'Video Call' => 0,
            ];
        }

        // Get today's appointments for initial table display
        $todayAppointments = Appointment::whereIn('doctor_id', $overallDoctorIds)
            ->whereDate('date', now()->format('Y-m-d'))
            ->with(['patient.user', 'doctor.user', 'hospital'])
            ->orderBy('time', 'asc')
            ->get();

        // Get quote service
        $quoteService = app('quote-service');
        $quote        = $quoteService->getQuote('owner');
        $dailyQuote   = $quote;

        // Pass totals to view
        return view('owner.dashboard.index', [
            'totalPatients'          => $totalPatients,
            'totalAppointments'      => $totalAppointments,
            'totalDoctors'           => $totalDoctors,
            'totalLabs'              => $totalLabs,
            'totalPharmacies'        => $totalPharmacies,
            'hospitals'              => $hospitals,
            'todayAppointments'      => $todayAppointments,
            'appointmentStats'       => $overallAppointmentStats,       // Use overall stats for pie chart
            'appointmentPercentages' => $overallAppointmentPercentages, // Use overall percentages for pie chart
            'dailyQuote'             => $dailyQuote,
        ]);
    }

    public function filterAppointments(Request $request)
    {
        $user       = auth()->user();
        $hospitalId = $request->input('hospital_id', 'all');
        $date       = $request->input('date', now()->format('Y-m-d')); // Default to today

        // Get all hospitals owned by this user
        $hospitals = $user->addedHospitals()
            ->with(['doctors'])
            ->get();

        // Collect all doctor IDs based on filter
        $doctorIds = collect();

        if ($hospitalId === 'all') {
            // Get all doctors from all hospitals
            foreach ($hospitals as $hospital) {
                $hospitalDoctorIds = $hospital->doctors()
                    ->with('doctor')
                    ->get()
                    ->pluck('doctor.id')
                    ->filter();
                $doctorIds = $doctorIds->merge($hospitalDoctorIds);
            }
        } else {
            // Get doctors from specific hospital
            $hospital = $hospitals->where('id', $hospitalId)->first();
            if ($hospital) {
                $doctorIds = $hospital->doctors()
                    ->with('doctor')
                    ->get()
                    ->pluck('doctor.id')
                    ->filter();
            }
        }

        // Remove duplicate doctor IDs
        $doctorIds = $doctorIds->unique()->values()->toArray();

        // Get appointments for the specified date (for table display only)
        $appointments = Appointment::whereIn('doctor_id', $doctorIds)
            ->whereDate('date', $date)
            ->with(['patient.user', 'doctor.user', 'hospital'])
            ->orderBy('time', 'asc')
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'success'                     => true,
                'appointments'                => $appointments->map(function ($appointment) {
                    return [
                        'id'               => $appointment->id,
                        'patient_name'     => ($appointment?->patient?->user?->first_name . ' ' . $appointment?->patient?->user?->last_name) ?? 'N/A',
                        'patient_avatar'   => $appointment?->patient?->user?->getUserPic() ?? asset('portal/assets/img/team-3.jpg'),
                        'appointment_type' => $appointment->type ?? 'Physical',
                        'appointment_date' => $appointment->date ? \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') : 'N/A',
                        'appointment_time' => $appointment->time ? \Carbon\Carbon::parse($appointment->time)->format('h:i A') : 'N/A',
                        'status'           => $appointment->status ?? 'Pending',
                        'doctor_name'      => $appointment->doctor?->user?->first_name . ' ' . $appointment->doctor?->user?->last_name ?? 'N/A',
                        'hospital_name'    => $appointment->hospital?->user?->first_name . ' ' . $appointment->hospital?->user?->last_name ?? 'N/A',
                    ];
                }),
                'filtered_appointments_count' => $appointments->count(),
            ]);
        }

        // For non-AJAX requests, return view with data
        return view('owner.dashboard.appointments', compact(
            'appointments',
            'hospitals',
            'hospitalId',
            'date'
        ));
    }
}
