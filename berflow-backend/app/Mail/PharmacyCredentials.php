<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;

class PharmacyCredentials extends Mailable
{
    public $email;
    public $password;
    public $pharmacyName;
    public $loginUrl;

    /**
     * Create a new message instance.
     *
     * @param array $data
     */
    public function __construct(array $data)
    {
        $this->email        = $data['email'];
        $this->password     = $data['password'];
        $this->pharmacyName = $data['pharmacy_name'];
        $this->loginUrl     = $data['login_url'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Your Pharmacy Account Credentials')
            ->view('emails.pharmacy_credentials')->with([
            'pharmacy_name' => $this->pharmacyName,
            'email'         => $this->email,
            'password'      => $this->password,
            'login_url'     => $this->loginUrl,
        ]);
    }
}
