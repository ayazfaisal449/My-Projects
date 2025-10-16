<?php
namespace App\Http\Controllers\Doctor;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Models\Communication;
use Illuminate\Http\Response;
use App\Mail\CommunicationEmail;
use App\Services\TwilioSmsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\CommunicationAttachment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;

class CommunicationController extends Controller
{
    public function index(Request $request)
    {
        if(auth()->user()->doctor){

            $user = auth()->user();

        }elseif(auth()->user()->type == 'Doctor Nurse' || auth()->user()->type == 'Doctor User'){

            $user = auth()->user()->addedBy;

        }

        $activeTab = $request->get('type', 'email');
        $activeConversationId = $request->get('conversation_id');

        // Get conversations filtered by type (email or sms)
        $conversations = Conversation::with(['lastMessage'])
            ->whereHas('communications', function($query) use ($user, $activeTab) {
                $query->where(function($q) use ($user) {
                    $q->where('sender_id', $user->id)
                    ->where('sender_type', $user->type);
                })->orWhere(function($q) use ($user) {
                    $q->where('receiver_id', $user->id)
                    ->where('receiver_type', $user->type);
                })
                ->where('type', $activeTab);
            })
            ->orderByDesc(function($query) {
                $query->select('created_at')
                    ->from('communications')
                    ->whereColumn('conversation_id', 'conversations.id')
                    ->latest()
                    ->limit(1);
            })
            ->get();

        $activeConversation = null;
        if ($activeConversationId) {
            $activeConversation = Conversation::with(['communications' => function($query) use ($activeTab) {
                $query->with(['sender', 'receiver', 'attachments'])
                    ->where('type', $activeTab)
                    ->orderBy('created_at', 'desc');
            }])->find($activeConversationId);

            if ($activeConversation && $activeConversation->communications->isEmpty()) {
                $activeConversation = null;
            }

            if ($activeConversation) {
                // Mark messages as read if this is the receiver
                Communication::where('conversation_id', $activeConversationId)
                    ->where('receiver_id', $user->id)
                    ->whereNull('read_at')
                    ->where('type', $activeTab)
                    ->update(['read_at' => now()]);

                // Add other user info to the conversation
                $lastMessage = $activeConversation->lastMessage;
                $otherUser = $lastMessage->sender_id == $user->id
                    ? $lastMessage->receiver
                    : $lastMessage->sender;

                $activeConversation->otherUser = $otherUser;

                // Reverse the messages collection to show newest at bottom
                $activeConversation->communications = $activeConversation->communications->reverse();
            }
        }

        $users = User::all();

        return view('doctor.communication.index', [
            'conversations' => $conversations,
            'active_conversation' => $activeConversation,
            'active_tab' => $activeTab,
            'users' => $users,
        ]);
    }

    public function reply(Request $request, Conversation $conversation)
    {
        $request->validate([
            'content' => 'required|string',
            'receiver_id' => 'required|integer',
            'receiver_type' => 'required|string',
        ]);

        if(auth()->user()->doctor){

            $user = auth()->user();

        }elseif(auth()->user()->type == 'Nurse' || auth()->user()->type == 'Doctor User'){

            $user = auth()->user()->addedBy;
        }

        $lastMessage = $conversation->lastMessage;
        $receiver = User::findOrFail($request->receiver_id);

        $content = preg_replace('/<p[^>]*>|<\/p>/', '', (string) $request->content);

        DB::beginTransaction();

        try {
            $message = Communication::create([
                'conversation_id' => $conversation->id,
                'type'            => $request->type,
                'sender_id'       => $user->id,
                'sender_type'     => $user->type,
                'receiver_id'     => $receiver->id,
                'receiver_type'   => $receiver->type,
                'subject'         => $request->subject ?? ($request->type === 'email' ? $lastMessage->subject : null),
                'content'         => $content,
                'status'          => 'sent',
                'sent_at'         => now(),
                'direction'       => 'sent',
            ]);

            // Store attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $this->storeAttachment($message, $file);
                }
            }

            // Update conversation's last message
            $conversation->update(['last_message_id' => $message->id]);

            // Handle SMS
            if ($request->type === 'sms') {
                $contact = match ($receiver->type) {
                    'Doctor'   => $receiver->doctor->phone_number ?? null,
                    'Patient'  => $receiver->patient->contact ?? null,
                    'Pharmacy' => $receiver->pharmacy->contact ?? null,
                    default    => null,
                };

                if (!$contact) {
                    throw new \Exception("No contact found for user type: {$receiver->type}");
                }

                app(TwilioSmsService::class)->send($contact, strip_tags($content));
            }

            // Handle Email
            if ($request->type === 'email') {
                $email = new CommunicationEmail([
                    'name'        => $receiver->first_name . ' ' . $receiver->last_name,
                    'message'     => $message->content,
                    'subject'     => $request->subject,
                    'attachments' => $request->file('attachments', []),
                ]);

                Mail::to($receiver->email)->send($email);
            }

            DB::commit();

            return redirect()
                ->route('doctor.communication.index', [
                    'type' => $request->type,
                    'conversation_id' => $conversation->id,
                ])
                ->with('success', 'Message sent successfully');

        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->route('doctor.communication.index', [
                    'type' => $request->type,
                    'conversation_id' => $conversation->id,
                ])
                ->with('error', $e->getMessage());
        }
    }




    protected function storeAttachment($message, $file)
    {
        $path = $file->store('communications/attachments');

        $message->attachments()->create([
            'original_name' => $file->getClientOriginalName(),
            'storage_path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'meta' => [
                'extension' => $file->getClientOriginalExtension()
            ]
        ]);
    }

    public function download($id)
    {
        $attachment = CommunicationAttachment::findOrFail($id);

        // Ensure file exists
        if (!Storage::exists($attachment->storage_path)) {
            abort(Response::HTTP_NOT_FOUND, 'File not found.');
        }

        return Storage::download($attachment->storage_path, $attachment->original_name);
    }

    public function initializeChat(Request $request, $id = null)
    {
        $user = auth()->user();

        if($id){
            $recipient = User::findOrFail($id);
        }else{
            $recipient = User::findOrFail($request->user_id);
        }

        try {
            DB::transaction(function () use ($user, $recipient) {

                foreach (['email', 'sms'] as $type) {

                    $exists = Communication::where('type', $type)
                        ->where(function (Builder $q) use ($user, $recipient) {
                            $q->where(function (Builder $q) use ($user, $recipient) {
                                    $q->where('sender_id',   $user->id)
                                    ->where('receiver_id', $recipient->id);
                                })
                                ->orWhere(function (Builder $q) use ($user, $recipient) {
                                    $q->where('sender_id',   $recipient->id)
                                    ->where('receiver_id', $user->id);
                                });
                        })
                        ->exists();

                    if (! $exists) {
                        $conversation = Conversation::create([
                            'title'      => 'Appointment Request',
                            'type'       => 'direct',
                            'created_by' => $user->id,
                        ]);

                        $message = Communication::create([
                            'conversation_id' => $conversation->id,
                            'type'            => $type,
                            'sender_id'       => $user->id,
                            'sender_type'     => $user->type,
                            'receiver_id'     => $recipient->id,
                            'receiver_type'   => $recipient->type,
                            'subject'         => 'Appointment Request',
                            'content'         => '',
                            'status'          => 'sent',
                            'sent_at'         => now(),
                            'direction'       => 'sent',
                        ]);

                        $conversation->update(['last_message_id' => $message->id]);
                    }
                }

            });

            return redirect()
                ->route('doctor.communication.index');

        } catch (\Throwable $e) {
            Log::error('Initialize chat failed', [
                'user_id'      => $user->id,
                'recipient_id' => $id,
                'error'        => $e->getMessage(),
            ]);

            return back();
        }
    }
}
