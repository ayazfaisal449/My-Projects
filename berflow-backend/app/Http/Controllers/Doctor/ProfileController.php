<?php
namespace App\Http\Controllers\Doctor;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Mail\NurseAccountCreated;
use App\Mail\UserAccountCreated;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\DoctorCharge;
use App\Models\DoctorClinic;
use App\Models\DoctorService;
use App\Models\Nurse;
use App\Models\Specialty;
use App\Models\User;
use App\Models\Vaccine;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

// Assuming you have a User model

class ProfileController extends Controller
{
    public function view()
    {
        if (auth()->user()->doctor) {

            $user = auth()->user();

        } elseif (auth()->user()->type == 'Doctor Nurse' || auth()->user()->type == 'Doctor User') {

            $user = auth()->user()->addedBy;
        }

        $user       = $user->load(['doctor.vaccines', 'doctor.doctorServices', 'doctor.doctorAvailability', 'doctor.doctorCharges', 'doctor.doctorClinics', 'doctor.affiliatedHospital']);
        $doctorData = $user->doctor ?? [];
        // dd($doctorData);
        $vaccines     = $doctorData ? $doctorData->vaccines : collect();
        $permissions  = Permission::where('type', 'doctor')->get();
        $nurses       = Nurse::where('added_by', $user->id)->with('user')->get();
        $doctor_users = User::where('added_by', auth()->id())->whereHas('roles', function ($q) {$q->where('name', 'Doctor User');})->with('permissions')->get() ?? [];
        $availability = $doctorData->doctorAvailability;

        $startTime = $availability?->time_start
        ? Carbon::parse($availability->time_start)->format('g:i A')
        : null;

        $endTime = $availability?->time_end
        ? Carbon::parse($availability->time_end)->format('g:i A')
        : null;

        $formattedTime = $startTime && $endTime ? "$startTime - $endTime" : 'N/A';
        $dayMap        = [
            1 => 'Mon',
            2 => 'Tue',
            3 => 'Wed',
            4 => 'Thu',
            5 => 'Fri',
            6 => 'Sat',
            7 => 'Sun',
        ];
        $dayStart = $dayMap[$availability->day_start ?? 0] ?? '';
        $dayEnd   = $dayMap[$availability->day_end ?? 0] ?? '';
        if ($dayStart && $dayEnd) {
            $days = "$dayStart - $dayEnd";
        } else {
            $days = 'N/A';
        }

        return view('doctor.profile.view', [
            'doctor'          => $doctorData,
            'user'            => $user,
            'modules'         => $permissions,
            'nurses'          => $nurses,
            'vaccines'        => $vaccines,
            'doctor_users'    => $doctor_users,
            'time'            => $formattedTime,
            'unformattedTime' => $availability?->time_start . ' - ' . $availability?->time_end,
            'days'            => $days,

        ]);
    }

    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name'               => 'required|string|max:255',
            'last_name'                => 'required|string|max:255',
            'email'                    => 'required|email|unique:users,email,' . Auth::id(),
            'phone_number'             => 'required|string|max:20',
            'gender'                   => 'required|string|in:Male,Female',
            'street_address'           => 'required|string|max:255',
            'city'                     => 'required|string|max:255',
            'state'                    => 'required|string|max:255',
            'zip_code'                 => 'required|string|max:20',
            'specialty_area_expertise' => 'required|string|max:255',
            'services.*'               => 'required|string|max:255',
            'audio_call_appointment'   => 'required|numeric',
            'video_call_appointment'   => 'required|numeric',
            'physical_appointment'     => 'required|numeric',
            'days'                     => 'required|string|max:255',
            'times'                    => 'required|string|max:255',
        ]);

        if ($validator->fails()) {

            return redirect()->back()
                ->withErrors($validator)
                ->withInput()->with('active_tab', 'profile');
        }

        try {
            DB::beginTransaction();

            // Update User table data
            $user = User::find(Auth::id());
            $user->update([
                'first_name'   => $request->first_name,
                'last_name'    => $request->last_name,
                'email'        => $request->email,
                'phone_number' => $request->phone_number,
            ]);

            $specialtyName = trim($request->specialty_area_expertise);
            $specialtyName = Str::title($specialtyName);
            $specialty     = Specialty::firstOrCreate(
                ['title' => $specialtyName],
                [
                    'title'    => $specialtyName,
                    'added_by' => Auth::id(),
                ]
            );

            // Update Doctor table data
            $doctor = Doctor::where('user_id', Auth::id())->first();
            $doctor->update([
                'gender'                   => $request->gender,
                'phone_number'             => $request->phone_number,
                'specialty_area_expertise' => $request->specialty_area_expertise,
                'specialty_id'             => $specialty->id,
                'department'               => $request->department,
                'street_address'           => $request->street_address,
                'city'                     => $request->city,
                'state'                    => $request->state,
                'zip_code'                 => $request->zip_code,
            ]);
            if (! empty($request->services) && is_array($request->services)) {
                foreach ($request->services as $service) {
                    if (! empty(trim($service))) {
                        DoctorService::updateOrCreate(
                            [
                                'doctor_id' => $doctor->id,
                                'service'   => $service,
                            ]
                        );
                    }
                }
            }

            DoctorClinic::updateOrCreate(
                ['doctor_id' => $doctor->id],
                [
                    'name'         => $request->clinic_name,
                    'address'      => $request->clinic_address,
                    'email'        => $request->clinic_email,
                    'phone_number' => $request->clinic_phone,
                ]
            );

            // Update Charges
            DoctorCharge::updateOrCreate(
                ['doctor_id' => $doctor->id],
                [
                    'audio_call_appointment'        => $request->audio_call_appointment,
                    'video_call_appointment'        => $request->video_call_appointment,
                    'physical_appointment'          => $request->physical_appointment,
                    'status_audio_call_appointment' => 'Yes',
                    'status_video_call_appointment' => 'Yes',
                    'status_physical_appointment'   => 'Yes',
                ]
            );
            $allDays = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];
            $days    = explode('-', $request->input('days'));

            $day_start = trim($days[0]) ?? null;
            $day_end   = trim($days[1]) ?? null;

            $dayStartKey = array_search($day_start, $allDays) + 1;
            $dayEndKey   = array_search($day_end, $allDays) + 1;

            $times      = explode('-', $request->input('times'));
            $time_start = $times[0];
            $time_end   = $times[1];

            // Update Availability
            DoctorAvailability::updateOrCreate(
                ['doctor_id' => $doctor->id],
                [
                    'day_start'  => $dayStartKey,
                    'day_end'    => $dayEndKey,
                    'time_start' => $time_start,
                    'time_end'   => $time_end,
                ]
            );

            DB::commit();

            return redirect()->back()->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating profile: ' . $e->getMessage());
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

        if (! Hash::check($request->input('current_password'), $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.'])->with('active_tab', 'change_password');
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return redirect()->route('doctor.profile.view')->with('success', 'Password changed successfully.');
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
                $profile_image = FileUpload::FileUpload($image, 'profile-images/doctor', $user_update->profile_picture);
            }

            $user_update->profile_picture = 'doctor/' . $profile_image;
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

    public function storeNurse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name'      => 'required|string|min:3|max:255',
            'services'       => 'required|string|max:255',
            'department'     => 'required|string|max:255',
            'experience'     => 'required|integer|min:1',
            'qualification'  => 'required|string|max:255',
            'specialty'      => 'required|string|max:255',
            'email'          => [
                'required',
                'email',
                'unique:users,email',
                'regex:/^[a-zA-Z0-9._%+-]+@(?!.*\.([a-z]{2,})\.\1(?:\.|$))[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i',
            ],
            'contact_number' => 'required|regex:/^[0-9]{10,15}$/',
            'street_address' => 'required|string|max:255',
            'city'           => 'required|string|max:255',
            'state'          => 'required|string|max:255',
            'zip_code'       => 'required|regex:/^[0-9]{5}(?:-[0-9]{4})?$/',
        ], [
            'email.regex'          => 'The email contains invalid domain patterns',
            'contact_number.regex' => 'Please enter a valid phone number (10-15 digits)',
            'zip_code.regex'       => 'Please enter a valid zip code',
            'experience.min'       => 'Experience must be a positive number',
            'email.unique'         => 'This email is already registered',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
                'message' => 'Validation error occurred.',
            ], 422);
        }
        DB::beginTransaction();
        try {
            $nameParts  = explode(' ', $request->full_name);
            $firstName  = $nameParts[0] ?? '';
            $lastName   = count($nameParts) > 1 ? end($nameParts) : '';
            $middleName = count($nameParts) > 2 ? implode(' ', array_slice($nameParts, 1, -1)) : null;

            $password = generateSecurePassword();

            $user = User::create([
                'first_name'  => $firstName,
                'middle_name' => $middleName,
                'last_name'   => $lastName,
                'email'       => $request->email,
                'password'    => Hash::make($password),
                'type'        => 'Doctor Nurse',
                'added_by'    => auth()->id(),
            ]);
            $user->assignRole('doctor nurse');

            if (isset($request['modules'])) {
                $user->givePermissionTo($request['modules']);
            }

            $nurse = Nurse::create([
                'user_id'                    => $user->id,
                'services'                   => $request->services,
                'department'                 => $request->department,
                'experience'                 => $request->experience,
                'qualification'              => $request->qualification,
                'specialty_area_of_services' => $request->specialty,
                'contact'                    => $request->contact_number,
                'street_address'             => $request->street_address,
                'city'                       => $request->city,
                'state'                      => $request->state,
                'zip_code'                   => $request->zip_code,
                'added_by'                   => auth()->id(),
            ]);

            Mail::to($user->email)->send(new NurseAccountCreated([
                'name'      => $request->full_name,
                'email'     => $user->email,
                'password'  => $password,
                'login_url' => route('login'),
            ]));
            DB::commit();
            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Nurse account created successfully. Credentials have been emailed.');

            return response()->json([
                'success' => true,
                $response,
                // 'data'    => [
                //     'user'  => $user,
                //     'nurse' => $nurse,
                // ],
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create nurse account: ' . $e->getMessage());
            if (isset($user)) {
                $user->delete();
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to create nurse account',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function viewNurse($id)
    {
        $id    = decrypt_id($id);
        $nurse = Nurse::with('user')->findOrFail($id);

        return view('doctor.profile.nurses.view', compact('nurse'));
    }
    public function destoryNurse($id)
    {
        $id    = decrypt_id($id);
        $nurse = Nurse::findOrFail($id);
        $nurse->user()->delete();
        $nurse->delete();
        return response()->json([
            'success' => true,
            'message' => 'Nurse deleted successfully.',
        ]);
    }
    public function storeVaccine(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|max:255',
            'vaccine_code' => 'required|string|unique:vaccines,vaccine_code',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $user = auth()->user()->load('doctor');

            if (! $user->doctor) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please complete your profile first',
                ], 404);
            }
            $vaccine = Vaccine::create([
                'name'         => $request->name,
                'vaccine_code' => $request->vaccine_code,
                'doctor_id'    => $user->doctor->id,
                'added_by'     => $user->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Vaccine added successfully',
                'data'    => $vaccine,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add vaccine',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
    public function updateVaccine(Request $request, $encryptedId)
    {
        try {
            $id      = decrypt_id($encryptedId);
            $vaccine = Vaccine::findOrFail($id);

            if ($vaccine->doctor_id != auth()->user()->doctor->id) {
                abort(403, 'Unauthorized action');
            }

            $validator = Validator::make($request->all(), [
                'name'         => 'required|string|max:255',
                'vaccine_code' => 'required|string|unique:vaccines,vaccine_code,' . $id,
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $vaccine->update([
                'name'         => $request->name,
                'vaccine_code' => $request->vaccine_code,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Vaccine updated successfully',
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to update vaccine',
            ], 500);
        }
    }

    public function storeRolesAndPermissions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'unique:users,email',
                'regex:/^[a-zA-Z0-9._%+-]+@(?!.*\.([a-z]{2,})\.\1(?:\.|$))[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i',
            ]]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }
        DB::beginTransaction();

        try {

            $nameParts  = explode(' ', $request->name);
            $firstName  = $nameParts[0] ?? '';
            $lastName   = count($nameParts) > 1 ? end($nameParts) : '';
            $middleName = count($nameParts) > 2 ? implode(' ', array_slice($nameParts, 1, -1)) : null;

            $password = generateSecurePassword();

            $user = User::create([
                'first_name'  => $firstName,
                'middle_name' => $middleName,
                'last_name'   => $lastName,
                'email'       => $request->email,
                'password'    => Hash::make($password),
                'type'        => 'Doctor User',
                'added_by'    => auth()->id(),
            ]);
            $user->assignRole('doctor user');
            // dd($request['modules']);
            if (isset($request['modules'])) {
                $user->givePermissionTo($request['modules']);
            }

            Mail::to($user->email)->send(new UserAccountCreated([
                'name'      => $request->full_name,
                'email'     => $user->email,
                'password'  => $password,
                'login_url' => route('login'),
            ]));

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Role and permission created successfully. Credentials have been emailed.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create role and permission : ' . $e->getMessage());
            if (isset($user)) {
                $user->delete();
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to create role and permission',
                'error'   => $e->getMessage(),
            ], 500);
        }

    }
    public function updateRolesAndPermissions(Request $request, $encryptedId)
    {
        $id = decrypt_id($encryptedId);

        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'unique:users,email,' . $id,
                'regex:/^[a-zA-Z0-9._%+-]+@(?!.*\.([a-z]{2,})\.\1(?:\.|$))[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i',
            ]]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }
        try {
            $nameParts  = explode(' ', $request->name);
            $firstName  = $nameParts[0] ?? '';
            $lastName   = count($nameParts) > 1 ? end($nameParts) : '';
            $middleName = count($nameParts) > 2 ? implode(' ', array_slice($nameParts, 1, -1)) : null;

            $user->update([
                'first_name'  => $firstName,
                'middle_name' => $middleName,
                'last_name'   => $lastName,
                'email'       => $request->email,
            ]);

            if (isset($request['modules'])) {
                $user->syncPermissions($request['modules']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Role and permission updated successfully',

            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'User not found or unauthorized',
            ], 404);
        }

    }

    public function editRolesAndPermissions($id)
    {
        $id = decrypt_id($id);
        try {
            $user = User::findOrFail($id)->load('permissions');

            return response()->json([
                'success' => true,
                'data'    => [
                    'id'          => encrypt_id($user->id),
                    'name'        => $user->first_name . ' ' . $user->last_name,
                    'email'       => $user->email, // Assuming you store email in roles table
                    'permissions' => $user->permissions->pluck('name'),
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'User not found or unauthorized',
            ], 404);
        }

    }
}
