<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\MessageResource;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends BaseController
{
    protected $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Get messages for a conversation
     */
    public function index(Request $request, $conversationId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);

            $query = Message::with([
                'sender:id,name,profile_picture',
                'attachments',
                'reads' => function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                }
            ])
            ->byConversation($conversationId)
            ->orderBy('created_at', 'desc');

            // Filter by type
            if ($request->has('type') && $request->type) {
                $query->byType($request->type);
            }

            // Filter by sender
            if ($request->has('sender_id') && $request->sender_id) {
                $query->bySender($request->sender_id);
            }

            // Filter by date range
            if ($request->has('from_date') && $request->from_date) {
                $query->where('created_at', '>=', $request->from_date);
            }

            if ($request->has('to_date') && $request->to_date) {
                $query->where('created_at', '<=', $request->to_date);
            }

            $messages = $query->paginate(50);

            return $this->paginated($messages, 'Messages retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve messages');
        }
    }

    /**
     * Get message details
     */
    public function show($conversationId, $messageId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);
            
            $message = Message::with([
                'sender:id,name,profile_picture',
                'attachments',
                'reads' => function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                }
            ])
            ->byConversation($conversationId)
            ->findOrFail($messageId);

            return $this->success(new MessageResource($message), 'Message retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve message');
        }
    }

    /**
     * Send a message
     */
    public function store(Request $request, $conversationId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);

            // Check if user can send messages
            if (!$conversation->canSendMessage($user->id)) {
                return $this->forbidden('You cannot send messages to this conversation');
            }

            $validation = $this->validateOrFail($request, [
                'content' => 'required|string|max:5000',
                'type' => 'nullable|in:text,image,file',
                'attachments' => 'nullable|array|max:5',
                'attachments.*' => 'file|max:10240', // 10MB max per file
            ]);

            if ($validation) {
                return $validation;
            }

            DB::beginTransaction();

            // Create message
            $message = Message::create([
                'conversation_id' => $conversationId,
                'sender_id' => $user->id,
                'content' => $request->content,
                'type' => $request->type ?? 'text',
                'is_edited' => false,
            ]);

            // Handle attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $uploadedFile = $this->fileUploadService->uploadFile($file, 'message-attachments');
                    
                    $message->attachments()->create([
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $uploadedFile['path'],
                        'file_type' => $this->getFileType($file->getMimeType()),
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                    ]);
                }
            }

            // Update conversation timestamp
            $conversation->touch();

            DB::commit();

            $message->load([
                'sender:id,name,profile_picture',
                'attachments'
            ]);

            return $this->created(new MessageResource($message), 'Message sent successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Failed to send message');
        }
    }

    /**
     * Edit a message
     */
    public function update(Request $request, $conversationId, $messageId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);
            
            $message = Message::byConversation($conversationId)
                ->findOrFail($messageId);

            // Check if user can edit the message
            if (!$message->canBeEditedBy($user->id)) {
                return $this->forbidden('You cannot edit this message');
            }

            $validation = $this->validateOrFail($request, [
                'content' => 'required|string|max:5000',
            ]);

            if ($validation) {
                return $validation;
            }

            $message->edit($request->content);

            $message->load([
                'sender:id,name,profile_picture',
                'attachments'
            ]);

            return $this->updated(new MessageResource($message), 'Message updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to update message');
        }
    }

    /**
     * Delete a message
     */
    public function destroy($conversationId, $messageId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);
            
            $message = Message::byConversation($conversationId)
                ->findOrFail($messageId);

            // Check if user can delete the message
            if (!$message->canBeDeletedBy($user->id)) {
                return $this->forbidden('You cannot delete this message');
            }

            // Delete attachments
            foreach ($message->attachments as $attachment) {
                $this->fileUploadService->deleteFile($attachment->file_path);
            }

            $message->delete();

            return $this->deleted('Message deleted successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to delete message');
        }
    }

    /**
     * Mark message as read
     */
    public function markAsRead($conversationId, $messageId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);
            
            $message = Message::byConversation($conversationId)
                ->findOrFail($messageId);

            $message->markAsRead($user->id);

            return $this->success(null, 'Message marked as read');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to mark message as read');
        }
    }

    /**
     * Mark all messages in conversation as read
     */
    public function markAllAsRead($conversationId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);

            // Mark all unread messages as read
            $unreadMessages = Message::byConversation($conversationId)
                ->unread($user->id)
                ->get();

            foreach ($unreadMessages as $message) {
                $message->markAsRead($user->id);
            }

            return $this->success([
                'summary' => [
                    'messages_marked_read' => $unreadMessages->count()
                ]
            ], 'All messages marked as read');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to mark messages as read');
        }
    }

    /**
     * Get unread message count for conversation
     */
    public function unreadCount($conversationId)
    {
        try {
            $user = $this->getAuthUser();
            
            $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);

            $unreadCount = Message::byConversation($conversationId)
                ->unread($user->id)
                ->count();

            return $this->success([
                'unread_count' => $unreadCount
            ], 'Unread count retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to get unread count');
        }
    }

    /**
     * Get unread message count for all conversations
     */
    public function totalUnreadCount()
    {
        try {
            $user = $this->getAuthUser();

            $conversationIds = Conversation::byUser($user->id)
                ->active()
                ->pluck('id');

            $totalUnreadCount = Message::whereIn('conversation_id', $conversationIds)
                ->unread($user->id)
                ->count();

            return $this->success([
                'total_unread_count' => $totalUnreadCount
            ], 'Total unread count retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to get total unread count');
        }
    }

    /**
     * Search messages
     */
    public function search(Request $request, $conversationId = null)
    {
        try {
            $user = $this->getAuthUser();

            $validation = $this->validateOrFail($request, [
                'query' => 'required|string|min:2|max:100',
                'conversation_id' => 'nullable|integer|exists:conversations,id',
                'type' => 'nullable|in:text,image,file',
                'from_date' => 'nullable|date',
                'to_date' => 'nullable|date',
            ]);

            if ($validation) {
                return $validation;
            }

            $query = Message::with([
                'sender:id,name,profile_picture',
                'conversation:id,title,type',
                'attachments'
            ])
            ->where('content', 'like', '%' . $request->query . '%');

            // Filter by conversation if provided
            if ($conversationId) {
                $conversation = Conversation::byUser($user->id)->findOrFail($conversationId);
                $query->byConversation($conversationId);
            } else {
                // Only search in user's conversations
                $userConversationIds = Conversation::byUser($user->id)
                    ->active()
                    ->pluck('id');
                $query->whereIn('conversation_id', $userConversationIds);
            }

            // Filter by type
            if ($request->has('type') && $request->type) {
                $query->byType($request->type);
            }

            // Filter by date range
            if ($request->has('from_date') && $request->from_date) {
                $query->where('created_at', '>=', $request->from_date);
            }

            if ($request->has('to_date') && $request->to_date) {
                $query->where('created_at', '<=', $request->to_date);
            }

            $messages = $query->orderBy('created_at', 'desc')->paginate(20);

            return $this->paginated($messages, 'Search results retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to search messages');
        }
    }

    /**
     * Get file type from MIME type
     */
    private function getFileType($mimeType)
    {
        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        }
        
        return 'file';
    }
}
