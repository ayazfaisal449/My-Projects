<?php

namespace App\Http\Controllers\Patient;

use DB;
use Illuminate\Http\Request;
use App\Models\PatientAllergy;
use App\Models\PatientVaccine;
use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;

class PatientAllergyController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
            $request->validate([
            'allergy_name'=> 'required|string|max:255',
            'doctor_id'   => 'required|integer|exists:doctors,id',
            'sensitivity' => 'required|string|max:255',
            'date'        => 'required|date|before_or_equal:today',
            'hospital_id' => 'required|integer|exists:hospitals,id',
            'details'     => 'required|string',
            ]);

            DB::beginTransaction();

            PatientAllergy::query()->create($request->all());

            DB::commit();

            return response()->json([
                'success'     => true,
                'message'     => 'Patient Allergy added successfully',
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
