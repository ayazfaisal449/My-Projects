<?php
namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ProfileController extends BaseController
{
    /**
     * Get current user profile
     */
    public function profile()
    {
        $user = Auth::user();
        $user->load(['teams', 'events']);

        return $this->success(new UserResource($user), 'Profile retrieved successfully');
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name'                      => 'sometimes|string|max:255',
            'email'                     => 'sometimes|email|max:255|unique:users,email,' . $user->id,
            'phone'                     => 'sometimes|nullable|string|max:20',
            'age'                       => 'sometimes|integer|min:13|max:120',
            'gender'                    => 'sometimes|in:male,female,other',
            'bio'                       => 'sometimes|nullable|string|max:1000',
            'location'                  => 'sometimes|nullable|string|max:255',
            'profile_picture'           => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'city'                      => 'sometimes|nullable|string|max:255',
            'state'                     => 'sometimes|nullable|string|max:255',
            'zip'                       => 'sometimes|nullable|string|max:20',
            'skill_level'               => 'sometimes|nullable|string',
            'preferences'               => 'sometimes|nullable|array',
            'preferences.notifications' => 'sometimes|boolean',
            'preferences.email_updates' => 'sometimes|boolean',
            'preferences.privacy_level' => 'sometimes|in:public,private,friends_only',
            'sport_type_ids'            => 'sometimes|nullable|array',
            'sport_type_ids.*'          => 'integer|exists:sport_types,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Handle profile picture upload
        $profilePicturePath = $user->profile_picture;
        if ($request->hasFile('profile_picture')) {

            try {
                // Delete old profile picture if exists
                if ($user->profile_picture) {
                    FileUploadService::deleteFile($user->profile_picture);
                }

                // Upload new profile picture
                $profilePicturePath = FileUploadService::uploadImage($request->file('profile_picture'), 'profiles');
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profile picture upload failed: ' . $e->getMessage(),
                ], 400);
            }
        }

        // Update user data
        $updateData = $request->only([
            'name', 'email', 'phone', 'age', 'gender', 'bio', 'location', 'sport_type_ids', 'city', 'state', 'zip', 'skill_level',
        ]);

        if ($request->has('preferences')) {
            $updateData['preferences'] = $request->preferences;
        }

        if ($profilePicturePath !== $user->profile_picture) {
            $updateData['profile_picture'] = $profilePicturePath;
        }

        $user->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data'    => new UserResource($user),
        ]);
    }

    /**
     * Update user profile picture
     */
    public function updateProfilePicture(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Delete old profile picture if exists
            if ($user->profile_picture) {
                FileUploadService::deleteFile($user->profile_picture);
            }

            // Upload new profile picture
            $profilePicturePath = FileUploadService::uploadImage($request->file('profile_picture'), 'profiles');

            // Update user profile picture
            $user->update(['profile_picture' => $profilePicturePath]);

            return response()->json([
                'success' => true,
                'message' => 'Profile picture updated successfully',
                'data' => new UserResource($user)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile picture: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password'          => 'required|string',
            'new_password'              => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'new_password_confirmation' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = Auth::user();

        // Verify current password
        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect',
            ], 400);
        }

        // Check if new password is different from current
        if (Hash::check($request->new_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'New password must be different from current password',
            ], 400);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Revoke all tokens to force re-login
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully. Please login again.',
        ]);
    }

    /**
     * Delete user account
     */
    public function deleteAccount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password'     => 'required|string',
            'confirmation' => 'required|in:DELETE',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = Auth::user();

        // Verify password
        if (! Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password is incorrect',
            ], 400);
        }

        // Check if user has active events or teams
        if ($user->events()->exists() || $user->teams()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete account. You have active events or teams. Please transfer ownership or delete them first.',
            ], 400);
        }

        // Delete profile picture if exists
        if ($user->profile_picture) {
            FileUploadService::deleteFile($user->profile_picture);
        }

        // Revoke all tokens
        $user->tokens()->delete();

        // Delete user
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Account deleted successfully',
        ]);
    }

    /**
     * Get user's teams
     */
    public function getTeams()
    {
        $user  = Auth::user();
        $teams = $user->teams()->with(['sportType', 'members'])->get();

        return response()->json([
            'success' => true,
            'data'    => $teams,
        ]);
    }

    /**
     * Get user's events
     */
    public function getEvents()
    {
        $user   = Auth::user();
        $events = $user->events()->with(['sportType', 'team', 'participants'])->get();

        return response()->json([
            'success' => true,
            'data'    => $events,
        ]);
    }

    /**
     * Get user's statistics
     */
    public function getStatistics()
    {
        $user = Auth::user();

        $stats = [
            'total_events'      => $user->events()->count(),
            'total_teams'       => $user->teams()->count(),
            'total_sport_types' => count($user->sport_type_ids ?? []),
            'upcoming_events'   => $user->events()->where('event_date', '>', now())->count(),
            'past_events'       => $user->events()->where('event_date', '<', now())->count(),
        ];

        return response()->json([
            'success' => true,
            'data'    => $stats,
        ]);
    }
}
