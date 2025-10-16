<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;

class CommunicationEmail extends Mailable
{
    use SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject($this->data['subject'])
            ->view('emails.communication_email')
            ->with([
                'name'      => $this->data['name'],
                'content'     => $this->data['message'],
                'subject'     => $this->data['subject'],
                'attachments' => $this->data['attachments'],
            ]);
    }
}
