<?php
namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentPrescription;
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
        $quoteService = app('quote-service');
        $dailyQuote   = '';
        $patient      = auth()->user()->patient;

        if ($patient) {

            $latestPrescriptions = AppointmentPrescription::whereHas('appointment', function ($query) use ($patient) {
                $query->where('patient_id', $patient->id);
            })
                ->with('appointment') // eager load appointment data
                ->latest()
                ->get();

            $dailyQuote = $quoteService->getQuote('patient');
        }
        // dd($latestPrescriptions); // Debugging line to check the prescriptions
        //
        return view('patient.dashboard.index', [
            'latestPrescriptions' => $latestPrescriptions,
            'dailyQuote'          => $dailyQuote,
        ]);
    }

    public function getCalendarEvents(Request $request)
    {
        $doctorId = $request->input('doctor_id');
        $month    = $request->input('month');
        $year     = $request->input('year');

        $patient = auth()->user()->patient;

        if (! $patient) {
            return response()->json([]);
        }

        $query = Appointment::with(['patient.user', 'doctor.user'])
            ->where('patient_id', $patient->id)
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
            $avatar        = $appointment->patient->user->getUserPic();
            $eventIds      = $appointment->google_event_id ?? [];
            $eventLinks    = $appointment->google_event_link ?? [];
            $userId        = auth()->id();
            return [
                'id'                => $appointment->id,
                'avatar'            => $avatar,
                'title'             => ($appointment->patient->user->first_name . ' ' . $appointment->patient->user->last_name) ?? 'Unknown Patient',
                'start'             => $startDateTime,
                'time'              => $time,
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

    public function addToGoogleCalendar(Request $request)
    {
        try {
            $appointmentId = $request->input('appointment_id');
            $appointment   = Appointment::with(['patient.user', 'doctor.user'])->findOrFail($appointmentId);

            $eventIds   = $appointment->google_event_id ?? [];
            $eventLinks = $appointment->google_event_link ?? [];
            $user       = auth()->user();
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
