<?php
namespace App\Services;

use App\Models\Notification;
use App\Models\NotificationDetail;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    /**
     * Create a new notification
     *
     * @param string $notification Text content of the notification
     * @param int|array|null $excludedUserIds User IDs to exclude from receiving this notification
     * @param int|array|null $specifiedUserIds Specific user IDs to send notification to (if null, sends to all users except excluded)
     * @return Notification
     */
    public function createNotification(
        string $notification,
        $excludedUserIds = null,
        $specifiedUserIds = null
    ): Notification {
        return DB::transaction(function () use ($notification, $excludedUserIds, $specifiedUserIds) {
            // Create the main notification record
            $userNotification = Notification::create([
                'notification'      => $notification,
                'excluded_user_id'  => $this->formatUserIds($excludedUserIds),
                'specified_user_id' => $this->formatUserIds($specifiedUserIds),
            ]);

            // Get target users
            $targetUsers = $this->getTargetUsers($excludedUserIds, $specifiedUserIds);

            // Create notification details for each target user
            $this->createNotificationDetails($userNotification->id, $targetUsers);

            return $userNotification;
        });
    }

    /**
     * Format user IDs for database storage
     *
     * @param mixed $userIds
     * @return array|null
     */
    private function formatUserIds($userIds)
    {
        if ($userIds === null) {
            return null;
        }

        if (is_array($userIds)) {
            return $userIds;
        }

        // Convert single value to array
        return [(int) $userIds];
    }

    /**
     * Send notification to specific users
     *
     * @param string $notification
     * @param array $userIds
     * @return Notification
     */
    public function sendToUsers(string $notification, array $userIds): Notification
    {
        return $this->createNotification($notification, null, $userIds);
    }

    /**
     * Send notification to all users except specified ones
     *
     * @param string $notification
     * @param array $excludedUserIds
     * @return Notification
     */
    public function sendToAllExcept(string $notification, array $excludedUserIds = []): Notification
    {
        return $this->createNotification($notification, $excludedUserIds, null);
    }

    /**
     * Send notification to all users
     *
     * @param string $notification
     * @return Notification
     */
    public function sendToAll(string $notification): Notification
    {
        return $this->createNotification($notification);
    }

    /**
     * Get notifications for a specific user
     *
     * @param int $userId
     * @param string|null $status Filter by status ('Seen', 'Unseen', 'Clear')
     * @param int $limit
     * @return Collection
     */
    public function getUserNotifications(int $userId, string $status = null, int $limit = 50): Collection
    {
        $query = NotificationDetail::with(['notification'])
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->limit($limit);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->get();
    }

    /**
     * Get unread notifications count for a user
     *
     * @param int $userId
     * @return int
     */
    public function getUnreadCount(int $userId): int
    {
        return NotificationDetail::where('user_id', $userId)
            ->where('status', 'Unseen')
            ->whereNull('deleted_at')
            ->count();
    }

    /**
     * Mark notification as seen
     *
     * @param int $notificationDetailId
     * @param int $userId
     * @return bool
     */
    public function markAsSeen(int $notificationDetailId, int $userId): bool
    {
        return NotificationDetail::where('id', $notificationDetailId)
            ->where('user_id', $userId)
            ->update(['status' => 'Seen', 'updated_at' => now()]) > 0;
    }

    /**
     * Mark notification as clear
     *
     * @param int $notificationDetailId
     * @param int $userId
     * @return bool
     */
    public function markAsClear(int $notificationDetailId, int $userId): bool
    {
        return NotificationDetail::where('id', $notificationDetailId)
            ->where('user_id', $userId)
            ->update(['status' => 'Clear', 'updated_at' => now()]) > 0;
    }

    /**
     * Mark all notifications as seen for a user
     *
     * @param int $userId
     * @return int Number of notifications updated
     */
    public function markAllAsSeen(int $userId): int
    {
        return NotificationDetail::where('user_id', $userId)
            ->where('status', 'Unseen')
            ->whereNull('deleted_at')
            ->update(['status' => 'Seen', 'updated_at' => now()]);
    }

    /**
     * Mark all notifications as clear for a user
     *
     * @param int $userId
     * @return int Number of notifications updated
     */
    public function markAllAsClear(int $userId): int
    {
        return NotificationDetail::where('user_id', $userId)
            ->whereIn('status', ['Seen', 'Unseen'])
            ->whereNull('deleted_at')
            ->update(['status' => 'Clear', 'updated_at' => now()]);
    }

    /**
     * Soft delete a notification for a user
     *
     * @param int $notificationDetailId
     * @param int $userId
     * @return bool
     */
    public function deleteNotification(int $notificationDetailId, int $userId): bool
    {
        return NotificationDetail::where('id', $notificationDetailId)
            ->where('user_id', $userId)
            ->update(['deleted_at' => now()]) > 0;
    }

    /**
     * Delete all notifications for a user
     *
     * @param int $userId
     * @return int Number of notifications deleted
     */
    public function deleteAllNotifications(int $userId): int
    {
        return NotificationDetail::where('user_id', $userId)
            ->whereNull('deleted_at')
            ->update(['deleted_at' => now()]);
    }

    /**
     * Get notification statistics for a user
     *
     * @param int $userId
     * @return array
     */
    public function getUserNotificationStats(int $userId): array
    {
        $stats = NotificationDetail::where('user_id', $userId)
            ->whereNull('deleted_at')
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "Unseen" THEN 1 ELSE 0 END) as unseen,
                SUM(CASE WHEN status = "Seen" THEN 1 ELSE 0 END) as seen,
                SUM(CASE WHEN status = "Clear" THEN 1 ELSE 0 END) as cleared
            ')
            ->first();

        return [
            'total'   => $stats->total ?? 0,
            'unseen'  => $stats->unseen ?? 0,
            'seen'    => $stats->seen ?? 0,
            'cleared' => $stats->cleared ?? 0,
        ];
    }

    /**
     * Clean up old notifications (permanently delete soft-deleted notifications older than specified days)
     *
     * @param int $days
     * @return int Number of notifications permanently deleted
     */
    public function cleanupOldNotifications(int $days = 30): int
    {
        $cutoffDate = Carbon::now()->subDays($days);

        return NotificationDetail::whereNotNull('deleted_at')
            ->where('deleted_at', '<', $cutoffDate)
            ->forceDelete();
    }

    /**
     * Get target users based on exclusion and specification rules
     *
     * @param mixed $excludedUserIds
     * @param mixed $specifiedUserIds
     * @return Collection
     */
    private function getTargetUsers($excludedUserIds, $specifiedUserIds): Collection
    {
        // If specific users are specified, only send to them
        if ($specifiedUserIds !== null) {
            $userIds = is_array($specifiedUserIds) ? $specifiedUserIds : [$specifiedUserIds];
            return collect($userIds)->filter()->unique()->values();
        }

        // Otherwise, get all users except excluded ones
        $query = DB::table('users')->select('id');

        if ($excludedUserIds !== null) {
            $excludedIds = is_array($excludedUserIds) ? $excludedUserIds : [$excludedUserIds];
            $query->whereNotIn('id', $excludedIds);
        }

        return $query->pluck('id');
    }

    /**
     * Create notification details for target users
     *
     * @param int $userNotificationId
     * @param Collection $targetUsers
     * @return void
     */
    private function createNotificationDetails(int $userNotificationId, Collection $targetUsers): void
    {
        $notificationDetails = $targetUsers->map(function ($userId) use ($userNotificationId) {
            return [
                'user_notification_id' => $userNotificationId,
                'user_id'              => $userId,
                'status'               => 'Unseen',
                'created_at'           => now(),
                'updated_at'           => now(),
            ];
        })->toArray();

        if (! empty($notificationDetails)) {
            NotificationDetail::insert($notificationDetails);
        }
    }

    /**
     * Get paginated notifications for a user
     *
     * @param int $userId
     * @param int $perPage
     * @param string|null $status
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPaginatedUserNotifications(int $userId, int $perPage = 15, string $status = null)
    {
        $query = NotificationDetail::with(['notification'])
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }

    /**
     * Search notifications for a user
     *
     * @param int $userId
     * @param string $searchTerm
     * @param int $limit
     * @return Collection
     */
    public function searchUserNotifications(int $userId, string $searchTerm, int $limit = 20): Collection
    {
        return NotificationDetail::with(['notification'])
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->whereHas('notification', function ($query) use ($searchTerm) {
                $query->where('notification', 'LIKE', "%{$searchTerm}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
