<?php
namespace App\events;
use App\Models\User;
use Mail;
class SetNotification {


    // Email Notification
    public function TaskNotification($project, $receiverEmail)
    {
// dd($project['subject']);
        Mail::send('email.task', compact('project'), function ($message) use ($receiverEmail,$project)
        {
            $message->to($receiverEmail)
                ->subject($project['subject']??'---');
        });
    }
    public function OTPNotification($project, $receiverEmail)
    {
// dd($project['subject']);
        Mail::send('email.otp', compact('project'), function ($message) use ($receiverEmail,$project)
        {
            $message->to($receiverEmail)
                ->subject('Otp Notification');
        });
    }

}
