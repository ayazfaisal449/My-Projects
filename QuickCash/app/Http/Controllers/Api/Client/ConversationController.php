<?php
namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\ConversationResource;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    // GET: Get client's conversation with admin
    public function getConversation(Request $request)
    {
        $admin = User::role('admin')->first();

        $conversation = Conversation::firstOrCreate([
            'initiator_id'   => Auth::id(),
            'participant_id' => $admin->id,
        ], [
            'last_message_id' => null,
        ]);

        return new ConversationResource($conversation->load('lastMessage', 'initiator', 'participant'));
    }

}
