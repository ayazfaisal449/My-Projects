<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;

class InvoiceStatusNotification extends Notification
{

    const STATUS_APPROVED     = 'approved';
    const STATUS_REJECTED     = 'rejected';
    const STATUS_REQUESTED    = 'requested';
    const STATUS_ADVANCE_PAID = 'advance_paid';
    const STATUS_PENDING_PAID = 'pending_paid';

    public $invoice;
    public $status;
    public $amount;

    public function __construct($invoice, string $status, float $amount = null)
    {
        $this->invoice = $invoice;
        $this->status  = $status;
        $this->amount  = $amount;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $messages = [
            self::STATUS_APPROVED     => "Invoice #{$this->invoice->id} has been approved",
            self::STATUS_REJECTED     => "Invoice #{$this->invoice->id} has been rejected",
            self::STATUS_REQUESTED    => "Invoice #{$this->invoice->id} has been requested",
            self::STATUS_ADVANCE_PAID => "Advance payment of {$this->invoice->currency} {$this->amount} received for Invoice #{$this->invoice->id}",
            self::STATUS_PENDING_PAID => "Pending payment of {$this->invoice->currency} {$this->amount} completed for Invoice #{$this->invoice->id}",
        ];

        $icons = [
            self::STATUS_APPROVED     => 'check-circle',
            self::STATUS_REJECTED     => 'times-circle',
            self::STATUS_REQUESTED    => 'question-circle',
            self::STATUS_ADVANCE_PAID => 'money-bill-wave',
            self::STATUS_PENDING_PAID => 'receipt',
        ];

        $colors = [
            self::STATUS_APPROVED     => 'success',
            self::STATUS_REJECTED     => 'danger',
            self::STATUS_REQUESTED    => 'warning',
            self::STATUS_ADVANCE_PAID => 'primary',
            self::STATUS_PENDING_PAID => 'info',
        ];

        return [
            'message'    => $messages[$this->status],
            'amount'     => $this->amount ?? $this->invoice->amount,
            'action_url' => route('client.invoices.index'),
            'status'     => $this->status,
            'icon'       => $icons[$this->status],
            'color'      => $colors[$this->status],
            'time'       => now()->diffForHumans(),
        ];
    }

}
