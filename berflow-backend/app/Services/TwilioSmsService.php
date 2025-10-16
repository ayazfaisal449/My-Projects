<?php
namespace App\Services;

use GuzzleHttp\Client;

class TwilioSmsService
{
    protected Client $http;
    protected string $sid;
    protected string $token;
    protected string $from;

    public function __construct()
    {
        $this->sid   = config('services.twilio.sid');
        $this->token = config('services.twilio.token');
        $this->from  = config('services.twilio.from');
        $this->http  = new Client([
            'base_uri' => "https://api.twilio.com/2010-04-01/Accounts/{$this->sid}/",
            'auth'     => [$this->sid, $this->token],
        ]);
    }

    public function send(string $to, string $body): array
    {
        $response = $this->http->post('Messages.json', [
            'form_params' => [
                'From' => $this->from,
                'To'   => $to,
                'Body' => $body,
            ],
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }
}
