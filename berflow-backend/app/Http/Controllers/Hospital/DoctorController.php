<?php
namespace App\Http\Controllers\Hospital;

use App\Helpers\FileUpload;
use App\Http\Controllers\Controller;
use App\Mail\DoctorCredentialsMail;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\DoctorCharge;
use App\Models\DoctorQualification;
use App\Models\Hospital;
use App\Models\Specialty;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class DoctorController extends Controller
{
    public function index()
    {
        if(auth()->user()->hospital){

            $user = auth()->user();

        }elseif(auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User'){

            $user = auth()->user()->addedBy;
        }
        
        $hospital = Hospital::with('doctors.doctor.specialty')
            ->where('user_id', $user->id)
            ->first();

        $doctors = $hospital->doctors ?? [];

        return view('hospital.doctors.index', compact('doctors'));
    }

    public function create(Request $request)
    {
        $specialties = Specialty::all();

        return view('hospital.doctors.create', compact('specialties'));
    }
    public function view($id)
    {

        $id = decrypt_id($id);

        $doctor       = Doctor::with('user', 'specialty', 'doctorAvailability', 'doctorCharges', 'doctorQualifications')->find($id);
        $availability = $doctor->doctorAvailability;

        $startTime = $availability?->time_start
        ? Carbon::parse($availability->time_start)->format('g:i A')
        : null;

        $endTime = $availability?->time_end
        ? Carbon::parse($availability->time_end)->format('g:i A')
        : null;

        $formattedTime = $startTime && $endTime ? "$startTime - $endTime" : 'N/A';
        $appointments  = $doctor->appointments()->with('patient')->get();

        return view('hospital.doctors.view', compact('doctor', 'formattedTime', 'appointments'));
    }
    public function store(Request $request)
    {
        // Custom validation messages
        $messages = [
            'required'          => 'The :attribute field is required.',
            'email.unique'      => 'This email is already registered.',
            'min'               => 'The :attribute must be at least :min characters.',
            'max'               => 'The :attribute may not be greater than :max characters.',
            'numeric'           => 'The :attribute must be a number.',
            'image'             => 'The :attribute must be an image.',
            'mimes'             => 'The :attribute must be a file of type: :values.',
            'date_format'       => 'The :attribute does not match the format :format.',
            'in'                => 'The selected :attribute is invalid.',
            'attachments.*.max' => 'The attachment may not be greater than 2MB.',
            'session.*.regex'   => 'Session format must be YYYY-YYYY (e.g., 2017-2022)',
            'time_end.after'    => 'End time must be after start time.',
        ];

        // Validation rules
        $rules = [
            // Basic Info
            'full_name'                   => 'required|string|max:255',
            'email'                       => 'required|string|email|max:255|unique:users',
            'phone_number'                => 'required|string|max:20',
            'department'                  => 'required|string|max:255',
            'services'                    => 'required|string|max:255',
            // 'specialty_area_expertise'    => 'required|string|max:255',
            'specialty'                   => 'required|integer|exists:specialties,id',
            'profile_picture'             => 'nullable|image|mimes:jpeg,jpg,png|max:2048',

            // Address Details
            'street_address'              => 'required|string|max:255',
            'city'                        => 'required|string|max:255',
            'state'                       => 'required|string|max:255',
            'zip_code'                    => 'required|string|max:20',

            // Qualifications (array)
            'qualifications.*.degree'     => 'required|string|max:255',
            'qualifications.*.session'    => 'required|string|max:255',
            'qualifications.*.result'     => 'nullable|string|max:255',
            'qualifications.*.attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            // Charges
            'audio_call_appointment'      => 'nullable|numeric|min:0',
            'video_call_appointment'      => 'nullable|numeric|min:0',
            'physical_appointment'        => 'nullable|numeric|min:0',

            // Availability
            'days'                        => 'required|string|max:50',
            'times'                       => 'required|string|max:50',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        // Validate at least one appointment type is selected with price
        $validator->after(function ($validator) use ($request) {
            $types = [
                'audio_call' => 'Audio Call',
                'video_call' => 'Video Call',
                'physical'   => 'Physical',
            ];

            $hasAtLeastOne = false;

            foreach ($types as $key => $label) {
                if ($request->filled("{$key}_appointment_status")) {
                    $hasAtLeastOne = true;

                    if (! $request->filled("{$key}_appointment")) {
                        $validator->errors()->add("{$key}_appointment", "The price for {$label} must be provided.");
                    }
                }
            }

            if (! $hasAtLeastOne) {
                $validator->errors()->add('appointment_types', 'At least one appointment type must be selected.');
            }
        });

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Start database transaction
        DB::beginTransaction();

        try {

            $firstName = explode(' ', $request->input('full_name'))[0];
            $lastName  = explode(' ', $request->input('full_name'))[1];
            $password  = generateSecurePassword();
            // save profile picture
            $profile_img = '';
            if ($image = $request->file('profile_picture')) {
                $profile_image = FileUpload::FileUpload($image, 'profile-images/doctor', null);
                $profile_img   = 'doctor/' . $profile_image;
            }

            // 1. Create User record
            $user = User::create([
                'first_name'      => $firstName,
                'last_name'       => $lastName,
                'email'           => $request->input('email'),
                'password'        => Hash::make($password),
                'added_by'        => auth()->user()->id,
                'type'            => 'Doctor',
                'profile_picture' => $profile_img,
            ]);
            $user->assignRole('Doctor');

            // 2. Create Doctor record
            $doctor = Doctor::create([
                'user_id'        => $user->id,
                'phone_number'   => $request->input('phone_number'),
                'department'     => $request->input('department'),
                'services'       => $request->input('services'),
                // 'specialty_area_expertise' => $request->input('specialty_area_expertise'),
                'specialty_id'   => $request->input('specialty'),
                'street_address' => $request->input('street_address'),
                'city'           => $request->input('city'),
                'state'          => $request->input('state'),
                'zip_code'       => $request->input('zip_code'),
            ]);

            // 3. Handle Qualifications
            if ($request->has('qualifications')) {
                foreach ($request->input('qualifications') as $index => $qualification) {
                    $attachmentPath = null;
                    if ($request->hasFile("qualifications.$index.attachment")) {
                        $attachmentPath = FileUpload::FileUpload($request->file("qualifications.$index.attachment"), 'files/doctor/qualifications', null);
                    }

                    DoctorQualification::create([
                        'doctor_id'   => $doctor->id,
                        'degree'      => $qualification['degree'],
                        'session'     => $qualification['session'],
                        'result'      => $qualification['result'] ?? null,
                        'attachments' => 'doctor/qualifications/' . $attachmentPath,
                    ]);
                }
            }

            // 4. Handle Charges
            $chargesData = [
                'doctor_id' => $doctor->id,
            ];

            if ($request->filled('audio_call_appointment')) {
                $chargesData['audio_call_appointment']        = $request->input('audio_call_appointment');
                $chargesData['status_audio_call_appointment'] = 'Yes';
            }

            if ($request->filled('video_call_appointment')) {
                $chargesData['video_call_appointment']        = $request->input('video_call_appointment');
                $chargesData['status_video_call_appointment'] = 'Yes';
            }

            if ($request->filled('physical_appointment')) {
                $chargesData['physical_appointment']        = $request->input('physical_appointment');
                $chargesData['status_physical_appointment'] = 'Yes';
            }

            DoctorCharge::create($chargesData);

            // 5. Handle Availability

            $allDays = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];
            $days    = explode('-', $request->input('days'));

            $day_start = trim($days[0]) ?? null;
            $day_end   = trim($days[1]) ?? null;

            $dayStartKey = array_search($day_start, $allDays) + 1;
            $dayEndKey   = array_search($day_end, $allDays) + 1;

            $times      = explode('-', $request->input('times'));
            $time_start = trim($times[0]) ?? null;
            $time_end   = trim($times[1]) ?? null;
            DoctorAvailability::create([
                'doctor_id'  => $doctor->id,
                'day_start'  => $dayStartKey,
                'day_end'    => $dayEndKey,
                'time_start' => $time_start,
                'time_end'   => $time_end,
            ]);

            DB::commit();

            try {
                Mail::to($user->email)->send(new DoctorCredentialsMail([
                    'name'     => $user->first_name . ' ' . $user->last_name,
                    'email'    => $user->email,
                    'password' => $password,
                    'loginUrl' => route('login'), // Make sure you have named your login route
                ]));
            } catch (\Exception $emailException) {
                // Log email error but don't fail the whole operation
                Log::error('Failed to send doctor credentials email: ' . $emailException->getMessage());
            }

            return redirect()->route('hospital.doctors.index')
                ->with('success', 'Doctor created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Error creating doctor: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {

        DB::beginTransaction();

        try {
            $id     = decrypt_id($id);
            $doctor = Doctor::with(['user', 'doctorAvailability', 'doctorCharges', 'doctorQualifications'])->findOrFail($id);

            $doctor->doctorAvailability()->delete();
            $doctor->doctorCharges()->delete();
            $doctor->doctorQualifications()->delete();
            $doctor->user()->delete();
            $doctor->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Doctor deleted successfully.',
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Doctor not found.',
            ], 404);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error deleting doctor: ' . $e->getMessage(),
            ], 500);
        }
    }
}
