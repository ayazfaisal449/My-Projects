<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckFailedNotifications extends Command
{
    protected $signature = 'notifications:check-failed {--retry : Retry failed notifications}';
    protected $description = 'Check for stuck or failed notifications';

    public function handle()
    {
        $this->info('Checking for stuck notifications...');
        
        $threshold = now()->subHours(2);
        $stuckNotifications = Notification::where('status', Notification::STATUS_SENT)
            ->where('created_at', '<', $threshold)
            ->get();

        $failedNotifications = Notification::where('status', Notification::STATUS_FAILED)
            ->where('created_at', '>', now()->subDays(1))
            ->get();

        $this->info("Found {$stuckNotifications->count()} stuck notifications");
        $this->info("Found {$failedNotifications->count()} failed notifications");

        if ($this->option('retry')) {
            $this->retryNotifications($stuckNotifications, 'stuck');
            $this->retryNotifications($failedNotifications, 'failed');
        } else {
            $this->displayNotifications($stuckNotifications, 'stuck');
            $this->displayNotifications($failedNotifications, 'failed');
        }

        $this->info('Check completed!');
    }

    private function retryNotifications($notifications, $type)
    {
        $this->info("Retrying {$notifications->count()} {$type} notifications...");
        
        $successCount = 0;
        $failCount = 0;

        foreach ($notifications as $notification) {
            try {
                $user = $notification->user;
                if (!$user) {
                    $this->warn("User not found for notification {$notification->id}");
                    continue;
                }

                $notificationService = app(NotificationService::class);
                $newNotification = $notificationService->sendCustomNotification(
                    $user,
                    $notification->message,
                    $notification->data ?? []
                );

                if ($newNotification->status === Notification::STATUS_SENT) {
                    $successCount++;
                    $this->info("Successfully retried notification {$notification->id}");
                } else {
                    $failCount++;
                    $this->error("Failed to retry notification {$notification->id}");
                }

            } catch (\Exception $e) {
                $failCount++;
                $this->error("Exception retrying notification {$notification->id}: " . $e->getMessage());
                Log::error("Failed to retry notification", [
                    'notification_id' => $notification->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $this->info("Retry completed: {$successCount} successful, {$failCount} failed");
    }

    private function displayNotifications($notifications, $type)
    {
        if ($notifications->isEmpty()) {
            $this->info("No {$type} notifications found.");
            return;
        }

        $this->table(
            ['ID', 'User ID', 'Message', 'Status', 'Created At'],
            $notifications->map(function ($notification) {
                return [
                    $notification->id,
                    $notification->user_id,
                    substr($notification->message, 0, 50) . '...',
                    $notification->status,
                    $notification->created_at->format('Y-m-d H:i:s')
                ];
            })->toArray()
        );
    }
}
