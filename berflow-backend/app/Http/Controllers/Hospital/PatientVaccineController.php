<?php
namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use App\Models\PatientVaccine;
use DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PatientVaccineController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
            $request->validate([
                'name'              => 'required|string|max:255',
                'vaccine_type'      => 'required',
                'data'              => 'required|string|max:255',
                'date_administered' => 'required|date|before_or_equal:today',
                'valid_until'       => 'required|string|max:255',
                'doctor_id'         => 'required|integer|exists:doctors,id',
                'hospital_id'       => 'required|integer|exists:hospitals,id',
            ]);

            DB::beginTransaction();

            // $item = PatientVaccine::query()->updateOrCreate($request->all());
            $item = PatientVaccine::updateOrCreate(
                ['id' => $request->id],
                $request->except('id')
            );

            DB::commit();

            return response()->json([
                'success'     => true,
                'message'     => 'Patient Vaccine created successfully',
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
