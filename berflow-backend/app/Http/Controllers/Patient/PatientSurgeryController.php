<?php

namespace App\Http\Controllers\Patient;

use DB;
use Illuminate\Http\Request;
use App\Models\PatientSurgery;
use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;

class PatientSurgeryController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
            $request->validate([
            'surgery_name'=> 'required',
            'doctor_id'   => 'required',
            'date'        => 'required|date|before_or_equal:today',
            'hospital_id' => 'required',
            'details'     => 'required|string',
            ]);

            DB::beginTransaction();

            PatientSurgery::query()->create($request->all());

            DB::commit();

            return response()->json([
                'success'     => true,
                'message'     => 'Patient Surgery added successfully',
                'redirectUrl' => route('patient.patient-data.view'),
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

}
