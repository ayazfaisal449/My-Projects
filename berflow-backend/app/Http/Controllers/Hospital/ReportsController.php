<?php
namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hospital) {

            $user = auth()->user();

        } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

            $user = auth()->user()->addedBy;
        }

        if ($request->isMethod('post')) {

            if ($request->type == 'patients') {

                return $this->patients($request, $user);

            } elseif ($request->type == 'prescription') {

                return $this->prescriptions($request, $user);

            } elseif ($request->type == 'appointments') {

                return $this->appointments($request, $user);

            } elseif ($request->type == 'test-reports') {

                return $this->testReports($request, $user);

            }

        }

        return view('hospital.reports.index', [
            'user'                  => $user,
            'appointmentsByPatient' => collect(),
            'oldInput'              => $request->all(),
        ]);
    }

    public function patients($request, $user)
    {
        $appointmentsQuery = $user->hospital?->appointments()->with('patient.user');

        if ($request->filled('start_date')) {
            $appointmentsQuery->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $appointmentsQuery->whereDate('date', '<=', $request->end_date);
        }

        $appointmentsByPatient = $appointmentsQuery
            ->get()
            ->groupBy('patient_id')
            ->map(function ($appointments, $patientId) {
                $patient = $appointments->first()->patient;

                return [
                    'patient'           => $patient,
                    'appointment_count' => $appointments->count(),
                ];
            })->values();

        return view('hospital.reports.patient', [
            'user'                  => $user,
            'appointmentsByPatient' => $appointmentsByPatient,
            'oldInput'              => $request->all(),
        ]);

    }

    public function prescriptions($request, $user)
    {
        $appointmentsQuery = $user->hospital?->appointments()->with('pharmacyPrescription.pharmacy', 'doctor.user', 'prescription');

        if ($request->filled('start_date')) {
            $appointmentsQuery->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $appointmentsQuery->whereDate('date', '<=', $request->end_date);
        }

        $appointments = $appointmentsQuery?->get() ?? collect();

        return view('hospital.reports.prescription', [
            'user'         => $user,
            'appointments' => $appointments,
            'oldInput'     => $request->all(),
        ]);

    }

    public function appointments($request, $user)
    {
        $appointmentsQuery = $user->hospital?->appointments()->with('patient.user');

        if ($request->filled('start_date')) {
            $appointmentsQuery->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $appointmentsQuery->whereDate('date', '<=', $request->end_date);
        }

        if ($request->filled('appointment_type')) {
            $appointmentsQuery->where('type', $request->appointment_type);
        }

        if ($request->filled('doctor_id')) {
            $appointmentsQuery->where('doctor_id', $request->doctor_id);
        }

        $appointmentsByPatient = $appointmentsQuery
            ->get()
            ->groupBy('patient_id')
            ->map(function ($appointments, $patientId) {
                $patient = $appointments->first()->patient;

                return [
                    'patient'           => $patient,
                    'appointment_count' => $appointments->count(),
                ];
            })->values();

        return view('hospital.reports.appointment', [
            'user'                  => $user,
            'appointmentsByPatient' => $appointmentsByPatient,
            'oldInput'              => $request->all(),
        ]);

    }
    public function testReports($request, $user)
    {
        $appointmentsQuery = $user->hospital?->appointments()->with('doctor.user', 'labReport');

        if ($request->filled('start_date')) {
            $appointmentsQuery->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $appointmentsQuery->whereDate('date', '<=', $request->end_date);
        }

        if ($request->filled('test_type')) {
            $appointmentsQuery->whereHas('labTests', function ($q) use ($request) {
                $q->where('test_type_id', $request->test_type);
            });
        }

        if ($request->filled('test_name')) {
            $appointmentsQuery->whereHas('labTests', function ($q) use ($request) {
                $q->where('test_name', 'like', '%' . $request->test_name . '%');
            });
        }

        $appointments = $appointmentsQuery?->get() ?? collect();

        return view('hospital.reports.test-report', [
            'user'         => $user,
            'appointments' => $appointments,
            'oldInput'     => $request->all(),
        ]);

    }

}
