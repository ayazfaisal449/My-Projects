<?php
namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use App\Models\PatientSurgery;
use DB;
use Illuminate\Http\Request;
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
                'surgery_name' => 'required|string|max:255',
                'doctor_id'    => 'required|integer|exists:doctors,id',
                'date'         => 'required|date|before_or_equal:today',
                'hospital_id'  => 'required|integer|exists:hospitals,id',
                'details'      => 'required|string',
            ]);

            DB::beginTransaction();

            PatientSurgery::query()->create($request->all());

            DB::commit();

            return response()->json([
                'success'     => true,
                'message'     => 'Patient Surgery added successfully',
                'redirectUrl' => route('hospital.patients.view'),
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
