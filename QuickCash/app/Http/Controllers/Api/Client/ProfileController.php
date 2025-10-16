<?php
namespace App\Http\Controllers\Api\Client;

use App\Helpers\FileUpload;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserProfileResource;
use App\Models\UserBusinessInformation;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    // GET: Get user profile
    public function getProfile()
    {
        $user = Auth::user()->load('businessInformation');
        return new UserProfileResource($user);
    }

    // POST: Update profile
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255|unique:users,email,' . $user->id,
            'city'    => 'nullable|string|max:255',
            'state'   => 'nullable|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'country' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // Split name into first/last
            $nameParts        = explode(' ', $request->name, 2);
            $user->first_name = $nameParts[0] ?? '';
            $user->last_name  = $nameParts[1] ?? '';
            $user->email      = $request->email;
            $user->phone      = $request->phone;
            $user->save();

            // Update business info
            $businessInfo          = $user->businessInformation ?? new UserBusinessInformation();
            $businessInfo->user_id = $user->id;
            $businessInfo->fill($request->only(['city', 'state', 'country']));
            $businessInfo->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'user'    => new UserProfileResource($user->fresh()->load('businessInformation')),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Profile update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile',
            ], 500);
        }
    }

    // POST: Change password
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[!@#$%^&*(),.?":{}|<>]/',
                'regex:/\d/',
            ],
        ], [
            'password.regex' => 'Password must contain at least one special character and one number',
        ]);

        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'errors'  => ['current_password' => ['Current password is incorrect']],
            ], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully',
        ]);
    }

    // POST: Update profile image
    public function updateProfileImage(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $user  = Auth::user();
            $image = $request->file('profile_picture');

            if ($image) {
                $profileImage = FileUpload::FileUpload(
                    $image,
                    'profile-images/client',
                    $user->profile_picture ? basename($user->profile_picture) : null
                );

                $user->profile_picture = 'client/' . $profileImage;
                $user->save();
            }

            DB::commit();

            return response()->json([
                'success'         => true,
                'message'         => 'Profile image updated',
                'profile_picture' => $user->getUserPic(),
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Profile image update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile image',
            ], 500);
        }
    }
}
