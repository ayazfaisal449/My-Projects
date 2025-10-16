<?php

namespace App\Http\Controllers\common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\CalendlyEvent;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;

// use App\Notifications\ReminderNotification;
// use Illuminate\Support\Facades\Notification;

class CalendlyController extends Controller
{
    public function fetchAndStoreEvents()
    {
        // Replace 'YOUR_API_TOKEN' with your actual Calendly API token
        $apiToken = 'eyJraWQiOiIxY2UxZTEzNjE3ZGNmNzY2YjNjZWJjY2Y4ZGM1YmFmYThhNjVlNjg0MDIzZjdjMzJiZTgzNDliMjM4MDEzNWI0IiwidHlwIjoiUEFUIiwiYWxnIjoiRVMyNTYifQ.eyJpc3MiOiJodHRwczovL2F1dGguY2FsZW5kbHkuY29tIiwiaWF0IjoxNjk1NjQwNTY5LCJqdGkiOiI5MTkwYjJmMi05ZWEwLTRkODktOWI4Mi1iYzRmMTY4NTk0NzQiLCJ1c2VyX3V1aWQiOiJhYjA0ZTNhMi00NmY4LTQyOTUtOWU3ZS00MTk1YTExYTk5ODMifQ.aMKvGZ55CPr9eQPFzwrhogxFklEFwSVoPhn4MaUGJfFyGfwmRG1DYOtYwMsXaeqyiYZYJCpsE8-GbIkwNOdVWg';

        // Create a Guzzle HTTP client with headers
        $client = new Client([
            'headers' => [
                'Authorization' => 'Bearer ' . $apiToken,
            ],
        ]);

        // Make an API request to Calendly to fetch scheduled events
        try {
            $response = $client->get('https://api.calendly.com/scheduled_events');
            $eventsData = json_decode($response->getBody(), true);
dd($eventsData);
            // Iterate through the events and store them in your database
            // foreach ($eventsData as $eventData) {
            //     CalendlyEvent::create([
            //         'event_name' => $eventData['event_name'],
            //         'event_url' => $eventData['event_url'],
            //         'event_date' => $eventData['event_date'],
            //         'start_time' => $eventData['start_time'],
            //         'end_time' => $eventData['end_time'],
            //     ]);
            // }

            return redirect()->route('calendly.index')->with('info', 'Events fetched and stored successfully.');
        } catch (\Exception $e) {
            dd($e->getMessage());
            // Handle errors, log them, and return a response
            return redirect()->route('calendly.index')->with('error', 'Failed to fetch and store events: ' . $e->getMessage());
        }
    }

public function openCalendlyForm($type)
{
$type = $type;
        if (Auth::check() && Auth::user()->hasRole('Admin')) {

        return view('calendly.admin-view',compact('type'));

        }elseif (Auth::check() && Auth::user()->hasRole('Case Manager')) {

            return view('calendly.index',compact('type'));

            }
        else{

            return view('calendly.public-view',compact('type'));
        }
}
public function getCalendlyEvents()
    {
        $apiKey = '7BoVQyMWx24_5o89s4oXgHdx-DpQhs1e3Neyg_8jYtE'; // Replace with your Calendly API key
        $apiUrl = 'https://api.calendly.com/scheduled_events';

        $client = new Client();
        $response = $client->get($apiUrl, [
            'headers' => [
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ],
        ]);

        $events = json_decode($response->getBody(), true);

        // Handle the retrieved list of events here
        return response()->json($events);
    }


}
