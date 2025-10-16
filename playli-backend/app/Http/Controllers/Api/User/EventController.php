<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\EventBoost;
use App\Models\BoostPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EventController extends BaseController
{
    /**
     * Get all events - events user created + events user joined (All Events tab)
     */
    public function index(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            // Get events user created OR events user joined
            $query = Event::with(['sportType', 'organizer', 'participants' => function($q) use ($user) {
                $q->where('user_id', $user->id);
            }])
            ->where(function($q) use ($user) {
                $q->where('organizer_id', $user->id) // Events user created
                  ->orWhereHas('participants', function($participantQuery) use ($user) {
                      $participantQuery->where('user_id', $user->id); // Events user joined
                  });
            })
            ->orderBy('starts_at', 'asc');

            // Filter by sport type
            if ($request->has('sport_type_id') && $request->sport_type_id) {
                $query->where('sport_type_id', $request->sport_type_id);
            }

            // Filter by location
            if ($request->has('city') && $request->city) {
                $query->where('city', 'like', '%' . $request->city . '%');
            }

            // Filter by event type (created vs joined)
            if ($request->has('event_type')) {
                if ($request->event_type === 'created') {
                    $query->where('organizer_id', $user->id);
                } elseif ($request->event_type === 'joined') {
                    $query->where('organizer_id', '!=', $user->id)
                          ->whereHas('participants', function($q) use ($user) {
                              $q->where('user_id', $user->id);
                          });
                }
            }

            // Filter by upcoming/past events
            if ($request->has('time_filter')) {
                if ($request->time_filter === 'upcoming') {
                    $query->upcoming();
                } elseif ($request->time_filter === 'past') {
                    $query->past();
                }
            }

            // Search by title/description
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $events = $query->paginate($perPage);

            return $this->paginated($events, 'All events retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve events');
        }
    }

    /**
     * Get dashboard events (Top Events Near You and Other Events)
     * Only shows public events where user can send join requests
     */
    public function dashboard(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            // Get events user has already joined or requested
            $userEventIds = EventParticipant::where('user_id', $user->id)
                ->pluck('event_id')
                ->toArray();
            
            // Top Events Near You - Boosted public events (excluding user's events)
            $topEvents = Event::with(['sportType', 'organizer', 'team'])
                ->public()
                ->boosted()
                ->active()
                ->upcoming()
                ->where('organizer_id', '!=', $user->id) // Exclude user's own events
                ->whereNotIn('id', $userEventIds) // Exclude events user already joined/requested
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            
            // Other Events - Non-boosted public events (excluding user's events)
            $otherEvents = Event::with(['sportType', 'organizer', 'team'])
                ->public()
                ->whereDoesntHave('boosts', function ($query) {
                    $query->where('status', 'active');
                })
                ->active()
                ->upcoming()
                ->where('organizer_id', '!=', $user->id) // Exclude user's own events
                ->whereNotIn('id', $userEventIds) // Exclude events user already joined/requested
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            
            return $this->success([
                'top_events_near_you' => EventResource::collection($topEvents),
                'other_events' => EventResource::collection($otherEvents)
            ], 'Dashboard events retrieved successfully');
            
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    /**
     * Create a new event
     */
    public function store(Request $request)
    {
        try {
            $validation = $this->validateOrFail($request, [
                'title' => 'required|string|max:255',
                'sport_type_id' => 'required|exists:sport_types,id',
                'description' => 'required|string|max:2000',
                'visibility' => 'required|in:public,private',
                'location' => 'required|string|max:255',
                'city' => 'required|string|max:100',
                'state' => 'nullable|string|max:100',
                'country' => 'required|string|max:100',
                'zipcode' => 'nullable|string|max:20',
                'age_range' => 'nullable|string|max:20',
                'gender' => 'nullable|in:any,male,female',
                'team_id' => 'nullable|exists:teams,id',
                'member_invitation' => 'boolean',
                'timezone' => 'required|string|max:50',
                'starts_at' => 'required|date|after:now',
                'ends_at' => 'nullable|date|after:starts_at',
                'event_time' => 'required|date|after:now',
                'max_participants' => 'nullable|integer|min:2|max:1000',
                'requires_approval' => 'boolean',
                'price' => 'nullable|numeric|min:0|max:9999.99',
                'currency' => 'nullable|string|max:3',
            ]);

            if ($validation) {
                return $validation;
            }

            $user = $this->getAuthUser();

            // Check if user has paid (required for creating events)
            if (!$user->is_paid) {
                return $this->error('Payment required to create events', null, 402);
            }

            $eventData = $request->only([
                'title', 'sport_type_id', 'description', 'visibility', 'location',
                'city', 'state', 'country', 'zipcode', 'age_range', 'gender',
                'team_id', 'member_invitation', 'timezone', 'starts_at', 'ends_at',
                'event_time', 'max_participants', 'requires_approval', 'price', 'currency'
            ]);

            $eventData['organizer_id'] = $user->id;
            $eventData['status'] = 'published';

            $event = Event::create($eventData);
            $event->load(['sportType', 'organizer']);

            return $this->created(new EventResource($event), 'Event created successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to create event');
        }
    }

    /**
     * Get a specific event
     */
    public function show($id)
    {
        try {
            $event = Event::with([
                'sportType', 'organizer', 'team', 'participants.user',
                'acceptedParticipants.user', 'boosts.boostPlan'
            ])->findOrFail($id);

            // Check if user can view this event
            $user = $this->getAuthUser();
            if ($event->is_private && $event->organizer_id !== $user->id) {
                // Check if user is invited or is a team member
                $isInvited = $event->userInvitations()->where('invited_user_id', $user->id)->exists();
                $isTeamMember = $event->team_id && $event->team->members()->where('user_id', $user->id)->exists();
                
                if (!$isInvited && !$isTeamMember) {
                    return $this->forbidden('You do not have permission to view this event');
                }
            }

            return $this->success(new EventResource($event), 'Event retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve event');
        }
    }

    /**
     * Join an event
     */
    public function join(Request $request, $id)
    {
        try {
            $event = Event::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if event is joinable
            if ($event->is_past) {
                return $this->error('Cannot join past events');
            }

            if ($event->is_full) {
                return $this->error('Event is full');
            }

            // Check if user is the organizer
            if ($event->organizer_id === $user->id) {
                return $this->error('You cannot join your own event');
            }

            // Check if user is already participating
            $existingParticipation = $event->participants()->where('user_id', $user->id)->first();
            if ($existingParticipation) {
                return $this->error('You are already participating in this event');
            }

            // Check if user meets requirements
            if ($event->age_range && $user->age) {
                $ageRange = explode('-', $event->age_range);
                if (count($ageRange) === 2) {
                    $minAge = (int)$ageRange[0];
                    $maxAge = (int)$ageRange[1];
                    if ($user->age < $minAge || $user->age > $maxAge) {
                        return $this->error('You do not meet the age requirements for this event');
                    }
                }
            }

            if ($event->gender && $event->gender !== 'any' && $user->gender !== $event->gender) {
                return $this->error('You do not meet the gender requirements for this event');
            }

            // Create participation - always pending for public events
            $participationData = [
                'event_id' => $event->id,
                'user_id' => $user->id,
                'rsvp' => 'pending', // Always pending - organizer must approve
                'joined_at' => now(),
            ];

            EventParticipant::create($participationData);

            $message = 'Join request submitted. Waiting for organizer approval.';

            return $this->success(null, $message);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to join event');
        }
    }

    /**
     * Cancel an event (only for events created by the user)
     */
    public function cancel($id)
    {
        try {
            $event = Event::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('You can only cancel events you created');
            }

            // Check if event can be cancelled
            if ($event->status === 'cancelled') {
                return $this->error('Event is already cancelled');
            }

            if ($event->is_past) {
                return $this->error('Cannot cancel past events');
            }

            $event->update(['status' => 'cancelled']);

            return $this->success(null, 'Event cancelled successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to cancel event');
        }
    }

    /**
     * Delete an event (only for events created by the user)
     */
    public function destroy($id)
    {
        try {
            $event = Event::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('You can only delete events you created');
            }

            // Check if event can be deleted
            if ($event->participants()->count() > 0) {
                return $this->error('Cannot delete event with participants. Cancel it instead.');
            }

            $event->delete();

            return $this->success(null, 'Event deleted successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to delete event');
        }
    }

    /**
     * Get user's created events (My Events tab)
     */
    public function myEvents(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            $query = Event::with(['sportType', 'organizer', 'participants'])
                ->where('organizer_id', $user->id)
                ->orderBy('created_at', 'desc');

            // Filter by status
            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
            }

            // Filter by visibility
            if ($request->has('visibility') && $request->visibility) {
                $query->where('visibility', $request->visibility);
            }

            // Filter by sport type
            if ($request->has('sport_type_id') && $request->sport_type_id) {
                $query->where('sport_type_id', $request->sport_type_id);
            }

            // Filter by date range
            if ($request->has('date_from') && $request->date_from) {
                $query->where('starts_at', '>=', $request->date_from);
            }

            if ($request->has('date_to') && $request->date_to) {
                $query->where('starts_at', '<=', $request->date_to);
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $events = $query->paginate($perPage);

            return $this->paginated($events, 'My events retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve my events');
        }
    }

    /**
     * Get user's participating events (Participating tab)
     */
    public function participating(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            $query = Event::with(['sportType', 'organizer', 'participants' => function($q) use ($user) {
                $q->where('user_id', $user->id);
            }])
            ->whereHas('participants', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->orderBy('starts_at', 'asc');

            // Filter by RSVP status
            if ($request->has('rsvp_status') && $request->rsvp_status) {
                $query->whereHas('participants', function($q) use ($user, $request) {
                    $q->where('user_id', $user->id)
                      ->where('rsvp', $request->rsvp_status);
                });
            }

            // Filter by sport type
            if ($request->has('sport_type_id') && $request->sport_type_id) {
                $query->where('sport_type_id', $request->sport_type_id);
            }

            // Filter by upcoming/past events
            if ($request->has('time_filter')) {
                if ($request->time_filter === 'upcoming') {
                    $query->upcoming();
                } elseif ($request->time_filter === 'past') {
                    $query->past();
                }
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $events = $query->paginate($perPage);

            return $this->paginated($events, 'Participating events retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve participating events');
        }
    }

    /**
     * Get events where other users have sent join requests to events created by current user (Requested Events tab)
     * Shows ALL events with ANY requests (pending, accepted, rejected)
     */
    public function requestedEvents(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            // Get events created by current user where other users have sent ANY join requests
            $query = Event::with(['sportType', 'organizer', 'participants' => function($q) {
                // Load all participants (pending, accepted, rejected)
            }])
            ->where('organizer_id', $user->id) // Events created by current user
            ->whereHas('participants', function($q) {
                // Events with ANY participants (any status)
            })
            ->orderBy('starts_at', 'asc');

            // Filter by sport type
            if ($request->has('sport_type_id') && $request->sport_type_id) {
                $query->where('sport_type_id', $request->sport_type_id);
            }

            // Filter by upcoming/past events
            if ($request->has('time_filter')) {
                if ($request->time_filter === 'upcoming') {
                    $query->upcoming();
                } elseif ($request->time_filter === 'past') {
                    $query->past();
                }
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $events = $query->paginate($perPage);

            return $this->paginated($events, 'Events with join requests retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve events with requests');
        }
    }

    /**
     * Get events user has been invited to (Received Invitation tab)
     */
    public function receivedInvitations(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            $query = Event::with(['sportType', 'organizer', 'userInvitations' => function($q) use ($user) {
                $q->where('invited_user_id', $user->id);
            }])
            ->whereHas('userInvitations', function($q) use ($user) {
                $q->where('invited_user_id', $user->id)
                  ->where('status', 'pending'); // Only pending invitations
            })
            ->orderBy('starts_at', 'asc');

            // Filter by sport type
            if ($request->has('sport_type_id') && $request->sport_type_id) {
                $query->where('sport_type_id', $request->sport_type_id);
            }

            // Filter by upcoming/past events
            if ($request->has('time_filter')) {
                if ($request->time_filter === 'upcoming') {
                    $query->upcoming();
                } elseif ($request->time_filter === 'past') {
                    $query->past();
                }
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $events = $query->paginate($perPage);

            return $this->paginated($events, 'Received invitations retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve received invitations');
        }
    }

    /**
     * Boost an event
     */
    public function boost(Request $request, $id)
    {
        try {
            $event = Event::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('You can only boost your own events');
            }

            // Check if user has an active subscription
            if (!$user->hasActiveSubscription()) {
                return $this->error('You need an active subscription to boost events', null, 402);
            }

            $validation = $this->validateOrFail($request, [
                'boost_plan_id' => 'required|exists:boost_plans,id',
                'duration_days' => 'required|integer|min:1|max:30',
            ]);

            if ($validation) {
                return $validation;
            }

            $boostPlan = BoostPlan::findOrFail($request->boost_plan_id);

            // Check if user has enough boost credits
            if ($user->boost_credits < $boostPlan->credits_required) {
                return $this->error('Insufficient boost credits');
            }

            // Create boost record
            $boostData = [
                'event_id' => $event->id,
                'user_id' => $user->id,
                'boost_plan_id' => $request->boost_plan_id,
                'duration_days' => $request->duration_days,
                'starts_at' => now(),
                'ends_at' => now()->addDays($request->duration_days),
                'status' => 'active',
            ];

            DB::transaction(function () use ($boostData, $user, $boostPlan) {
                EventBoost::create($boostData);
                
                // Deduct boost credits from user
                $user->decrement('boost_credits', $boostPlan->credits_required);
            });

            return $this->success(null, 'Event boosted successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to boost event');
        }
    }

    /**
     * Get requests for an event (organizer only) - supports all statuses
     */
    public function pendingRequests(Request $request, $id)
    {
        try {
            $event = Event::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('Only the event organizer can view requests');
            }

            $query = $event->participants()
                ->with(['user'])
                ->orderBy('applied_at', 'asc');

            // Filter by RSVP status (pending, accepted, rejected, all)
            if ($request->has('rsvp') && $request->rsvp) {
                if ($request->rsvp !== 'all') {
                    $query->where('rsvp', $request->rsvp);
                }
                // If 'all', don't filter by rsvp status
            } else {
                // Default to pending if no status specified
                $query->where('rsvp', 'pending');
            }

            // Filter by request type
            if ($request->has('request_type') && $request->request_type) {
                $query->where('request_type', $request->request_type);
            }

            $perPage = $request->get('per_page', 15);
            $participants = $query->paginate($perPage);

            $status = $request->get('rsvp', 'pending');
            $message = $status === 'all' ? 'All requests retrieved successfully' : ucfirst($status) . ' requests retrieved successfully';
            return $this->paginated($participants, $message);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve requests');
        }
    }

    /**
     * Accept a user's request to join event (organizer only)
     */
    public function acceptRequest(Request $request, $id, $participantId)
    {
        try {
            $event = Event::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('Only the event organizer can accept requests');
            }

            $participant = $event->participants()->findOrFail($participantId);

            // Check if request is pending
            if ($participant->rsvp !== 'pending') {
                return $this->error('This request is not pending');
            }

            // Check if event is full
            if ($event->is_full) {
                return $this->error('Event is full. Cannot accept more participants');
            }

            // Accept the request
            $participant->accept();

            return $this->success($participant, 'Request accepted successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to accept request');
        }
    }

    /**
     * Reject a user's request to join event (organizer only)
     */
    public function rejectRequest(Request $request, $id, $participantId)
    {
        try {
            $event = Event::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('Only the event organizer can reject requests');
            }

            $participant = $event->participants()->findOrFail($participantId);

            // Check if request is pending
            if ($participant->rsvp !== 'pending') {
                return $this->error('This request is not pending');
            }

            $request->validate([
                'rejection_reason' => 'nullable|string|max:500'
            ]);

            // Reject the request
            $participant->reject($request->rejection_reason);

            return $this->success($participant, 'Request rejected successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to reject request');
        }
    }

    /**
     * Remove a participant from event (organizer only)
     */
    public function removeParticipant(Request $request, $id, $participantId)
    {
        try {
            $event = Event::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('Only the event organizer can remove participants');
            }

            $participant = $event->participants()->findOrFail($participantId);

            // Check if participant is accepted
            if ($participant->rsvp !== 'accepted') {
                return $this->error('Can only remove accepted participants');
            }

            $participant->delete();

            return $this->success(null, 'Participant removed successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to remove participant');
        }
    }

    /**
     * Get all participants for an event (organizer only)
     */
    public function participants(Request $request, $id)
    {
        try {
            $event = Event::findOrFail($id);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('Only the event organizer can view participants');
            }

            $query = $event->participants()
                ->with(['user'])
                ->orderBy('applied_at', 'asc');

            // Filter by RSVP status
            if ($request->has('rsvp') && $request->rsvp) {
                $query->where('rsvp', $request->rsvp);
            }

            $perPage = $request->get('per_page', 15);
            $participants = $query->paginate($perPage);

            return $this->paginated($participants, 'Participants retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve participants');
        }
    }

    /**
     * Invite users to a private event (organizer only)
     */
    public function inviteUsers(Request $request, $eventId)
    {
        try {
            $event = Event::findOrFail($eventId);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('Only the event organizer can invite users');
            }

            // Check if event is private
            if (!$event->is_private) {
                return $this->error('Only private events can have user invitations');
            }

            $request->validate([
                'user_ids' => 'required|array|min:1',
                'user_ids.*' => 'required|exists:users,id',
                'message' => 'nullable|string|max:500'
            ]);

            $invitedUsers = [];
            $alreadyInvited = [];
            $invalidUsers = [];

            foreach ($request->user_ids as $userId) {
                // Check if user exists
                $invitedUser = User::find($userId);
                if (!$invitedUser) {
                    $invalidUsers[] = $userId;
                    continue;
                }

                // Check if user is already invited
                $existingInvitation = $event->userInvitations()
                    ->where('invited_user_id', $userId)
                    ->first();

                if ($existingInvitation) {
                    $alreadyInvited[] = $invitedUser->name;
                    continue;
                }

                // Check if user is already a participant
                $existingParticipant = $event->participants()
                    ->where('user_id', $userId)
                    ->first();

                if ($existingParticipant) {
                    $alreadyInvited[] = $invitedUser->name . ' (already participating)';
                    continue;
                }

                // Create invitation
                $invitation = $event->userInvitations()->create([
                    'invited_user_id' => $userId,
                    'invited_by' => $user->id,
                    'status' => 'pending',
                    'message' => $request->message,
                    'invited_at' => now(),
                ]);

                $invitedUsers[] = [
                    'id' => $invitation->id,
                    'user' => [
                        'id' => $invitedUser->id,
                        'name' => $invitedUser->name,
                        'email' => $invitedUser->email,
                    ],
                    'status' => 'pending',
                    'invited_at' => $invitation->invited_at->toISOString(),
                ];
            }

            $response = [
                'invitations' => $invitedUsers,
                'summary' => [
                    'total_invited' => count($invitedUsers),
                    'already_invited_count' => count($alreadyInvited),
                    'invalid_users_count' => count($invalidUsers),
                ]
            ];

            if (!empty($alreadyInvited)) {
                $response['already_invited'] = $alreadyInvited;
            }

            if (!empty($invalidUsers)) {
                $response['invalid_users'] = $invalidUsers;
            }

            return $this->success($response, 'Invitations sent successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to send invitations');
        }
    }

    /**
     * Get event invitations (organizer only)
     */
    public function getEventInvitations(Request $request, $eventId)
    {
        try {
            $event = Event::findOrFail($eventId);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('Only the event organizer can view invitations');
            }

            $query = $event->userInvitations()
                ->with(['invitedUser:id,name,email,avatar'])
                ->orderBy('invited_at', 'desc');

            // Filter by status
            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
            }

            $perPage = $request->get('per_page', 15);
            $invitations = $query->paginate($perPage);

            return $this->paginated($invitations, 'Event invitations retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve event invitations');
        }
    }

    /**
     * Accept event invitation
     */
    public function acceptInvitation(Request $request, $eventId, $invitationId)
    {
        try {
            $event = Event::findOrFail($eventId);
            $user = $this->getAuthUser();

            $invitation = $event->userInvitations()
                ->where('id', $invitationId)
                ->where('invited_user_id', $user->id)
                ->first();

            if (!$invitation) {
                return $this->notFound('Invitation not found');
            }

            if ($invitation->status !== 'pending') {
                return $this->error('This invitation is not pending');
            }

            // Check if event is full
            if ($event->is_full) {
                return $this->error('Event is full. Cannot accept invitation');
            }

            // Accept the invitation
            $invitation->accept();

            $participant = $invitation->event->participants()->where('user_id', $user->id)->first();
            
            return $this->success([
                'invitation' => [
                    'id' => $invitation->id,
                    'status' => $invitation->status,
                    'responded_at' => $invitation->responded_at->toISOString(),
                ],
                'participant' => [
                    'id' => $participant->id,
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                    'rsvp' => 'accepted',
                    'request_type' => 'private_invitation',
                ]
            ], 'Invitation accepted successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to accept invitation');
        }
    }

    /**
     * Reject event invitation
     */
    public function rejectInvitation(Request $request, $eventId, $invitationId)
    {
        try {
            $event = Event::findOrFail($eventId);
            $user = $this->getAuthUser();

            $invitation = $event->userInvitations()
                ->where('id', $invitationId)
                ->where('invited_user_id', $user->id)
                ->first();

            if (!$invitation) {
                return $this->notFound('Invitation not found');
            }

            if ($invitation->status !== 'pending') {
                return $this->error('This invitation is not pending');
            }

            $request->validate([
                'reason' => 'nullable|string|max:500'
            ]);

            // Reject the invitation
            $invitation->reject($request->reason);

            return $this->success([
                'id' => $invitation->id,
                'status' => $invitation->status,
                'responded_at' => $invitation->responded_at->toISOString(),
            ], 'Invitation rejected successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to reject invitation');
        }
    }

    /**
     * Cancel event invitation (organizer only)
     */
    public function cancelInvitation(Request $request, $eventId, $invitationId)
    {
        try {
            $event = Event::findOrFail($eventId);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('Only the event organizer can cancel invitations');
            }

            $invitation = $event->userInvitations()
                ->where('id', $invitationId)
                ->first();

            if (!$invitation) {
                return $this->notFound('Invitation not found');
            }

            if ($invitation->status !== 'pending') {
                return $this->error('Only pending invitations can be cancelled');
            }

            $invitation->delete();

            return $this->success(null, 'Invitation cancelled successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to cancel invitation');
        }
    }

    /**
     * Resend event invitation (organizer only)
     */
    public function resendInvitation(Request $request, $eventId, $invitationId)
    {
        try {
            $event = Event::findOrFail($eventId);
            $user = $this->getAuthUser();

            // Check if user is the organizer
            if ($event->organizer_id !== $user->id) {
                return $this->forbidden('Only the event organizer can resend invitations');
            }

            $invitation = $event->userInvitations()
                ->where('id', $invitationId)
                ->first();

            if (!$invitation) {
                return $this->notFound('Invitation not found');
            }

            if (!$invitation->canBeResent()) {
                return $this->error('This invitation cannot be resent');
            }

            // Resend the invitation
            $invitation->resend();

            return $this->success([
                'id' => $invitation->id,
                'status' => $invitation->status,
                'invited_at' => $invitation->invited_at->toISOString(),
            ], 'Invitation resent successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to resend invitation');
        }
    }
}