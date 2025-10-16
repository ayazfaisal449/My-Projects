<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Installment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;


class PaypalController extends Controller
{
    public function createPayment($id,$price,$package,$package_id)
    {
        if(request()->has('change_plan')){

            if(isset(request()->change_plan) && base64_decode($package_id) == '1' || base64_decode($package_id) == '2'){
                if(Auth::user()->Plan->id !== 1 && Auth::user()->Plan->id !== 2){

                    // $subscriptionId=Auth::user()->Subscription->Installment[0]->stripe_sub_id;
                    $get_installments=Installment::where('system_sub_id',Auth::user()->Subscription->id)->where('stripe_payment_status','paid')->get();
                    $clientId = env('PAYPAL_SANDBOX_CLIENT_ID');
                    $clientSecret = env('PAYPAL_SANDBOX_CLIENT_SECRET');
                    // Get access token
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, 'https://api.sandbox.paypal.com/v1/oauth2/token');
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
                    curl_setopt($ch, CURLOPT_USERPWD, $clientId . ':' . $clientSecret);

                    $result = curl_exec($ch);
                    curl_close($ch);

                    $accessToken = json_decode($result, true)['access_token'];


                    if(!empty($get_installments)){

                        foreach($get_installments as $get_installments_keys=>$get_installments_values){
                            $paymentId = $get_installments_values->payment_id;

                            // Refund payment
                            $ch = curl_init();
                            curl_setopt($ch, CURLOPT_URL, "https://api.sandbox.paypal.com/v2/payments/captures/$paymentId/refund");
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                            curl_setopt($ch, CURLOPT_POST, 1);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
                            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                                'Content-Type: application/json',
                                'Authorization: Bearer ' . $accessToken
                            ));

                            // Execute cURL to process refund
                            $refundResult = curl_exec($ch);

                            curl_close($ch);
                        }
                    }

                    $amount=base64_decode($price);
                }else{

                    $amount=base64_decode($price);
                    if(isset(Auth::user()->Subscription->payment_id)){


                        $transactionId = Auth::user()->Subscription->payment_id;
                        // $transactionId = "487420820M037470S";
                        $clientId = env('PAYPAL_SANDBOX_CLIENT_ID');
                        $clientSecret = env('PAYPAL_SANDBOX_CLIENT_SECRET');

                        // Set up API credentials
                        $apiCredentials = base64_encode("$clientId:$clientSecret");

                        // Set up cURL options
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, 'https://api.sandbox.paypal.com/v1/oauth2/token');
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
                        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Basic ' . $apiCredentials));

                        // Execute cURL to get access token
                        $response = curl_exec($ch);
                        curl_close($ch);

                        $accessToken = json_decode($response)->access_token;

                        // Set up cURL options for refund
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, "https://api.sandbox.paypal.com/v2/payments/captures/$transactionId/refund");
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
                        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                            'Content-Type: application/json',
                            'Authorization: Bearer ' . $accessToken
                        ));

                        // Execute cURL to process refund
                        $response = curl_exec($ch);
                        curl_close($ch);
                    }
                }


            }elseif(base64_decode($package_id) == '3' || base64_decode($package_id) == '5'){


                if(isset(Auth::user()->Subscription->Installment[0])){


                    $provider = new PayPalClient;
                    $provider->setApiCredentials(config('paypal'));
                    $paypalToken = $provider->getAccessToken();

                    $subscriptionId = Auth::user()->Subscription->Installment[0]->stripe_sub_id;
                    $response = $provider->showSubscriptionDetails($subscriptionId);

                    $cycleExecutions = $response['billing_info']['cycle_executions'];


                    $completedCyclesCount = 0;
                    foreach ($cycleExecutions as $execution) {
                        if ($execution['tenure_type'] === 'REGULAR' && $execution['cycles_completed'] > 0) {
                            $completedCyclesCount += $execution['cycles_completed'];
                        }
                    }

                    $existing_plan_monthly=Auth::user()->Plan->amount / Auth::user()->Plan->payment_months;
                    $existing_plan_payments=$existing_plan_monthly * ($completedCyclesCount + 1);
                    $remaining_price=base64_decode($price);
                    $remaining_months= 5 - $completedCyclesCount;

                    if($remaining_months > 0){
                        $final_amount=((int) base64_decode($price) - $existing_plan_payments) / $remaining_months;
                        $amount=$final_amount;
                    }elseif($remaining_months == 0){
                        $remaining_months = 1;
                        $final_amount=((int) base64_decode($price) - $existing_plan_payments) / $remaining_months;
                        $amount=$final_amount;
                    }elseif($remaining_months < 0){
                        $get_subscription_ids=Installment::where('stripe_sub_id',$subscriptionId)->get();

                        $clientId = env('PAYPAL_SANDBOX_CLIENT_ID');
                        $clientSecret = env('PAYPAL_SANDBOX_CLIENT_SECRET');

                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, 'https://api.sandbox.paypal.com/v1/oauth2/token');
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
                        curl_setopt($ch, CURLOPT_USERPWD, $clientId . ':' . $clientSecret);

                        $result = curl_exec($ch);
                        curl_close($ch);

                        $accessToken = json_decode($result, true)['access_token'];




                        if (!empty($get_subscription_ids)) {
                            foreach ($get_subscription_ids as $get_subscription_ids_keys=>$get_subscription_ids_values) {
                                $paymentId = $get_subscription_ids_values->payment_id;

                                // Refund payment
                                $ch = curl_init();
                                curl_setopt($ch, CURLOPT_URL, "https://api.sandbox.paypal.com/v2/payments/captures/{$paymentId}/refund");
                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                                curl_setopt($ch, CURLOPT_POST, 1);
                                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                                    'Authorization: Bearer ' . $accessToken,
                                ]);

                                $refundResult = json_decode(curl_exec($ch), true);
                                curl_close($ch);

                            }
                        }
                        $update_user=User::where('id',Auth::user()->id)->first();
                        $update_user->is_paid="1";
                        $update_user->package_id=base64_decode($package_id);
                        $update_user->save();

                        return back()->with('info','Process done successfully');
                        // $final_amount=$amount ;

                        // dd($amount,$remaining_months,$completedCyclesCount, base64_decode($price),Auth::user()->Plan->amount,$existing_plan_monthly,$existing_plan_payments);
                    }

                        // $amount = $final_amount;




                }else{
                    if(isset(Auth::user()->Subscription->payment_id)){


                        $transactionId = Auth::user()->Subscription->payment_id;
                        // $transactionId = "487420820M037470S";
                        $clientId = env('PAYPAL_SANDBOX_CLIENT_ID');
                        $clientSecret = env('PAYPAL_SANDBOX_CLIENT_SECRET');

                        // Set up API credentials
                        $apiCredentials = base64_encode("$clientId:$clientSecret");

                        // Set up cURL options
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, 'https://api.sandbox.paypal.com/v1/oauth2/token');
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
                        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Basic ' . $apiCredentials));

                        // Execute cURL to get access token
                        $response = curl_exec($ch);
                        curl_close($ch);

                        $accessToken = json_decode($response)->access_token;

                        // Set up cURL options for refund
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, "https://api.sandbox.paypal.com/v2/payments/captures/$transactionId/refund");
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
                        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                            'Content-Type: application/json',
                            'Authorization: Bearer ' . $accessToken
                        ));

                        // Execute cURL to process refund
                        $response = curl_exec($ch);
                        curl_close($ch);
                    }
                    $price=base64_decode($price);
                    if(base64_decode($package_id) == '3' || base64_decode($package_id) == '5'){
                        $amount = $price / 6;
                    }else{
                        $amount = $price / 12;
                    }
                }

            }elseif(base64_decode($package_id) == '4' || base64_decode($package_id) == '6'){

                // $amount=base64_decode($price);
                if(isset(Auth::user()->Subscription->Installment[0])){


                    $provider = new PayPalClient;
                    $provider->setApiCredentials(config('paypal'));
                    $paypalToken = $provider->getAccessToken();
                    $subscriptionId = Auth::user()->Subscription->Installment[0]->stripe_sub_id;
                    $response = $provider->showSubscriptionDetails($subscriptionId);
                    // $subscriptionDetails=json_decode($response);
                    // dd($response);
                    $cycleExecutions = $response['billing_info']['cycle_executions'];

                    // Count the number of completed cycles (payments)
                    $completedCyclesCount = 0;
                    foreach ($cycleExecutions as $execution) {
                        if ($execution['tenure_type'] === 'REGULAR' && $execution['cycles_completed'] > 0) {
                            $completedCyclesCount += $execution['cycles_completed'];
                        }
                    }
                    // dd($completedCyclesCount);
                    $existing_plan_monthly=Auth::user()->Plan->amount / Auth::user()->Plan->payment_months;
                    $existing_plan_payments=$existing_plan_monthly * ($completedCyclesCount + 1);
                    $remaining_price=base64_decode($price);
                    $remaining_months= 11 - $completedCyclesCount;
                    $amount = ((int) base64_decode($price)- $existing_plan_payments) / $remaining_months;

                    // dd($amount);

                }else{
                    if(isset(Auth::user()->Subscription->payment_id)){


                        $transactionId = Auth::user()->Subscription->payment_id;
                        // $transactionId = "487420820M037470S";
                        $clientId = env('PAYPAL_SANDBOX_CLIENT_ID');
                        $clientSecret = env('PAYPAL_SANDBOX_CLIENT_SECRET');

                        // Set up API credentials
                        $apiCredentials = base64_encode("$clientId:$clientSecret");

                        // Set up cURL options
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, 'https://api.sandbox.paypal.com/v1/oauth2/token');
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
                        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Basic ' . $apiCredentials));

                        // Execute cURL to get access token
                        $response = curl_exec($ch);
                        curl_close($ch);

                        $accessToken = json_decode($response)->access_token;

                        // Set up cURL options for refund
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, "https://api.sandbox.paypal.com/v2/payments/captures/$transactionId/refund");
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
                        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                            'Content-Type: application/json',
                            'Authorization: Bearer ' . $accessToken
                        ));

                        // Execute cURL to process refund
                        $response = curl_exec($ch);
                        curl_close($ch);
                    }
                    $price=base64_decode($price);
                    if(base64_decode($package_id) == '4' || base64_decode($package_id) == '6'){
                        $amount = $price / 6;
                    }else{
                        $amount = $price / 12;
                    }

                }

            }else{


                $price=base64_decode($price);
                if(base64_decode($package_id) == '3' || base64_decode($package_id) == '5'){
                    $amount = $price / 6;
                }else{
                    $amount = $price / 12;
                }

            }
        }else{

                $price=base64_decode($price);
                if(base64_decode($package_id) == '3' || base64_decode($package_id) == '5'){
                    $amount = $price / 6;
                }elseif(base64_decode($package_id) == '4' || base64_decode($package_id) == '6'){
                    $amount = $price / 12;
                }else{
                    $amount = $price;
                }
        }
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
        if(base64_decode($package_id) == '1' || base64_decode($package_id) == '2'){
            $response = $provider->createOrder([
                "intent" => "CAPTURE",
                "application_context" => [
                    "return_url" => url('/client/payment/success/'.$id.'/'.$package_id),
                    "cancel_url" => url('/client/payment/failed/'.$id),
                ],
                "purchase_units" => [
                    [
                        "amount" => [
                            "currency_code" => "USD",
                            "value" => $amount,
                            "breakdown" => [
                                "item_total" => [
                                    "currency_code" => "USD",
                                    "value" => $amount,
                                ],
                            ],
                        ],
                        "items" => [
                            [
                                "name" => base64_decode($package),
                                "description" => "Product Description",
                                "quantity" => 1,
                                "unit_amount" => [
                                    "currency_code" => "USD",
                                    "value" => $amount,
                                ],
                            ],
                        ],
                    ],
                ],

            ]);


        }else{
            $get_plan=Plan::where('id',base64_decode($package_id))->first();
            $get_user=User::where('id',base64_decode($id))->first();
            $plan_name=$get_plan->name;
            $plan_details=$get_plan->details;
            $startDate = Carbon::now('America/New_York')->addMonth()->format('Y-m-d');

            $response = $provider->addProduct($plan_name, $plan_name, 'SERVICE', 'SOFTWARE')
                ->addMonthlyPlan($plan_name, $plan_name, $amount)
                ->setReturnAndCancelUrl(url('/client/payment/success/'.$id.'/'.$package_id), url('/client/payment/failed/'.$id))
                ->setupSubscription($get_user->full_name, $get_user->email, $startDate);

            // Log::info('PayPal response: ' . json_encode($response));


        }
        Log::info('PayPal response: ' . json_encode($response));

        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }
            return redirect()->to('/client/payment/failed/'.$id)->with('error', 'Something went wrong.');
        } else {
            return redirect()->to('/client/payment/success/'.$id.'/'.$package_id)->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }

    public function executePayment(Request $request,$id,$package_id)
    {
        // dd($request,base64_decode($package_id),base64_decode($id));
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        if(base64_decode($package_id) == '1' || base64_decode($package_id) == '2'){
            $response = $provider->capturePaymentOrder($request['token']);


            dd($response);
            if (isset($response['status']) && $response['status'] == 'COMPLETED') {

                $update_user=User::where('id',base64_decode($id))->first();
                $update_user->is_paid="1";
                $update_user->package_id=base64_decode($package_id);
                $update_user->save();

                $delete_subscription=Subscription::where('user_id',base64_decode($id))->first();
                if(!empty($delete_subscription)){

                    $check_installment=Installment::where('system_sub_id',$delete_subscription->id)->where('stripe_payment_status','unpaid')->get();
                    if(!empty($check_installment[0])){
                        Installment::where('system_sub_id',$delete_subscription->id)->where('stripe_payment_status','unpaid')->delete();
                    }
                    $delete_subscription->delete();
                }

                $store_subscription_details=new Subscription();
                $store_subscription_details->user_id=base64_decode($id);
                $store_subscription_details->plan_id=base64_decode($package_id);
                $store_subscription_details->payment_type='full';
                $store_subscription_details->month=now()->format('F');
                $store_subscription_details->payment_id=$response['purchase_units'][0]['payments']['captures'][0]['id'];
                $store_subscription_details->status='paid';
                $store_subscription_details->save();

            return redirect()->to('/client/onboarding')->with('info', 'Transaction complete.');
            } else {
                return redirect()->route('login')->with('error', $response['message'] ?? 'Something went wrong.');
            }

        }elseif(base64_decode($package_id) !== '1' || base64_decode($package_id) !== '2'){

            $subscription_id=request()->subscription_id;

            // $subscription = $provider->showSubscriptionDetails($subscription_id);

            $plan=Plan::where('id',base64_decode($package_id))->first();
            // dd($subscription_id);
            $update_user=User::where('id',base64_decode($id))->first();
            $update_user->is_paid="1";
            $update_user->package_id=base64_decode($package_id);
            $update_user->save();



            $delete_subscription=Subscription::where('user_id',base64_decode($id))->first();
            if(!empty($delete_subscription)){
                $check_installment=Installment::where('system_sub_id',$delete_subscription->id)->where('stripe_payment_status','unpaid')->get();
                if(!empty($check_installment[0])){

                    $response = $provider->cancelSubscription($check_installment[0]->stripe_sub_id, 'payment plan changed');
                    Installment::where('system_sub_id',$delete_subscription->id)->where('stripe_payment_status','unpaid')->delete();
                }
                $delete_subscription->delete();
            }

            $store_subscription_details=new Subscription();
            $store_subscription_details->user_id=base64_decode($id);
            $store_subscription_details->plan_id=base64_decode($package_id);
            $store_subscription_details->payment_type='Installment';
            $store_subscription_details->month=now()->format('F');
            $store_subscription_details->status='paid';
            $store_subscription_details->save();

            $store_installment_details=new Installment();
            $store_installment_details->system_sub_id=$store_subscription_details->id;
            $store_installment_details->payment_schedule_date=Carbon::now();
            $store_installment_details->payment_month=Carbon::now()->format('F');
            $store_installment_details->installment_type="";
            $store_installment_details->stripe_sub_id=$subscription_id;
            $store_installment_details->stripe_payment_status='paid';
            $store_installment_details->stripe_expired_date=Carbon::now()->addMonths(1);
            if(base64_decode($package_id) == '3' || base64_decode($package_id) == '5'){
                $store_installment_details->stripe_amount_total=number_format(($plan->amount / 6), 2, '.', ' ');
                $store_installment_details->last_installment_date=Carbon::now()->addMonths(5);
                $j=6;
            }elseif(base64_decode($package_id) == '4' || base64_decode($package_id) == '6'){
                $store_installment_details->stripe_amount_total=number_format(($plan->amount / 12), 2, '.', ' ');
                $store_installment_details->last_installment_date=Carbon::now()->addMonths(11);
                $j=12;
            }
            $store_installment_details->save();

            $i=1;
            for($i; $i<$j; $i++){

                $store_installment_details=new Installment();
                $store_installment_details->system_sub_id=$store_subscription_details->id;
                $store_installment_details->payment_schedule_date=Carbon::now()->addMonths($i);
                $store_installment_details->payment_month=Carbon::now()->addMonths($i)->format('F');
                $store_installment_details->installment_type="";

                $store_installment_details->stripe_sub_id=$subscription_id;
                $store_installment_details->stripe_payment_status="unpaid";
                $store_installment_details->stripe_expired_date=Carbon::now()->addMonths($i + 1);

                if(base64_decode($package_id) == '3' || base64_decode($package_id) == '5'){
                    $store_installment_details->stripe_amount_total=number_format(($plan->amount / 6), 2, '.', ' ');
                    $store_installment_details->last_installment_date=Carbon::now()->addMonths(5);
                }elseif(base64_decode($package_id) == '4' || base64_decode($package_id) == '6'){
                    $store_installment_details->stripe_amount_total=number_format(($plan->amount / 12), 2, '.', ' ');
                    $store_installment_details->last_installment_date=Carbon::now()->addMonths(11);
                }
                $store_installment_details->save();


            }

            return redirect()->route('login')->with('info', 'Transaction complete.');

        }else{
            return redirect()->route('login')->with('info', 'Subscription complete.');
        }
    }


    public function paymentFailed($id){
        return redirect('/client/package/'.$id)->withErrors(['failed_payment' => 'payment not done']);
    }

    // public function InstallmentCreate($id,$price,$package,$package_id)
    // {

    //     $amount=base64_decode($price);
    //     $provider = new PayPalClient;
    //     // $provider->setApiCredentials(config('paypal'));
    //     $paypalToken = $provider->getAccessToken();
    //     $response = $provider->addProduct('Demo Product', 'Demo Product', 'SERVICE', 'SOFTWARE')
    //         ->addMonthlyPlan('Demo Plan', 'Demo Plan', 10)
    //         ->setReturnAndCancelUrl(url('/client/payment/installment/success/'.$id.'/'.$package_id), url('/client/payment/failed/'.$id))
    //         ->setupSubscription('John Doe', 'john@example.com', '2023-11-29');
    //         if (isset($response['id']) && $response['id'] != null) {
    //             foreach ($response['links'] as $links) {
    //                 if ($links['rel'] == 'approve') {
    //                     return redirect()->away($links['href']);
    //                 }
    //             }
    //             return redirect()->to('/client/payment/installment/success/'.$id.'/'.$package_id)->with('error', $response['message'] ?? 'Something went wrong.');
    //         } else {
    //             return redirect()->to('/client/payment/failed/'.$id)->with('error', 'Something went wrong.');
    //         }
    //         // dd($id,$price,$package,$package_id,$response);
    // }

    // public function InstallmentSuccess(Request $request,$id,$package_id){
    //     dd($request,$id,$package_id);
    // }

    public function subscriptionWebhook(Request $request){
        $getWebhook = json_decode($request->getContent(), true);

        // dd($getWebhook['resource']['billing_agreement_id']);

        if($getWebhook['event_type'] == 'PAYMENT.SALE.COMPLETED'){
            $get_installment_payment=Installment::where('stripe_sub_id',$getWebhook['resource']['billing_agreement_id'])->where('payment_month',Carbon::createFromTimestamp($getWebhook['resource']['create_time'])->format('F'))->first();
            $subscription_id=$getWebhook['resource']['billing_agreement_id'];
            $payment_id=$getWebhook['resource']['id'];

            $payment_status=$getWebhook['resource']['state'];
            $payment_date=Carbon::createFromTimestamp($getWebhook['resource']['create_time'])->format('Y-m-d h:i:s');
            $payment_month=Carbon::createFromTimestamp($getWebhook['resource']['create_time'])->format('F');
            $update_payment_status = Installment::where('stripe_sub_id',$subscription_id)->where('payment_month',$payment_month)->first();
            $update_payment_status->stripe_payment_status=($payment_status == 'completed') ? 'paid' : 'unpaid';
            $update_payment_status->stripe_inv_id=$payment_invoice ?? '';
            $update_payment_status->stripe_created_date=$payment_date ?? '';
            $update_payment_status->payment_id=$payment_id ?? '';
            $update_payment_status->save();
            if(Carbon::createFromTimestamp($getWebhook['resource']['create_time'])->format('Y-m-d') == Carbon::parse($get_installment_payment->last_installment_date)->format('Y-m-d')){

                $provider = new PayPalClient;
                $provider->setApiCredentials(config('paypal'));
                $provider->getAccessToken();
                $result = $provider->cancelSubscription($subscription_id, 'Installment completed');

            }
            return response()->json(['message'=>'Status updated successfully'],200);

        }else{
            return response()->json(['message'=>'Something went wrong'],500);
        }

    }

    public function paymentTransactionCronJob(){

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $get_payments_installments=Installment::where('payment_schedule_date','<=',now())->get();
        // dd($get_payments_installments);
        foreach($get_payments_installments as $get_payments_installments_keys=>$get_payments_installments_values){

            $subscription = $provider->listSubscriptionTransactions($get_payments_installments_values->stripe_sub_id,'2018-01-21T07:50:20.940Z', now());
            if($subscription['transactions'][0]['status'] == 'CREATED'){
                unset($subscription['transactions'][0]);
            }

            // if(!empty($subscription) && end($subscription['transactions'])['status'] == "COMPLETED"){
            if(!empty($subscription) && head($subscription['transactions'])['status'] == "COMPLETED"){

                // $transaction_time = end($subscription['transactions'])['time'];
                // $transaction_id = end($subscription['transactions'])['id'];
                $transaction_time = head($subscription['transactions'])['time'];
                $transaction_id = head($subscription['transactions'])['id'];
                $get_month=Carbon::parse($transaction_time)->format('m');
                $get_now_month=Carbon::now()->format('m');

                $get_date=Carbon::parse($transaction_time)->format('m/d/Y');
                $get_now_date=Carbon::now()->format('m/d/Y');
                if($get_month == $get_now_month && $get_date <= $get_now_date){

                    $update_installment=Installment::where('id',$get_payments_installments_values->id)->first();
                    $update_installment->stripe_payment_status='paid';
                    $update_installment->payment_id=$transaction_id ?? '';
                    $update_installment->save();

                    // dd($get_now_month);

                }


            }

            // dd($subscription['transactions'][0]['status']);
        }
        return back()->with("info",'Refresh successfully');
            // dd($subscription['transactions'][0]['id'],$subscription['transactions']);
    }


}
