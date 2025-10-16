<?php
namespace App\Http\Controllers\Patient;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Patient;
use App\Models\PatientAllergy;
use App\Models\PatientAppointmentNote;
use App\Models\PatientDoctorNote;
use App\Models\PatientInsurance;
use App\Models\PatientPastSurgery;
use App\Models\PatientTreatment;
use App\Models\PatientVaccine;
use App\Models\VaccineType;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function view()
    {
        $user        = auth()->user()->load('patient');
        $patientData = $user->patient;

        return view('patient.profile.view', [
            'patient' => $patientData,
            'user'    => $user,
        ]);
    }
    public function create()
    {
        $user          = auth()->user();
        $patientData   = $user->patient;
        $vaccine_types = VaccineType::all();
        $doctors       = Doctor::all();
        $hospitals     = Hospital::all();
        return view('patient.profile.create', [
            'patient'      => $patientData,
            'user'         => $user,
            'vaccineTypes' => $vaccine_types,
            'doctors'      => $doctors,
            'hospitals'    => $hospitals,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name'    => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone_number'  => 'nullable|string|max:20',
            'your_location' => 'nullable|string|max:255',
            'dob'           => 'nullable',
            'gender'        => 'nullable|in:Male,Female',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()->with('active_tab', 'profile');
        }
        $user = auth()->user();

        $user->first_name  = $request->input('first_name');
        $user->middle_name = $request->input('middle_name');
        $user->nick_name   = $request->input('nick_name');
        $user->last_name   = $request->input('last_name');
        $user->email       = $request->input('email');
        $user->save();

        $patient                 = $user->patient ?? new Patient();
        $patient->user_id        = $user->id;
        $patient->contact        = $request->input('contact');
        $patient->dob            = \Carbon\Carbon::parse($request->input('dob'))->format('Y-m-d');
        $patient->gender         = $request->input('gender');
        $patient->street_address = $request->input('street_address');
        $patient->city           = $request->input('city');
        $patient->state          = $request->input('state');
        $patient->zip_code       = $request->input('zip_code');
        $patient->save();

        return redirect()->route('patient.profile.view')->with('success', 'Profile updated successfully.');
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        // Update User
        $user->update($request->only(['first_name', 'last_name', 'nick_name', 'email']));

        // Create or Update Patient
        $patient = $user->patient ?? new Patient(['user_id' => $user->id]);
        $patient->fill([
            'contact'           => $request->contact,
            'emergency_contact' => $request->emergency_contact,
            'dob'               => $request->dob ? Carbon::parse($request->dob)->format('Y-m-d') : null,
            'gender'            => $request->gender,
            'material_status'   => $request->material_status,
            'street_address'    => $request->street_address,
            'city'              => $request->city,
            'state'             => $request->state,
            'zip_code'          => $request->zip_code,
        ]);
        $patient->save();

        // Insurance
        $insurance = $patient->insurance ?? new PatientInsurance(['patient_id' => $patient->id]);
        $insurance->fill([
            'number'             => $request->number,
            'send_bill_directly' => $request->send_bill_directly,
        ]);

        if ($request->hasFile('attachments')) {
            $insurance->attachments = FileUpload::FileUpload($request->file('attachments'), 'insurance-images/patient', $insurance->attachments);
        }
        $insurance->save();

        // Call modular methods
        $this->storeVaccines($request, $patient->id);
        $this->storeAllergies($request, $patient->id);
        $this->storeSurgeries($request, $patient->id);
        $this->storeDoctorNotes($request, $patient->id);
        $this->storeAppointmentNotes($request, $patient->id);
        $this->storeTreatments($request, $patient->id);

        return redirect()->route('patient.dashboard');
    }
    protected function storeVaccines(Request $request, $patientId)
    {
        $types     = $request->input('vaccine_type', []);
        $doctors   = $request->input('vaccine_doctor', []);
        $hospitals = $request->input('vaccine_hospital', []);

        $max = max(count($types), count($doctors), count($hospitals));

        for ($i = 0; $i < $max; $i++) {
            PatientVaccine::create([
                'patient_id'   => $patientId,
                'vaccine_type' => $types[$i] ?? null,
                'doctor_id'    => $doctors[$i] ?? null,
                'hospital_id'  => $hospitals[$i] ?? null,
            ]);
        }
    }

    protected function storeAllergies(Request $request, $patientId)
    {
        $names        = $request->input('alergy_name', []);
        $doctors      = $request->input('allergy_doctors', []);
        $hospitals    = $request->input('alergy_hospital', []);
        $details      = $request->input('alergy_detail', []);
        $sensitivitys = $request->input('alergy_sensitivity', []);

        $max = max(count($names), count($doctors), count($hospitals), count($details), count($sensitivitys));

        for ($i = 0; $i < $max; $i++) {
            PatientAllergy::create([
                'patient_id'   => $patientId,
                'allergy_name' => $names[$i] ?? null,
                'doctor_id'    => $doctors[$i] ?? null,
                'hospital_id'  => $hospitals[$i] ?? null,
                'details'      => $details[$i] ?? null,
                'sensitivity'  => $sensitivitys[$i] ?? null,
            ]);
        }
    }

    protected function storeSurgeries(Request $request, $patientId)
    {
        $names               = $request->input('surgury_name', []);
        $dates               = $request->input('surgury_date', []);
        $doctors             = $request->input('surgury_doctors', []);
        $hospitals           = $request->input('surgury_hospitals', []);
        $details             = $request->input('surgury_details', []);
        $surgury_attachments = $request->input('surgury_attachments', []);

        $max = max(count($names), count($dates), count($doctors), count($hospitals), count($details));

        $surgeryAttachments = $request->file('surgury_attachments', []);

        for ($i = 0; $i < $max; $i++) {
            $attachmentPath = null;

            if (isset($surgeryAttachments[$i]) && $surgeryAttachments[$i]->isValid()) {
                $attachmentPath = FileUpload::FileUpload($surgeryAttachments[$i], 'surgury-images/patient');
            }

            PatientPastSurgery::create([
                'patient_id'   => $patientId,
                'surgery_name' => $names[$i] ?? null,
                'date'         => $dates[$i] ?? null,
                'doctor_id'    => $doctors[$i] ?? null,
                'hospital_id'  => $hospitals[$i] ?? null,
                'details'      => $details[$i] ?? null,
                'attachments'  => $attachmentPath ?? null,
            ]);
        }
    }

    protected function storeDoctorNotes(Request $request, $patientId)
    {
        $doctors   = $request->input('note_doctors', []);
        $hospitals = $request->input('note_hospitals', []);
        $notes     = $request->input('note_details', []);

        $max = max(count($doctors), count($hospitals), count($notes));

        for ($i = 0; $i < $max; $i++) {
            PatientDoctorNote::create([
                'patient_id'  => $patientId,
                'doctor_id'   => $doctors[$i] ?? null,
                'hospital_id' => $hospitals[$i] ?? null,
                'details'     => $notes[$i] ?? null,
            ]);
        }
    }
    protected function storeAppointmentNotes(Request $request, $patientId)
    {
        $doctors   = $request->input('appointment_note_doctors', []);
        $hospitals = $request->input('appointment_note_hospitals', []);
        $symptoms  = $request->input('appointment_notes_syptems', []);
        $notes     = $request->input('appointment_notes', []);

        $max = max(count($doctors), count($hospitals), count($symptoms), count($notes));

        for ($i = 0; $i < $max; $i++) {
            PatientAppointmentNote::create([
                'patient_id'  => $patientId,
                'doctor_id'   => $doctors[$i] ?? null,
                'hospital_id' => $hospitals[$i] ?? null,
                'symptom'     => $symptoms[$i] ?? null,
                'note'        => $notes[$i] ?? null,
            ]);
        }
    }

    protected function storeTreatments(Request $request, $patientId)
    {
        $testDates         = $request->input('test_dates', []);
        $inrs              = $request->input('inrs', []);
        $doses             = $request->input('doses', []);
        $suggestedDoses    = $request->input('suggested_doses', []);
        $omits             = $request->input('omits', []);
        $reviews           = $request->input('reviews', []);
        $suggested_reviews = $request->input('suggested_reviews', []);

        $max = max(count($testDates), count($inrs), count($doses), count($suggestedDoses), count($omits), count($reviews), count($suggested_reviews));

        $treatmentAttachments = $request->file('treatment_attachments', []);

        for ($i = 0; $i < $max; $i++) {

            if (isset($treatmentAttachments[$i]) && $treatmentAttachments[$i]->isValid()) {
                $path = FileUpload::FileUpload($treatmentAttachments[$i], 'treatment-images/patient');
            }

            PatientTreatment::create([
                'patient_id'       => $patientId,
                'test_date'        => $testDates[$i] ?? null,
                'inr'              => $inrs[$i] ?? null,
                'dose'             => $doses[$i] ?? null,
                'suggested_dose'   => $suggestedDoses[$i] ?? null,
                'omits'            => $omits[$i] ?? null,
                'review'           => $reviews[$i] ?? null,
                'suggested_review' => $suggested_reviews[$i] ?? null,
                'attachments'      => $path ?? null,
            ]);
        }
    }

    public function profileChangePassword(Request $request)
    {
        $user = auth()->user();

        $validate = Validator::make(request()->all(), [
            'current_password' => 'required|string',
            'password'         => [
                'required',
                'string',
                'min:6',
                'confirmed',
                'regex:/[!@#$%^&*(),.?":{}|<>]/',
                'regex:/\d/',

            ],
        ], [
            'password.regex' => 'The password must contain at least one special character and one number.',
        ]);
        if ($validate->fails()) {
            return redirect()->back()
                ->withErrors($validate)
                ->withInput()->with('active_tab', 'change_password');
        }

        if (! \Hash::check($request->input('current_password'), $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.'])->with('active_tab', 'change_password');
        }

        $user->password = \Hash::make($request->input('password'));
        $user->save();

        return redirect()->route('patient.profile.view')->with('success', 'Password changed successfully.');
    }

    public function profileImageUpdate(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate(
            [
                'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ],
            [
                'profile_picture' => 'The image must be a jpeg, png, jpg, gif, or svg file and not exceed 2 MB.',
            ],
        );

        try {
            DB::beginTransaction();

            $user_update   = auth()->user();
            $profile_image = $user_update->profile_picture ?? null;

            if ($image = $request->file('profile_picture')) {
                $profile_image = FileUpload::FileUpload($image, 'profile-images/patient', $user_update->profile_picture);
            }

            $user_update->profile_picture = 'patient/' . $profile_image;
            $user_update->save();

            $response                      = ResponseMessage::ResponseNotifySuccess('Success!', 'User profile image updated successfully.');
            $response['profile_pic_value'] = auth()->user()->getUserPic() ?? '';

            Log::info('Successfully update the user profile image', ['upload' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the user profile image. Please try again later.');
            Log::info('The system is unable to update the user profile image. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
}
