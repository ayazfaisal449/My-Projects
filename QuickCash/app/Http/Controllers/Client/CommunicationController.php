<?php
namespace App\Http\Controllers\Client;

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
    // Get or create conversation
    public function index()
    {
        $admin = User::role('admin')->first();
        return view('client.communication.index', compact('admin'));
    }
    public function getConversation($participantId)
    {
        $user = Auth::user();

        $conversation = Conversation::where(function ($query) use ($user, $participantId) {
            $query->where('initiator_id', $user->id)
                ->where('participant_id', $participantId);
        })->orWhere(function ($query) use ($user, $participantId) {
            $query->where('initiator_id', $participantId)
                ->where('participant_id', $user->id);
        })->with(['initiator', 'participant', 'lastMessage'])->first();

        if (! $conversation) {
            $conversation = Conversation::create([
                'initiator_id'   => $user->id,
                'participant_id' => $participantId,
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
                    $doc->size   = Storage::disk('public')->exists($storagePath) ? Storage::disk('public')->size($storagePath) : 0;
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

        $user         = Auth::user();
        $conversation = Conversation::findOrFail($request->conversation_id);
        $admin        = User::role('admin')->firstOrFail();

        // Create message
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $user->id,
            'receiver_id'     => $admin->id,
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

                // Add size as an appended attribute

            }
        }

        // Load relationships and append sizes for documents
        $message->load(['sender', 'documents' => function ($query) {
            $query->get()->each(function ($doc) {
                $storagePath = str_replace('storage/', '', $doc->path); // Clean path for storage
                $doc->size   = Storage::disk('public')->exists($storagePath) ? Storage::disk('public')->size($storagePath) : 0;
            });
        }]);

        // Update conversation last message
        $conversation->update(['last_message_id' => $message->id]);

        return response()->json([
            'message'      => $message,
            'conversation' => $conversation->fresh(['lastMessage']),
        ]);
    }

    // Get user conversations
    public function getUserConversations()
    {
        $user = Auth::user();

        $conversations = Conversation::where('initiator_id', $user->id)
            ->orWhere('participant_id', $user->id)
            ->with(['initiator', 'participant', 'lastMessage'])
            ->orderByDesc(
                Message::select('created_at')
                    ->whereColumn('messages.id', 'conversations.last_message_id')
            )
            ->get();

        return response()->json($conversations);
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
    public function startConversationWithAdmin(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'files'   => 'nullable|array',
            'files.*' => 'file|max:10240', // 10MB max
        ]);

        $client = Auth::user();

        // Find admin (you might need to adjust this based on your admin identification logic)
        $admin = User::role('admin')->first();

        if (! $admin) {
            return response()->json(['error' => 'No admin available'], 404);
        }

        // Check if conversation already exists
        $conversation = Conversation::where('initiator_id', $client->id)
            ->where('participant_id', $admin->id)
            ->first();

        // If no existing conversation, create one
        if (! $conversation) {
            $conversation = Conversation::create([
                'initiator_id'   => $client->id,
                'participant_id' => $admin->id,

            ]);
        }

        // Create the message
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $client->id,
            'receiver_id'     => $admin->id,
            'message'         => $request->message,
            'is_read'         => false,
        ]);

        // Handle file uploads
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('chat_documents');
                MessageDocument::create([
                    'message_id' => $message->id,
                    'name'       => $file->getClientOriginalName(),
                    'type'       => $file->getMimeType(),
                    'extension'  => $file->getClientOriginalExtension(),
                    'path'       => $path,
                ]);
            }
        }

        // Update conversation's last message
        $conversation->update(['last_message_id' => $message->id]);

        return response()->json([
            'conversation' => $conversation->load(['participant', 'lastMessage']),
            'message'      => $message,
        ]);
    }

    public function checkAdminConversation()
    {
        $admin = User::role('admin')->first();

        $conversation = Conversation::where(function ($query) use ($admin) {
            $query->where('initiator_id', auth()->id())
                ->where('participant_id', $admin->id);
        })
            ->orWhere(function ($query) use ($admin) {
                $query->where('participant_id', auth()->id())
                    ->where('initiator_id', $admin->id);
            })
            ->with(['participant', 'initiator', 'lastMessage'])
            ->first();

        return response()->json([
            'conversation' => $conversation,
        ]);
    }
}
