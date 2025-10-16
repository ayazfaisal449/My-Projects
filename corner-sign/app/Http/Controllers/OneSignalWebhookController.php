<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OneSignalWebhookController extends Controller
{
    public function handleDelivery(Request $request)
    {
        $payload = $request->json()->all();
        Log::channel('onesignal')->info('Webhook received:', $payload);

        try {
            // 2. Payload Validation
            if (!isset($payload['notification']['id'])) {
                throw new \Exception("Invalid payload: Missing notification ID");
            }

            // 3. Notification Lookup
            $notification = Notification::where('onesignal_id', $payload['notification']['id'])->first();
            $notification = $notification ?: $this->findNotificationViaData($payload); // Fallback

            // 4. Status Update
            if ($notification) {
                $this->updateNotificationStatus($notification, $payload);
                return response()->json(['success' => true]);
            }

            // 5. Error Handling
            Log::channel('onesignal')->warning('Notification not found', ['payload' => $payload]);
            return response()->json(['success' => false, 'message' => 'Notification not found'], 404);

        } catch (\Exception $e) {
            Log::channel('onesignal')->error('Webhook processing failed: ' . $e->getMessage(), ['payload' => $payload]);
            return response()->json(['success' => false, 'message' => 'Internal server error'], 500);
        }
    }

    public function handleNotification(Request $request)
    {
        // Alias for handleDelivery to maintain compatibility with existing routes
        return $this->handleDelivery($request);
    }

    private function findNotificationViaData($payload)
    {
        // Fallback method to find notification via data payload
        if (isset($payload['notification']['data']['notification_id'])) {
            return Notification::find($payload['notification']['data']['notification_id']);
        }
        
        if (isset($payload['notification']['data']['user_id'])) {
            // Find the most recent notification for this user
            return Notification::where('user_id', $payload['notification']['data']['user_id'])
                ->orderBy('created_at', 'desc')
                ->first();
        }
        
        return null;
    }

    private function updateNotificationStatus($notification, $payload)
    {
        $status = $payload['notification']['status'] ?? 'unknown';
        
        switch ($status) {
            case 'delivered':
                $notification->update(['status' => Notification::STATUS_DELIVERED]);
                break;
            case 'opened':
                $notification->update([
                    'status' => Notification::STATUS_OPENED,
                    'opened_at' => now()
                ]);
                break;
            case 'failed':
                $notification->update(['status' => Notification::STATUS_FAILED]);
                break;
            default:
                Log::channel('onesignal')->info('Unknown status received', ['status' => $status, 'payload' => $payload]);
        }
    }
}
