<?php
namespace App\Services;

use Illuminate\Http\Request;
use Twilio\Jwt\AccessToken;
use Twilio\Jwt\Grants\VideoGrant;
use App\Http\Controllers\Controller;

class TwilioVideoService extends Controller
{
    public function generateToken(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $room = $request->get('room');

        if (!$room) {
            return response()->json(['error' => 'Room name is required'], 400);
        }

        $identity = 'user_' . $user->id;

        $token = new AccessToken(
            env('TWILIO_ACCOUNT_SID'),
            env('TWILIO_API_KEY'),
            env('TWILIO_API_SECRET'),
            3600,
            $identity
        );

        $videoGrant = new VideoGrant();
        $videoGrant->setRoom($room);
        $token->addGrant($videoGrant);

        return response()->json([
            'identity' => $identity,
            'token' => $token->toJWT()
        ]);
    }
}
