<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\TeamResource;
use App\Http\Resources\TeamMemberResource;
use App\Http\Resources\TeamInternalEventResource;
use App\Http\Resources\TeamMatchResource;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamInternalEvent;
use App\Models\TeamMatch;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeamController extends BaseController
{
    protected $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Get user's created teams (My Teams tab)
     */
    public function index(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            // Get teams created by this user
            $query = Team::with(['sportType', 'creator', 'members.user', 'internalEvents'])
                ->where('created_by', $user->id)
                ->orderBy('created_at', 'desc');

            // Filter by name
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            // Filter by sport type
            if ($request->has('sport_type_id') && $request->sport_type_id) {
                $query->where('sport_type_id', $request->sport_type_id);
            }

            // Filter by team type
            if ($request->has('team_type') && $request->team_type) {
                $query->where('team_type', $request->team_type);
            }

            // Filter by role in team
            if ($request->has('role') && $request->role) {
                $query->whereHas('members', function($q) use ($user, $request) {
                    $q->where('user_id', $user->id)
                      ->where('role_in_team', $request->role);
                });
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $teams = $query->paginate($perPage);

            return $this->paginated($teams, 'My teams retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve teams');
        }
    }

    /**
     * Get team details
     */
    public function show($id)
    {
        try {
            $user = $this->getAuthUser();
            
            $team = Team::with([
                'sportType', 'creator', 'members.user', 'internalEvents.participants.user',
                'matches', 'eventInvitations'
            ])->findOrFail($id);

            // Check if user is a member of this team
            $isMember = $team->members()->where('user_id', $user->id)
                ->where('status', 'accepted')->exists();
            
            if (!$isMember) {
                return $this->forbidden('You are not a member of this team');
            }

            return $this->success(new TeamResource($team), 'Team details retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve team details');
        }
    }

    /**
     * Create a new team (Create a Team tab)
     */
    public function store(Request $request)
    {
        try {
            $validation = $this->validateOrFail($request, [
                'name' => 'required|string|max:255',
                'sport_type_id' => 'required|exists:sport_types,id',
                'description' => 'required|string|max:2000',
                'team_type' => 'required|in:public,private,semi_public',
                'age_range' => 'nullable|string|max:20',
                'total_users_required' => 'required|integer|min:2|max:100',
                'home_location' => 'nullable|string|max:255',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'invited_user_ids' => 'nullable|array',
                'invited_user_ids.*' => 'exists:users,id',
                'invitation_message' => 'nullable|string|max:500',
            ]);

            if ($validation) {
                return $validation;
            }

            $user = $this->getAuthUser();

            // Check if user has paid (required for creating teams)
            if (!$user->is_paid) {
                return $this->error('Payment required to create teams', null, 402);
            }

            $teamData = $request->only([
                'name', 'sport_type_id', 'description', 'team_type',
                'total_users_required'
            ]);
            
            // Map frontend fields to backend fields
            if ($request->has('home_location')) {
                $teamData['home'] = $request->home_location;
            }
            
            if ($request->has('age_range')) {
                // Parse age range (e.g., "18-25" -> age_min: 18, age_max: 25)
                $ageRange = $request->age_range;
                if (strpos($ageRange, '-') !== false) {
                    $ages = explode('-', $ageRange);
                    $teamData['age_min'] = (int)trim($ages[0]);
                    $teamData['age_max'] = (int)trim($ages[1]);
                } elseif (strpos($ageRange, '+') !== false) {
                    $teamData['age_min'] = (int)str_replace('+', '', $ageRange);
                }
            }

            $teamData['created_by'] = $user->id;
            $teamData['status'] = 'active';

            // Handle logo upload
            if ($request->hasFile('logo')) {
                $logoPath = $this->fileUploadService->uploadImage($request->file('logo'), 'teams/logos');
                $teamData['logo_path'] = $logoPath;
            }

            $team = null;
            DB::transaction(function () use ($teamData, $user, $request, &$team) {
                // Create team
                $team = Team::create($teamData);

                // Add creator as owner
                $team->members()->create([
                    'user_id' => $user->id,
                    'role_in_team' => 'owner',
                    'status' => 'accepted',
                    'joined_at' => now(),
                ]);

                // Send invitations to selected users
                if ($request->has('invited_user_ids') && is_array($request->invited_user_ids)) {
                    foreach ($request->invited_user_ids as $invitedUserId) {
                        if ($invitedUserId != $user->id) { // Don't invite yourself
                            $team->members()->create([
                                'user_id' => $invitedUserId,
                                'role_in_team' => 'member',
                                'status' => 'pending',
                                'invitation_message' => $request->invitation_message,
                                'invited_at' => now(),
                            ]);
                        }
                    }
                }
            });

            // Load the team with relationships
            $team->load(['sportType', 'creator', 'members.user']);

            return $this->created(new TeamResource($team), 'Team created successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to create team');
        }
    }

    /**
     * Update team (Edit team functionality)
     */
    public function update(Request $request, $id)
    {
        try {
            $team = Team::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user can edit this team
            if (!$team->canBeEditedBy($user->id)) {
                return $this->forbidden('You can only edit teams you own or manage');
            }

            $validation = $this->validateOrFail($request, [
                'name' => 'sometimes|string|max:255',
                'description' => 'sometimes|string|max:2000',
                'team_type' => 'sometimes|in:public,private,semi_public',
                'age_range' => 'nullable|string|max:20',
                'total_users_required' => 'sometimes|integer|min:2|max:100',
                'home_location' => 'nullable|string|max:255',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'upcoming_events' => 'nullable|array',
                'upcoming_events.*.title' => 'required_with:upcoming_events|string|max:255',
                'upcoming_events.*.event_date' => 'required_with:upcoming_events|date|after:now',
                'upcoming_events.*.event_time' => 'required_with:upcoming_events|date_format:H:i',
                'upcoming_events.*.description' => 'nullable|string|max:1000',
            ]);

            if ($validation) {
                return $validation;
            }

            $updateData = $request->only([
                'name', 'description', 'team_type', 'age_range',
                'total_users_required', 'home_location'
            ]);

            // Handle logo upload
            if ($request->hasFile('logo')) {
                // Delete old logo if exists
                if ($team->logo) {
                    $this->fileUploadService->deleteFile($team->logo);
                }
                
                $logoPath = $this->fileUploadService->uploadImage($request->file('logo'), 'teams/logos');
                $updateData['logo'] = $logoPath;
            }

            // Handle upcoming events
            if ($request->has('upcoming_events')) {
                $updateData['upcoming_events'] = $request->upcoming_events;
            }

            $team->update($updateData);
            $team->load(['sportType', 'creator', 'members.user']);

            return $this->updated(new TeamResource($team), 'Team updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to update team');
        }
    }

    /**
     * Get invited players (Invited Players tab)
     */
    public function invitedPlayers(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            // Get invited players (users) from teams created by this user
            $query = TeamMember::with(['user', 'team.sportType'])
                ->whereHas('team', function($q) use ($user) {
                    $q->where('created_by', $user->id);
                })
                ->where('user_id', '!=', $user->id) // Exclude the creator (owner)
                ->orderBy('invited_at', 'desc');

            // Filter by user name
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            }

            // Filter by team name
            if ($request->has('team_name') && $request->team_name) {
                $query->whereHas('team', function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->team_name . '%');
                });
            }

            // Filter by sport type
            if ($request->has('sport_type_id') && $request->sport_type_id) {
                $query->whereHas('team', function($q) use ($request) {
                    $q->where('sport_type_id', $request->sport_type_id);
                });
            }

            // Filter by status (pending, accepted, rejected)
            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $invitedPlayers = $query->paginate($perPage);

            return $this->paginated($invitedPlayers, 'Invited players retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve invited players');
        }
    }

    /**
     * Get teams for match results (Match Results tab)
     */
    public function forMatches(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            // Get teams created by user
            $query = Team::with(['sportType', 'matches'])
                ->where('created_by', $user->id)
                ->orderBy('name', 'asc');

            // Filter by team name
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where('name', 'like', '%' . $search . '%');
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $teams = $query->paginate($perPage);

            return $this->paginated($teams, 'Teams for match results retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve teams for match results');
        }
    }

    /**
     * Record match result
     */
    public function recordMatch(Request $request, $id)
    {
        try {
            $team = Team::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is the team creator
            if ($team->creator_id !== $user->id) {
                return $this->forbidden('You can only record matches for teams you created');
            }

            $validation = $this->validateOrFail($request, [
                'opponent_team_name' => 'required|string|max:255',
                'opponent_team_score' => 'required|integer|min:0',
                'your_team_score' => 'required|integer|min:0',
                'match_date' => 'required|date',
                'match_time' => 'required|date_format:H:i',
                'location' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:1000',
            ]);

            if ($validation) {
                return $validation;
            }

            $matchData = $request->only([
                'opponent_team_name', 'opponent_team_score', 'your_team_score',
                'match_date', 'match_time', 'location', 'notes'
            ]);

            $matchData['team_id'] = $team->id;
            $matchData['creator_id'] = $user->id;
            $matchData['result'] = $this->calculateMatchResult(
                $matchData['your_team_score'],
                $matchData['opponent_team_score']
            );

            $match = TeamMatch::create($matchData);

            return $this->created(new TeamMatchResource($match), 'Match result recorded successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to record match result');
        }
    }

    /**
     * Get team match history
     */
    public function matchHistory(Request $request, $id)
    {
        try {
            $team = Team::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is a member of this team
            $isMember = $team->members()->where('user_id', $user->id)
                ->where('status', 'accepted')->exists();
            
            if (!$isMember) {
                return $this->forbidden('You are not a member of this team');
            }

            $query = $team->matches()->orderBy('match_date', 'desc');

            // Filter by result
            if ($request->has('result') && $request->result) {
                $query->where('result', $request->result);
            }

            // Filter by date range
            if ($request->has('date_from') && $request->date_from) {
                $query->where('match_date', '>=', $request->date_from);
            }

            if ($request->has('date_to') && $request->date_to) {
                $query->where('match_date', '<=', $request->date_to);
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $matches = $query->paginate($perPage);

            return $this->paginated($matches, 'Team match history retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve match history');
        }
    }

    /**
     * Get received team invitations (Received Invitations tab)
     */
    public function receivedInvitations(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            $query = TeamMember::with(['team.sportType', 'team.creator', 'inviter'])
                ->where('user_id', $user->id)
                ->where('status', 'pending')
                ->orderBy('invited_at', 'desc');

            // Filter by team name
            if ($request->has('search') && $request->search) {
                $query->whereHas('team', function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                });
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $invitations = $query->paginate($perPage);

            return $this->paginated($invitations, 'Received team invitations retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve received invitations');
        }
    }

    /**
     * Accept team invitation
     */
    public function acceptInvitation($id)
    {
        try {
            $invitation = TeamMember::with('team')->findOrFail($id);
            $user = $this->getAuthUser();

            // Check if this invitation belongs to the user
            if ($invitation->user_id !== $user->id) {
                return $this->forbidden('This invitation does not belong to you');
            }

            // Check if invitation is still pending
            if ($invitation->status !== 'pending') {
                return $this->error('This invitation has already been responded to');
            }

            // Check if team is still accepting members
            if ($invitation->team->is_full) {
                return $this->error('Team is full and cannot accept more members');
            }

            $invitation->accept();

            return $this->success(null, 'Team invitation accepted successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to accept team invitation');
        }
    }

    /**
     * Reject team invitation
     */
    public function rejectInvitation(Request $request, $id)
    {
        try {
            $invitation = TeamMember::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if this invitation belongs to the user
            if ($invitation->user_id !== $user->id) {
                return $this->forbidden('This invitation does not belong to you');
            }

            // Check if invitation is still pending
            if ($invitation->status !== 'pending') {
                return $this->error('This invitation has already been responded to');
            }

            $rejectionReason = $request->input('rejection_reason');

            $invitation->reject($rejectionReason);

            return $this->success(null, 'Team invitation rejected successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to reject team invitation');
        }
    }

    /**
     * Invite users to team
     */
    public function inviteUsers(Request $request, $id)
    {
        try {
            $team = Team::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user can invite to this team
            if (!$team->canManage($user->id)) {
                return $this->forbidden('You can only invite users to teams you own or manage');
            }

            $validation = $this->validateOrFail($request, [
                'user_ids' => 'required|array|min:1',
                'user_ids.*' => 'exists:users,id',
                'invitation_message' => 'nullable|string|max:500',
            ]);

            if ($validation) {
                return $validation;
            }

            $invitedCount = 0;
            $alreadyMembers = 0;

            foreach ($request->user_ids as $userId) {
                if ($userId == $user->id) {
                    continue; // Don't invite yourself
                }

                // Check if user is already a member
                $existingMember = $team->members()->where('user_id', $userId)->first();
                
                if ($existingMember) {
                    if ($existingMember->status === 'pending') {
                        // Resend invitation
                        $existingMember->update([
                            'invitation_message' => $request->invitation_message,
                            'invited_at' => now(),
                        ]);
                        $invitedCount++;
                    } else {
                        $alreadyMembers++;
                    }
                } else {
                    // Create new invitation
                    $team->members()->create([
                        'user_id' => $userId,
                        'role_in_team' => 'member',
                        'status' => 'pending',
                        'invitation_message' => $request->invitation_message,
                        'invited_at' => now(),
                    ]);
                    $invitedCount++;
                }
            }

            $response = [
                'summary' => [
                    'total_invited' => $invitedCount,
                    'already_members_count' => $alreadyMembers,
                ]
            ];

            $message = "Invitations sent to {$invitedCount} users";
            if ($alreadyMembers > 0) {
                $message .= ". {$alreadyMembers} users are already members";
            }

            return $this->success($response, $message);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to invite users to team');
        }
    }

    /**
     * Get team internal events
     */
    public function internalEvents(Request $request, $id)
    {
        try {
            $team = Team::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is a member of this team
            $isMember = $team->members()->where('user_id', $user->id)
                ->where('status', 'accepted')->exists();
            
            if (!$isMember) {
                return $this->forbidden('You are not a member of this team');
            }

            $query = $team->internalEvents()->with(['creator', 'participants.user'])
                ->orderBy('event_date', 'asc');

            // Filter by status
            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
            }

            // Filter by date range
            if ($request->has('date_from') && $request->date_from) {
                $query->where('event_date', '>=', $request->date_from);
            }

            if ($request->has('date_to') && $request->date_to) {
                $query->where('event_date', '<=', $request->date_to);
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $events = $query->paginate($perPage);

            return $this->paginated($events, 'Team internal events retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve team internal events');
        }
    }

    /**
     * Create internal team event
     */
    public function createInternalEvent(Request $request, $id)
    {
        try {
            $team = Team::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user can create internal events for this team
            if (!$team->canManage($user->id)) {
                return $this->forbidden('You can only create internal events for teams you own or manage');
            }

            $validation = $this->validateOrFail($request, [
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:2000',
                'event_date' => 'required|date|after:now',
                'event_time' => 'required|date_format:H:i',
                'location' => 'required|string|max:255',
                'max_participants' => 'nullable|integer|min:2|max:100',
                'participant_user_ids' => 'nullable|array',
                'participant_user_ids.*' => 'exists:users,id',
            ]);

            if ($validation) {
                return $validation;
            }

            $eventData = $request->only([
                'title', 'description', 'event_date', 'event_time',
                'location', 'max_participants'
            ]);

            $eventData['team_id'] = $team->id;
            $eventData['created_by'] = $user->id;
            $eventData['status'] = 'scheduled';

            DB::transaction(function () use ($eventData, $request, $team) {
                // Create internal event
                $event = TeamInternalEvent::create($eventData);

                // Invite selected participants
                if ($request->has('participant_user_ids') && is_array($request->participant_user_ids)) {
                    foreach ($request->participant_user_ids as $userId) {
                        // Check if user is a team member
                        $isTeamMember = $team->members()->where('user_id', $userId)
                            ->where('status', 'accepted')->exists();
                        
                        if ($isTeamMember) {
                            $event->participants()->create([
                                'user_id' => $userId,
                                'team_id' => $team->id,
                                'status' => 'invited',
                                'invited_at' => now(),
                            ]);
                        }
                    }
                }
            });

            return $this->success(null, 'Internal team event created successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to create internal team event');
        }
    }

    /**
     * Respond to internal team event invitation
     */
    public function respondToInternalEvent(Request $request, $teamId, $eventId)
    {
        try {
            $event = TeamInternalEvent::where('team_id', $teamId)->findOrFail($eventId);
            $user = $this->getAuthUser();

            $validation = $this->validateOrFail($request, [
                'response' => 'required|in:accepted,rejected,maybe',
                'response_note' => 'nullable|string|max:500',
            ]);

            if ($validation) {
                return $validation;
            }

            $participation = $event->participants()->where('user_id', $user->id)->first();
            
            if (!$participation) {
                return $this->error('You are not invited to this internal event');
            }

            if ($participation->status !== 'invited') {
                return $this->error('You have already responded to this invitation');
            }

            $participation->update([
                'status' => $request->response,
                'response_note' => $request->response_note,
                'responded_at' => now(),
            ]);

            $responseText = ucfirst($request->response);
            return $this->success(null, "Internal event invitation {$responseText} successfully");
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to respond to internal event invitation');
        }
    }

    /**
     * Calculate match result based on scores
     */
    private function calculateMatchResult($yourScore, $opponentScore)
    {
        if ($yourScore > $opponentScore) {
            return 'win';
        } elseif ($yourScore < $opponentScore) {
            return 'loss';
        } else {
            return 'draw';
        }
    }
}