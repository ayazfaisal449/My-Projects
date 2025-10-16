<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\EstateGuardSubHistory;
use App\Models\EstateGuardSubscription;
use App\Models\Installment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\TrustMaximizerSubscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Facades\PayPal;
use Srmklive\PayPal\Services\PayPal as PayPalClient;


class PaypalController extends Controller
{
    public function createPayment($id,$price,$package,$package_id)
    {

        if(request()->has('change_plan')){

            if(isset(request()->change_plan) && base64_decode($package_id) == '1' || base64_decode($package_id) == '2'){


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
                    curl_setopt($ch, CURLOPT_URL, env('PAYPAL_URL').'/v1/oauth2/token');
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
                    curl_setopt($ch, CURLOPT_URL, env('PAYPAL_URL')."/v2/payments/captures/$transactionId/refund");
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
                    curl_setopt($ch, CURLOPT_URL, env('PAYPAL_URL').'/v1/oauth2/token');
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
                    curl_setopt($ch, CURLOPT_URL, env('PAYPAL_URL')."/v2/payments/captures/$transactionId/refund");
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
                }elseif(base64_decode($package_id) == '4' || base64_decode($package_id) == '6'){
                    $amount = $price / 12;
                }else{
                    $amount = $price;
                }
            }



        }else{

                $decoded_price=base64_decode($price);

                if(base64_decode($package_id) == '3' || base64_decode($package_id) == '5'){
                    $amount = $decoded_price / 6;
                }elseif(base64_decode($package_id) == '4' || base64_decode($package_id) == '6'){
                    $amount = $decoded_price / 12;
                }else{
                    $amount = $decoded_price;
                }
        }
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
        if(base64_decode($package_id) == '1' || base64_decode($package_id) == '2'){
            // dd(session('coupon_discount'),$package);
            if(base64_decode($package_id) == '1'){

                $amount = basicPlan()->amount;
            }elseif(base64_decode($package_id) == '2'){
                $amount = premiumPlan()->amount;
            }
            if(session()->has('coupon_discount')){
                $amount = (int) $amount - (int) session('coupon_discount');
            }else{
                $amount = (int) $amount;
            }
            if($package == base64_encode('full')){


                $response = $provider->createOrder([
                    "intent" => "CAPTURE",
                    "application_context" => [
                        "return_url" => url('/client/payment/success/'.$id.'/'.$package_id.'/'.$package),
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


            }elseif($package == base64_encode('one_month')){

                $get_plan=Plan::where('id',base64_decode($package_id))->first();
                $get_user=User::where('id',base64_decode($id))->first();
                $plan_name=$get_plan->name;
                $plan_details=$get_plan->details;
                // dd($plan_name);
                // $startDate = Carbon::now('America/New_York')->addMonth(1)->format('Y-m-d');
                $startDate = Carbon::now('America/Puerto_Rico')->addMinutes(10)->format('Y-m-d\TH:i:s\Z');

                $response = $provider->addProduct($plan_name, 'plan description', 'SERVICE', 'SOFTWARE')
                    ->addMonthlyPlan($plan_name,$plan_name, $amount, 1)
                    ->setReturnAndCancelUrl(url('/client/payment/success/'.$id.'/'.$package_id.'/'.$package), url('/client/payment/failed/'.$id))
                    ->setupSubscription($get_user->full_name, $get_user->email, $startDate);

            }elseif($package == base64_encode('six_month')){

                $get_plan=Plan::where('id',base64_decode($package_id))->first();
                $get_user=User::where('id',base64_decode($id))->first();
                $plan_name=$get_plan->name;
                $plan_details=$get_plan->details;
                $amount_collect = $amount * 1.10 / 6;
                $amount = round($amount_collect ,2);
                $amount = number_format($amount, 2, '.', '');

                // $startDate = Carbon::now('America/New_York')->addMonth(1)->format('Y-m-d');
                $startDate = Carbon::now('America/Puerto_Rico')->addMinutes(10)->format('Y-m-d\TH:i:s\Z');


                $response = $provider->addSetupFee($amount)->addProduct($plan_name, 'plan description', 'SERVICE', 'SOFTWARE')
                    ->addMonthlyPlan($plan_name,$plan_name, $amount, 5)
                    ->setReturnAndCancelUrl(url('/client/payment/success/'.$id.'/'.$package_id.'/'.$package), url('/client/payment/failed/'.$id))
                    ->setupSubscription($get_user->full_name, $get_user->email, $startDate);

            }elseif($package == base64_encode('twelve_month')){

                $get_plan=Plan::where('id',base64_decode($package_id))->first();
                $get_user=User::where('id',base64_decode($id))->first();
                $plan_name=$get_plan->name;
                $plan_details=$get_plan->details;
                $amount_collect = $amount * 1.25 / 12;
                $amount = round($amount_collect ,2);
                $amount = number_format($amount, 2, '.', '');
                // $startDate = Carbon::now('America/New_York')->addMonth(1)->format('Y-m-d');
                $startDate = Carbon::now('America/Puerto_Rico')->addMinutes(10)->format('Y-m-d\TH:i:s\Z');


                $response = $provider->addSetupFee($amount)->addProduct($plan_name, 'plan description', 'SERVICE', 'SOFTWARE')
                    ->addMonthlyPlan($plan_name,$plan_name, $amount, 11)
                    ->setReturnAndCancelUrl(url('/client/payment/success/'.$id.'/'.$package_id.'/'.$package), url('/client/payment/failed/'.$id))
                    ->setupSubscription($get_user->full_name, $get_user->email, $startDate);

            }elseif($package == base64_encode('twenty_four_month')){

                $get_plan=Plan::where('id',base64_decode($package_id))->first();
                $get_user=User::where('id',base64_decode($id))->first();
                $plan_name=$get_plan->name;
                $plan_details=$get_plan->details;
                $amount_collect = $amount * 1.30 / 24;
                $amount = round($amount_collect ,2);
                $amount = number_format($amount, 2, '.', '');
                // dd($amount);
                // $startDate = Carbon::now('America/New_York')->addMonth(1)->format('Y-m-d');
                $startDate = Carbon::now('America/Puerto_Rico')->addMinutes(10)->format('Y-m-d\TH:i:s\Z');

                $response = $provider->addSetupFee($amount) // Ensure 2 decimal formatting
                ->addProduct($plan_name, 'plan description', 'SERVICE', 'SOFTWARE')
                ->addMonthlyPlan($plan_name, $plan_name, $amount, 23)

                ->setReturnAndCancelUrl(
                    url('/client/payment/success/'.$id.'/'.$package_id.'/'.$package),
                    url('/client/payment/failed/'.$id)
                )
                ->setupSubscription($get_user->full_name, $get_user->email, $startDate);

            }else{
                return redirect()->back()->with('error', 'Invalid Plan');
            }



        }elseif(base64_decode($package_id) == '7'){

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
        }elseif(base64_decode($package_id) == '8'){
            $get_plan=Plan::where('id',base64_decode($package_id))->first();
            $get_user=User::where('id',$id)->first();
            $plan_name=$get_plan->name;
            $plan_details=$get_plan->details;
            $amount = (float) $price;
            $amount = number_format($amount,2,'.','');
            // $startDate = Carbon::now('America/New_York')->addMonth()->format('Y-m-d');
            $startDate = Carbon::now('America/Puerto_Rico')->addDay()->format('Y-m-d\TH:i:s\Z');

            $response = $provider->addSetupFee($amount)->addProduct($plan_name, $plan_details, 'SERVICE', 'SOFTWARE')
                ->addMonthlyPlan($plan_name, $plan_name, $amount)
                ->setReturnAndCancelUrl(url('/client/payment/success/'.$id.'/'.$package_id.'/'.$package), url('/client/payment/failed/'.$id))
                ->setupSubscription($get_user->full_name, $get_user->email, $startDate);
                // dd($response);

        }elseif(base64_decode($package_id) == '9'){
            $get_plan=Plan::where('id',base64_decode($package_id))->first();
            $get_user=User::where('id',$id)->first();
            $plan_name=$get_plan->name;
            $plan_details=$get_plan->details;
            $amount = (float) $price;
            $amount = number_format($amount,2,'.','');
            // $startDate = Carbon::now('America/Puerto_Rico')->addMonth(12)->format('Y-m-d');
            $startDate = Carbon::now('America/Puerto_Rico')->addDay()->format('Y-m-d\TH:i:s\Z');
            $response = $provider->addSetupFee($amount)->addProduct($plan_name, $plan_details, 'SERVICE', 'SOFTWARE')
                ->addAnnualPlan($plan_name, $plan_name, $amount)
                ->setReturnAndCancelUrl(url('/client/payment/success/'.$id.'/'.$package_id.'/'.$package), url('/client/payment/failed/'.$id))
                ->setupSubscription($get_user->full_name, $get_user->email, $startDate);
        }else{
            $get_plan=Plan::where('id',base64_decode($package_id))->first();
            $get_user=User::where('id',base64_decode($id))->first();
            $plan_name=$get_plan->name ?? 'unknown';
            // $startDate = Carbon::now('America/New_York')->addMonth()->format('Y-m-d');
            $startDate = Carbon::now('America/Puerto_Rico')->addMinutes(10)->format('Y-m-d\TH:i:s\Z');


            $response = $provider->addSetupFee($amount)->addProduct($plan_name, $plan_name, 'SERVICE', 'SOFTWARE')
                ->addMonthlyPlan($plan_name, $plan_name, $amount)
                ->setReturnAndCancelUrl(url('/client/payment/success/'.$id.'/'.$package_id.'/'.$package), url('/client/payment/failed/'.$id))
                ->setupSubscription($get_user->full_name ?? 'john doe', $get_user->email  ?? 'johndoe@example.com', $startDate);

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
            return redirect()->to('/client/payment/success/'.$id.'/'.$package_id.'/'.$package)->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }

    public function executePayment(Request $request,$id,$package_id,$package)
    {
        // dd("hello");
        // dd($request,base64_decode($package_id),base64_decode($id));
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();


        if(base64_decode($package_id) == '1' || base64_decode($package_id) == '2'){
            if(base64_decode($package) == 'six_month'){
                $payment_type = '1/6';
            }elseif(base64_decode($package) == 'twelve_month'){
                $payment_type = '1/12';
            }elseif(base64_decode($package) == 'twenty_four_month'){
                $payment_type = '1/24';
            }else{
                $payment_type = '1/1';
            }
            if(base64_decode($package) == "full" && base64_decode($package) !== "one_month"){

                $response = $provider->capturePaymentOrder($request['token']);

                // dd($response,$request['token']);
                if (isset($response['status']) && $response['status'] == 'COMPLETED') {

                    // dd($response);
                    $update_user=User::where('id',base64_decode($id))->first();
                    $update_user->is_paid="1";
                    $update_user->package_id=base64_decode($package_id);
                    $update_user->save();

                    $delete_subscription=Subscription::where('user_id',base64_decode($id))->first();
                    if(!empty($delete_subscription)){

                        $check_installment=Installment::where('system_sub_id',$delete_subscription->id)->where('stripe_payment_status','unpaid')->get();
                        if(!empty($check_installment[0])){
                            if(isset(Auth::user()->Subscription->Installment[0])){
                                $provider = new PayPalClient;
                                $provider->setApiCredentials(config('paypal'));
                                $paypalToken = $provider->getAccessToken();

                                $get_subscription_id=Auth::user()->Subscription->Installment[0]->stripe_sub_id;
                                $get_transaction_ids=Installment::where('stripe_sub_id',$get_subscription_id)->where('payment_id','!=',null)->get();
                                foreach($get_transaction_ids as $get_transaction_ids_keys=>$get_transaction_ids_values){
                                    // Set up cURL options for refund
                                    $ch = curl_init();
                                    curl_setopt($ch, CURLOPT_URL, env('PAYPAL_URL')."/v2/payments/captures/$get_transaction_ids_values->payment_id/refund");
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                                    curl_setopt($ch, CURLOPT_POST, 1);
                                    curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
                                    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                                        'Content-Type: application/json',
                                        'Authorization: Bearer ' . $paypalToken['access_token']
                                    ));

                                // Execute cURL to process refund
                                $response = curl_exec($ch);
                                curl_close($ch);
                                }
                                // dd($get_transaction_ids);

                            }
                            $response = $provider->cancelSubscription($check_installment[0]->stripe_sub_id, 'payment plan changed');
                            Installment::where('system_sub_id',$delete_subscription->id)->delete();
                        }
                        $delete_subscription->delete();
                    }

                    $store_subscription_details=new Subscription();
                    $store_subscription_details->user_id=base64_decode($id);
                    $store_subscription_details->plan_id=base64_decode($package_id);
                    $store_subscription_details->payment_type='full';
                    $store_subscription_details->month=now()->format('F');
                    $store_subscription_details->payment_id=(isset($response['purchase_units'][0]['payments']['captures'][0]['id']) ? $response['purchase_units'][0]['payments']['captures'][0]['id'] : '');
                    $store_subscription_details->status='paid';
                    $store_subscription_details->save();

                    return redirect()->route('login')->with('info', 'Transaction complete.');
                }else{

                }
            }elseif(base64_decode($package) == "one_month"){


                $subscription_id=request()->subscription_id;
                $update_user=User::where('id',base64_decode($id))->first();
                $update_user->is_paid="1";
                $update_user->package_id=base64_decode($package_id);
                $update_user->save();
                $store_subscription_details=new Subscription();
                $store_subscription_details->user_id=base64_decode($id);
                $store_subscription_details->plan_id=base64_decode($package_id);
                $store_subscription_details->payment_type=$payment_type;
                $store_subscription_details->month=now()->format('F');
                $store_subscription_details->payment_id=$subscription_id;
                $store_subscription_details->status='paid';
                $store_subscription_details->save();
                return redirect()->to('/client/onboarding')->with('info', 'Transaction complete.');

            }elseif(base64_decode($package) == "six_month"){

                $subscription_id=request()->subscription_id;
                $update_user=User::where('id',base64_decode($id))->first();
                $update_user->is_paid="1";
                $update_user->package_id=base64_decode($package_id);
                $update_user->save();
                $store_subscription_details=new Subscription();
                $store_subscription_details->user_id=base64_decode($id);
                $store_subscription_details->plan_id=base64_decode($package_id);
                $store_subscription_details->payment_type=$payment_type;
                $store_subscription_details->month=now()->format('F');
                $store_subscription_details->payment_id=$subscription_id;
                $store_subscription_details->status='paid';
                $store_subscription_details->save();
                return redirect()->to('/client/onboarding')->with('info', 'Transaction complete.');

            }elseif(base64_decode($package) == "twelve_month"){

                $subscription_id=request()->subscription_id;
                $update_user=User::where('id',base64_decode($id))->first();
                $update_user->is_paid="1";
                $update_user->package_id=base64_decode($package_id);
                $update_user->save();
                $store_subscription_details=new Subscription();
                $store_subscription_details->user_id=base64_decode($id);
                $store_subscription_details->plan_id=base64_decode($package_id);
                $store_subscription_details->payment_type=$payment_type;
                $store_subscription_details->month=now()->format('F');
                $store_subscription_details->payment_id=$subscription_id;
                $store_subscription_details->status='paid';
                $store_subscription_details->save();
                return redirect()->to('/client/onboarding')->with('info', 'Transaction complete.');

            }elseif(base64_decode($package) == "twenty_four_month"){

                $subscription_id=request()->subscription_id;
                $update_user=User::where('id',base64_decode($id))->first();
                $update_user->is_paid="1";
                $update_user->package_id=base64_decode($package_id);
                $update_user->save();
                $store_subscription_details=new Subscription();
                $store_subscription_details->user_id=base64_decode($id);
                $store_subscription_details->plan_id=base64_decode($package_id);
                $store_subscription_details->payment_type=$payment_type;
                $store_subscription_details->month=now()->format('F');
                $store_subscription_details->payment_id=$subscription_id;
                $store_subscription_details->status='paid';
                $store_subscription_details->save();
                return redirect()->to('/client/onboarding')->with('info', 'Transaction complete.');

            }


        }elseif(base64_decode($package_id) == '7' ){

            $response = $provider->capturePaymentOrder($request['token']);
            if (isset($response['status']) && $response['status'] == 'COMPLETED') {
                $update_user=User::where('id',base64_decode($id))->first();

                $store_subscription_details=new TrustMaximizerSubscription();
                $store_subscription_details->user_id=base64_decode($id);
                $store_subscription_details->plan_id=base64_decode($package_id);
                $store_subscription_details->payment_type='full';
                $store_subscription_details->payment_id=(isset($response['purchase_units'][0]['payments']['captures'][0]['id']) ? $response['purchase_units'][0]['payments']['captures'][0]['id'] : '');
                // $store_subscription_details->status='paid';
                $store_subscription_details->save();
                return redirect()->to('client/csetting')->with('info', 'Transaction complete.');
            }else{
                return redirect()->to('client/csetting')->with('error', $response['message'] ?? 'Something went wrong.');
            }

        }elseif(base64_decode($package_id) == '8'){
            $subscription_id=request()->subscription_id;

            // $plan=Plan::where('id',base64_decode($package_id))->first();
            $store_subscription_details=new EstateGuardSubscription();
            $store_subscription_details->user_id=Auth::user()->id;
            $store_subscription_details->plan_id=base64_decode($package_id);
            $store_subscription_details->payment_type='monthly';
            $store_subscription_details->paypal_sub_id=$subscription_id;
            $store_subscription_details->status='active';
            $store_subscription_details->save();
            return redirect()->to('client/csetting')->with('info', 'Transaction complete.');


        }elseif(base64_decode($package_id) == '9'){
            $subscription_id=request()->subscription_id;
            $plan=Plan::where('id',base64_decode($package_id))->first();
            $store_subscription_details=new EstateGuardSubscription();
            $store_subscription_details->user_id=Auth::user()->id;
            $store_subscription_details->plan_id=base64_decode($package_id);
            $store_subscription_details->payment_type='yearly';
            $store_subscription_details->paypal_sub_id=$subscription_id;
            // $store_subscription_details->status='paid';
            $store_subscription_details->save();
            return redirect()->to('client/csetting')->with('info', 'Transaction complete.');


        }elseif(base64_decode($package_id) !== '1' && base64_decode($package_id) !== '2' && base64_decode($package_id) !== '7' && base64_decode($package_id) !== '8' && base64_decode($package_id) !== '9'){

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
                $check_installment=Installment::where('system_sub_id',$delete_subscription->id)->get();
                if(!empty($check_installment[0])){
                    if(isset(Auth::user()->Subscription->Installment[0])){
                        $provider = new PayPalClient;
                        $provider->setApiCredentials(config('paypal'));
                        $paypalToken = $provider->getAccessToken();

                        $get_subscription_id=Auth::user()->Subscription->Installment[0]->stripe_sub_id;
                        $get_transaction_ids=Installment::where('stripe_sub_id',$get_subscription_id)->where('payment_id','!=',null)->get();
                        foreach($get_transaction_ids as $get_transaction_ids_keys=>$get_transaction_ids_values){
                            // Set up cURL options for refund
                            $ch = curl_init();
                            curl_setopt($ch, CURLOPT_URL, env('PAYPAL_URL')."/v2/payments/captures/$get_transaction_ids_values->payment_id/refund");
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                            curl_setopt($ch, CURLOPT_POST, 1);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
                            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                                'Content-Type: application/json',
                                'Authorization: Bearer ' . $paypalToken['access_token']
                            ));

                        // Execute cURL to process refund
                        $response = curl_exec($ch);
                        curl_close($ch);
                        }
                        // dd($get_transaction_ids);

                    }
                    $response = $provider->cancelSubscription($check_installment[0]->stripe_sub_id, 'payment plan changed');
                    Installment::where('system_sub_id',$delete_subscription->id)->delete();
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

    public function EstateGuardSubscriptionWebhook(Request $request){
        $getWebhook = json_decode($request->getContent(), true);
        // Log::info($getWebhook);
        // dd($getWebhook['resource']['billing_agreement_id']);

        if($getWebhook['event_type'] == 'PAYMENT.SALE.COMPLETED'){
            $get_subscription=EstateGuardSubscription::where('paypal_sub_id',$getWebhook['resource']['billing_agreement_id'])->first();
            $get_main_subscription = Subscription::where('payment_id',$getWebhook['resource']['billing_agreement_id'])->latest()->first();
            if(!empty($get_subscription)){

                $subscription_id=$getWebhook['resource']['billing_agreement_id'];
                $payment_id=$getWebhook['resource']['id'];
                $amount=$getWebhook['resource']['amount']['total'];

                $payment_status=$getWebhook['resource']['state'];
                $payment_date=$getWebhook['create_time'];

                $store_sub_history =new EstateGuardSubHistory();
                $store_sub_history->sub_id=$get_subscription->id ?? '';
                $store_sub_history->transaction_id=$payment_id ?? '';
                $store_sub_history->amount=$amount ?? '';
                $store_sub_history->payment_status=$payment_status ?? '';
                $store_sub_history->payment_date=$payment_date ?? '';
                $store_sub_history->save();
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

            $subscription = $provider->listSubscriptionTransactions($get_payments_installments_values->stripe_sub_id,'2023-01-21T07:50:20.940Z', now());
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
        return response()->json(['data'=>"data refresh successfully"]);
        // return back()->with("info",'Refresh successfully');
            // dd($subscription['transactions'][0]['id'],$subscription['transactions']);
    }

    public function mainSubscription(Request $request){

        $update_user=User::where('id',$request->user_id)->first();
        $update_user->is_paid="1";
        $update_user->package_id=($request->packege == 'will') ? '1' : '2';
        $update_user->save();

        $store_subscription_details=new Subscription();
        $store_subscription_details->user_id=$request->user_id;
        $store_subscription_details->plan_id=($request->packege == 'will') ? '1' : '2';
        $store_subscription_details->payment_type='full';
        $store_subscription_details->month=now()->format('F');
        $store_subscription_details->payment_id=$request->payment_id;
        $store_subscription_details->status='paid';
        $store_subscription_details->save();

        return response()->json(['success' =>'subscription added successfully']);
    }
    public function TrustMaximizerSubscription(Request $request){

        $store_subscription_details=new TrustMaximizerSubscription();
        $store_subscription_details->user_id=$request->user_id;
        $store_subscription_details->plan_id='7';
        $store_subscription_details->payment_type='full';
        $store_subscription_details->payment_id=$request->payment_id;
        // $store_subscription_details->status='paid';
        $store_subscription_details->save();

        return response()->json(['success' =>'subscription added successfully']);
    }

    public function getMainCouponDetails($code,$type){
        $get_coupon_details=Coupon::where('coupon_code',$code)->where('package',$type)->where('status','active')->first();

        if(!empty($get_coupon_details)){

            session(['coupon_discount' => $get_coupon_details->flat_amount]);
            return response()->json(['success' =>'congrats! you got the discount of $'.$get_coupon_details->flat_amount,'coupon_amount' =>$get_coupon_details->amount,'coupon_type'=>$get_coupon_details->type]);
        }else{
            return response()->json(['error' =>'No coupon code found against this']);
        }
    }
    public function ResetDiscountSession(){


        if(session()->has('coupon_discount')){
            session()->forget('coupon_discount');
            return response()->json(['success' =>'Coupon reset ']);
        }else{
            return response()->json(['error' =>'no session available']);
        }
    }


}
