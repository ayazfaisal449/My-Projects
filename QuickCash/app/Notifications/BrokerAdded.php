<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;

class BrokerAdded extends Notification
{

    public $broker;

    public function __construct($broker)
    {
        $this->broker = $broker;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message'    => 'New broker added by client: ' . $this->broker->name . ' (' . $this->broker->code . ')',
            'broker_id'  => $this->broker->id,
            'action_url' => route('admin.connections.requests.index'),
            'time'       => now()->diffForHumans(),
        ];
    }
}
