<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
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

        $totalPatients     = $patientsUser->count();
        $totalAppointments = Appointment::where('doctor_id', $doctor->id)
            ->where('status', '!=', 'Pending')
            ->count();
        $pharmacyCount = PharmacyAffiliatedHospital::where('doctor_id', $doctor->id)->count();

        $quoteService = app('quote-service');
        $dailyQuote   = $quoteService->getQuote('doctor');

        return view('doctor.dashboard.index', [
            'totalPatients'     => $totalPatients,
            'totalAppointments' => $totalAppointments,
            'patientsUser'      => $patientsUser,
            'pharmacyCount'     => $pharmacyCount,
            'dailyQuote'        => $dailyQuote,
        ]);
    }

    public function addToGoogleCalendar(Request $request)
    {
        try {
            $appointmentId = $request->input('appointment_id');
            $appointment   = Appointment::with(['patient.user', 'doctor.user'])->findOrFail($appointmentId);

            // Check ownership
            $doctor = $this->getCurrentDoctor();
            if (! $doctor) {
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
        $patientId = $request->input('patient_id');
        $month     = $request->input('month');
        $year      = $request->input('year');

        if (auth()->user()->doctor) {
            $doctor = auth()->user()->doctor;
        } elseif (in_array(auth()->user()->type, ['Doctor Nurse', 'Doctor User'])) {
            $doctor = auth()->user()->addedBy->doctor;
        } else {
            $doctor = null;
        }

        if (! $doctor) {
            return response()->json([]);
        }

        $query = Appointment::with(['patient.user', 'doctor.user'])
            ->where('doctor_id', $doctor->id)
            ->where('status', '!=', 'Pending');

        if ($patientId && $patientId != 'all') {
            $query->where('patient_id', $patientId);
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

    private function getCurrentDoctor()
    {
        if (auth()->user()->doctor) {
            return auth()->user()->doctor;
        } elseif (in_array(auth()->user()->type, ['Doctor Nurse', 'Doctor User'])) {
            return auth()->user()->addedBy->doctor;
        }
        return null;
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
