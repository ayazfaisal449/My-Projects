<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageDocument;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CommunicationController extends Controller
{
    // Get all conversations for admin
    public function index()
    {
        return view('admin.communication.index');
    }

    // Get all conversations for admin with pagination
    public function getConversations(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $search  = $request->get('search');

        $admin = Auth::user();

        $conversations = Conversation::where('participant_id', $admin->id)
            ->orWhere('initiator_id', $admin->id)
            ->with(['initiator', 'participant', 'lastMessage'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('initiator', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%");
                })->orWhereHas('participant', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%");
                });
            })
            ->orderByDesc(
                Message::select('created_at')
                    ->whereColumn('messages.id', 'conversations.last_message_id')
            )
            ->paginate($perPage);

        return response()->json($conversations);
    }

    // Get or create conversation
    public function getConversation($participantId)
    {
        $admin = Auth::user();
        $user  = User::findOrFail($participantId);

        $conversation = Conversation::where(function ($query) use ($admin, $user) {
            $query->where('initiator_id', $admin->id)
                ->where('participant_id', $user->id);
        })->orWhere(function ($query) use ($admin, $user) {
            $query->where('initiator_id', $user->id)
                ->where('participant_id', $admin->id);
        })->with(['initiator', 'participant', 'lastMessage'])->first();

        if (! $conversation) {
            $conversation = Conversation::create([
                'initiator_id'   => $admin->id,
                'participant_id' => $user->id,
            ]);
        }

        return response()->json($conversation);
    }

    // Get messages for conversation
    public function getMessages($conversationId)
    {
        $messages = Message::where('conversation_id', $conversationId)
            ->with(['sender', 'documents'])
            ->orderBy('created_at', 'asc')
            ->get()
            ->each(function ($message) {
                $message->documents->each(function ($doc) {
                    $storagePath = str_replace('storage/', '', $doc->path);
                    $doc->size   = Storage::disk('public')->exists($storagePath)
                    ? Storage::disk('public')->size($storagePath)
                    : 0;
                });
            });

        return response()->json($messages);
    }

    // Send new message
    public function sendMessage(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message'         => 'nullable|string',
            'files.*'         => 'nullable|file|max:10240', // 10MB max
        ]);

        $admin        = Auth::user();
        $conversation = Conversation::findOrFail($request->conversation_id);

        // Determine receiver (the other participant in the conversation)
        $receiverId = $conversation->initiator_id === $admin->id
        ? $conversation->participant_id
        : $conversation->initiator_id;

        // Create message
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $admin->id,
            'receiver_id'     => $receiverId,
            'message'         => $request->message,
            'is_read'         => false,
        ]);

        // Handle file uploads
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $uploadedFile = FileUploadService::upload($file, 'chat_documents/' . $message->id);

                MessageDocument::create([
                    'message_id' => $message->id,
                    'name'       => $file->getClientOriginalName(),
                    'type'       => 'communication',
                    'extension'  => $file->getClientOriginalExtension(),
                    'path'       => $uploadedFile->uploaded_path . '/' . $uploadedFile->uploaded_name,
                ]);
            }
        }

        // Load relationships and append sizes for documents
        $message->load(['sender', 'documents' => function ($query) {
            $query->get()->each(function ($doc) {
                $storagePath = str_replace('storage/', '', $doc->path);
                $doc->size   = Storage::disk('public')->exists($storagePath)
                ? Storage::disk('public')->size($storagePath)
                : 0;
            });
        }]);

        // Update conversation last message
        $conversation->update(['last_message_id' => $message->id]);

        return response()->json([
            'message'      => $message,
            'conversation' => $conversation->fresh(['lastMessage']),
        ]);
    }

    // Mark messages as read
    public function markAsRead($conversationId)
    {
        Message::where('conversation_id', $conversationId)
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    // Search clients for new conversation
    public function searchClients(Request $request)
    {
        $search = $request->get('search');

        $clients = User::role('client')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            })
            ->limit(10)
            ->get();

        return response()->json($clients);
    }
}
