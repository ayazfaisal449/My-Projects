<?php
namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\MessageResource;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageDocument;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    // GET: Get messages in conversation
    public function getMessages(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
        ]);

        $conversation = Conversation::find($request->conversation_id);
        // $this->authorize('view', $conversation);

        // Mark admin messages as read when client views
        Message::where('conversation_id', $conversation->id)
            ->where('receiver_id', Auth::id())
            ->update(['is_read' => true]);

        $messages = Message::with(['documents', 'sender'])
            ->where('conversation_id', $request->conversation_id)
            ->latest()
            ->paginate($request->per_page ?? 20);

        return MessageResource::collection($messages);
    }

    // POST: Send new message
    public function sendMessage(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message'         => 'nullable|string',
            'documents'       => 'nullable|array',
            'documents.*'     => 'file|max:10240',
        ]);

        $conversation = Conversation::find($request->conversation_id);
        // $this->authorize('view', $conversation);

        return DB::transaction(function () use ($request, $conversation) {
            $admin = User::role('admin')->first();

            $message = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => Auth::id(),
                'receiver_id'     => $admin->id,
                'message'         => $request->message,
                'is_read'         => false,
            ]);

            // Upload documents if any
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $uploaded = FileUploadService::upload($file, 'messages');

                    if ($uploaded) {
                        MessageDocument::create([
                            'message_id' => $message->id,
                            'name'       => $file->getClientOriginalName(),
                            'type'       => $file->getType(),
                            'extension'  => $file->getClientOriginalExtension(),
                            'path'       => $uploaded->uploaded_path . '/' . $uploaded->uploaded_name,
                        ]);
                    }
                }
            }

            // Update conversation last message
            $conversation->update(['last_message_id' => $message->id]);

            return new MessageResource($message->load('documents'));
        });
    }
    // POST: Mark messages as read
    public function markAsRead(Request $request)
    {
        $request->validate([
            'message_ids'   => 'required|array',
            'message_ids.*' => 'exists:messages,id',
        ]);

        Message::whereIn('id', $request->message_ids)
            ->where('receiver_id', Auth::id())
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Messages marked as read',
        ]);
    }
}
