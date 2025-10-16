<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Event;
use App\Models\Team;
use Illuminate\Http\Request;

class ChatController extends BaseController
{
    /**
     * Get chat dashboard data
     */
    public function dashboard()
    {
        try {
            $user = $this->getAuthUser();

            // Get recent conversations
            $recentConversations = Conversation::with([
                'participants' => function ($q) {
                    $q->select('users.id', 'users.name', 'users.email', 'users.profile_picture');
                },
                'lastMessage.sender:id,name,profile_picture',
                'conversable:id,title,name'
            ])
            ->byUser($user->id)
            ->active()
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

            // Get unread counts
            $conversationIds = $recentConversations->pluck('id');
            $unreadCounts = Message::whereIn('conversation_id', $conversationIds)
                ->unread($user->id)
                ->selectRaw('conversation_id, COUNT(*) as unread_count')
                ->groupBy('conversation_id')
                ->pluck('unread_count', 'conversation_id');

            // Add unread counts to conversations
            $recentConversations->each(function ($conversation) use ($unreadCounts) {
                $conversation->unread_count = $unreadCounts->get($conversation->id, 0);
            });

            // Get total unread count
            $totalUnreadCount = Message::whereIn('conversation_id', 
                Conversation::byUser($user->id)->active()->pluck('id')
            )->unread($user->id)->count();

            // Get conversation counts by type
            $conversationCounts = Conversation::byUser($user->id)
                ->active()
                ->selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type');

            return $this->success([
                'recent_conversations' => $recentConversations,
                'total_unread_count' => $totalUnreadCount,
                'conversation_counts' => $conversationCounts,
                'summary' => [
                    'total_conversations' => $conversationCounts->sum(),
                    'unread_conversations' => $recentConversations->where('unread_count', '>', 0)->count(),
                ]
            ], 'Chat dashboard data retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve chat dashboard');
        }
    }

    /**
     * Get conversations by type
     */
    public function conversationsByType(Request $request, $type)
    {
        try {
            $user = $this->getAuthUser();

            if (!in_array($type, ['individual', 'event', 'team'])) {
                return $this->error('Invalid conversation type');
            }

            $query = Conversation::with([
                'participants' => function ($q) {
                    $q->select('users.id', 'users.name', 'users.email', 'users.profile_picture');
                },
                'lastMessage.sender:id,name,profile_picture',
                'conversable:id,title,name'
            ])
            ->byUser($user->id)
            ->active()
            ->byType($type)
            ->orderBy('updated_at', 'desc');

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

            return $this->paginated($conversations, ucfirst($type) . ' conversations retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve conversations');
        }
    }

    /**
     * Get or create individual conversation
     */
    public function getOrCreateIndividualConversation(Request $request, $userId)
    {
        try {
            $user = $this->getAuthUser();

            if ($userId == $user->id) {
                return $this->error('Cannot create conversation with yourself');
            }

            // Check if user exists
            $targetUser = \App\Models\User::findOrFail($userId);

            // Check if conversation already exists
            $conversation = Conversation::where('type', 'individual')
                ->whereHas('participants', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->whereHas('participants', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                })
                ->whereDoesntHave('participants', function ($q) use ($user, $userId) {
                    $q->whereNotIn('user_id', [$user->id, $userId]);
                })
                ->first();

            if (!$conversation) {
                // Create new individual conversation
                $conversation = Conversation::create([
                    'type' => 'individual',
                    'title' => null,
                    'conversable_id' => null,
                    'conversable_type' => null,
                    'created_by' => $user->id,
                    'is_active' => true,
                ]);

                // Add both users as participants
                $conversation->addParticipant($user->id, true);
                $conversation->addParticipant($userId, false);
            }

            $conversation->load([
                'participants' => function ($q) {
                    $q->select('users.id', 'users.name', 'users.email', 'users.profile_picture');
                }
            ]);

            return $this->success($conversation, 'Individual conversation retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to get individual conversation');
        }
    }

    /**
     * Get conversation with messages
     */
    public function getConversationWithMessages(Request $request, $conversationId)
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
            ->findOrFail($conversationId);

            // Get messages
            $messages = Message::with([
                'sender:id,name,profile_picture',
                'attachments',
                'reads' => function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                }
            ])
            ->byConversation($conversationId)
            ->orderBy('created_at', 'desc')
            ->paginate(50);

            // Mark all messages as read
            Message::byConversation($conversationId)
                ->unread($user->id)
                ->get()
                ->each(function ($message) use ($user) {
                    $message->markAsRead($user->id);
                });

            return $this->success([
                'conversation' => $conversation,
                'messages' => $messages->items(),
                'pagination' => [
                    'current_page' => $messages->currentPage(),
                    'last_page' => $messages->lastPage(),
                    'per_page' => $messages->perPage(),
                    'total' => $messages->total(),
                    'has_more_pages' => $messages->hasMorePages(),
                ]
            ], 'Conversation with messages retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve conversation with messages');
        }
    }

    /**
     * Get available users for individual chat
     */
    public function getAvailableUsers(Request $request)
    {
        try {
            $user = $this->getAuthUser();

            $query = \App\Models\User::select('id', 'name', 'email', 'profile_picture')
                ->where('id', '!=', $user->id)
                ->where('is_active', true);

            // Filter by search
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            }

            // Filter by users who have interacted with current user
            if ($request->has('interacted_only') && $request->interacted_only) {
                $interactedUserIds = Message::where('sender_id', $user->id)
                    ->orWhereHas('conversation.participants', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    })
                    ->with('conversation.participants')
                    ->get()
                    ->pluck('conversation.participants')
                    ->flatten()
                    ->pluck('id')
                    ->unique()
                    ->filter(function ($id) use ($user) {
                        return $id != $user->id;
                    });

                $query->whereIn('id', $interactedUserIds);
            }

            $users = $query->orderBy('name')->paginate(20);

            return $this->paginated($users, 'Available users retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve available users');
        }
    }

    /**
     * Get chat statistics
     */
    public function statistics()
    {
        try {
            $user = $this->getAuthUser();

            // Get conversation statistics
            $conversationStats = Conversation::byUser($user->id)
                ->active()
                ->selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type');

            // Get message statistics
            $conversationIds = Conversation::byUser($user->id)->active()->pluck('id');
            
            $messageStats = Message::whereIn('conversation_id', $conversationIds)
                ->selectRaw('
                    COUNT(*) as total_messages,
                    COUNT(CASE WHEN sender_id = ? THEN 1 END) as sent_messages,
                    COUNT(CASE WHEN sender_id != ? THEN 1 END) as received_messages,
                    COUNT(CASE WHEN created_at >= ? THEN 1 END) as messages_today,
                    COUNT(CASE WHEN created_at >= ? THEN 1 END) as messages_this_week
                ', [$user->id, $user->id, now()->startOfDay(), now()->startOfWeek()])
                ->first();

            // Get unread statistics
            $unreadStats = Message::whereIn('conversation_id', $conversationIds)
                ->unread($user->id)
                ->selectRaw('
                    COUNT(*) as total_unread,
                    COUNT(CASE WHEN created_at >= ? THEN 1 END) as unread_today,
                    COUNT(CASE WHEN created_at >= ? THEN 1 END) as unread_this_week
                ', [now()->startOfDay(), now()->startOfWeek()])
                ->first();

            return $this->success([
                'conversation_stats' => $conversationStats,
                'message_stats' => $messageStats,
                'unread_stats' => $unreadStats,
                'summary' => [
                    'total_conversations' => $conversationStats->sum(),
                    'total_messages' => $messageStats->total_messages,
                    'total_unread' => $unreadStats->total_unread,
                ]
            ], 'Chat statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve chat statistics');
        }
    }

    /**
     * Archive conversation
     */
    public function archive($conversationId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);

            $conversation->markAsInactive();

            return $this->success(null, 'Conversation archived successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to archive conversation');
        }
    }

    /**
     * Unarchive conversation
     */
    public function unarchive($conversationId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);

            $conversation->markAsActive();

            return $this->success(null, 'Conversation unarchived successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to unarchive conversation');
        }
    }
}
