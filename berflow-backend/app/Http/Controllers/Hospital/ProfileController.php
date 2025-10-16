<?php
namespace App\Http\Controllers\Hospital;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Mail\NurseAccountCreated;
use App\Mail\UserAccountCreated;
use App\Models\Hospital;
use App\Models\Nurse;
use App\Models\User;
use App\Models\Vaccine;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;

// Assuming you have a User model

class ProfileController extends Controller
{
    public function view()
    {

        if (auth()->user()->hospital) {

            $hospital = auth()->user();

        } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

            $hospital = auth()->user()->addedBy;
        }

        $user           = $hospital->load('hospital.vaccines');
        $hospitalData   = $user->hospital ?? [];
        $vaccines       = $hospitalData ? $hospitalData->vaccines : collect();
        $permissions    = Permission::where('type', 'hospital')->get();
        $nurses         = Nurse::where('added_by', $user->id)->with('user')->get();
        $hospital_users = User::where('added_by', auth()->id())->whereHas('roles', function ($q) {$q->where('name', 'Hospital User');})->with('permissions')->get() ?? [];

        // dd($hospital_users);

        return view('hospital.profile.view', [
            'hospital'       => $hospitalData,
            'user'           => $user,
            'modules'        => $permissions,
            'nurses'         => $nurses,
            'vaccines'       => $vaccines,
            'hospital_users' => $hospital_users,
        ]);
    }

    public function updateProfile(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name'            => 'required|string|max:255',
            'registration_no' => 'required|string|max:255',
            'email'           => [
                'required',
                'email',
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@(?!.*\.([a-z]{2,})\.\1(?:\.|$))[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i',
            ],
            'street_address'  => 'nullable|string|max:255',
            'city'            => 'nullable|string|max:255',
            'state'           => 'nullable|string|max:255',
            'zip_code'        => 'nullable|string|max:255',
            'phone_number'    => 'nullable|string|max:20',
            'managed_by'      => 'required|string|max:255',

        ]);

        if ($validator->fails()) {

            return back()
                ->withErrors($validator)
                ->withInput()->with('active_tab', 'profile');
        }

        if (auth()->user()->hospital) {

            $user = auth()->user();

        } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

            $user = auth()->user()->addedBy;
        }

        $user->first_name = $request->input('name');
        $user->email      = $request->input('email');
        $user->save();

        $hospital                      = $user->hospital ?? new Hospital();
        $hospital->user_id             = $user->id;
        $hospital->phone_number        = $request->input('phone_number');
        $hospital->street_address      = $request->input('street_address');
        $hospital->city                = $request->input('city');
        $hospital->state               = $request->input('state');
        $hospital->zip_code            = $request->input('zip_code');
        $hospital->managed_by          = $request->input('managed_by');
        $hospital->registration_number = $request->input('registration_no');
        $hospital->save();

        return redirect()->route('hospital.profile.view')->with('success', 'Profile updated successfully.');
    }
    public function profileChangePassword(Request $request)
    {
        if (auth()->user()->hospital) {

            $user = auth()->user();

        } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

            $user = auth()->user()->addedBy;
        }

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

        return redirect()->route('hospital.profile.view')->with('success', 'Password changed successfully.');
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
                $profile_image = FileUpload::FileUpload($image, 'profile-images/hospital', $user_update->profile_picture);
            }

            $user_update->profile_picture = 'hospital/' . $profile_image;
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

            if (auth()->user()->hospital) {

                $hospitalId = auth()->user()->id;

            } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

                $hospitalId = auth()->user()->addedBy->id;
            }

            $user = User::create([
                'first_name'  => $firstName,
                'middle_name' => $middleName,
                'last_name'   => $lastName,
                'email'       => $request->email,
                'password'    => Hash::make($password),
                'type'        => 'Hospital Nurse',
                'added_by'    => $hospitalId,
            ]);

            $user->assignRole('hospital nurse');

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
                'added_by'                   => $hospitalId,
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

        return view('hospital.profile.nurses.view', compact('nurse'));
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

            if (auth()->user()->hospital) {

                $user = auth()->user();

            } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

                $user = auth()->user()->addedBy;
            }

            $user = $user->load('hospital');

            if (! $user->hospital) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please complete your profile first',
                ], 404);
            }
            $vaccine = Vaccine::create([
                'name'         => $request->name,
                'vaccine_code' => $request->vaccine_code,
                'hospital_id'  => $user->hospital->id,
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

            if (auth()->user()->hospital) {

                $hospitalId = auth()->user()->hospital->id;

            } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

                $hospitalId = auth()->user()->addedBy->hospital->id;
            }

            if ($vaccine->hospital_id != $hospitalId) {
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
                'type'        => 'Hospital User',
                'added_by'    => auth()->id(),
            ]);
            $user->assignRole('hospital user');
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

            // if (count(Mail::failures()) > 0) {
            //     // Handle failures
            //     $failedRecipients = Mail::failures();
            //     dd($failedRecipients);
            // }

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
