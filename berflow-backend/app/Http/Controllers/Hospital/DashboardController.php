<?php
namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Lab;
use App\Models\Patient;
use App\Models\PharmacyAffiliatedHospital;
use App\Services\GoogleCalendarService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $googleCalendarService;

    public function __construct(GoogleCalendarService $googleCalendarService)
    {
        $this->googleCalendarService = $googleCalendarService;
    }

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
                ->merge($appointmentPatients)
                ->merge($hospitalCreatedPatients)
                ->unique('id')
                ->values();

            // Count the patients
            $patientCount     = $patientsUser->count();
            $appointmentCount = Appointment::whereIn('doctor_id', $doctorIds)->count(); // Added ->count()
            $doctorCount      = $doctors->count();
            $hospitalLabs     = $hospital->labs()->count();
            $doctorUserIds    = $doctors->pluck('doctor.user_id')->filter()->toArray();
            $doctorLabs       = Lab::whereIn('added_by', $doctorUserIds)->count();
            $totalLabs        = $hospitalLabs + $doctorLabs;
            $pharmacyCount    = PharmacyAffiliatedHospital::where('hospital_id', $hospital->id)->count();
            $quoteService     = app('quote-service');
            $quote            = $quoteService->getQuote('hospital');
            $dailyQuote       = $quote;

            // Pass counts to view instead of echoing
            return view('hospital.dashboard.index', [
                'patientCount'     => $patientCount,
                'appointmentCount' => $appointmentCount,
                'doctorCount'      => $doctorCount,
                'totalLabs'        => $totalLabs,
                'pharmacyCount'    => $pharmacyCount,
                'doctors'          => $doctors,
                'dailyQuote'       => $dailyQuote,
            ]);
        }

        return view('hospital.dashboard.index');
    }
    public function googleAuth()
    {
        $authUrl = $this->googleCalendarService->getAuthUrl();
        return redirect($authUrl);
    }
    public function googleCallback(Request $request)
    {
        $code = $request->get('code');

        if (! $code) {
            return redirect()->route('hospital.dashboard')->with('error', 'Authentication failed');
        }

        $result = $this->googleCalendarService->handleCallback($code);
        // dd($result);

        if ($result['success']) {
            return redirect()->route('hospital.dashboard')->with('success', 'Google Calendar connected!');
        }

        return redirect()->route('hospital.dashboard')->with('error', $result['message']);
    }

    public function addToGoogleCalendar(Request $request)
    {
        try {
            $appointmentId = $request->input('appointment_id');
            $appointment   = Appointment::with(['patient.user', 'doctor.user'])->findOrFail($appointmentId);

            // Check ownership
            if (auth()->user()->hospital) {
                $hospital = auth()->user()->hospital;
            } elseif (in_array(auth()->user()->type, ['Hospital Nurse', 'Hospital User'])) {
                $hospital = auth()->user()->addedBy->hospital;
            } else {
                $hospital = null;
            }
            if (! $hospital) {
                return response()->json(['success' => false, 'message' => 'Unauthorized']);
            }

            $eventIds   = $appointment->google_event_id ?? [];
            $eventLinks = $appointment->google_event_link ?? [];
            $user       = auth()->user();

            // Check if already added
            if (isset($eventIds[$user->id])) {
                return response()->json(['success' => false, 'message' => 'Already added to your calendar']);
            }

            // Prepare data
            $startDateTime = Carbon::parse($appointment->date . ' ' . $appointment->time);
            $endDateTime   = $startDateTime->copy()->addHour();

            $appointmentData = [
                'title'          => "Appointment: {$appointment->patient->user->first_name} {$appointment->patient->user->last_name}",
                'description'    => "Type: {$appointment->type}\nDoctor: Dr. {$appointment->doctor->user->first_name} {$appointment->doctor->user->last_name}",
                'start_datetime' => $startDateTime->toISOString(),
                'end_datetime'   => $endDateTime->toISOString(),
                'attendees'      => [
                    ['email' => $appointment->patient->user->email, 'displayName' => $appointment->patient->user->first_name . ' ' . $appointment->patient->user->last_name],
                    ['email' => $appointment->doctor->user->email, 'displayName' => 'Dr. ' . $appointment->doctor->user->first_name . ' ' . $appointment->doctor->user->last_name],
                ],
            ];
            // dd($appointmentData);
            $result = $this->googleCalendarService->createEvent($appointmentData);

            if ($result['success']) {
                $eventIds[$user->id]   = $result['event_id'];
                $eventLinks[$user->id] = $result['html_link'];

                $appointment->update([
                    'google_event_id'   => $eventIds,
                    'google_event_link' => $eventLinks,
                ]);

                return response()->json([
                    'success'    => true,
                    'message'    => 'Added to your Google Calendar successfully',
                    'event_link' => $result['html_link'],
                ]);

            }

            // Check if authentication needed
            if (isset($result['needs_auth'])) {
                return response()->json([
                    'success'    => false,
                    'message'    => $result['message'],
                    'needs_auth' => true,
                    'auth_url'   => $this->googleCalendarService->getAuthUrl(),
                ]);
            }

            return response()->json(['success' => false, 'message' => $result['message']]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    public function removeFromGoogleCalendar(Request $request)
    {
        try {
            $appointmentId = $request->input('appointment_id');
            $user          = auth()->user();
            $appointment   = Appointment::findOrFail($appointmentId);

            $eventIds   = $appointment->google_event_id ?? [];
            $eventLinks = $appointment->google_event_link ?? [];

            if (! isset($eventIds[$user->id])) {
                return response()->json([
                    'success' => false,
                    'message' => 'No Google Calendar event found for this user',
                ]);
            }

            // Delete from Google Calendar
            $result = $this->googleCalendarService->deleteEvent($eventIds[$user->id]);

            if ($result['success']) {
                // Remove just this user's event from the JSON
                unset($eventIds[$user->id]);
                unset($eventLinks[$user->id]);

                $appointment->update([
                    'google_event_id'   => $eventIds,
                    'google_event_link' => $eventLinks,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Removed from your Google Calendar',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }
    public function getCalendarEvents(Request $request)
    {
        $doctorId = $request->input('doctor_id');
        $month    = $request->input('month');
        $year     = $request->input('year');

        $hospital = auth()->user()->hospital ?? auth()->user()->addedBy->hospital ?? null;

        if (! $hospital) {
            return response()->json([]);
        }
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
        $query = Appointment::with(['patient.user', 'doctor.user'])
            ->whereIn('doctor_id', $doctorIds)
            ->where('status', '!=', 'Pending');

        if ($doctorId && $doctorId != 'all') {
            $query->where('doctor_id', $doctorId);
        }

        if ($month && $year) {
            $query->whereMonth('date', $month)
                ->whereYear('date', $year);
        }

        $appointments = $query->get();

        $events = $appointments->map(function ($appointment) {
            $className     = $this->getEventClass($appointment->type);
            $time          = Carbon::parse($appointment->time)->format('h:i A');
            $startDateTime = Carbon::parse($appointment->date . ' ' . $appointment->time)->toDateTimeString();
            $avatar        = $appointment->patient->user->getUserPic() ?? asset('portal/assets/img/team-2.jpg');
            $eventIds      = $appointment->google_event_id ?? [];
            $eventLinks    = $appointment->google_event_link ?? [];
            $userId        = auth()->id();
            return [
                'id'                => $appointment->id,
                'title'             => ($appointment->patient->user->first_name . ' ' . $appointment->patient->user->last_name) ?? 'Unknown Patient',
                'start'             => $startDateTime,
                'time'              => $time,
                'avatar'            => $avatar,
                'className'         => $className,
                'google_event_id'   => $eventIds[$userId] ?? null,
                'google_event_link' => $eventLinks[$userId] ?? null,
                'extendedProps'     => [
                    'doctor'      => ($appointment->doctor?->user?->first_name . ' ' . $appointment->doctor?->user?->last_name) ?? 'Unknown Doctor',
                    'type'        => $appointment->type,
                    'description' => "Appointment with Dr. " . (($appointment->doctor?->user?->first_name . ' ' . $appointment->doctor?->user?->last_name) ?? 'Unknown') . " for " . $appointment->type,

                ],
            ];
        });

        return response()->json($events->toArray());
    }

    private function getEventClass($type)
    {
        $classes = [
            'Video Call'      => 'bg-gradient-info',
            'Audio Call'      => 'bg-gradient-primary',
            'Physical'        => 'bg-gradient-success',
            'Emergency'       => 'bg-gradient-danger',
            'Examination'     => 'bg-gradient-warning',
            'Consultation'    => 'bg-gradient-secondary',
            'Routine checkup' => 'bg-gradient-dark',
            'Sick visit'      => 'bg-gradient-light',
        ];

        return $classes[$type] ?? 'bg-gradient-secondary';
    }
}
