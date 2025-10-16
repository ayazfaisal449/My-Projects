<?php

namespace App\Services;

use OneSignal;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class NotificationService
{
    public function sendCustomNotification(User $user, string $message, array $data = [])
    {
        try {
            // 1. Save to DB first
            $notification = Notification::create([
                'user_id' => $user->id,
                'message' => $message,
                'data' => $data,
                'status' => Notification::STATUS_PENDING
            ]);

            // 2. Get user's email for OneSignal targeting
            $userEmail = $user->email;

            if (empty($userEmail)) {
                Log::warning('No email found for user', ['user_id' => $user->id]);
                $notification->update(['status' => Notification::STATUS_FAILED]);
                return $notification;
            }

            // 3. Trigger OneSignal Push using email alias targeting (not email channel)
            // $notificationData = [
            //     'app_id' => config('onesignal.app_id'),
            //     'target_channel' => 'push',
            //     'headings' => ['en' => 'Corner Sign'],
            //     'contents' => ['en' => $message],
            //     // v16: target users by email alias to deliver web/mobile push
            //     'include_aliases' => [
            //         'email' => [$userEmail]
            //     ],
            //     'data' => array_merge($data, [
            //         'notification_id' => $notification->id,
            //         'user_id' => $user->id

            //     ])
            // ];


            // 4. Send notification using direct API call to avoid package conflicts
            $response = $this->sendNotificationToTagUser([$userEmail], $message);
            $responseData = $response->getData(true); // Convert JSON response to array

            // Update status if sent successfully
            if (isset($responseData['result']['id'])) {
                $notification->update([
                    'status' => Notification::STATUS_SENT,
                    'onesignal_id' => $responseData['result']['id']
                ]);
            } else {
                Log::error('OneSignal response missing ID', [
                    'response' => $responseData,
                    'user_id' => $user->id
                ]);
                $notification->update(['status' => Notification::STATUS_FAILED]);
            }

            return $notification;

        } catch (\Exception $e) {
            Log::error('Failed to send notification', [
                'user_id' => $user->id,
                'email' => $user->email ?? 'no-email',
                'message' => $message,
                'error' => $e->getMessage()
            ]);

            // Update notification status to failed if it was created
            if (isset($notification)) {
                $notification->update(['status' => Notification::STATUS_FAILED]);
            }

            throw $e;
        }
    }

    public function sendBulkNotification(array $userIds, string $message, array $data = [])
    {
        $notifications = [];

        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if ($user) {
                $notifications[] = $this->sendCustomNotification($user, $message, $data);
            }
        }

        return $notifications;
    }

    public function sendNotificationByEmail(string $email, string $message, array $data = [])
    {
        try {
            // Find user by email
            $user = User::where('email', $email)->first();

            if (!$user) {
                Log::warning('User not found for email', ['email' => $email]);
                return null;
            }

            return $this->sendCustomNotification($user, $message, $data);

        } catch (\Exception $e) {
            Log::error('Failed to send notification by email', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function sendBulkNotificationByEmails(array $emails, string $message, array $data = [])
    {
        $notifications = [];

        foreach ($emails as $email) {
            $notification = $this->sendNotificationByEmail($email, $message, $data);
            if ($notification) {
                $notifications[] = $notification;
            }
        }

        return $notifications;
    }

    /**
     * Send OneSignal notification using direct API call
     */
    // private function sendOneSignalNotification(array $data)
    // {
    //     $client = new \GuzzleHttp\Client();

    //     $response = $client->post('https://api.onesignal.com/notifications', [
    //         'headers' => [
    //             'Content-Type' => 'application/json',
    //             'Authorization' => 'Basic ' . config('onesignal.rest_api_key'),
    //         ],
    //         'json' => $data
    //     ]);

    //     return json_decode($response->getBody()->getContents(), true);
    // }

    public function sendNotificationToTagUser($emails, $notification_content): \Illuminate\Http\JsonResponse
    {
        try {
            foreach ($emails ?? [] as $key => $email) {
                $filters[] = [
                    "field" => "tag",
                    "key" => "email",
                    "relation" => "=",
                    "value" => $email,
                ];

                // Add "OR" operator after every filter except the last one
                if ($key < count($emails) - 1) {
                    $filters[] = ["operator" => "OR"];
                }
            }

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . env('ONESIGNAL_REST_API_KEY'),
            ])->post('https://onesignal.com/api/v1/notifications', [
                        'app_id' => env('ONESIGNAL_APP_ID'),
                        'contents' => ['en' => $notification_content],
                        'filters' => $filters,
                    ]);

            if ($response->successful()) {
                return response()->json(['message' => 'Notification sent', 'result' => $response->json()]);
            } else {
                return response()->json(['error' => 'Failed to send notification', 'details' => $response->json()], $response->status());
            }
        } catch (\Exception $e) {
            Log::error('Error sending OneSignal notification: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to send notification', 'message' => $e->getMessage()], 500);
        }
    }
}
