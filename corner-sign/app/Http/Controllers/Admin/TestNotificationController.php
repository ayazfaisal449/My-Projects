<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Services\AdminNotificationService;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TestNotificationController extends Controller
{
    /**
     * Send a test notification to admin users
     */
    public function sendTestNotification(Request $request)
    {
        try {
            // Create a mock order for testing
            $mockOrder = (object) [
                'id' => 999,
                'order_id' => 'TEST-001',
                'charges' => 150.00,
                'original_amount' => 150.00,
                'promo_code_amount' => 0,
                'no_of_signs' => '1-3',
                'status' => 'Pending'
            ];

            // Create a mock agent for testing
            $mockAgent = (object) [
                'id' => 1,
                'full_name' => 'Test Agent'
            ];

            // Send notification using the AdminNotificationService
            app(AdminNotificationService::class)->notifyAdminsOrderCreated($mockOrder, $mockAgent);

            return response()->json([
                'success' => true,
                'message' => 'Test notification sent successfully to all admin users'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test notification: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get admin users for testing
     */
    public function getAdminUsers()
    {
        try {
            $adminUsers = User::where('type', 'Super Admin')
                ->whereNotNull('email')
                ->select('id', 'first_name', 'last_name', 'email')
                ->get();

            return response()->json([
                'success' => true,
                'admin_users' => $adminUsers,
                'count' => $adminUsers->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get admin users: ' . $e->getMessage()
            ], 500);
        }
    }
}
