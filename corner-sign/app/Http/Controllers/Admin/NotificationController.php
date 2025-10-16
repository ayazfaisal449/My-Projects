<?php

namespace App\Http\Controllers\Admin;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    /**
     * Mark a specific notification as read
     */
    public function markAsRead(Request $request, $notificationId)
    {
        try {
            $notification = Notification::where('id', $notificationId)
                ->where('user_id', Auth::id())
                ->first();

            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found'
                ], 404);
            }

            $notification->update([
                'status' => Notification::STATUS_READ,
                'opened_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ], 500);
        }
    }

    /**
     * Mark all notifications as read for the current user
     */
    public function markAllAsRead(Request $request)
    {
        try {
            $updated = Notification::where('user_id', Auth::id())
                ->whereIn('status', [Notification::STATUS_PENDING, Notification::STATUS_SENT])
                ->update([
                    'status' => Notification::STATUS_READ,
                    'opened_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read',
                'updated_count' => $updated
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark all notifications as read'
            ], 500);
        }
    }

    /**
     * Get notifications for the current user
     */
    public function getNotifications(Request $request)
    {
        try {
            $limit = $request->get('limit', 10);
            $unreadOnly = $request->get('unread_only', true);
            
            $query = Notification::where('user_id', Auth::id());
            
            // If unread_only is true, only fetch unread notifications
            if ($unreadOnly) {
                $query->whereIn('status', [Notification::STATUS_PENDING, Notification::STATUS_SENT]);
            }
            
            $notifications = $query->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();

            $unreadCount = Notification::where('user_id', Auth::id())
                ->whereIn('status', [Notification::STATUS_PENDING, Notification::STATUS_SENT])
                ->count();

            return response()->json([
                'success' => true,
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch notifications'
            ], 500);
        }
    }

    /**
     * Get unread notification count
     */
    public function getUnreadCount(Request $request)
    {
        try {
            $unreadCount = Notification::where('user_id', Auth::id())
                ->whereIn('status', [Notification::STATUS_PENDING, Notification::STATUS_SENT])
                ->count();

            return response()->json([
                'success' => true,
                'unread_count' => $unreadCount
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get unread count'
            ], 500);
        }
    }

    /**
     * Show all notifications page
     */
    public function allNotifications()
    {
        try {
            $notifications = Notification::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            $unreadCount = Notification::where('user_id', Auth::id())
                ->whereIn('status', [Notification::STATUS_PENDING, Notification::STATUS_SENT])
                ->count();

            return view('admin.notifications.all', compact('notifications', 'unreadCount'));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to load notifications');
        }
    }
}
