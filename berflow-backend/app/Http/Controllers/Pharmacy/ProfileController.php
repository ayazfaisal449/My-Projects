<?php
namespace App\Http\Controllers\Pharmacy;

use Exception;
use App\Models\Pharmacy;
use App\Helpers\FileUpload;
use App\Models\PharmacySite;
use Illuminate\Http\Request;
use App\Helpers\ResponseMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function view()
    {
        $user = auth()->user()->load('pharmacy');

        $pharmacySites = PharmacySite::where('pharmacy_id', $user->pharmacy->id)->get();

        return view('pharmacy.profile.view', [
            'user'   => $user,
            'pharmacySites'   => $pharmacySites,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name'      => 'nullable|string|max:255',
            'email'           => 'nullable|email|max:255',
            'phone_number'    => 'nullable|string|max:20',
            'your_location'   => 'nullable|string|max:255',
            'gender'          => 'nullable|in:Male,Female',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()->with('active_tab', 'profile');
        }

        $user = auth()->user();

        $user->first_name        = $request->input('first_name');
        $user->last_name         = $request->input('last_name');
        $user->email             = $request->input('email');
        $user->save();

        $pharmacy                 = $user->pharmacy ?? new Pharmacy();
        $pharmacy->user_id        = $user->id;
        $pharmacy->phone_number   = $request->input('phone_number');
        $pharmacy->license_number = $request->input('license_number');
        $pharmacy->dob_month      = $request->input('dob_month');
        $pharmacy->dob_day        = $request->input('dob_day');
        $pharmacy->dob_year       = $request->input('dob_year');
        $pharmacy->gender         = $request->input('gender');
        $pharmacy->your_location  = $request->input('your_location');

        $pharmacy->save();

        return redirect()->route('pharmacy.profile.view')->with('success', 'Profile updated successfully.');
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

        return redirect()->route('pharmacy.profile.view')->with('success', 'Password changed successfully.');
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
                $profile_image = FileUpload::FileUpload($image, 'profile-images/pharmacy', $user_update->profile_picture);
            }

            $user_update->profile_picture  = 'pharmacy/' . $profile_image;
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

    public function storeSite(Request $request)
    {
        $pharmacyId = auth()->user()->pharmacy->id;

        if ($request->filled('site_id')) {

            $site = PharmacySite::findOrFail($request->site_id);
            $site->update([
                'name' => $request->name,
                'location' => $request->location,
            ]);
            return redirect()->route('pharmacy.profile.view')
                ->with('success', 'Updated successfully');
        }

        try {
            DB::beginTransaction();

            PharmacySite::create([
                'pharmacy_id' => $pharmacyId,
                'name'        => $request->name,
                'location'    => $request->location,
                'status'      => 'active'
            ]);

            DB::commit();

            return redirect()
                ->route('pharmacy.profile.view')
                ->with('success', 'Added successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('pharmacy.profile.view')
                ->with('error', $e->getMessage());
        }


    }

    public function updateSiteStatus(Request $request, $id)
    {
        $site = PharmacySite::findOrFail(decrypt_id($id));
        $site->status = $request->status;
        $site->save();

        return response()->json(['success' => true]);
    }

}
