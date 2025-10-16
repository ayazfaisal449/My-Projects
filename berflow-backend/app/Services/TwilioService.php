<?php
namespace App\Services;

use Twilio\Jwt\AccessToken;
use Twilio\Jwt\Grants\VideoGrant;
use Twilio\Jwt\Grants\VoiceGrant;

class TwilioService
{
    protected string $accountSid;
    protected string $apiKey;
    protected string $apiSecret;
    protected string $appSid;

    public function __construct()
    {
        $this->accountSid = config('services.twilio.account_sid');
        $this->apiKey     = config('services.twilio.api_key');
        $this->apiSecret  = config('services.twilio.api_secret');
        $this->appSid     = config('services.twilio.app_sid');
    }

    public function generateVideoToken(string $identity, string $roomName, int $ttl = 3600): string
    {
        $token = new AccessToken(
            $this->accountSid,
            $this->apiKey,
            $this->apiSecret,
            $ttl,
            $identity
        );

        $grant = new VideoGrant();
        $grant->setRoom($roomName);
        $token->addGrant($grant);

        return $token->toJWT();
    }

    public function generateVoiceToken(string $identity, int $ttl = 3600): string
    {
        $token = new AccessToken(
            $this->accountSid,
            $this->apiKey,
            $this->apiSecret,
            $ttl,
            $identity
        );

        $grant = new VoiceGrant();
        $grant->setOutgoingApplicationSid($this->appSid);
        $token->addGrant($grant);

        return $token->toJWT();
    }
}
