<?php
namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use App\Models\PatientDoctorNote;
use DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PatientDoctorNoteController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
            $request->validate([
                'doctor_id'      => 'required|integer|exists:doctors,id',
                'weight'         => 'required|string|max:255',
                'blood_pressure' => 'required|string|max:255',
                'glycemic_data'  => 'required|numeric|min:0|max:100',
                'notes'          => 'required|string',
            ]);

            DB::beginTransaction();

            PatientDoctorNote::query()->create($request->all());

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
