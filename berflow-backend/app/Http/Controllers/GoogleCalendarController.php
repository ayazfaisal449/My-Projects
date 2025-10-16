<?php
namespace App\Http\Controllers;

use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;

class GoogleCalendarController extends Controller
{
    protected $googleCalendarService;

    public function __construct(GoogleCalendarService $googleCalendarService)
    {
        $this->googleCalendarService = $googleCalendarService;
    }

    public function auth(Request $request)
    {
        // Store intended redirect in session based on current user's role
        $route = $this->getDashboardRouteForUser();
        session(['google_auth_redirect' => $route]);

        $authUrl = $this->googleCalendarService->getAuthUrl();
        return redirect($authUrl);
    }

    public function callback(Request $request)
    {
        $code = $request->get('code');

        if (! $code) {
            return $this->redirectWithMessage('error', 'Authentication failed');
        }

        $result = $this->googleCalendarService->handleCallback($code);

        if ($result['success']) {
            return $this->redirectWithMessage('success', 'Google Calendar connected!');
        }

        return $this->redirectWithMessage('error', $result['message']);
    }

    protected function getDashboardRouteForUser()
    {
        $user = auth()->user();

        if ($user->hasRole('doctor') || $user->hasRole('doctor nurse') || $user->hasRole('doctor user')) {
            return 'doctor.dashboard';
        }

        if ($user->hasRole('hospital') || $user->hasRole('hospital nurse') || $user->hasRole('hospital user')) {
            return 'hospital.dashboard';
        }

        if ($user->hasRole('patient')) {
            return 'patient.dashboard';
        }

        return 'home';
    }

    protected function redirectWithMessage($type, $message)
    {
        $route = session('google_auth_redirect', 'home');
        return redirect()->route($route)->with($type, $message);
    }
}
