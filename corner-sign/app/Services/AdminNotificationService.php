<?php

namespace App\Services;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminNotificationService
{
    /**
     * Send system notification to admin users when agent creates order
     */
    public function notifyAdminsOrderCreated($order, $agent)
    {
        try {
            // Get all admin users
            $adminUsers = User::where('type', 'Super Admin')
                ->whereNotNull('email')
                ->get();

            if ($adminUsers->isEmpty()) {
                Log::warning('No admin users found with email addresses');
                return;
            }

            // Prepare notification data
            $message = 'New order created by agent: ' . $agent->full_name;
            $data = [
                'order_id' => $order->id,
                'order_number' => $order->order_id,
                'agent_id' => $agent->id,
                'agent_name' => $agent->full_name,
                'total_amount' => $order->charges,
                'original_amount' => $order->original_amount,
                'promo_code_amount' => $order->promo_code_amount,
                'no_of_signs' => $order->no_of_signs,
                'status' => $order->status,
                'event' => 'order_created_by_agent'
            ];

            // Send notification to each admin
            foreach ($adminUsers as $admin) {
                $this->sendAdminNotification($admin, $message, $data);
            }

            Log::info('Admin notifications sent for new order', [
                'order_id' => $order->id,
                'admin_count' => $adminUsers->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send admin notifications for new order', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send notification to a single admin user
     */
    private function sendAdminNotification(User $admin, string $message, array $data = [])
    {
        try {
            // Save to database
            $notification = Notification::create([
                'user_id' => $admin->id,
                'message' => $message,
                'data' => $data,
                'status' => Notification::STATUS_PENDING
            ]);

            // Send email notification
            // $this->sendEmailToAdmin($admin, $message, $data);

            // Update notification status
            $notification->update(['status' => Notification::STATUS_SENT]);

            Log::info('Admin notification sent', [
                'admin_id' => $admin->id,
                'notification_id' => $notification->id
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send admin notification', [
                'admin_id' => $admin->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send email notification to admin
     */
    private function sendEmailToAdmin(User $admin, string $message, array $data = [])
    {
        try {
            $emailData = [
                'admin_name' => $admin->full_name,
                'message' => $message,
                'order_id' => $data['order_id'] ?? '',
                'order_number' => $data['order_number'] ?? '',
                'agent_name' => $data['agent_name'] ?? '',
                'total_amount' => $data['total_amount'] ?? '',
                'timestamp' => now()->format('Y-m-d H:i:s')
            ];

            Mail::send('emails.admin-order-notification', $emailData, function ($mail) use ($admin) {
                $mail->to($admin->email)
                    ->subject('New Order Created - Corner Sign');
            });

            Log::info('Admin notification email sent', [
                'admin_id' => $admin->id,
                'email' => $admin->email
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send admin notification email', [
                'admin_id' => $admin->id,
                'email' => $admin->email,
                'error' => $e->getMessage()
            ]);
        }
    }
}
