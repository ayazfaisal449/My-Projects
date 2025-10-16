<?php
namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string generateVideoToken(string $identity, string $roomName, int $ttl = 3600)
 * @method static string generateVoiceToken(string $identity, int $ttl = 3600)
 *
 * @see \App\Services\TwilioService
 */
class Twilio extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'twilio-service';
    }
}
