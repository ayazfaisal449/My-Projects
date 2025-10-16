<?php
namespace App\Mail;

use App\Models\FrequentlyAskedQuestion;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FAQResponse extends Mailable
{
    use SerializesModels;

    public $user;
    public $faq;
    public $faqUrl;

    public function __construct(User $user, FrequentlyAskedQuestion $faq, $faqUrl)
    {
        $this->user   = $user;
        $this->faq    = $faq;
        $this->faqUrl = $faqUrl;
    }

    public function build()
    {
        return $this->subject('Your Question Has Been Answered')
            ->view('emails.faq_response');
    }
}
