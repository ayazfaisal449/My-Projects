<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get user notifications for dropdown
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $userId = auth()->id();
            $status = $request->get('status');    // 'Seen', 'Unseen', 'Clear'
            $limit  = $request->get('limit', 10); // Limit for dropdown

            // Get notifications for dropdown (limited)
            $notifications = $this->notificationService->getUserNotifications($userId, $status, $limit);
            $unreadCount   = $this->notificationService->getUnreadCount($userId);

            return response()->json([
                'success'      => true,
                'data'         => [
                    'data'     => $notifications,
                    'count'    => $notifications->count(),
                    'has_more' => $notifications->count() >= $limit,
                ],
                'unread_count' => $unreadCount,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load notifications',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get paginated notifications for full page
     */
    public function paginated(Request $request): JsonResponse
    {
        try {
            $userId  = auth()->id();
            $status  = $request->get('status');
            $perPage = $request->get('per_page', 15);

            $notifications = $this->notificationService->getPaginatedUserNotifications($userId, $perPage, $status);

            return response()->json([
                'success'      => true,
                'data'         => $notifications,
                'unread_count' => $this->notificationService->getUnreadCount($userId),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load notifications',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark notification as seen
     */
    public function markAsSeen(Request $request, $id): JsonResponse
    {
        try {
            $userId = auth()->id();

            $success = $this->notificationService->markAsSeen($id, $userId);

            return response()->json([
                'success'      => $success,
                'message'      => $success ? 'Notification marked as seen' : 'Notification not found',
                'unread_count' => $this->notificationService->getUnreadCount($userId),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification as seen',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark all notifications as seen
     */
    public function markAllAsSeen(): JsonResponse
    {
        try {
            $userId = auth()->id();

            $count = $this->notificationService->markAllAsSeen($userId);

            return response()->json([
                'success'      => true,
                'message'      => "{$count} notifications marked as seen",
                'count'        => $count,
                'unread_count' => 0,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notifications as seen',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete notification
     */
    public function destroy($id): JsonResponse
    {
        try {
            $userId = auth()->id();

            $success = $this->notificationService->deleteNotification($id, $userId);

            return response()->json([
                'success'      => $success,
                'message'      => $success ? 'Notification deleted' : 'Notification not found',
                'unread_count' => $this->notificationService->getUnreadCount($userId),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete notification',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get notification statistics
     */
    public function stats(): JsonResponse
    {
        try {
            $userId = auth()->id();

            $stats = $this->notificationService->getUserNotificationStats($userId);

            return response()->json([
                'success' => true,
                'data'    => $stats,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load notification stats',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Search notifications
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $userId     = auth()->id();
            $searchTerm = $request->get('q', '');
            $limit      = $request->get('limit', 20);

            if (empty($searchTerm)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search term is required',
                ], 400);
            }

            $notifications = $this->notificationService->searchUserNotifications($userId, $searchTerm, $limit);

            return response()->json([
                'success'     => true,
                'data'        => $notifications,
                'search_term' => $searchTerm,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Search failed',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show full notifications page
     */
    public function show(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        return view('notifications.index', compact('status', 'search'));
    }

    public function markAllAsClear(): JsonResponse
    {
        try {
            $userId = auth()->id();
            $count  = $this->notificationService->markAllAsClear($userId);

            return response()->json([
                'success'      => true,
                'message'      => "{$count} notifications cleared",
                'count'        => $count,
                'unread_count' => 0,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear notifications',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function dropdown(Request $request): JsonResponse
    {
        try {
            $userId        = auth()->id();
            $limit         = $request->get('limit', 5); // Default to 5 notifications for dropdown
            $notifications = $this->notificationService->getUserNotifications($userId, 'Unseen', $limit);

            return response()->json([
                'success'       => true,
                'notifications' => $notifications,
                'unread_count'  => $this->notificationService->getUnreadCount($userId),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load notifications',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

}
