<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;

class InvoiceSubmitted extends Notification
{

    public $invoice;

    public function __construct($invoice)
    {
        $this->invoice = $invoice;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message'    => 'New invoice submitted by ' . $this->invoice->user->first_name . ' ' . $this->invoice->user->last_name,
            'invoice_id' => $this->invoice->id,
            'amount'     => $this->invoice->amount,
            'action_url' => route('admin.invoices.view', $this->invoice->id),
            'time'       => now()->diffForHumans(),
        ];
    }
}
