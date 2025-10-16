<?php

namespace App\Http\Controllers\Admin\Profile;

use Exception;
use App\Models\City;
use App\Models\User;
use App\Models\State;
use App\Models\Bureau;
use App\Models\Status;
use App\Models\Agreement;
use App\Models\UserDetail;
use App\Models\Itinerary;
use App\Models\HowKnowAboutUs;
use App\Helpers\FileUpload;
use Illuminate\Http\Request;
use App\Models\DisputeStatus;
use App\Helpers\ResponseMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Yajra\Datatables\Facades\Datatables;

class ProfileController extends Controller
{
    public function profile(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $data = [
            'user' => auth()->user(),
            'staff' => User::where('type', 'Staff')->get(),
            'states' => State::all(),
            'cities' => City::all(),
            'itineraries' => Itinerary::all(),
            'how_know_about_us' => HowKnowAboutUs::all(),
        ];

        return view('admin.profile.view', $data);
    }

    public function profileEdit(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $profile = auth()->user();
        return view('admin.profile.update', compact('profile'));
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'name' => 'required|max:25',
            'contact_no' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->user()->id,
        ]);

        try {
            DB::beginTransaction();

            $updateProfile = User::find(auth()->user()->id ?? null);
            $updateProfile->name = $request->name ?? null;
            $updateProfile->email = $request->email ?? null;
            $updateProfile->contact_no = $request->contact_no ?? null;
            $updateProfile->city_id = $request->city_id ? Crypt::decrypt($request->city_id) : null;
            $updateProfile->state_id = $request->state_id ? Crypt::decrypt($request->state_id) : null;
            $updateProfile->save();

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'User profile information updated successfully.');
            $response['redirect_url'] = route('admin.profile.view') . '?tab=update-profile';
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the user profile information. Please try again later.');
            Log::info('The system is unable to update the user profile information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function profileChangePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->get('current_password'), Auth::user()->password)) {
            $response = responseNotifyError('Error!', 'Your current password does not matches with the password.');
            return response()->json($response);
        }
        // Change Password
        $changePassword = auth()->user();
        $changePassword->password = bcrypt($request->get('password'));
        $changePassword->save();

        if ($changePassword) {
            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Your password is updated successfully.');
            $response['redirect_url'] = route('admin.profile.view') . '?tab=update-password';
            return response()->json($response);
        } else {
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the user profile information. Please try again later.');
            Log::info('The system is unable to update the user profile information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function profileImageUpdate(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate(
            [
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ],
            [
                'image' => 'The image must be a jpeg, png, jpg, gif, or svg file and not exceed 2 MB.',
            ],
        );

        try {
            DB::beginTransaction();

            $user_update = auth()->user();
            $profile_image = $user_update->profile ?? null;

            if ($image = $request->file('image')) {
                $profile_image = FileUpload::FileUpload($image, 'profile-images/admin', $user_update->profile);
            }

            $user_update->profile = $profile_image;
            $user_update->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'User profile image updated successfully.');
            $response['show_val'] = auth()->user()->getUserPic() ?? '';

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
