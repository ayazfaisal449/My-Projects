<?php

namespace App\Http\Controllers\APIs\Chat;

use App\Models\Chat;
use App\Models\Order;
use App\Models\ChatTicket;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;

use App\Http\Resources\ChatResource;
use App\Services\NotificationService;
use App\Models\User;



class ChatController extends Controller
{
    //Get list of all users
    // public function getConnectedUsers()
    // {
    //     $user = auth()->user();
    //     $userId = $user->id;
    //     $userType = $user->type; // 'Agent' or 'Driver'


    //     if ($userType === "Agent") {
    //         $chatTickets = ChatTicket::where('agent_id', $userId)
    //             ->with([
    //                 'driver',
    //                 'messages' => function ($q) {
    //                     $q->latest('id')->limit(1);
    //                 }
    //             ])
    //             ->get();

    //         $connectedUsers = $chatTickets->map(function ($ticket) {
    //             return [
    //                 'id' => $ticket->driver->id,
    //                 'order_id' => $ticket->order_id,
    //                 'name' => $ticket->driver->name,
    //                 'profile' => $ticket->driver->getUserPic(),
    //                 'last_message' => $ticket->messages->first()?->message ?? '',
    //                 'message_at' => $ticket->messages->first()?->created_at ?? null,
    //             ];
    //         })->unique('id')->values();

    //     } else {
    //         $chatTickets = ChatTicket::where('driver_id', $userId)
    //             ->with([
    //                 'agent',
    //                 'messages' => function ($q) {
    //                     $q->latest('id')->limit(1);
    //                 }
    //             ])
    //             ->get();

    //         $connectedUsers = $chatTickets->map(function ($ticket) {
    //             return [
    //                 'id' => $ticket->agent->id,
    //                 'order_id' => $ticket->order_id,
    //                 'name' => $ticket->agent->name,
    //                 'profile' => $ticket->agent->getUserPic(),
    //                 'last_message' => $ticket->messages->first()?->message ?? '',
    //                 'message_at' => $ticket->messages->first()?->created_at ?? null,
    //             ];
    //         })->unique('id')->values();
    //     }

    //     return response()->json($connectedUsers);
    // }

    public function getConnectedUsers()
    {
        $user = auth()->user();
        $userId = $user->id;
        $userType = $user->type; // 'Agent' or 'Driver'

        if ($userType === "Agent") {
            $chatTickets = ChatTicket::where('agent_id', $userId)
                ->with([
                    'driver',
                    'messages' => function ($q) {
                        $q->latest('id')->limit(1);
                    }
                ])
                ->get();

            $connectedUsers = $chatTickets->map(function ($ticket) {
                if (!$ticket->driver) {
                    return null;
                }
                return [
                    'id' => $ticket->driver->id,
                    'order_id' => $ticket->order_id,
                    'name' => $ticket->driver->name,
                    'profile' => $ticket->driver->getUserPic(),
                    'last_message' => $ticket->messages->first()?->message ?? '',
                    'message_at' => $ticket->messages->first()?->created_at ?? null,
                ];
            })->filter()->values(); // Removed unique() here

        } else {
            $chatTickets = ChatTicket::where('driver_id', $userId)
                ->with([
                    'agent',
                    'messages' => function ($q) {
                        $q->latest('id')->limit(1);
                    }
                ])
                ->get();

            $connectedUsers = $chatTickets->map(function ($ticket) {
                if (!$ticket->agent) {
                    return null;
                }
                return [
                    'id' => $ticket->agent->id,
                    'order_id' => $ticket->order_id,
                    'name' => $ticket->agent->name,
                    'profile' => $ticket->agent->getUserPic(),
                    'last_message' => $ticket->messages->first()?->message ?? '',
                    'message_at' => $ticket->messages->first()?->created_at ?? null,
                ];
            })->filter()->values(); // Removed unique() here
        }

        return response()->json($connectedUsers);
    }

    //Send Message
    public function sendMessage(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'message' => 'required|string',
        ]);

        $user = auth()->user();
        $order = Order::findOrFail($request->order_id);

        // Check or create chat ticket
        $ticket = ChatTicket::firstOrCreate(
            ['order_id' => $order->id],
            [
                'agent_id' => $order->added_by,
                'driver_id' => $order->driver_id,
                'status' => 'Open',
            ]
        );

        // Prevent chat if order is completed or cancelled
        if (in_array($order->status, ['Completed', 'Cancelled'])) {
            if ($ticket->status !== 'Closed') {
                $ticket->status = 'Closed';
                $ticket->save();
            }

            return response()->json(['message' => 'Chat not allowed for completed or cancelled orders.'], 403);
        }

        // Prevent sending messages if chat is closed
        if ($ticket->status === 'Closed') {
            return response()->json(['message' => 'Chat is closed.'], 403);
        }

        // Update missing agent/driver IDs on ticket if needed
        if ($user->type === 'Driver' && !$ticket->driver_id) {
            $ticket->driver_id = $user->id;
            $ticket->agent_id = $order->added_by; // make sure agent_id is also set
            $ticket->save();
        }

        if ($user->type === 'Agent' && !$ticket->agent_id) {

            $ticket->agent_id = $user->id;
            $ticket->driver_id = $order->driver_id; // make sure driver_id is also set
            $ticket->save();
        }
        $sender = $user->id;
        $reciever = $user->type === 'Agent' ? $ticket->driver_id : $ticket->agent_id;
        // Set both agent_id and driver_id for chat message
        $chat = Chat::create([
            'chat_ticket_id' => $ticket->id,
            'order_id' => $order->id,
            'sender_id' => $sender,
            'reciever_id' => $reciever,
            'message' => $request->message,
            'message_at' => now(),
        ]);

        $chat->load(['agent', 'driver', 'order']);


        // Realtime Notification: Chat message → other party
        try {
            $recipient = User::find($reciever);
            if ($recipient && $recipient->email) {
                app(NotificationService::class)->sendCustomNotification(
                    $recipient,
                    'New chat message',
                    ['order_id' => $order->id, 'message' => $request->message]
                );
            }
        } catch (\Exception $e) {
            // swallow
        }

        // return response()->json(['message' => 'Message sent', 'data' => $chat]);
        return response()->json([
            'message' => 'Message sent',
            'data' => new ChatResource($chat)
        ]);
    }



    //Fetch Messages
    public function fetchMessages($orderId)
    {
        $order = Order::findOrFail($orderId);
        $user = auth()->user();

        $ticket = ChatTicket::where('order_id', $order->id)->first();

        if (!$ticket) {
            return response()->json(['message' => 'Chat not found.'], 404);
        }

        // If agent trying to access but ticket has a different agent_id (not null and not same)
        if (
            $user->type === 'Agent' &&
            $ticket->agent_id !== null &&
            $ticket->agent_id !== $user->id
        ) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        // If driver trying to access but ticket has a different driver_id (not null and not same)
        if (
            $user->type === 'Driver' &&
            $ticket->driver_id !== null &&
            $ticket->driver_id !== $user->id
        ) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        // Dynamically assign agent_id or driver_id if missing


        $messages = $ticket->messages()->with(['agent', 'driver', 'order'])->orderBy('created_at')->get();


        // return response()->json(['messages' => $messages]);
        return response()->json([
            'message' => 'Messages fetched',
            'data' => ChatResource::collection($messages)
        ]);
    }


}
