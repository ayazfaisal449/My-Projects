<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;

class NewClientRegistered extends Notification
{

    public $client;

    public function __construct($client)
    {
        $this->client = $client;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message'    => 'New client registered: ' . $this->client->first_name . ' ' . $this->client->last_name,
            'client_id'  => $this->client->id,
            'action_url' => route('admin.clients.view', $this->client->id),
            'time'       => now()->diffForHumans(),
        ];
    }
}
