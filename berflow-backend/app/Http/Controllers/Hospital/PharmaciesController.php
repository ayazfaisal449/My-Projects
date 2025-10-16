<?php
namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use App\Mail\PharmacyCredentials;
use App\Models\Pharmacy;
use App\Models\PharmacyAffiliatedHospital;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class PharmaciesController extends Controller
{

    public function index(Request $request)
    {
        if (auth()->user()->hospital) {

            $hospital = auth()->user()->hospital;

        } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

            $hospital = auth()->user()->addedBy->hospital;
        }

        $query = PharmacyAffiliatedHospital::with(['pharmacy.user'])
            ->where('hospital_id', $hospital->id);

        if ($request->isMethod('post') && $request->filled('search')) {
            $searchTerm = $request->input('search');

            $query->whereHas('pharmacy.user', function ($q) use ($searchTerm) {
                $q->where(function ($query) use ($searchTerm) {
                    $query->where('first_name', 'like', "%{$searchTerm}%")
                        ->orWhere('last_name', 'like', "%{$searchTerm}%")
                        ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$searchTerm}%"]);
                });
            });
        }

        $pharmacies = $query->get();

        $pendingAffiliations = $pharmacies->where('request_status', 'Pending');

        return view('hospital.pharmacies.index', [
            'pharmacies'          => $pharmacies,
            'pendingAffiliations' => $pendingAffiliations,
            'searchTerm'          => $request->input('search', ''), // Pass search term back to view
        ]);
    }

    public function store(Request $request)
    {
        // Validate the request with custom error messages
        $validator = Validator::make($request->all(), [
            'pharmacy_name' => 'required|string|max:255',
            'pharmacist'    => 'required|string|max:255',
            'location'      => 'required|string|max:255',
            'contact'       => 'required|string|max:20|regex:/^[0-9+\- ]+$/',
            'email'         => 'required|string|email|max:255|unique:users',
        ], [
            'pharmacy_name.required' => 'The pharmacy name field is required.',
            'pharmacist.required'    => 'The pharmacist name field is required.',
            'location.required'      => 'The location field is required.',
            'contact.required'       => 'The contact number field is required.',
            'contact.regex'          => 'The contact number format is invalid.',
            'email.required'         => 'The email field is required.',
            'email.email'            => 'The email must be a valid email address.',
            'email.unique'           => 'This email is already in use.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            // Start transaction
            DB::beginTransaction();

            // Generate a random password if not provided
            $password = $request->password ?? generateSecurePassword();

            // Create the user
            $nameParts = explode(' ', $request->pharmacy_name);
            $firstName = $nameParts[0];
            $lastName  = count($nameParts) > 1 ? end($nameParts) : '';

            $user = User::create([
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'email'      => $request->email,
                'password'   => Hash::make($password),
                'type'       => 'Pharmacy',
                'added_by'   => auth()->id(),
            ]);

            $user->assignRole('Pharmacy');

            // Create the pharmacy
            $pharmacy = Pharmacy::create([
                'user_id'       => $user->id,
                'pharmacist'    => $request->pharmacist,
                'phone_number'  => $request->contact,
                'your_location' => $request->location,
                'pharmacy_name' => $request->pharmacy_name,
            ]);

            // Create hospital-pharmacy relationship
            $hospitalPharmacy = PharmacyAffiliatedHospital::create([
                'hospital_id'    => auth()->user()->hospital->id,
                'pharmacy_id'    => $pharmacy->id,
                'request_status' => 'Approved',
                'status'         => 'Active',
            ]);

            // Prepare mail data (store in variable first)
            $mailData = [
                'email'         => $request->email,
                'password'      => $password,
                'pharmacy_name' => $request->pharmacy_name,
                'login_url'     => route('login'),
            ];

            // Send email with credentials
            Mail::to($user->email)->send(new PharmacyCredentials($mailData));
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pharmacy created successfully',
                'data'    => [
                    'user'              => $user,
                    'pharmacy'          => $pharmacy,
                    'hospital_pharmacy' => $hospitalPharmacy,
                ],
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            // Log the error for debugging
            Log::error('Pharmacy creation failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create pharmacy',
                'error'   => env('APP_DEBUG') ? $e->getMessage() : 'An error occurred. Please try again.',
            ], 500);
        }
    }

    public function prescriptionIndex($id)
    {
        $pharmacy_id = decrypt_id($id);
        $pharmacy    = Pharmacy::with([
            'prescriptions.appointment.patient.user',
            'prescriptions.appointment.doctor.user',
            'user',
            'affiliatedHospitals' => function ($query) {
                $query->where('hospital_id', auth()->user()?->hospital?->id);
            },
        ])->findOrFail($pharmacy_id);
        $firstAffiliatedHospital = $pharmacy?->affiliatedHospitals->first();
        // dd($pharmacy);
        return view('hospital.pharmacies.prescription.index', [
            'pharmacy'           => $pharmacy,
            'affiliatedHospital' => $firstAffiliatedHospital,
            'prescriptions'      => $pharmacy?->prescriptions, // Directly access the relationship
        ]);
    }
    public function viewPrescription($id)
    {
        try {

            if (empty($id)) {
                abort(400, 'Prescription ID is required');
            }

            $decryptedId = decrypt_id($id);
            if (! $decryptedId || ! is_numeric($decryptedId)) {
                abort(400, 'Invalid prescription ID format');
            }

            $prescription = Prescription::with([
                'pharmacy',
                'appointment.patient.user',
                'appointment.doctor.user',
                'appointment.appointmentPrescriptions',
            ])->find($decryptedId);

            if (! $prescription) {
                abort(404, 'Prescription not found');
            }

            if (! $prescription->appointment) {
                abort(404, 'Associated appointment not found');
            }

            if (! $prescription->appointment->patient) {
                abort(404, 'Patient record not found');
            }

            if (! $prescription->appointment->doctor) {
                abort(404, 'Doctor record not found');
            }

            $data = [
                'prescription'             => $prescription,
                'patient'                  => $prescription->appointment->patient,
                'doctor'                   => $prescription->appointment->doctor,
                'pharmacy'                 => $prescription->pharmacy,
                'appointmentPrescriptions' => $prescription->appointment->appointmentPrescriptions ?? collect(),
            ];

            return view('hospital.pharmacies.prescription.view', $data);

        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(400, 'Invalid prescription ID');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'Requested resource not found');
        } catch (\Exception $e) {
            Log::error('Prescription view error: ' . $e->getMessage());
            abort(500, 'An error occurred while loading the prescription');
        }
    }

    public function deletePrescription($id)
    {
        $id           = decrypt_id($id);
        $prescription = Prescription::findOrFail($id);
        $prescription->delete();

        return response()->json(['success' => true, 'message' => 'Prescription deleted successfully.']);
    }

    public function updateAffiliation(Request $request, $id)
    {
        $id          = decrypt_id($id);
        $affiliation = PharmacyAffiliatedHospital::findOrFail($id);
        $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);
        $affiliation->update([
            'request_status' => $request->status,
        ]);

        return back()->with('success', 'Request updated successfully');
    }
    public function updateStatus(Request $request, $id)
    {
        $id        = decrypt_id($id);
        $validated = $request->validate([
            'status' => 'required|in:Active,In-active',
        ]);

        $affiliation = PharmacyAffiliatedHospital::findOrFail($id);
        $affiliation->update(['status' => $validated['status']]);

        return back()->with('success', 'Pharmacy status updated successfully');
    }
}
