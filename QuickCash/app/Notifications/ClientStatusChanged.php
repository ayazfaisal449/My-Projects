<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;

class ClientStatusChanged extends Notification
{

    protected $status;
    protected $oldStatus;

    public function __construct($status, $oldStatus = null)
    {
        $this->status    = $status;
        $this->oldStatus = $oldStatus;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $messages = [
            'active'   => [
                'message'    => 'Your account has been approved and is now active!',
                'action_url' => route('client.dashboard.index'),
                'type'       => 'success',
            ],
            'inactive' => [
                'message'    => 'Your account has been deactivated. Please contact support if you have any questions.',
                'action_url' => route('client.profile.view'),
                'type'       => 'warning',
            ],
            'pending'  => [
                'message'    => 'Your account is currently under review. We will notify you once the review is complete.',
                'action_url' => route('client.profile.view'),
                'type'       => 'info',
            ],
        ];

        $statusData = $messages[$this->status] ?? [
            'message'    => 'Your account status has been updated.',
            'action_url' => route('client.profile.view'),
            'type'       => 'info',
        ];

        return [
            'message'    => $statusData['message'],
            'action_url' => $statusData['action_url'],
            'time'       => now()->diffForHumans(),
            'type'       => $statusData['type'],
            'status'     => $this->status,
            'old_status' => $this->oldStatus,
        ];
    }
}
