<?php

namespace App\Http\Controllers\Patient;

use DB;
use App\Models\Pharmacy;
use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PrescriptionController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function index()
    {
        $user = auth()->user()->load('patient.appointments.doctor', 'patient.appointments.prescription');

        $patient = $user->patient;

        return view('patient.prescriptions.index', [
            'patient'  => $patient,
            'user'   => $user,
        ]);
    }

    public function view(Appointment $appointment){

        $appointment->load('patient.user','pharmacyPrescription.pharmacy.user', 'appointmentPrescriptions');

        return view('patient.prescriptions.view', [
        'appointment'  => $appointment
    ]);
    }

    public function create(){

        $user = auth()->user()->load('patient.appointments.doctor', 'patient.appointments.prescription', 'patient.appointments.appointmentPrescriptions');
        $patient = $user->patient;
        $pharmacies = Pharmacy::with('user')->get();

        return view('patient.prescriptions.create', [
            'patient'  => $patient,
            'user'   => $user,
            'pharmacies'   => $pharmacies,
        ]);
    }

    public function update(Request $request){
        try{
            $prescription = Prescription::where('appointment_id', $request->input('appointment_id'))->first();

            if($prescription){
                DB::beginTransaction();
                    $prescription->pharmacy_id = $request->input('pharmacy_id');
                    $prescription->status      =  'Pending';
                    $prescription->save();
                DB::commit();
                return redirect()->route('patient.prescription.create')->with('success', 'Added Successfully');
            }else{
                DB::beginTransaction();
                    Prescription::create([
                        'appointment_id'   => $request->input('appointment_id'),
                        'pharmacy_id'      => $request->input('pharmacy_id'),
                        'status'           => 'Pending',
                    ]);
                DB::commit();

            }
            return redirect()->route('patient.prescription.create')->with('error', 'Error');

        }catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('patient.prescription.create')->with('error', $e->getMessage());
        }


    }

}
