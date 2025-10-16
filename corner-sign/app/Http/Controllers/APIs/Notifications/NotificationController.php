<?php

namespace App\Http\Controllers\APIs\Notifications;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class NotificationController extends Controller
{
    //
    /**
     * Get all notifications (exactly as in database)
     */
    public function index(): JsonResponse
    {
        $notifications = Notification::select([
            'id',
            'user_id',
            'onesignal_id',
            'message',
            'data',
            'status',
            // 'opened_at',
            // 'created_at',
            // 'updated_at',
            // 'deleted_at'
        ])->get();

        return response()->json($notifications);
    }

    public function verifySubscription(Request $request)
    {
        try {
            $user = $request->user();
            $userId = $user->id;
            $email = $user->email;
            $playerId = $request->player_id;

            // If we have a player ID, verify it with OneSignal
            if ($playerId) {
                $response = Http::withHeaders([
                    'Authorization' => 'Basic ' . config('services.onesignal.rest_api_key'),
                ])->get("https://onesignal.com/api/v1/players/$playerId?app_id=" . config('services.onesignal.app_id'));

                if (!$response->successful()) {
                    return response()->json([
                        'exists' => false,
                        'message' => 'Invalid player ID'
                    ]);
                }

                $playerData = $response->json();

                // Update tags in OneSignal
                $this->updateOneSignalTags($playerId, $email, $userId);

                return response()->json([
                    'exists' => true,
                    'message' => 'Valid subscription'
                ]);
            }

            // If no player ID provided, check if user exists in OneSignal by tags
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . config('services.onesignal.rest_api_key'),
            ])->get('https://onesignal.com/api/v1/players', [
                        'app_id' => config('services.onesignal.app_id'),
                        'tags' => [
                            'email' => $email
                        ],
                        'limit' => 1
                    ]);

            if ($response->successful() && count($response->json()['players']) > 0) {
                return response()->json([
                    'exists' => true,
                    'message' => 'User exists in OneSignal'
                ]);
            }

            return response()->json([
                'exists' => false,
                'message' => 'No subscription found'
            ]);

        } catch (\Exception $e) {
            Log::error('Subscription verification error: ' . $e->getMessage());
            return response()->json([
                'exists' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function updateOneSignalTags($playerId, $email, $userId)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . config('services.onesignal.rest_api_key'),
                'Content-Type' => 'application/json',
            ])->put("https://onesignal.com/api/v1/players/$playerId", [
                        'tags' => [
                            'email' => $email,
                            'user_id' => (string) $userId,
                            'last_updated' => now()->toISOString()
                        ]
                    ]);

            if (!$response->successful()) {
                Log::error('OneSignal tag update failed: ' . $response->body());
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Log::error('OneSignal tag update error: ' . $e->getMessage());
            return false;
        }
    }

    // Notifications Section
    /**
     * Display a listing of the notifications.
     */
    public function listing()
    {
        $user = Auth::user();

        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }
    /**
     * Mark a notification as read.
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->first();

        if ($notification && !$notification->opened_at) {
            $notification->update([
                'opened_at' => now(),
                'status' => 'read'
            ]);

            return response()->json([
                'success' => true,
                'unread_count' => Auth::user()->unreadNotifications()->count()
            ]);
        }

        return response()->json(['success' => false], 404);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications()
            ->update([
                'opened_at' => now(),
                'status' => 'read'
            ]);

        return response()->json([
            'success' => true,
            'unread_count' => 0
        ]);
    }

    /**
     * Get unread notifications count (for AJAX requests).
     */
    public function getUnreadCount()
    {
        return response()->json([
            'count' => Auth::user()->unreadNotifications()->count()
        ]);
    }

    /**
     * Get recent notifications (for dropdown).
     */
    public function getRecentNotifications()
    {
        $notifications = Auth::user()->notifications()
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => Auth::user()->unreadNotifications()->count()
        ]);
    }

    /**
     * Delete a notification.
     */
    public function destroy($id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

}
