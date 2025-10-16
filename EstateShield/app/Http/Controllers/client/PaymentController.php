<?php
namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\PendingPayment;
use App\Models\Subscription;
use App\Models\User;
use App\Services\AffirmClient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function getAccessToken()
    {
        $clientId     = env('PAYPAL_SANDBOX_CLIENT_ID');     // Replace with your client ID
        $clientSecret = env('PAYPAL_SANDBOX_CLIENT_SECRET'); // Replace with your secret

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, env('PAYPAL_URL') . "/v1/oauth2/token");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Accept: application/json",
            "Accept-Language: en_US",
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_USERPWD, $clientId . ":" . $clientSecret);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response);

        return $result->access_token;
    }
    public function createProduct($accessToken)
    {
        $productData = [
            'name'        => 'Installment Service',
            'description' => 'Installment service for the user',
            'type'        => 'SERVICE',
            'category'    => 'SOFTWARE',
            // 'image_url' => 'https://example.com/product-image.png',
            // 'home_url' => 'https://example.com'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, env('PAYPAL_URL') . "/v1/catalogs/products");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $accessToken,
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($productData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response);
        return $result->id; // This is the product ID
    }

    public function createSubscriptionPlan($accessToken, $productId, $amount, $interval, $intervalCount, $cycles, $setupFee, $startTime, $package)
    {
        if ($package == 'one_month') {
            $setupFee = $setupFee;
            $amount   = "0.10";
        } else {
            $setupFee = $setupFee;
        }
        $planData = [
            'product_id'          => $productId,
            'name'                => 'Installment Plan',
            'description'         => 'Recurring Installment plan',
            'status'              => 'ACTIVE',
            'billing_cycles'      => [
                [
                    'frequency'      => [
                        'interval_unit'  => $interval, // 'MONTH', 'YEAR', etc.
                        'interval_count' => $intervalCount,
                    ],
                    'tenure_type'    => 'REGULAR',
                    'sequence'       => 1,
                    'total_cycles'   => $cycles, // Number of payment cycles, 0 means infinite
                    'pricing_scheme' => [
                        'fixed_price' => [
                            'value'         => $amount,
                            'currency_code' => 'USD',
                        ],
                    ],
                ],
            ],
            'payment_preferences' => [
                'auto_bill_outstanding'     => true,
                'setup_fee'                 => [
                    'value'         => $setupFee,
                    'currency_code' => 'USD',
                ],
                'setup_fee_failure_action'  => 'CONTINUE',
                'payment_failure_threshold' => 3,
            ],
            'start_time'          => $startTime, // Add the subscription start time here (must be in ISO8601 format)
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, env('PAYPAL_URL') . "/v1/billing/plans");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $accessToken,
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($planData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response);

        return $result;
    }

    public function activatePlan($accessToken, $planId)
    {
        $patchData = [
            [
                'op'    => 'replace',
                'path'  => '/',
                'value' => [
                    'state' => 'ACTIVE',
                ],
            ],
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, env('PAYPAL_URL') . "/v1/billing/plans/{$planId}");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $accessToken,
        ]);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($patchData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response);
        return $result;
    }

    public function CreatePayment(Request $request)
    {

        $id         = base64_decode($request->id);
        $package    = base64_decode($request->package);
        $package_id = base64_decode($request->package_id);

        $accessToken = $this->getAccessToken();
        $productId   = $this->createProduct($accessToken);

        if ($package_id == '1') {
            $amount = basicPlan()->amount;
            $amount = $amount - session('coupon_discount');
            // $amount = round($amount ,2);
            $amount    = number_format($amount, 2, '.', '');
            $plan_name = basicPlan()->name;

        } elseif ($package_id == '2') {
            $amount = premiumPlan()->amount;
            $amount = $amount - session('coupon_discount');

            $plan_name = premiumPlan()->name;
        }

        if ($package == 'six_month') {
            $amount = $amount * 1.10 / 6;
            $amount = round($amount, 2);
            $amount = number_format($amount, 2, '.', '');
            // $startTime = Carbon::now()->addMonth()->utc()->toISOString();
            $startTime = Carbon::now()->addMinutes(10)->utc()->toISOString();

            $cycles = 5;
        } elseif ($package == 'twelve_month') {
            $amount    = $amount * 1.25 / 12;
            $amount    = round($amount, 2);
            $amount    = number_format($amount, 2, '.', '');
            $startTime = Carbon::now()->addMonth()->utc()->toISOString();
            // $startTime = Carbon::now()->addMinutes(10)->utc()->toISOString();
            $cycles = 11;
        } elseif ($package == 'twenty_four_month') {
            $amount    = $amount * 1.30 / 24;
            $amount    = round($amount, 2);
            $amount    = number_format($amount, 2, '.', '');
            $startTime = Carbon::now()->addMonth()->utc()->toISOString();
            // $startTime = Carbon::now()->addMinutes(10)->utc()->toISOString();
            $cycles = 23;
        } elseif ($package == 'one_month') {
            $amount    = $amount;
            $amount    = round($amount, 2);
            $amount    = number_format($amount, 2, '.', '');
            $startTime = Carbon::now()->addMonth()->utc()->toISOString();
            // $startTime = Carbon::now()->addMinutes(10)->utc()->toISOString();
            $cycles = 1;
        }

        $plan = $this->createSubscriptionPlan($accessToken, $productId, $amount, 'MONTH', 1, $cycles, $amount, $startTime, $package);

        $this->activatePlan($accessToken, $plan->id);
        $plan_id = $plan->id;

        return view('client.auth.payment_buttons', compact('plan_id', 'amount', 'plan_name', 'package', 'package_id', 'startTime'));

    }
    public function ChangePlanPayment(Request $request)
    {

        $id           = base64_decode($request->id);
        $package      = base64_decode($request->package);
        $package_id   = base64_decode($request->package_id);
        $subs_details = Subscription::where('user_id', Auth::user()->id)->latest()->first();
        $subs_date    = $subs_details->updated_at->format('d-m-Y');

        $accessToken = $this->getAccessToken();
        $productId   = $this->createProduct($accessToken);

        if ($package_id == '1') {
            $amount    = basicPlan()->amount;
            $amount    = $amount - session('coupon_discount') - $subs_details->paid_amount;
            $amount    = round($amount, 2);
            $amount    = number_format($amount, 2, '.', '');
            $plan_name = basicPlan()->name;

        } elseif ($package_id == '2') {
            $amount = premiumPlan()->amount;
            $amount = $amount - session('coupon_discount') - $subs_details->paid_amount;

            $plan_name = premiumPlan()->name;
        }
        $subscriptionStartDate = Carbon::createFromFormat('d-m-Y', $subs_date);
        $nextRenewalDate       = $subscriptionStartDate->addMonth(); // Adds one month for next renewal

        $daysLeft = Carbon::now()->diffInDays($nextRenewalDate, false);
        if ($package == 'six_month') {
            $amount    = $amount * 1.10 / 6;
            $amount    = round($amount, 2);
            $amount    = number_format($amount, 2, '.', '');
            $startTime = Carbon::now()->addDays($daysLeft)->utc()->toISOString();
            $cycles    = 5;
        } elseif ($package == 'twelve_month') {
            $amount    = $amount * 1.25 / 12;
            $amount    = round($amount, 2);
            $amount    = number_format($amount, 2, '.', '');
            $startTime = Carbon::now()->addDays($daysLeft)->utc()->toISOString();
            $cycles    = 11;
        } elseif ($package == 'twenty_four_month') {
            $amount    = $amount * 1.30 / 24;
            $amount    = round($amount, 2);
            $amount    = number_format($amount, 2, '.', '');
            $startTime = Carbon::now()->addDays($daysLeft)->utc()->toISOString();
            $cycles    = 23;
        } elseif ($package == 'one_month') {
            $amount    = $amount;
            $amount    = round($amount, 2);
            $amount    = number_format($amount, 2, '.', '');
            $startTime = Carbon::now()->addDays($daysLeft)->utc()->toISOString();
            $cycles    = 1;
        }

        $plan = $this->createSubscriptionPlan($accessToken, $productId, $amount, 'MONTH', 1, $cycles, 0, $startTime, $package);

        $this->activatePlan($accessToken, $plan->id);
        $plan_id     = $plan->id;
        $change_plan = "yes";

        return view('client.auth.payment_buttons', compact('plan_id', 'amount', 'plan_name', 'package', 'package_id', 'startTime', 'change_plan'));

    }
    public function PaymentSuccess(Request $request, $package_id, $type, $sub_id)
    {
        // dd();
        if ($request->change_plan == "yes") {
            $subscriptionId = Subscription::where('user_id', Auth::user()->id)->latest()->pluck('payment_id')->first();
            $accessToken    = $this->getAccessToken();
            $data           = json_encode([
                "reason" => "change Plan",
            ]);

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL            => env('PAYPAL_URL') . "/v1/billing/subscriptions/" . $subscriptionId . "/cancel",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST  => "POST",
                CURLOPT_POSTFIELDS     => $data,
                CURLOPT_HTTPHEADER     => [
                    "Content-Type: application/json",
                    "Authorization: Bearer " . $accessToken,
                ],
            ]);

            $response = curl_exec($curl);
            // $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
        }
        $update_user             = User::where('id', Auth::user()->id)->first();
        $update_user->is_paid    = "1";
        $update_user->package_id = $package_id;
        $update_user->save();
        $store_subscription_details               = new Subscription();
        $store_subscription_details->user_id      = Auth::user()->id;
        $store_subscription_details->plan_id      = $package_id;
        $store_subscription_details->payment_type = $type;
        $store_subscription_details->month        = now()->format('F');
        $store_subscription_details->payment_id   = $sub_id;
        $store_subscription_details->status       = 'waiting';
        $store_subscription_details->save();
        if ($request->change_plan == "yes") {

            return redirect()->to('/client/csetting')->with('info', 'Transaction complete.');
        } else {
            return redirect()->to('/client/onboarding')->with('info', 'Transaction complete.');
        }

    }
    public function PaymentFailed($id)
    {
        return redirect()->to('client/package/' . base64_encode($id))->with('info', 'Transaction complete.');
    }
    public function PaymentWebhookCompleted(Request $request)
    {
        $getWebhook = json_decode($request->getContent(), true);

        if ($getWebhook['event_type'] == 'PAYMENT.SALE.COMPLETED') {

            $get_main_subscription = Subscription::where('payment_id', $getWebhook['resource']['billing_agreement_id'])->where('status', 'waiting')->latest()->first();

            // if(count($get_main_subscription) > 0){

            $count_payments = Subscription::where('payment_id', $getWebhook['resource']['billing_agreement_id'])->where('status', 'waiting')->count();

            if ($count_payments > 0 && $count_payments < 2) {
                $update_subscription_history               = Subscription::where('payment_id', $getWebhook['resource']['billing_agreement_id'])->latest()->first();
                $update_subscription_history->user_id      = $get_main_subscription->user_id ?? '';
                $update_subscription_history->plan_id      = $get_main_subscription->plan_id ?? '';
                $update_subscription_history->payment_type = $get_main_subscription->payment_type;
                $update_subscription_history->paid_amount  = $getWebhook['resource']['amount']['total'];
                $update_subscription_history->month        = Carbon::now()->format('F');
                $update_subscription_history->payment_id   = $getWebhook['resource']['billing_agreement_id'];
                $update_subscription_history->status       = $getWebhook['resource']['state'];
                $update_subscription_history->save();
            } else {

                $store_subscription_history               = new Subscription();
                $store_subscription_history->user_id      = $get_main_subscription->user_id ?? '';
                $store_subscription_history->plan_id      = $get_main_subscription->plan_id ?? '';
                $store_subscription_history->payment_type = $get_main_subscription->payment_type;
                $store_subscription_history->paid_amount  = $getWebhook['resource']['amount']['total'];
                $store_subscription_history->month        = Carbon::now()->format('F');
                $store_subscription_history->payment_id   = $getWebhook['resource']['billing_agreement_id'];
                $store_subscription_history->status       = $getWebhook['resource']['state'];
                $store_subscription_history->save();
            }
            // }
            // $this->log('data updated successfully', LOG_DEBUG);
        }

    }
    public function subscribeButtons()
    {
        return view('client.auth.payment_buttons');
    }

    public function storePaymentIntent(Request $request)
    {
        try {
            $validated = $request->validate([
                'plan_id'        => 'required|integer',
                'amount'         => 'required|numeric|min:0',
                'is_plan_change' => 'sometimes|boolean',
            ]);

            // Create a payment intent record
            $paymentIntent = PendingPayment::create([
                'user_id'        => Auth::id(),
                'plan_id'        => $validated['plan_id'],
                'amount'         => $validated['amount'],
                'package_type'   => 'estate package',
                'is_plan_change' => $validated['is_plan_change'] ?? false,
                'token'          => Str::random(40),
                'expires_at'     => now()->addHours(24),
            ]);

            return response()->json([
                'success'       => true,
                'payment_token' => $paymentIntent->token,
                'message'       => 'Payment intent stored successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Error storing payment intent: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error'   => 'Failed to store payment intent',
            ], 500);
        }
    }

    /**
     * Enhanced Affirm confirmation with database-backed payment intent
     */
    public function affirmConfirm(Request $request, AffirmClient $affirm)
    {
        try {
            $checkoutToken = $request->input('checkout_token');
            $paymentToken  = $request->input('payment_token') ?? $request->query('payment_token');

            Log::info('Affirm checkout confirmed', [
                'payment_token'      => $paymentToken,
                'has_checkout_token' => ! empty($checkoutToken),
            ]);

            if (! $checkoutToken) {
                return response()->json([
                    'success' => false,
                    'error'   => 'No checkout token provided',
                ], 400);
            }

            // Retrieve payment intent from database
            $paymentIntent = PendingPayment::where('token', $paymentToken)
                ->where('expires_at', '>', now())
                ->first();

            if (! $paymentIntent) {
                return response()->json([
                    'success' => false,
                    'error'   => 'Invalid or expired payment session',
                ], 400);
            }

            $orderId = (string) Str::ulid();

            // Authorize the payment
            $authResponse = $affirm->authorize($checkoutToken, $orderId);

            if ($authResponse->successful()) {
                $authData      = $authResponse->json();
                $transactionId = $authData['id'];

                // Update payment intent with transaction ID
                $paymentIntent->update([
                    'transaction_id' => $transactionId,
                    'order_id'       => $orderId,
                    'status'         => 'authorized',
                ]);

                Log::info('Affirm payment authorized', [
                    'transaction_id'    => $transactionId,
                    'order_id'          => $orderId,
                    'payment_intent_id' => $paymentIntent->id,
                ]);

                // Capture payment
                $amountInCents = (int) ($paymentIntent->amount * 100);

                $captureResponse = $affirm->capture($transactionId, $amountInCents, null, null, $orderId);

                if ($captureResponse->successful()) {
                    $captureData = $captureResponse->json();

                    // Mark payment as completed
                    $paymentIntent->update([
                        'status'        => 'captured',
                        'captured_at'   => now(),
                        'response_data' => json_encode($captureData),
                    ]);

                    // Update user subscription
                    $this->processSuccessfulPayment($paymentIntent, $captureData);

                    Log::info('Affirm payment completed successfully', [
                        'payment_intent_id' => $paymentIntent->id,
                        'user_id'           => $paymentIntent->user_id,
                    ]);

                                              // Clean up
                    $paymentIntent->delete(); // Remove completed intent

                    return $this->handleSuccessResponse($paymentIntent);

                } else {
                    // Handle capture failure
                    $paymentIntent->update([
                        'status'         => 'capture_failed',
                        'error_response' => $captureResponse->body(),
                    ]);

                    Log::error('Affirm capture failed', [
                        'payment_intent_id' => $paymentIntent->id,
                        'response'          => $captureResponse->body(),
                    ]);

                    return $this->handleCaptureFailure($paymentIntent);
                }

            } else {
                // Authorization failed
                $paymentIntent->update([
                    'status'         => 'authorization_failed',
                    'error_response' => $authResponse->body(),
                ]);

                Log::error('Affirm authorization failed', [
                    'payment_intent_id' => $paymentIntent->id,
                    'response'          => $authResponse->body(),
                ]);

                return response()->json([
                    'success' => false,
                    'error'   => 'Payment authorization failed',
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Affirm confirmation error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'error'   => 'Payment processing error',
            ], 500);
        }
    }

    /**
     * Process successful payment and update user subscription
     */
    private function processSuccessfulPayment($paymentIntent, $affirmData)
    {
        return DB::transaction(function () use ($paymentIntent, $affirmData) {
            // Update user
            $user = User::find($paymentIntent->user_id);
            $user->update([
                'is_paid'    => 1,
                'package_id' => $paymentIntent->plan_id,
            ]);

            // Create subscription record
            $subscription               = new Subscription();
            $subscription->user_id      = $paymentIntent->user_id;
            $subscription->plan_id      = $paymentIntent->plan_id;
            $subscription->payment_type = 'affirm';
            $subscription->month        = now()->format('F');
            $subscription->payment_id   = $affirmData['id'] ?? null;
            $subscription->status       = 'paid';
            $subscription->paid_amount  = $paymentIntent->amount;
            $subscription->save();

            return $subscription;
        });
    }

    /**
     * Handle successful payment response
     */
    private function handleSuccessResponse($paymentIntent)
    {
        $user_id = $paymentIntent->user_id;
        $user    = User::find($user_id);
        if ($user) {
            Auth::loginUsingId($user_id);
        } else {
            return redirect('/client/dashboard')->with('error', 'Invalid user ID.');
        }
        $redirectUrl = $paymentIntent->is_plan_change
        ? '/client/csetting'
        : '/client/onboarding';

        if (request()->expectsJson()) {
            return response()->json([
                'success'        => true,
                'message'        => 'Payment completed successfully',
                'transaction_id' => $paymentIntent->transaction_id,
                'redirect_url'   => $redirectUrl,
            ]);
        }

        return redirect($redirectUrl)->with('success', 'Payment completed successfully!');
    }

    /**
     * Handle capture failure
     */
    private function handleCaptureFailure($paymentIntent)
    {
        // if (request()->expectsJson() && r) {
        //     return response()->json([
        //         'success'        => false,
        //         'error'          => 'Payment was authorized but capture failed. Please contact support.',
        //         'transaction_id' => $paymentIntent->transaction_id,
        //         'payment_token'  => $paymentIntent->token,
        //     ], 500);
        // }
        $user_id = $paymentIntent->user_id;
        if (isset($user_id) && $user_id) {
            Auth::loginUsingId($user_id);
        }
        $encodedUserId = base64_encode($user_id);
        $planId        = base64_encode($paymentIntent->plan_id);

        return redirect("/client/package/{$encodedUserId}?show_modal={$planId}")
            ->withErrors([
                'payment_error' => 'Payment was authorized but not completed. Please contact support.',
            ])
            ->with('payment_token', $paymentIntent->token);
    }

    /**
     * Retrieve payment intent for frontend
     */
    public function getPaymentIntent($token)
    {
        try {
            $paymentIntent = PendingPayment::where('token', $token)
                ->where('user_id', Auth::id())
                ->where('expires_at', '>', now())
                ->firstOrFail();

            return response()->json([
                'success'      => true,
                'plan_id'      => $paymentIntent->plan_id,
                'amount'       => $paymentIntent->amount,
                'package_type' => $paymentIntent->package_type,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error'   => 'Invalid payment session',
            ], 404);
        }
    }

    /**
     * Manual capture endpoint for failed captures
     */
    public function affirmCapture(Request $request, AffirmClient $affirm)
    {
        try {
            $paymentToken  = $request->input('payment_token');
            $transactionId = $request->input('transaction_id');

            if (! $paymentToken && ! $transactionId) {
                return response()->json([
                    'success' => false,
                    'error'   => 'Payment token or transaction ID required',
                ], 400);
            }

            // Find payment intent
            $paymentIntent = null;
            if ($paymentToken) {
                $paymentIntent = PendingPayment::where('token', $paymentToken)
                    ->where('status', 'authorized')
                    ->first();
            } elseif ($transactionId) {
                $paymentIntent = PendingPayment::where('transaction_id', $transactionId)
                    ->where('status', 'authorized')
                    ->first();
            }

            if (! $paymentIntent) {
                return response()->json([
                    'success' => false,
                    'error'   => 'No authorized payment found',
                ], 404);
            }

            $amountInCents   = (int) ($paymentIntent->amount * 100);
            $captureResponse = $affirm->capture(
                $paymentIntent->transaction_id,
                $amountInCents,
                null,
                null,
                $paymentIntent->order_id
            );

            if ($captureResponse->successful()) {
                $captureData = $captureResponse->json();

                $paymentIntent->update([
                    'status'        => 'captured',
                    'captured_at'   => now(),
                    'response_data' => json_encode($captureData),
                ]);

                $this->processSuccessfulPayment($paymentIntent, $captureData);
                $paymentIntent->delete();

                return response()->json([
                    'success'      => true,
                    'message'      => 'Payment captured successfully',
                    'redirect_url' => $paymentIntent->is_plan_change ? '/client/csetting' : '/client/onboarding',
                ]);

            } else {
                Log::error('Manual Affirm capture failed', [
                    'payment_intent_id' => $paymentIntent->id,
                    'response'          => $captureResponse->body(),
                ]);

                return response()->json([
                    'success' => false,
                    'error'   => 'Capture failed: ' . $captureResponse->body(),
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Manual capture error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error'   => 'Capture error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle payment cancellation
     */
    public function affirmCancel(Request $request)
    {
        try {
            Log::info('Affirm payment cancellation callback received', [
                'request_data' => $request->all(),
                'user_id'      => Auth::id(),
                'query_params' => $request->query(),
            ]);

            // Get user ID from query parameters (passed in the cancel URL)
            if (isset($request->payment_token) && $request->payment_token) {
                $userId = PendingPayment::where('token', $request->payment_token)->first()->user_id;

            }

            Log::info('Affirm payment cancellation callback received', [
                'user_id' => $userId,
            ]);
            //   check auth status
            if (! Auth::check()) {
                // login with user id
                Auth::loginUsingId($userId);
            }

            // Since this is a callback from Affirm, we don't have the payment token
            // We need to find and clean up the most recent pending payment for this user
            $recentPayment = PendingPayment::where('user_id', $userId)
                ->where('expires_at', '>', now())
                ->orderBy('created_at', 'desc')
                ->first();

            if ($recentPayment) {
                Log::info('Cleaning up cancelled payment intent', [
                    'payment_intent_id' => $recentPayment->id,
                    'user_id'           => $userId,
                ]);

                // Mark as cancelled and delete
                $recentPayment->update(['status' => 'cancelled']);
                $recentPayment->delete();
            }

            // Also clean up any expired intents
            $expiredCount = PendingPayment::where('user_id', $userId)
                ->where('expires_at', '<', now())
                ->delete();

            Log::info('Affirm cancellation processed', [
                'user_id'                => $userId,
                'cleaned_recent_payment' => $recentPayment ? $recentPayment->id : null,
                'cleaned_expired_count'  => $expiredCount,
            ]);

                                                                    // Get plan information from the cancelled payment
            $planId = $recentPayment ? $recentPayment->plan_id : 1; // Default to plan 1 if no recent payment found

            // Redirect back to package page with cancel parameter and promotional email
            $encodedUserId = base64_encode($userId);
            
            // Get promotional email from request (passed from frontend)
            $promotionalEmail = $request->input('promotional_email') ?? '';
            
            // Get box ID from request (passed from frontend)
            $boxId = $request->input('box') ?? "box-{$planId}";

            // Redirect back to package page with cancel parameter, email, and box ID
            return redirect("/client/package/{$encodedUserId}?cancel={$planId}&email=" . urlencode($promotionalEmail) . "&box={$boxId}")
                ->with('info', 'Affirm payment was cancelled. You can try again or choose a different payment option.');

        } catch (\Exception $e) {
            Log::error('Error processing Affirm cancellation: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            // Fallback redirect even if something goes wrong
            $userId = base64_decode($request->query('user_id'));

            $userId        = $userId ?? (Auth::check() ? Auth::id() : null);
            $encodedUserId = base64_encode($userId);
            if ($userId) {
                return redirect('/client/package/' . $encodedUserId)->with('info', 'Payment was cancelled.');
            }

            return redirect('/')->with('info', 'Payment was cancelled.');
        }
    }

    /**
     * Clean up expired payment intents (can be called via scheduler)
     */
    public function cleanupExpiredIntents()
    {
        try {
            $deleted = PendingPayment::where('expires_at', '<', now())->delete();
            Log::info('Cleaned up expired payment intents', ['count' => $deleted]);
            return $deleted;
        } catch (\Exception $e) {
            Log::error('Error cleaning up expired intents: ' . $e->getMessage());
            return 0;
        }
    }
}
