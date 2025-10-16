<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\ConversationResource;
use App\Models\Conversation;
use App\Models\Event;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversationController extends BaseController
{
    /**
     * Get user's conversations
     */
    public function index(Request $request)
    {
        try {
            $user = $this->getAuthUser();
            
            $query = Conversation::with([
                'participants' => function ($q) {
                    $q->select('users.id', 'users.name', 'users.email', 'users.profile_picture');
                },
                'lastMessage.sender:id,name,profile_picture',
                'conversable:id,title,name'
            ])
            ->byUser($user->id)
            ->active()
            ->orderBy('updated_at', 'desc');

            // Filter by type
            if ($request->has('type') && $request->type) {
                $query->byType($request->type);
            }

            // Filter by search
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhereHas('conversable', function ($subQ) use ($search) {
                          $subQ->where('title', 'like', '%' . $search . '%')
                               ->orWhere('name', 'like', '%' . $search . '%');
                      });
                });
            }

            $conversations = $query->paginate(20);

            return $this->paginated($conversations, 'Conversations retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve conversations');
        }
    }

    /**
     * Get conversation details
     */
    public function show($id)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::with([
                'participants' => function ($q) {
                    $q->select('users.id', 'users.name', 'users.email', 'users.profile_picture');
                },
                'conversable:id,title,name',
                'createdBy:id,name,profile_picture'
            ])
            ->byUser($user->id)
            ->findOrFail($id);

            return $this->success(new ConversationResource($conversation), 'Conversation retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve conversation');
        }
    }

    /**
     * Create a new conversation
     */
    public function store(Request $request)
    {
        try {
            $user = $this->getAuthUser();

            $validation = $this->validateOrFail($request, [
                'type' => 'required|in:individual,event,team',
                'title' => 'nullable|string|max:255',
                'participant_ids' => 'required|array|min:1',
                'participant_ids.*' => 'integer|exists:users,id',
                'conversable_id' => 'nullable|integer',
                'conversable_type' => 'nullable|string|in:event,team',
            ]);

            if ($validation) {
                return $validation;
            }

            // Validate conversable if provided
            if ($request->conversable_id && $request->conversable_type) {
                $conversableClass = $request->conversable_type === 'event' ? Event::class : Team::class;
                $conversable = $conversableClass::findOrFail($request->conversable_id);
                
                // Check if user has access to the conversable
                if ($request->conversable_type === 'event') {
                    if (!$conversable->participants()->where('user_id', $user->id)->exists() && 
                        $conversable->created_by !== $user->id) {
                        return $this->forbidden('You are not a participant of this event');
                    }
                } else {
                    if (!$conversable->members()->where('user_id', $user->id)->exists() && 
                        $conversable->created_by !== $user->id) {
                        return $this->forbidden('You are not a member of this team');
                    }
                }
            }

            DB::beginTransaction();

            // Create conversation
            $conversation = Conversation::create([
                'type' => $request->type,
                'title' => $request->title,
                'conversable_id' => $request->conversable_id,
                'conversable_type' => $request->conversable_type ? 'App\\Models\\' . ucfirst($request->conversable_type) : null,
                'created_by' => $user->id,
                'is_active' => true,
            ]);

            // Add participants
            $participantIds = array_unique(array_merge([$user->id], $request->participant_ids));
            foreach ($participantIds as $participantId) {
                $conversation->addParticipant($participantId, $participantId === $user->id);
            }

            DB::commit();

            $conversation->load([
                'participants' => function ($q) {
                    $q->select('users.id', 'users.name', 'users.email', 'users.profile_picture');
                },
                'conversable:id,title,name'
            ]);

            return $this->created(new ConversationResource($conversation), 'Conversation created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Failed to create conversation');
        }
    }

    /**
     * Update conversation
     */
    public function update(Request $request, $id)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($id);

            // Check if user is admin
            if (!$conversation->isAdmin($user->id)) {
                return $this->forbidden('Only conversation admins can update the conversation');
            }

            $validation = $this->validateOrFail($request, [
                'title' => 'nullable|string|max:255',
                'is_active' => 'nullable|boolean',
            ]);

            if ($validation) {
                return $validation;
            }

            $conversation->update($request->only(['title', 'is_active']));

            $conversation->load([
                'participants' => function ($q) {
                    $q->select('users.id', 'users.name', 'users.email', 'users.profile_picture');
                },
                'conversable:id,title,name'
            ]);

            return $this->updated(new ConversationResource($conversation), 'Conversation updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to update conversation');
        }
    }

    /**
     * Add participants to conversation
     */
    public function addParticipants(Request $request, $id)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($id);

            // Check if user is admin
            if (!$conversation->isAdmin($user->id)) {
                return $this->forbidden('Only conversation admins can add participants');
            }

            $validation = $this->validateOrFail($request, [
                'participant_ids' => 'required|array|min:1',
                'participant_ids.*' => 'integer|exists:users,id',
            ]);

            if ($validation) {
                return $validation;
            }

            $addedCount = 0;
            $alreadyParticipants = 0;

            foreach ($request->participant_ids as $participantId) {
                if ($conversation->isParticipant($participantId)) {
                    $alreadyParticipants++;
                } else {
                    $conversation->addParticipant($participantId);
                    $addedCount++;
                }
            }

            $response = [
                'summary' => [
                    'total_added' => $addedCount,
                    'already_participants_count' => $alreadyParticipants,
                ]
            ];

            $message = "Added {$addedCount} participants to the conversation";
            if ($alreadyParticipants > 0) {
                $message .= ". {$alreadyParticipants} users were already participants";
            }

            return $this->success($response, $message);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to add participants');
        }
    }

    /**
     * Remove participant from conversation
     */
    public function removeParticipant(Request $request, $id, $participantId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($id);

            // Check if user is admin or removing themselves
            if (!$conversation->isAdmin($user->id) && $participantId != $user->id) {
                return $this->forbidden('You can only remove yourself or be an admin to remove others');
            }

            if (!$conversation->isParticipant($participantId)) {
                return $this->notFound('User is not a participant of this conversation');
            }

            $conversation->removeParticipant($participantId);

            return $this->success(null, 'Participant removed from conversation');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to remove participant');
        }
    }

    /**
     * Leave conversation
     */
    public function leave($id)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($id);

            if (!$conversation->isParticipant($user->id)) {
                return $this->notFound('You are not a participant of this conversation');
            }

            $conversation->removeParticipant($user->id);

            return $this->success(null, 'Left conversation successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to leave conversation');
        }
    }

    /**
     * Get conversation participants
     */
    public function participants($id)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($id);

            $participants = $conversation->participants()
                ->select('users.id', 'users.name', 'users.email', 'users.profile_picture')
                ->withPivot('joined_at', 'left_at', 'is_admin')
                ->get();

            return $this->success($participants, 'Participants retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve participants');
        }
    }

    /**
     * Get or create event conversation
     */
    public function getOrCreateEventConversation($eventId)
    {
        try {
            $user = $this->getAuthUser();
            
            $event = Event::findOrFail($eventId);

            // Check if user is a participant
            if (!$event->participants()->where('user_id', $user->id)->exists() && 
                $event->created_by !== $user->id) {
                return $this->forbidden('You are not a participant of this event');
            }

            // Check if conversation already exists
            $conversation = Conversation::where('type', 'event')
                ->where('conversable_id', $eventId)
                ->where('conversable_type', 'App\\Models\\Event')
                ->first();

            if (!$conversation) {
                // Create new conversation
                $conversation = Conversation::create([
                    'type' => 'event',
                    'title' => $event->title . ' Chat',
                    'conversable_id' => $eventId,
                    'conversable_type' => 'App\\Models\\Event',
                    'created_by' => $event->created_by,
                    'is_active' => true,
                ]);

                // Add all event participants
                $participantIds = $event->participants()->pluck('user_id')->toArray();
                $participantIds[] = $event->created_by;
                $participantIds = array_unique($participantIds);

                foreach ($participantIds as $participantId) {
                    $conversation->addParticipant($participantId, $participantId === $event->created_by);
                }
            }

            $conversation->load([
                'participants' => function ($q) {
                    $q->select('users.id', 'users.name', 'users.email', 'users.profile_picture');
                },
                'conversable:id,title,name'
            ]);

            return $this->success(new ConversationResource($conversation), 'Event conversation retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to get event conversation');
        }
    }

    /**
     * Get or create team conversation
     */
    public function getOrCreateTeamConversation($teamId)
    {
        try {
            $user = $this->getAuthUser();
            
            $team = Team::findOrFail($teamId);

            // Check if user is a member
            if (!$team->members()->where('user_id', $user->id)->exists() && 
                $team->created_by !== $user->id) {
                return $this->forbidden('You are not a member of this team');
            }

            // Check if conversation already exists
            $conversation = Conversation::where('type', 'team')
                ->where('conversable_id', $teamId)
                ->where('conversable_type', 'App\\Models\\Team')
                ->first();

            if (!$conversation) {
                // Create new conversation
                $conversation = Conversation::create([
                    'type' => 'team',
                    'title' => $team->name . ' Team Chat',
                    'conversable_id' => $teamId,
                    'conversable_type' => 'App\\Models\\Team',
                    'created_by' => $team->created_by,
                    'is_active' => true,
                ]);

                // Add all team members
                $memberIds = $team->members()->pluck('user_id')->toArray();
                $memberIds[] = $team->created_by;
                $memberIds = array_unique($memberIds);

                foreach ($memberIds as $memberId) {
                    $conversation->addParticipant($memberId, $memberId === $team->created_by);
                }
            }

            $conversation->load([
                'participants' => function ($q) {
                    $q->select('users.id', 'users.name', 'users.email', 'users.profile_picture');
                },
                'conversable:id,title,name'
            ]);

            return $this->success(new ConversationResource($conversation), 'Team conversation retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to get team conversation');
        }
    }
}
