<?php
namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\PharmacyAffiliatedHospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AffiliatedHospitalController extends Controller
{
    public function index()
    {
        $pharmacy = auth()->user()->pharmacy;

        $affilliatedHospitals = PharmacyAffiliatedHospital::with(['hospital.user'])
            ->where('pharmacy_id', $pharmacy->id)->whereNotNull('hospital_id')->get();

        $affilliatedDoctors = PharmacyAffiliatedHospital::with(['doctor.user'])
            ->where('pharmacy_id', $pharmacy->id)->whereNotNull('doctor_id')->get();

        $hospitals = Hospital::all();

        $doctors = Doctor::whereHas('user', function ($query) {
            $query->whereNull('added_by');
        })->get();

        $affilliatedDoctors = PharmacyAffiliatedHospital::with(['doctor.user'])
            ->where('pharmacy_id', $pharmacy->id)->whereNotNull('doctor_id')->get();

        return view('pharmacy.affiliated_hospitals.index', [
            'affilliatedHospitals' => $affilliatedHospitals,
            'hospitals'            => $hospitals,
            'doctors'              => $doctors,
            'affilliatedDoctors'   => $affilliatedDoctors,
            // 'affilliatedDoctors'  => $affilliatedDoctors // for future use
        ]);
    }

    public function viewHospital($id)
    {
        try {
            $hospital = Hospital::with('user')->findOrFail(decrypt_id($id));

            return view('pharmacy.affiliated_hospitals.view-hospital', [
                'hospital' => $hospital,
            ]);
        } catch (\Exception $e) {

            return back()->with('error', $e->getMessage());
        }
    }
    public function viewDoctor($id)
    {
        try {
            $doctor = Doctor::with('user')->findOrFail(decrypt_id($id));

            return view('pharmacy.affiliated_hospitals.view-doctor', [
                'doctor' => $doctor,
            ]);
        } catch (\Exception $e) {

            return back()->with('error', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $pharmacy = auth()->user()->pharmacy;

        // Determine if request is for hospital or doctor
        $hospitalId = $request->hospital_id;
        $doctorId   = $request->doctor_id;

        if (! $hospitalId && ! $doctorId) {
            return redirect()
                ->route('pharmacy.affiliated-hospitals.index')
                ->with('error', 'Please select a hospital or doctor.');
        } elseif ($hospitalId && $doctorId) {
            return redirect()
                ->route('pharmacy.affiliated-hospitals.index')
                ->with('error', 'Please select Only hospital or doctor.');
        }

        // Check if request already exists
        $existingRequest = PharmacyAffiliatedHospital::where('pharmacy_id', $pharmacy->id)
            ->when($hospitalId, fn($q) => $q->where('hospital_id', $hospitalId))
            ->when($doctorId, fn($q) => $q->where('doctor_id', $doctorId))
            ->exists();

        if ($existingRequest) {
            return redirect()
                ->route('pharmacy.affiliated-hospitals.index')
                ->with('error', 'You have already requested for this hospital/doctor.');
        }

        try {
            DB::beginTransaction();

            PharmacyAffiliatedHospital::create([
                'hospital_id'    => $hospitalId,
                'doctor_id'      => $doctorId,
                'pharmacy_id'    => $pharmacy->id,
                'request_status' => 'Pending',
                'status'         => 'In-active',
            ]);

            DB::commit();

            return redirect()
                ->route('pharmacy.affiliated-hospitals.index')
                ->with('success', 'Request sent successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('pharmacy.affiliated-hospitals.index')
                ->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $id = decrypt_id($id);
        try {
            $pharmacy    = auth()->user()->pharmacy;
            $affiliation = PharmacyAffiliatedHospital::where('id', $id)
                ->where('pharmacy_id', $pharmacy->id)
                ->firstOrFail();

            // Only allow deletion if status is pending
            if ($affiliation->request_status !== 'Pending') {
                return redirect()
                    ->route('pharmacy.affiliated-hospitals.index')
                    ->with('error', 'You can only remove pending requests.');
            }

            $affiliation->delete();

            return redirect()
                ->route('pharmacy.affiliated-hospitals.index')
                ->with('success', 'Request removed successfully');

        } catch (\Exception $e) {
            return redirect()
                ->route('pharmacy.affiliated-hospitals.index')
                ->with('error', 'Failed to remove request: ' . $e->getMessage());
        }
    }

}
