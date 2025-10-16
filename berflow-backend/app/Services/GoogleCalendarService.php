<?php
namespace App\Services;

use Exception;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;

class GoogleCalendarService
{
    private $client;
    private $service;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setApplicationName(config('app.name'));
        $this->client->setScopes([Google_Service_Calendar::CALENDAR]);
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect_uri'));
        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');

        // Set access token if user is authenticated
        $user = auth()->user();
        if ($user && $user->google_access_token) {
            $this->client->setAccessToken($user->google_access_token);

            // Refresh token if expired
            if ($this->client->isAccessTokenExpired()) {
                $this->refreshToken();
            }
        }

        $this->service = new Google_Service_Calendar($this->client);
    }

    private function refreshToken()
    {
        $user = auth()->user();
        if ($user && $user->google_refresh_token) {
            try {
                $newToken = $this->client->fetchAccessTokenWithRefreshToken($user->google_refresh_token);
                $user->update(['google_access_token' => json_encode($newToken)]);
            } catch (Exception $e) {
                // Clear invalid tokens
                $user->update([
                    'google_access_token'  => null,
                    'google_refresh_token' => null,
                ]);
            }
        }
    }

    public function isAuthenticated()
    {
        return $this->client->getAccessToken() && ! $this->client->isAccessTokenExpired();
    }

    public function getAuthUrl()
    {
        return $this->client->createAuthUrl();
    }

    public function handleCallback($code)
    {
        try {
            $token = $this->client->fetchAccessTokenWithAuthCode($code);

            if (isset($token['error'])) {
                return ['success' => false, 'message' => $token['error']];
            }

            // Store tokens
            $user = auth()->user();
            $user->update([
                'google_access_token'  => json_encode($token),
                'google_refresh_token' => $token['refresh_token'] ?? null,
            ]);

            return ['success' => true, 'message' => 'Connected successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function createEvent($appointmentData)
    {
        try {
            if (! $this->isAuthenticated()) {
                return [
                    'success'    => false,
                    'message'    => 'Please connect your Google Calendar first',
                    'needs_auth' => true,
                ];
            }
            $startDateTime = \DateTime::createFromFormat('Y-m-d\TH:i:s.uZ', $appointmentData['start_datetime']);
            $endDateTime   = \DateTime::createFromFormat('Y-m-d\TH:i:s.uZ', $appointmentData['end_datetime']);

            $event = new Google_Service_Calendar_Event([
                'summary'     => $appointmentData['title'],
                'description' => $appointmentData['description'],
                'start'       => [
                    'dateTime' => $startDateTime->format('Y-m-d\TH:i:s'),
                    'timeZone' => config('app.timezone', 'UTC'),
                ],
                'end'         => [
                    'dateTime' => $endDateTime->format('Y-m-d\TH:i:s'),
                    'timeZone' => config('app.timezone', 'UTC'),
                ],
                'attendees'   => $appointmentData['attendees'] ?? [],
                'reminders'   => [
                    'useDefault' => false,
                    'overrides'  => [
                        ['method' => 'email', 'minutes' => 1440], // 1 day before
                        ['method' => 'popup', 'minutes' => 30],   // 30 minutes before
                    ],
                ],
            ]);

            $createdEvent = $this->service->events->insert('primary', $event);

            return [
                'success'   => true,
                'event_id'  => $createdEvent->getId(),
                'html_link' => $createdEvent->getHtmlLink(),
                'message'   => 'Event added to Google Calendar successfully',
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to create event: ' . $e->getMessage(),
            ];
        }
    }

    public function deleteEvent($eventId)
    {
        try {
            if (! $this->isAuthenticated()) {
                return [
                    'success'    => false,
                    'message'    => 'Please connect your Google Calendar first',
                    'needs_auth' => true,
                ];
            }

            $this->service->events->delete('primary', $eventId);

            return [
                'success' => true,
                'message' => 'Event removed from Google Calendar successfully',
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete event: ' . $e->getMessage(),
            ];
        }
    }

    public function disconnect()
    {
        $user = auth()->user();
        if ($user) {
            $user->update([
                'google_access_token'  => null,
                'google_refresh_token' => null,
            ]);
        }
        return ['success' => true, 'message' => 'Google Calendar disconnected'];
    }
}
