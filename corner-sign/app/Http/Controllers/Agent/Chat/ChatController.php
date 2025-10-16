<?php

namespace App\Http\Controllers\Agent\Chat;

use App\Models\Chat;
use App\Models\User;
use App\Models\Order;
use App\Models\ChatTicket;
use App\Models\OrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Services\NotificationService;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $agentId = auth()->id();
        $preselectOrderId = $request->query('order_id');

        // If an order_id is provided, ensure a chat ticket exists using driver from order_requests
        if ($preselectOrderId) {
            try {
                $order = Order::where('id', $preselectOrderId)
                    ->where('added_by', $agentId)
                    ->first();

                if ($order) {
                    $driverId = OrderRequest::where('order_id', $order->id)
                        ->whereNotNull('driver_id')
                        ->orderByDesc('accepted_at')
                        ->value('driver_id');

                    // Only create chat if a driver is found in order_requests
                    $chatTicket = ChatTicket::where('order_id', $order->id)->first();

                    if ($chatTicket) {
                        // If the driver is different, update it
                        if ($chatTicket->driver_id !== $driverId) {
                            $chatTicket->driver_id = $driverId;
                            $chatTicket->status = 'Open'; // optional, in case status matters
                            $chatTicket->save();
                        }
                    } else {
                        // No ticket exists, create new one
                        ChatTicket::create([
                            'order_id' => $order->id,
                            'agent_id' => $agentId,
                            'driver_id' => $driverId,
                            'status' => 'Open',
                        ]);
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Failed to precreate chat ticket', [
                    'order_id' => $preselectOrderId,
                    'error' => $e->getMessage(),
                ]);
            }
        }
        // Get all orders where this agent is involved
        $orders = Order::where('added_by', $agentId)
            ->whereHas('chatTickets')
            ->with(['chatTickets.driver.userDetailInfo'])
            ->get();

        $connectedDrivers = collect();

        foreach ($orders as $order) {
            $ticket = $order->chatTickets->first();
            if ($ticket && $ticket->driver_id) {
                $lastMessage = $ticket->messages()->latest('message_at')->first();
                $driver = $ticket->driver;

                if ($driver) {
                    $connectedDrivers->push([
                        'id' => $driver->id,
                        'order_id' => $order->id,
                        'name' => $driver->full_name ?? 'Unknown Driver',
                        'profile_picture' => $driver->getUserPic(),
                        'last_message' => $lastMessage ? $lastMessage->message : 'No messages yet',
                        'message_at' => $lastMessage ? $lastMessage->message_at : null,
                        'order_address' => $order->open_house_address,
                        'order_status' => $order->status,
                    ]);
                }
            }
        }

        // Sort by last message time
        $connectedDrivers = $connectedDrivers->sortByDesc('message_at')->values();

        return view('agent.chat.index', compact('connectedDrivers', 'preselectOrderId'));
    }

    public function getConnectedDrivers()
    {
        $agentId = auth()->id();

        // Get all orders where this agent is involved
        $orders = Order::where('added_by', $agentId)
            ->whereHas('chatTickets')
            ->with(['chatTickets.driver.userDetailInfo'])
            ->get();

        $connectedDrivers = collect();

        foreach ($orders as $order) {
            // Get the latest assigned driver from order_requests
            $latestDriverId = OrderRequest::where('order_id', $order->id)
                ->whereNotNull('driver_id')
                ->orderByDesc('accepted_at')
                ->value('driver_id');

            // Now, only show the ticket that matches the latest driver
            $ticket = $order->chatTickets->where('driver_id', $latestDriverId)->first();
            if ($ticket && $ticket->driver_id) {
                $lastMessage = $ticket->messages()->latest('message_at')->first();
                $driver = $ticket->driver;

                if ($driver) {
                    $connectedDrivers->push([
                        'id' => $driver->id,
                        'order_id' => $order->id,
                        'name' => $driver->full_name ?? 'Unknown Driver',
                        'profile_picture' => $driver->getUserPic(),
                        'last_message' => $lastMessage ? $lastMessage->message : 'No messages yet',
                        'message_at' => $lastMessage ? $lastMessage->message_at : null,
                        'order_address' => $order->open_house_address,
                        'order_status' => $order->status,
                    ]);
                }
            }
        }

        // Sort by last message time
        $connectedDrivers = $connectedDrivers->sortByDesc('message_at')->values();

        return response()->json($connectedDrivers);
    }

    public function fetchMessages(Request $request)
    {
        try {
            $request->validate([
                'order_id' => 'required|exists:orders,id',
            ]);

            $orderId = $request->order_id;
            $agentId = auth()->id();

            // Verify the agent has access to this order
            $order = Order::where('id', $orderId)
                ->where('added_by', $agentId)
                ->firstOrFail();

            $ticket = ChatTicket::where('order_id', $orderId)
                ->with(['agent', 'driver'])
                ->first();

            if (!$ticket) {
                return response()->json(['messages' => []]);
            }

            // Load messages with all required relationships
            $messages = Chat::where('chat_ticket_id', $ticket->id)
                ->with([
                    'sender.userDetailInfo',
                    'receiver.userDetailInfo',
                    'ticket.agent.userDetailInfo',
                    'ticket.driver.userDetailInfo'
                ])
                ->orderBy('created_at')
                ->get();

            $processedMessages = $messages->map(function ($message) use ($agentId, $ticket) {
                // Determine sender and receiver info
                $isFromCurrentUser = $message->sender_id === $agentId;
                $sender = $message->sender ?? ($isFromCurrentUser ? $ticket->agent : $ticket->driver);
                $receiver = $message->receiver ?? ($isFromCurrentUser ? $ticket->driver : $ticket->agent);

                // Fallback if relationships aren't loaded
                if (!$sender) {
                    $sender = $isFromCurrentUser ?
                        (object) [
                            'id' => $agentId,
                            'full_name' => 'You',
                            'profile_picture' => asset('portal/assets/img/no-image.png')
                        ] :
                        (object) [
                            'id' => $message->receiver_id,
                            'full_name' => $ticket->driver_id ? 'Driver' : 'Agent',
                            'profile_picture' => asset('portal/assets/img/no-image.png')
                        ];
                }

                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'message_at' => $message->message_at ?? $message->created_at,
                    'is_from_agent' => $message->sender_id === $ticket->agent_id,
                    'is_from_current_user' => $isFromCurrentUser,
                    'sender' => [
                        'id' => $sender->id,
                        'name' => $sender->full_name ?? ($isFromCurrentUser ? 'You' : 'Other User'),
                        'profile_picture' => $sender->getUserPic() ?? asset('portal/assets/img/no-image.png'),
                    ],
                    'receiver' => [
                        'id' => $receiver->id ?? null,
                        'name' => $receiver->full_name ?? ($isFromCurrentUser ? 'Driver' : 'Agent'),
                        'profile_picture' => $receiver->getUserPic() ?? asset('portal/assets/img/no-image.png'),
                    ],
                ];
            });

            return response()->json([
                'messages' => $processedMessages,
                'ticket' => [
                    'agent_id' => $ticket->agent_id,
                    'driver_id' => $ticket->driver_id
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error in fetchMessages: ' . $e->getMessage());
            return response()->json(['error' => 'Internal server error' . $e->getMessage()], 500);
        }
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'message' => 'required|string|max:1000',
        ]);

        $orderId = $request->order_id;
        $agentId = auth()->id();

        // Verify the agent has access to this order
        $order = Order::where('id', $orderId)
            ->where('added_by', $agentId)
            ->first();

        if (!$order) {
            return response()->json(['error' => 'Order not found or access denied'], 404);
        }

        // Check or create chat ticket
        $ticket = ChatTicket::firstOrCreate(
            ['order_id' => $order->id],
            [
                'agent_id' => $agentId,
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
            return response()->json(['error' => 'Chat not allowed for completed or cancelled orders.'], 403);
        }

        // Prevent sending messages if chat is closed
        if ($ticket->status === 'Closed') {
            return response()->json(['error' => 'Chat is closed.'], 403);
        }

        // Update ticket with agent_id if missing
        if (!$ticket->agent_id) {
            $ticket->agent_id = $agentId;
            $ticket->save();
        }

        // Create the chat message with sender_id and reciever_id
        $chat = Chat::create([
            'chat_ticket_id' => $ticket->id,
            'order_id' => $order->id,
            'agent_id' => $ticket->agent_id,
            'driver_id' => $ticket->driver_id,
            'sender_id' => $agentId, // Agent is sending the message
            'reciever_id' => $ticket->driver_id, // Driver is receiving the message
            'message' => $request->message,
            'message_at' => now(),
        ]);

        $chat->load(['ticket.agent.userDetailInfo']);

        // Realtime Notification: Agent message → Driver
        try {
            if ($ticket->driver_id) {
                $driver = User::find($ticket->driver_id);
                if ($driver && $driver->email) {
                    app(NotificationService::class)->sendCustomNotification(
                        $driver,
                        'New chat message',
                        ['order_id' => $order->id, 'message' => $request->message]
                    );
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to send chat notification to driver', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'data' => [
                'id' => $chat->id,
                'message' => $chat->message,
                'message_at' => $chat->message_at,
                'is_from_agent' => true,
                'sender' => [
                    'id' => $chat->ticket?->agent_id,
                    'name' => $chat->ticket?->agent->full_name ?? 'Agent',
                    'profile_picture' => $chat?->ticket?->agent->getUserPic(),
                ],
            ]
        ]);
    }

    public function testRoute()
    {
        return response()->json(['status' => 'success', 'message' => 'Route is working']);
    }
}
