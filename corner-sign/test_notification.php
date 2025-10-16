<?php
/**
 * Simple test script for OneSignal notifications
 * Run this from your Laravel project root: php test_notification.php
 */

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Services\NotificationService;

echo "=== OneSignal Notification Test ===\n\n";

try {
    // 1. Check if we have any users
    $users = User::all();
    echo "Found " . $users->count() . " users in database\n";
    
    if ($users->isEmpty()) {
        echo "No users found. Please run migrations and seeders first.\n";
        exit(1);
    }

    // 2. Display available users
    echo "\nAvailable users:\n";
    foreach ($users as $user) {
        echo "- ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Type: {$user->type}\n";
    }

    // 3. Check for users with emails
    echo "\nChecking users with emails (required for OneSignal):\n";
    $usersWithEmails = $users->filter(function($user) {
        return !empty($user->email);
    });
    
    if ($usersWithEmails->isEmpty()) {
        echo "No users with email addresses found. OneSignal requires email addresses for targeting.\n";
        exit(1);
    }
    
    foreach ($usersWithEmails as $user) {
        echo "- User {$user->name}: {$user->email}\n";
    }

    // 4. Test notification service
    echo "\n=== Testing Notification Service ===\n";
    
    $testUser = $usersWithEmails->first();
    $notificationService = app(NotificationService::class);
    
    echo "Sending test notification to user: {$testUser->name} ({$testUser->email})\n";
    
    $notification = $notificationService->sendCustomNotification(
        $testUser,
        'Test notification from Laravel - ' . date('Y-m-d H:i:s'),
        [
            'type' => 'test',
            'timestamp' => now()->toISOString()
        ]
    );
    
    echo "Notification sent successfully!\n";
    echo "- Notification ID: {$notification->id}\n";
    echo "- Status: {$notification->status}\n";
    echo "- OneSignal ID: {$notification->onesignal_id}\n";
    echo "- Message: {$notification->message}\n";
    echo "- Target Email: {$testUser->email}\n";
    
    // 5. Test email-based notification
    echo "\n=== Testing Email-Based Notification ===\n";
    
    $emailNotification = $notificationService->sendNotificationByEmail(
        $testUser->email,
        'Test email-based notification - ' . date('Y-m-d H:i:s'),
        [
            'type' => 'email_test',
            'timestamp' => now()->toISOString()
        ]
    );
    
    if ($emailNotification) {
        echo "Email-based notification sent successfully!\n";
        echo "- Notification ID: {$emailNotification->id}\n";
        echo "- Status: {$emailNotification->status}\n";
    } else {
        echo "Failed to send email-based notification\n";
    }
    
    // 6. Check notification status
    echo "\n=== Checking Notification Status ===\n";
    $recentNotifications = \App\Models\Notification::where('user_id', $testUser->id)
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
    
    echo "Recent notifications for {$testUser->name}:\n";
    foreach ($recentNotifications as $notif) {
        echo "- ID: {$notif->id}, Status: {$notif->status}, Created: {$notif->created_at}\n";
    }
    
    echo "\n=== Test Completed Successfully ===\n";
    echo "You can now test the webhook by sending a POST request to:\n";
    echo "- /admin/onesignal/webhook\n";
    echo "- /agent/onesignal/webhook\n";
    
    echo "\n=== Next Steps ===\n";
    echo "1. Configure OneSignal credentials in .env file\n";
    echo "2. Make sure users have email addresses in OneSignal Audience\n";
    echo "3. Test with API endpoints:\n";
    echo "   POST /api/test/notification\n";
    echo "   POST /api/test/notification-by-email\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
