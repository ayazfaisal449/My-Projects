<?php

// app/Notifications/TransferNotification.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Optional for Slack

class TransferNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $status,
        public float $amount,
        public string $currency,
        public string $transferId,
        public ?string $reason = null
    ) {}

    public function via($notifiable): array
    {

        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $subject = match ($this->status) {
            'paid' => "💰 Transfer Completed: {$this->amount} {$this->currency}",
            'failed' => "❌ Transfer Failed: {$this->amount} {$this->currency}",
            'reversed' => "↩️ Transfer Reversed: {$this->amount} {$this->currency}",
            default => "Transfer Status Update"
        };

        return (new MailMessage)
            ->subject($subject)
            ->line($this->getStatusMessage())
            ->line("Transfer ID: {$this->transferId}")
            ->line($this->getAdditionalDetails())
            ->action('View in Dashboard', url('admin/dashboard'))
            ->when($this->status === 'failed', function ($mail) {
                $mail->error();
            });
    }

    public function toDatabase($notifiable): array
    {
        return [
            'transfer_id' => $this->transferId,
            'amount'      => $this->amount,
            'currency'    => $this->currency,
            'status'      => $this->status,
            'message'     => $this->getStatusMessage(),
            'reason'      => $this->reason,
        ];
    }

    protected function getStatusMessage(): string
    {
        return match ($this->status) {
            'paid' => "Your transfer of {$this->amount} {$this->currency} has been completed.",
            'failed' => "Transfer failed. Reason: " . ($this->reason ?? 'Unknown'),
            'reversed' => "Transfer has been reversed. Amount: {$this->amount} {$this->currency}",
            default => 'Transfer status updated.'
        };
    }

    protected function getAdditionalDetails(): string
    {
        if ($this->status === 'failed') {
            return "Please contact support if you need assistance.";
        }
        return "Thank you for using Quick Cash!";
    }
}
