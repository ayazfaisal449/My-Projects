<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\Report;
use App\Models\Event;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class UserController extends BaseController
{
    /**
     * Get all users with filters (Admin only)
     */
    public function index(Request $request)
    {
        $users = User::with(['roles', 'sportTypes'])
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
            ->when($request->payment_status, function ($query, $paymentStatus) {
                if ($paymentStatus === 'paid') {
                    $query->where('is_paid', true);
                } elseif ($paymentStatus === 'unpaid') {
                    $query->where('is_paid', false);
                }
            })
            ->when($request->role, function ($query, $role) {
                $query->whereHas('roles', function ($q) use ($role) {
                    $q->where('name', $role);
                });
            })
            ->when($request->gender, function ($query, $gender) {
                $query->where('gender', $gender);
            })
            ->when($request->age_min, function ($query, $ageMin) {
                $query->where('age', '>=', $ageMin);
            })
            ->when($request->age_max, function ($query, $ageMax) {
                $query->where('age', '<=', $ageMax);
            })
            ->when($request->city, function ($query, $city) {
                $query->where('city', 'like', "%{$city}%");
            })
            ->when($request->state, function ($query, $state) {
                $query->where('state', 'like', "%{$state}%");
            })
            ->when($request->date_from, function ($query, $dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($request->date_to, function ($query, $dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->paginated($users, 'Users retrieved successfully');
    }

    /**
     * Get specific user details (Admin only)
     */
    public function show($id)
    {
        $user = User::with([
            'roles', 
            'sportTypes', 
            'events' => function ($query) {
                $query->latest()->limit(5);
            },
            'teams' => function ($query) {
                $query->latest()->limit(5);
            }
        ])->findOrFail($id);

        // Get user statistics
        $stats = [
            'total_events' => $user->events()->count(),
            'total_teams' => $user->teams()->count(),
            'total_reports_received' => Report::where('reportable_type', User::class)
                ->where('reportable_id', $user->id)
                ->count(),
            'total_reports_submitted' => Report::where('reporter_id', $user->id)->count(),
            'recent_activity' => $user->created_at->diffForHumans(),
        ];

        $user->statistics = $stats;

        return $this->success(new UserResource($user), 'User details retrieved successfully');
    }

    /**
     * Update user information (Admin only)
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'age' => 'nullable|integer|min:13|max:120',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'skill_level' => 'nullable|string',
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

        $user = User::findOrFail($id);

        $updateData = $request->only([
            'name', 'email', 'age', 'gender', 'skill_level', 
            'city', 'state', 'zip', 'is_active', 'is_paid'
        ]);

        $user->update($updateData);

        // Update sport types if provided
        if ($request->has('sport_type_ids')) {
            $user->sportTypes()->sync($request->sport_type_ids);
        }

        $user->load(['roles', 'sportTypes']);

        return $this->updated(new UserResource($user), 'User updated successfully');
    }

    /**
     * Delete user (Admin only)
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Check if user has active events or teams
        if ($user->events()->exists() || $user->teams()->exists()) {
            return $this->error('Cannot delete user. User has active events or teams. Please transfer ownership or delete them first.', null, 400);
        }

        // Delete user's reports
        Report::where('reporter_id', $user->id)->delete();
        Report::where('reportable_type', User::class)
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
     * Activate user (Admin only)
     */
    public function activate($id)
    {
        $user = User::findOrFail($id);
        
        $user->update(['is_active' => true]);

        return $this->success(new UserResource($user), 'User activated successfully');
    }

    /**
     * Deactivate user (Admin only)
     */
    public function deactivate($id)
    {
        $user = User::findOrFail($id);
        
        $user->update(['is_active' => false]);

        return $this->success(new UserResource($user), 'User deactivated successfully');
    }

    /**
     * Get user's reports (Admin only)
     */
    public function getUserReports($id)
    {
        $user = User::findOrFail($id);
        
        $reports = Report::where('reporter_id', $user->id)
            ->with(['reportable', 'resolver'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->paginated($reports, 'User reports retrieved successfully');
    }

    /**
     * Get reports about user (Admin only)
     */
    public function getReportsAboutUser($id)
    {
        $user = User::findOrFail($id);
        
        $reports = Report::where('reportable_type', User::class)
            ->where('reportable_id', $user->id)
            ->with(['reporter', 'resolver'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->paginated($reports, 'Reports about user retrieved successfully');
    }

    /**
     * Get user's events (Admin only)
     */
    public function getUserEvents($id)
    {
        $user = User::findOrFail($id);
        
        $events = $user->events()
            ->with(['sportType', 'participants'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->paginated($events, 'User events retrieved successfully');
    }

    /**
     * Get user's teams (Admin only)
     */
    public function getUserTeams($id)
    {
        $user = User::findOrFail($id);
        
        $teams = $user->teams()
            ->with(['sportType', 'members'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return $this->paginated($teams, 'User teams retrieved successfully');
    }

    /**
     * Bulk update users (Admin only)
     */
    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'integer|exists:users,id',
            'action' => 'required|in:activate,deactivate,delete',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $userIds = $request->user_ids;
        $action = $request->action;
        $admin = Auth::user();

        switch ($action) {
            case 'activate':
                $updatedCount = User::whereIn('id', $userIds)->update(['is_active' => true]);
                break;
            case 'deactivate':
                $updatedCount = User::whereIn('id', $userIds)->update(['is_active' => false]);
                break;
            case 'delete':
                // Check for users with active events/teams
                $usersWithActivities = User::whereIn('id', $userIds)
                    ->where(function ($query) {
                        $query->whereHas('events')
                              ->orWhereHas('teams');
                    })
                    ->count();
                
                if ($usersWithActivities > 0) {
                    return $this->error('Some users have active events or teams and cannot be deleted', null, 400);
                }
                
                $updatedCount = User::whereIn('id', $userIds)->delete();
                break;
        }

        return $this->success([
            'updated_count' => $updatedCount,
            'action' => $action,
        ], "Successfully {$action}d {$updatedCount} users");
    }

    /**
     * Get user statistics (Admin only)
     */
    public function statistics()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            'paid_users' => User::where('is_paid', true)->count(),
            'unpaid_users' => User::where('is_paid', false)->count(),
            'recent_users' => User::where('created_at', '>=', now()->subDays(7))->count(),
            'users_by_gender' => User::selectRaw('gender, COUNT(*) as count')
                ->groupBy('gender')
                ->pluck('count', 'gender'),
            'users_by_age_group' => [
                '13-18' => User::whereBetween('age', [13, 18])->count(),
                '19-25' => User::whereBetween('age', [19, 25])->count(),
                '26-35' => User::whereBetween('age', [26, 35])->count(),
                '36-50' => User::whereBetween('age', [36, 50])->count(),
                '50+' => User::where('age', '>', 50)->count(),
            ],
            'users_with_events' => User::whereHas('events')->count(),
            'users_with_teams' => User::whereHas('teams')->count(),
            'users_with_reports' => User::whereHas('reports')->count(),
        ];

        return $this->success($stats, 'User statistics retrieved successfully');
    }

    /**
     * Search users (Admin only)
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2|max:255',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $query = $request->query;
        
        $users = User::where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->select('id', 'name', 'email', 'profile_picture')
            ->limit(20)
            ->get();

        return $this->success($users, 'Users found successfully');
    }
}
