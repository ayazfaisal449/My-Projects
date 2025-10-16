<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TestNotificationController extends Controller
{
    public function testNotification(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'message' => 'required|string|max:255',
                'data' => 'nullable|array'
            ]);

            $user = User::findOrFail($request->user_id);
            $notificationService = app(NotificationService::class);

            $notification = $notificationService->sendCustomNotification(
                $user,
                $request->message,
                $request->data ?? []
            );

            return response()->json([
                'success' => true,
                'message' => 'Notification sent successfully',
                'notification' => [
                    'id' => $notification->id,
                    'status' => $notification->status,
                    'onesignal_id' => $notification->onesignal_id,
                    'message' => $notification->message,
                    'created_at' => $notification->created_at
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Test notification failed', [
                'error' => $e->getMessage(),
                'user_id' => $request->user_id ?? null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send notification: ' . $e->getMessage()
            ], 500);
        }
    }

    public function testBulkNotification(Request $request)
    {
        try {
            $request->validate([
                'user_ids' => 'required|array',
                'user_ids.*' => 'exists:users,id',
                'message' => 'required|string|max:255',
                'data' => 'nullable|array'
            ]);

            $notificationService = app(NotificationService::class);
            $notifications = $notificationService->sendBulkNotification(
                $request->user_ids,
                $request->message,
                $request->data ?? []
            );

            return response()->json([
                'success' => true,
                'message' => 'Bulk notifications sent successfully',
                'count' => count($notifications),
                'notifications' => $notifications->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'user_id' => $notification->user_id,
                        'status' => $notification->status,
                        'onesignal_id' => $notification->onesignal_id
                    ];
                })
            ]);

        } catch (\Exception $e) {
            Log::error('Test bulk notification failed', [
                'error' => $e->getMessage(),
                'user_ids' => $request->user_ids ?? []
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send bulk notifications: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getNotificationStatus($notificationId)
    {
        try {
            $notification = \App\Models\Notification::findOrFail($notificationId);

            return response()->json([
                'success' => true,
                'notification' => [
                    'id' => $notification->id,
                    'user_id' => $notification->user_id,
                    'status' => $notification->status,
                    'onesignal_id' => $notification->onesignal_id,
                    'message' => $notification->message,
                    'data' => $notification->data,
                    'opened_at' => $notification->opened_at,
                    'created_at' => $notification->created_at,
                    'updated_at' => $notification->updated_at
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found'
            ], 404);
        }
    }

    public function testNotificationByEmail(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'message' => 'required|string|max:255',
                'data' => 'nullable|array'
            ]);

            $notificationService = app(NotificationService::class);

            $notification = $notificationService->sendNotificationByEmail(
                $request->email,
                $request->message,
                $request->data ?? []
            );

            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found with this email address'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Notification sent successfully',
                'notification' => [
                    'id' => $notification->id,
                    'user_id' => $notification->user_id,
                    'status' => $notification->status,
                    'onesignal_id' => $notification->onesignal_id,
                    'message' => $notification->message,
                    'created_at' => $notification->created_at
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Test notification by email failed', [
                'error' => $e->getMessage(),
                'email' => $request->email ?? null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send notification: ' . $e->getMessage()
            ], 500);
        }
    }

    public function testBulkNotificationByEmails(Request $request)
    {
        try {
            $request->validate([
                'emails' => 'required|array',
                'emails.*' => 'email',
                'message' => 'required|string|max:255',
                'data' => 'nullable|array'
            ]);

            $notificationService = app(NotificationService::class);
            $notifications = $notificationService->sendBulkNotificationByEmails(
                $request->emails,
                $request->message,
                $request->data ?? []
            );

            return response()->json([
                'success' => true,
                'message' => 'Bulk notifications sent successfully',
                'count' => count($notifications),
                'notifications' => $notifications->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'user_id' => $notification->user_id,
                        'status' => $notification->status,
                        'onesignal_id' => $notification->onesignal_id
                    ];
                })
            ]);

        } catch (\Exception $e) {
            Log::error('Test bulk notification by emails failed', [
                'error' => $e->getMessage(),
                'emails' => $request->emails ?? []
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send bulk notifications: ' . $e->getMessage()
            ], 500);
        }
    }
}
