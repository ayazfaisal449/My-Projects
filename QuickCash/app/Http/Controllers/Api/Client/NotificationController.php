<?php
namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NotificationController extends Controller
{
    /**
     * Get paginated notifications for authenticated user
     *
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage       = $request->get('per_page', 15);
        $notifications = auth()->user()->notifications()->paginate($perPage);

        return NotificationResource::collection($notifications);
    }

    /**
     * Get unread notifications count
     *
     * @return JsonResponse
     */
    public function unreadCount(): JsonResponse
    {
        $count = auth()->user()->unreadNotifications->count();

        return response()->json([
            'success' => true,
            'data'    => [
                'unread_count' => $count,
            ],
        ]);
    }

    /**
     * Get recent notifications (last 5)
     *
     * @return AnonymousResourceCollection
     */
    public function recent(): AnonymousResourceCollection
    {
        $notifications = auth()->user()->notifications()->take(5)->get();

        return NotificationResource::collection($notifications);
    }

    /**
     * Mark specific notification as read
     *
     * @param string $id
     * @return JsonResponse
     */
    public function markAsRead(string $id): JsonResponse
    {
        $notification = auth()->user()->unreadNotifications()->where('id', $id)->first();

        if (! $notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found or already read',
            ], 404);
        }

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
        ]);
    }

    /**
     * Mark all notifications as read
     *
     * @return JsonResponse
     */
    public function markAllAsRead(): JsonResponse
    {
        auth()->user()->unreadNotifications->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read',
        ]);
    }

    /**
     * Delete specific notification
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();

        if (! $notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found',
            ], 404);
        }

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted successfully',
        ]);
    }

    /**
     * Clear all notifications
     *
     * @return JsonResponse
     */
    public function clearAll(): JsonResponse
    {
        auth()->user()->notifications()->delete();

        return response()->json([
            'success' => true,
            'message' => 'All notifications cleared successfully',
        ]);
    }

    /**
     * Get notification by ID
     *
     * @param string $id
     * @return NotificationResource|JsonResponse
     */
    public function show(string $id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();

        if (! $notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found',
            ], 404);
        }

        // Mark as read when viewing
        if ($notification->unread()) {
            $notification->markAsRead();
        }

        return new NotificationResource($notification);
    }
}
