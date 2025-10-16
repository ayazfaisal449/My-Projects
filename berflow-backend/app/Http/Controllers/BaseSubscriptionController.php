<?php
// app/Http/Controllers/BaseSubscriptionController.php
namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

abstract class BaseSubscriptionController extends Controller implements HasMiddleware
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }
    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

    abstract protected function getRole(): string;
    abstract protected function getViewPrefix(): string;

    public function plans()
    {
        $plans = SubscriptionPlan::active()
            ->forRole($this->getRole())
            ->orderBy('price')
            ->get();

        $currentSubscription = Auth::user()->getCurrentSubscription();

        return view($this->getViewPrefix() . '.subscription.index', compact('plans', 'currentSubscription'));
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'plan_id'          => 'required|exists:subscription_plans,id',
            'payment_method'   => 'required|in:stripe,paypal',
            'billing_interval' => 'required|in:monthly,annual',
            'hospitals'        => 'required_if:role,owner|integer|min:1|max:20',
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $user = Auth::user();
        if ($user->hasRole('owner')) {

            $plan->calculated_price = $plan->price * $request->hospitals;
            $plan->quantity         = $request->hospitals;
        }

        try {
            $result = $this->paymentService->createHostedCheckout(
                $user,
                $plan,
                $request->payment_method,
                $request->billing_interval,
                ['hospitals' => $request->hospitals ?? 1]
            );

            return response()->json([
                'success'      => true,
                'message'      => 'Redirecting to payment gateway...',
                'redirect_url' => $result['redirect_url'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create checkout session: ' . $e->getMessage(),
            ], 400);
        }
    }

    public function cancel(Request $request)
    {
        $user         = Auth::user();
        $subscription = $user->getCurrentSubscription();

        if (! $subscription) {
            return redirect()->back()->with('error', 'No active subscription found.');
        }

        try {
            $this->paymentService->cancelSubscription($subscription);

            return redirect()->back()->with('success', 'Subscription cancelled successfully. You can continue using the service until your current billing period ends.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to cancel subscription: ' . $e->getMessage());
        }
    }
}
