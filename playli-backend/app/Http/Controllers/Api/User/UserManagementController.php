<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UserManagementController extends BaseController
{
    /**
     * Get all users created by current user
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $users = User::where('added_by', $user->id)
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                if ($status === 'active') {
                    $query->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $query->where('is_active', false);
                }
            })
            ->with(['sportTypes:id,name'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->paginated($users, 'Users retrieved successfully');
    }

    /**
     * Get specific user details
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $targetUser = User::where('id', $id)
            ->where('added_by', $user->id)
            ->with(['sportTypes:id,name', 'roles'])
            ->firstOrFail();

        // Get user statistics
        $stats = [
            'total_events' => $targetUser->events()->count(),
            'total_teams' => $targetUser->teams()->count(),
            'member_since' => $targetUser->created_at->format('M d, Y'),
            'last_active' => $targetUser->updated_at->diffForHumans(),
        ];

        $targetUser->statistics = $stats;

        return $this->success(new UserResource($targetUser), 'User details retrieved successfully');
    }

    /**
     * Create a new user
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'age' => 'nullable|integer|min:13|max:120',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'skill_level' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:10',
            'sport_type_ids' => 'nullable|array',
            'sport_type_ids.*' => 'integer|exists:sport_types,id',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $currentUser = Auth::user();
        
        // Generate secure password
        $password = Str::random(12);
        
        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'age' => $request->age,
            'gender' => $request->gender,
            'skill_level' => $request->skill_level,
            'city' => $request->city,
            'state' => $request->state,
            'zip' => $request->zip,
            'added_by' => $currentUser->id,
            'is_active' => true,
            'is_paid' => false, // New users start as unpaid
            'email_verified_at' => now(), // Auto-verify since admin created
        ]);

        // Attach sport types if provided
        if ($request->has('sport_type_ids')) {
            $user->sportTypes()->attach($request->sport_type_ids);
        }

        // Send email with credentials
        try {
            Mail::send('emails.user-created', [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $password,
                'created_by' => $currentUser->name,
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                        ->subject('Your Playli Account Has Been Created');
            });
        } catch (\Exception $e) {
            // Log error but don't fail the user creation
            Log::error('Failed to send user creation email: ' . $e->getMessage());
        }

        $user->load(['sportTypes:id,name', 'roles']);

        return $this->created(new UserResource($user), 'User created successfully. Credentials sent via email.');
    }

    /**
     * Update user information
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'age' => 'nullable|integer|min:13|max:120',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'skill_level' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:10',
            'is_active' => 'sometimes|boolean',
            'is_paid' => 'sometimes|boolean',
            'sport_type_ids' => 'sometimes|array',
            'sport_type_ids.*' => 'integer|exists:sport_types,id',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $currentUser = Auth::user();
        
        $user = User::where('id', $id)
            ->where('added_by', $currentUser->id)
            ->firstOrFail();

        $updateData = $request->only([
            'name', 'email', 'age', 'gender', 'skill_level', 
            'city', 'state', 'zip', 'is_active', 'is_paid'
        ]);

        $user->update($updateData);

        // Update sport types if provided
        if ($request->has('sport_type_ids')) {
            $user->sportTypes()->sync($request->sport_type_ids);
        }

        $user->load(['sportTypes:id,name', 'roles']);

        return $this->updated(new UserResource($user), 'User updated successfully');
    }

    /**
     * Delete user
     */
    public function destroy($id)
    {
        $currentUser = Auth::user();
        
        $user = User::where('id', $id)
            ->where('added_by', $currentUser->id)
            ->firstOrFail();

        // Check if user has active events or teams
        if ($user->events()->exists() || $user->teams()->exists()) {
            return $this->error('Cannot delete user. User has active events or teams. Please transfer ownership or delete them first.', null, 400);
        }

        // Delete user's reports
        \App\Models\Report::where('reporter_id', $user->id)->delete();
        \App\Models\Report::where('reportable_type', User::class)
            ->where('reportable_id', $user->id)
            ->delete();

        // Delete profile picture if exists
        if ($user->profile_picture) {
            \App\Services\FileUploadService::deleteFile($user->profile_picture);
        }

        // Revoke all tokens
        $user->tokens()->delete();

        // Delete user
        $user->delete();

        return $this->deleted('User deleted successfully');
    }

    /**
     * Activate user
     */
    public function activate($id)
    {
        $currentUser = Auth::user();
        
        $user = User::where('id', $id)
            ->where('added_by', $currentUser->id)
            ->firstOrFail();
        
        $user->update(['is_active' => true]);

        return $this->success(new UserResource($user), 'User activated successfully');
    }

    /**
     * Deactivate user
     */
    public function deactivate($id)
    {
        $currentUser = Auth::user();
        
        $user = User::where('id', $id)
            ->where('added_by', $currentUser->id)
            ->firstOrFail();
        
        $user->update(['is_active' => false]);

        return $this->success(new UserResource($user), 'User deactivated successfully');
    }

    /**
     * Reset user password
     */
    public function resetPassword($id)
    {
        $currentUser = Auth::user();
        
        $user = User::where('id', $id)
            ->where('added_by', $currentUser->id)
            ->firstOrFail();

        // Generate new password
        $newPassword = Str::random(12);
        $user->update(['password' => Hash::make($newPassword)]);

        // Send email with new password
        try {
            Mail::send('emails.password-reset', [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $newPassword,
                'reset_by' => $currentUser->name,
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                        ->subject('Your Playli Password Has Been Reset');
            });
        } catch (\Exception $e) {
            Log::error('Failed to send password reset email: ' . $e->getMessage());
        }

        return $this->success([
            'user' => new UserResource($user),
            'new_password' => $newPassword, // Only for admin reference
        ], 'Password reset successfully. New password sent via email.');
    }

    /**
     * Get user statistics
     */
    public function statistics()
    {
        $currentUser = Auth::user();
        
        $stats = [
            'total_users' => User::where('added_by', $currentUser->id)->count(),
            'active_users' => User::where('added_by', $currentUser->id)->where('is_active', true)->count(),
            'inactive_users' => User::where('added_by', $currentUser->id)->where('is_active', false)->count(),
            'paid_users' => User::where('added_by', $currentUser->id)->where('is_paid', true)->count(),
            'unpaid_users' => User::where('added_by', $currentUser->id)->where('is_paid', false)->count(),
            'recent_users' => User::where('added_by', $currentUser->id)
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
        ];

        return $this->success($stats, 'User statistics retrieved successfully');
    }
}
