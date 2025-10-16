<?php
namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function success(Request $request)
    {
        $gateway = $request->get('gateway');
        $message = 'Your subscription has been activated successfully! Welcome aboard.';

        // Get the user's role to redirect to appropriate dashboard
        $user = auth()->user();
        $role = $this->getUserPrimaryRole($user);

        // Redirect to intended URL or role-specific dashboard
        $redirectUrl = session('intended_url') ?: route($role . '.dashboard');
        session()->forget('intended_url');

        return redirect($redirectUrl)->with('success', $message);
    }

    public function cancel(Request $request)
    {
        $message = 'Subscription cancelled. You can try again anytime.';

        // Redirect back to subscription plans
        $user = auth()->user();
        $role = $this->getUserPrimaryRole($user);

        return redirect()->route($role . '.subscription.plans')->with('info', $message);
    }

    public function stripeWebhook(Request $request)
    {
        $payload   = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        try {
            $this->paymentService->handleStripeWebhook($payload, $signature);

            Log::info('Stripe webhook processed successfully', [
                'signature' => $signature,
            ]);

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('Stripe webhook failed', [
                'error'     => $e->getMessage(),
                'signature' => $signature,
            ]);

            return response()->json(['error' => 'Webhook handling failed'], 400);
        }
    }

    public function paypalWebhook(Request $request)
    {

        $payload = $request->all();

        try {
            $this->paymentService->handlePayPalWebhook($payload);

            Log::info('PayPal webhook processed successfully', [
                'event_type' => $payload['event_type'] ?? 'unknown',
            ]);

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('PayPal webhook failed', [
                'error'   => $e->getMessage(),
                'payload' => $payload,
            ]);

            return response()->json(['error' => 'Webhook handling failed'], 400);
        }
    }

    private function getUserPrimaryRole($user)
    {
        // Check roles in priority order
        if ($user->hasRole('owner')) {
            return 'owner';
        } elseif ($user->hasRole('doctor')) {
            return 'doctor';
        } elseif ($user->hasRole('pharmacy')) {
            return 'pharmacy';
        } elseif ($user->hasRole('hospital')) {
            return 'hospital';
        }

        // Fallback - get first role name
        $firstRole = $user->roles->first();
        return $firstRole ? $firstRole->name : 'user';
    }
}
