<?php

namespace App\Http\Controllers\Agent\Payment;

use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;
use Stripe\Customer;
use Stripe\SetupIntent;
use Stripe\PaymentMethod;

class StripePaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }

    /**
     * Create a new Stripe Customer (if not already created)
     * @throws ApiErrorException
     */
    public function createCustomer(Request $request)
    {
        $user = auth()->user();

        if (!$user->stripe_customer_id) {
            $customer = Customer::create([
                'name' => $user->name,
                'email' => $user->email,
            ]);

            $user->stripe_customer_id = $customer->id;
            $user->save();

            Log::info('Stripe customer created', ['customer_id' => $customer->id]);
        }

        return response()->json([
            'success' => true,
            'customer_id' => $user->stripe_customer_id
        ]);
    }

    /**
     * Create a SetupIntent to prepare saving a card
     * @throws ApiErrorException
     */
    public function createSetupIntent(Request $request)
    {
        $user = auth()->user();
        if (!$user->stripe_customer_id) {
            $this->createCustomer($request);
        }

        $stripe_customer_id = User::find($user->id)->stripe_customer_id ?? null;

        $intent = SetupIntent::create([
            'customer' => $stripe_customer_id,
        ]);

        return response()->json([
            'client_secret' => $intent->client_secret
        ]);
    }

    /**
     * Save the card/payment method to Stripe
     */
    public function saveCard(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string'
        ]);

        try {
            $this->saveStripeCardInfo($request);

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Payment method information save successfully.');
            Log::info('Successfully save the payment method information', ['update' => 'success' ?? '']);

            return response()->json($response);
        } catch (\Exception $e) {
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to save the payment method information. Please try again later.');
            Log::info('The system is unable to save the payment method information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    public function getSavedCard($customerId)
    {
        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            // Get payment methods of type card for this customer
            $paymentMethods = \Stripe\PaymentMethod::all([
                'customer' => $customerId,
                'type' => 'card',
            ]);

            if (count($paymentMethods->data) > 0) {
                $card = $paymentMethods->data[0]->card;

                return response()->json([
                    'success' => true,
                    'brand' => $card->brand,
                    'last4' => $card->last4,
                    'exp_month' => $card->exp_month,
                    'exp_year' => $card->exp_year,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No saved card found for this customer.',
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }


    /**
     * @throws ApiErrorException
     */
    public function saveStripeCardInfo($request)
    {
        $user = auth()->user();

        // Attach the method to the customer
        $paymentMethod = PaymentMethod::retrieve($request->payment_method);
        $paymentMethod->attach(['customer' => $user->stripe_customer_id]);

        // Optionally make it default
        Customer::update($user->stripe_customer_id, [
            'invoice_settings' => [
                'default_payment_method' => $request->payment_method,
            ]
        ]);

        // Get payment methods of type card for this customer
        $paymentMethods = PaymentMethod::all([
            'customer' => $user->stripe_customer_id,
            'type' => 'card',
        ]);

        if (count($paymentMethods->data) > 0) {
            $card = $paymentMethods->data[0]->card;

            $details = [
                'brand' => $card->brand,
                'last4' => $card->last4,
                'exp_month' => $card->exp_month,
                'exp_year' => $card->exp_year,
            ];

            if ($paymentMethodInfo = \App\Models\PaymentMethod::where('added_by', auth()->user()->id)->where('method', 'Stripe')->first())
                $paymentMethodInfoSave = $paymentMethodInfo;
            else
                $paymentMethodInfoSave = new \App\Models\PaymentMethod;

            $paymentMethodInfoSave->method = 'Stripe';
            $paymentMethodInfoSave->details = json_encode($details) ?? null;
            $paymentMethodInfoSave->added_by = auth()->user()?->id ?? null;
            $paymentMethodInfoSave->save();

            return $paymentMethodInfoSave;
        }
        return null;
    }
}
