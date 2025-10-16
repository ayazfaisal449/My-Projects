<?php
namespace App\Mail;

use App\Models\FrequentlyAskedQuestion;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewFAQQuestion extends Mailable
{
    use SerializesModels;

    public $user;
    public $admin;
    public $faq;
    public $faqUrl;

    public function __construct(User $user, User $admin, FrequentlyAskedQuestion $faq, $faqUrl)
    {
        $this->user   = $user;
        $this->admin  = $admin;
        $this->faq    = $faq;
        $this->faqUrl = $faqUrl;
    }

    public function build()
    {
        return $this->subject('New FAQ Added: ' . $this->faq->question)
            ->view('emails.new_faq_question');
    }
}
