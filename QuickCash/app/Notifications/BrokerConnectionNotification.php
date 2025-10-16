<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;

class BrokerConnectionNotification extends Notification
{

    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    public $broker;
    public $status;
    public $reason;

    public function __construct($broker, string $status, string $reason = null)
    {
        $this->broker = $broker;
        $this->status = $status;
        $this->reason = $reason;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $messages = [
            self::STATUS_APPROVED => 'Your connection request with ' . $this->broker->name . ' has been approved',
            self::STATUS_REJECTED => 'Your connection request with ' . $this->broker->name . ' has been rejected' .
            ($this->reason ? ': ' . $this->reason : ''),
        ];

        $icons = [
            self::STATUS_APPROVED => 'check-circle',
            self::STATUS_REJECTED => 'times-circle',
        ];

        $colors = [
            self::STATUS_APPROVED => 'success',
            self::STATUS_REJECTED => 'danger',
        ];

        return [
            'message'    => $messages[$this->status],
            'action_url' => route('client.brokers.index'),
            'broker_id'  => $this->broker->id,
            'status'     => $this->status,
            'icon'       => $icons[$this->status],
            'color'      => $colors[$this->status],
            'time'       => now()->diffForHumans(),
            'reason'     => $this->reason,
        ];
    }
}
