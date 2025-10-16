<?php
namespace App\Http\Controllers\Doctor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;



class ReportsController extends Controller
{
    public function index(Request $request)
    {
        if(auth()->user()->doctor){

            $user = auth()->user();

        }elseif(auth()->user()->type == 'Doctor Nurse' || auth()->user()->type == 'Doctor User'){

            $user = auth()->user()->addedBy;
        }

        if ($request->isMethod('post')) {

            if($request->type == 'patients'){

                return $this->patients($request,$user);

            }elseif($request->type == 'prescription'){

                return $this->prescriptions($request,$user);

            }elseif($request->type == 'appointments'){

                return $this->appointments($request,$user);

            }elseif($request->type == 'test-reports'){

                return $this->testReports($request,$user);

            }

        }

        return view('doctor.reports.index', [
                'user' => $user,
                'appointmentsByPatient' => collect(),
                'oldInput' => $request->all()
        ]);
    }


    public function patients($request, $user)
    {
        $appointmentsQuery = $user->doctor?->appointments()->with('patient.user');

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
                    'patient' => $patient,
                    'appointment_count' => $appointments->count(),
                ];
            })->values();


        return view('doctor.reports.patient', [
            'user' => $user,
            'appointmentsByPatient' => $appointmentsByPatient,
            'oldInput' => $request->all()
        ]);

    }

    public function prescriptions($request, $user)
    {
        $appointmentsQuery = $user->doctor?->appointments()->with('pharmacyPrescription.pharmacy', 'doctor.user', 'prescription');

        if ($request->filled('start_date')) {
            $appointmentsQuery->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $appointmentsQuery->whereDate('date', '<=', $request->end_date);
        }

        $appointments = $appointmentsQuery?->get() ?? collect();

        return view('doctor.reports.prescription', [
            'user' => $user,
            'appointments' => $appointments,
            'oldInput' => $request->all(),
        ]);

    }

    public function appointments($request, $user)
    {
        $appointmentsQuery = $user->doctor?->appointments()->with('patient.user');

        if ($request->filled('start_date')) {
            $appointmentsQuery->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $appointmentsQuery->whereDate('date', '<=', $request->end_date);
        }

        if ($request->filled('appointment_type')) {
            $appointmentsQuery->where('type', $request->appointment_type);
        }

        $appointmentsByPatient = $appointmentsQuery
            ->get()
            ->groupBy('patient_id')
            ->map(function ($appointments, $patientId) {
                $patient = $appointments->first()->patient;

                return [
                    'patient' => $patient,
                    'appointment_count' => $appointments->count(),
                ];
            })->values();


        return view('doctor.reports.appointment', [
            'user' => $user,
            'appointmentsByPatient' => $appointmentsByPatient,
            'oldInput' => $request->all()
        ]);

    }
    public function testReports($request, $user)
    {
        $appointmentsQuery = $user->doctor?->appointments()->with('doctor.user', 'labReport');

        if ($request->filled('start_date')) {
            $appointmentsQuery->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $appointmentsQuery->whereDate('date', '<=', $request->end_date);
        }

        if ($request->filled('test_type')) {
            $appointmentsQuery->whereHas('labTests',function($q) use ($request){
                $q->where('test_type_id', $request->test_type);
            });
        }

        if ($request->filled('test_name')) {
            $appointmentsQuery->whereHas('labTests', function ($q) use ($request) {
                $q->where('test_name', 'like', '%' . $request->test_name . '%');
            });
        }

        $appointments = $appointmentsQuery?->get() ?? collect();

        return view('doctor.reports.test-report', [
            'user' => $user,
            'appointments' => $appointments,
            'oldInput' => $request->all(),
        ]);

    }


}
