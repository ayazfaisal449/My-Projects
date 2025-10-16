<?php

namespace App\Http\Controllers\Pharmacy;

use DB;
use App\Models\Pharmacy;
use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PharmacyPrescription;

class PrescriptionController extends Controller
{
    public function index()
    {
        $appointments = Appointment::whereHas('appointmentPrescriptions')->with('patient.user', 'doctor.user')->get();

        return view('pharmacy.prescriptions.index', [
            'appointments'  => $appointments
        ]);
    }

    public function view(Appointment $appointment){
        $appointment->load('patient.user', 'doctor.user', 'appointmentPrescriptions', 'pharmacyPrescription');

        return view('pharmacy.prescriptions.view', [
        'appointment'  => $appointment
    ]);
    }

    public function updateStatus(Request $request){
        try{
            $prescription = Prescription::where('appointment_id', $request->input('id'))->first();
            if($prescription){
                DB::beginTransaction();
                    $prescription->status = $request->input('status');
                    $prescription->save();
                DB::commit();

                return response()->json([
                    'success'     => true,
                    'message'     => 'Successfully Update',
                    'redirectUrl' => route('pharmacy.prescription.listing'),
                ]);
            }else{
                Prescription::create([
                'appointment_id' => $request->input('id'),
                'status' => $request->input('status'),
                'pharmacy_id' => auth()->user()->pharmacy->id,
            ]);
            }

            return response()->json([
                'success'     => false,
                'message'     => 'An error occurred',
                'redirectUrl' => route('pharmacy.prescription.listing'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }


    }

    public function updateBill(Request $request){
        try{
            $prescription = Prescription::where('appointment_id', $request->input('id'))->first();
            if($prescription){
                DB::beginTransaction();
                    $prescription->bill = $request->input('bill');
                    $prescription->save();
                DB::commit();

                return response()->json([
                    'success'     => true,
                    'message'     => 'Successfully Update',
                    'redirectUrl' => route('pharmacy.prescription.listing'),
                ]);
            }else{
                Prescription::create([
                'appointment_id' => $request->input('id'),
                'bill' => $request->input('bill'),
                'status' => 'Pending',
                'pharmacy_id' => auth()->user()->pharmacy->id,
            ]);
            }

            return response()->json([
                'success'     => false,
                'message'     => 'An error occurred',
                'redirectUrl' => route('pharmacy.prescription.listing'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }


    }

}
