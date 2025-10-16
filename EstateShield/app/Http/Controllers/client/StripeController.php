<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Installment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;

class StripeController extends Controller
{
    public function PackageRegister($id,$price,$package,$package_id){

        $amount=base64_decode($price)."00";

        // $stripe = new StripeClient('sk_test_51NziBhDLolHVKq7oiuAM6zVTwxeERDbzPSiv0Zn85ckyZJ6hLm81ztJDYlbdMlprfbX20KnagMiBWSRWnk01qFBO007EEnYNOZ');
        $stripe = new StripeClient('sk_test_51IUAOxDEynyFfDVQhYFIP5tHNuSiXgPQiyVTVy0VzF1JpUNPBGGOrxR3GG3s6pPbOvkTAg8GsapV876tI1nCmfML00xDnOZ4WM');

        if(base64_decode($package_id) == '1' || base64_decode($package_id) == '2'){

            $checkout_session = $stripe->checkout->sessions->create([
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => base64_decode($package),
                        ],
                        'unit_amount' => $amount,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => url('/client/payment/success/'.$id.'/'.$package_id),
                'cancel_url' => url('/client/payment/failed/'.$id),
            ]);
            return redirect()->to($checkout_session->url);
        }else{
            $getPackege=Plan::where('id',base64_decode($package_id))->first();
            $priceID = $getPackege->price_id;


            $checkout_session = $stripe->checkout->sessions->create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price' => $priceID,
                    'quantity' => 1, // Set the quantity to 1 for a standard subscription
                ]],
                'mode' => 'subscription',
                'success_url' => url('/client/payment/success/'.$id.'/'.$package_id.'?session_id={CHECKOUT_SESSION_ID}'),
                'cancel_url' => url('/client/payment/failed/'.$id),
            ]);
            return redirect()->to($checkout_session->url);
        }


    }



    public function paymentSuccess($id,$package_id){
        if(base64_decode($package_id) == '1' || base64_decode($package_id) == '2'){

            $update_user=User::where('id',base64_decode($id))->first();
            $update_user->is_paid="1";
            $update_user->package_id=base64_decode($package_id);
            $update_user->save();

            $store_subscription_details=new Subscription();
            $store_subscription_details->user_id=base64_decode($id);
            $store_subscription_details->plan_id=base64_decode($package_id);
            $store_subscription_details->payment_type='full';
            $store_subscription_details->month=now()->format('F');
            $store_subscription_details->status='paid';
            $store_subscription_details->save();
        }else{
            $stripe = new StripeClient('sk_test_51IUAOxDEynyFfDVQhYFIP5tHNuSiXgPQiyVTVy0VzF1JpUNPBGGOrxR3GG3s6pPbOvkTAg8GsapV876tI1nCmfML00xDnOZ4WM');
            $session = $stripe->checkout->sessions->retrieve(request()->session_id);
            // dd($session);

            $update_user=User::where('id',base64_decode($id))->first();
            $update_user->is_paid="1";
            $update_user->package_id=base64_decode($package_id);
            $update_user->save();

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
            $store_installment_details->stripe_cus_id=$session->customer;
            $store_installment_details->stripe_sub_id=$session->subscription;
            $store_installment_details->stripe_amount_total=number_format(($session->amount_total /100), 2, '.', ' ');
            $store_installment_details->stripe_inv_id=$session->invoice;
            $store_installment_details->stripe_payment_status=$session->payment_status;
            $store_installment_details->stripe_created_date=Carbon::createFromTimestamp($session->created);
            $store_installment_details->stripe_expired_date=Carbon::createFromTimestamp($session->expires_at);
            if(base64_decode($package_id) == '3' || base64_decode($package_id) == '5'){
                $store_installment_details->last_installment_date=Carbon::now()->addMonths(5);
                $j=6;
            }elseif(base64_decode($package_id) == '4' || base64_decode($package_id) == '6'){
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
                $store_installment_details->stripe_cus_id=$session->customer;
                $store_installment_details->stripe_sub_id=$session->subscription;
                $store_installment_details->stripe_payment_status="unpaid";
                $store_installment_details->stripe_amount_total=number_format(($session->amount_total /100), 2, '.', ' ');
                if(base64_decode($package_id) == '3' || base64_decode($package_id) == '5'){
                    $store_installment_details->last_installment_date=Carbon::now()->addMonths(5);
                }elseif(base64_decode($package_id) == '4' || base64_decode($package_id) == '6'){
                    $store_installment_details->last_installment_date=Carbon::now()->addMonths(11);
                }
                $store_installment_details->save();


            }

        }


        return redirect()->route('login')->withErrors(['register_user' => 'Payment Done Successfully!']);
    }
    public function paymentFailed($id){
        return redirect('/client/package/'.$id)->withErrors(['failed_payment' => 'payment not done']);
    }

    // public function PackageRegisterInstallment($id,$package_id){

    //     // $amount=base64_decode($price)."00";

    //     $priceID = 'price_1O9MtpDEynyFfDVQYJw47png';
    //     $stripe = new StripeClient('sk_test_51IUAOxDEynyFfDVQhYFIP5tHNuSiXgPQiyVTVy0VzF1JpUNPBGGOrxR3GG3s6pPbOvkTAg8GsapV876tI1nCmfML00xDnOZ4WM');

    //         $checkout_session = $stripe->checkout->sessions->create([
    //             'payment_method_types' => ['card'],
    //             'line_items' => [[
    //                 'price' => $priceID,
    //                 'quantity' => 1, // Set the quantity to 1 for a standard subscription
    //             ]],
    //             'mode' => 'subscription',
    //             'success_url' => url('/client/payment/installment/success/'.$id.'/'.$package_id.'?session_id={CHECKOUT_SESSION_ID}'),
    //             'cancel_url' => url('/client/payment/failed/'.$id),
    //         ]);

    //         // dd($checkout_session->id);
    //         return redirect($checkout_session->url);
    // }
    // public function InstallmentSuccess($id,$package_id){
    //     // dd(request()->session_id);
    //     $stripe = new StripeClient('sk_test_51IUAOxDEynyFfDVQhYFIP5tHNuSiXgPQiyVTVy0VzF1JpUNPBGGOrxR3GG3s6pPbOvkTAg8GsapV876tI1nCmfML00xDnOZ4WM');
    //     $session = $stripe->checkout->sessions->retrieve(request()->session_id);
    //     // dd($session);

    //     $update_user=User::where('id',base64_decode($id))->first();
    //     $update_user->is_paid="1";
    //     $update_user->package_id=base64_decode($package_id);
    //     $update_user->save();

    //     $store_subscription_details=new Subscription();
    //     $store_subscription_details->user_id=base64_decode($id);
    //     $store_subscription_details->plan_id=base64_decode($package_id);
    //     $store_subscription_details->payment_type='Installment';
    //     $store_subscription_details->month=now()->format('F');
    //     $store_subscription_details->status='paid';
    //     $store_subscription_details->save();

    //     if(base64_decode($package_id) == '4'){

    //         $store_installment_details=new Installment();
    //         $store_installment_details->system_sub_id=$store_subscription_details->id;
    //         $store_installment_details->payment_schedule_date=Carbon::now();
    //         $store_installment_details->payment_month=Carbon::now()->format('F');
    //         $store_installment_details->installment_type="";
    //         $store_installment_details->stripe_cus_id=$session->customer;
    //         $store_installment_details->stripe_sub_id=$session->subscription;
    //         $store_installment_details->stripe_amount_total=number_format(($session->amount_total /100), 2, '.', ' ');
    //         $store_installment_details->stripe_inv_id=$session->invoice;
    //         $store_installment_details->stripe_payment_status=$session->payment_status;
    //         $store_installment_details->stripe_created_date=Carbon::createFromTimestamp($session->created);
    //         $store_installment_details->stripe_expired_date=Carbon::createFromTimestamp($session->expires_at);
    //         $store_installment_details->last_installment_date=Carbon::now()->addMonths(5);
    //         $store_installment_details->save();

    //         $i=1;
    //         for($i; $i<6; $i++){

    //             $store_installment_details=new Installment();
    //             $store_installment_details->system_sub_id=$store_subscription_details->id;
    //             $store_installment_details->payment_schedule_date=Carbon::now()->addMonths($i);
    //             $store_installment_details->payment_month=Carbon::now()->addMonths($i)->format('F');
    //             $store_installment_details->installment_type="";
    //             $store_installment_details->stripe_cus_id=$session->customer;
    //             $store_installment_details->stripe_sub_id=$session->subscription;
    //             $store_installment_details->stripe_payment_status="unpaid";
    //             $store_installment_details->stripe_amount_total=number_format(($session->amount_total /100), 2, '.', ' ');
    //             $store_installment_details->last_installment_date=Carbon::now()->addMonths(5);
    //             $store_installment_details->save();


    //         }
    //     }

    // }

    public function subscriptionWebhook(Request $request){
        $getWebhook = json_decode($request->getContent(), true);
        $get_installment_payment=Installment::where('stripe_cus_id',$getWebhook['data']['object']['customer'])->where('stripe_sub_id',$getWebhook['data']['object']['id'])->where('payment_month',Carbon::createFromTimestamp($getWebhook['created'])->format('F'))->first();

        if($getWebhook['type'] == 'customer.subscription.updated'){
            $subscription_id=$getWebhook['data']['object']['id'];
            $customer_id=$getWebhook['data']['object']['customer'];
            $payment_status=$getWebhook['data']['object']['status'];
            $payment_invoice=$getWebhook['data']['object']['latest_invoice'];
            $payment_date=Carbon::createFromTimestamp($getWebhook['created'])->format('Y-m-d h:i:s');
            $payment_month=Carbon::createFromTimestamp($getWebhook['created'])->format('F');
            $update_payment_status = Installment::where('stripe_cus_id',$customer_id)->where('stripe_sub_id',$subscription_id)->where('payment_month',$payment_month)->first();
            $update_payment_status->stripe_payment_status=($payment_status == 'active') ? 'paid' : 'unpaid';
            $update_payment_status->stripe_inv_id=$payment_invoice ?? '';
            $update_payment_status->stripe_created_date=$payment_date ?? '';
            $update_payment_status->save();
            if(Carbon::createFromTimestamp($getWebhook['created'])->format('Y-m-d') == Carbon::parse($get_installment_payment->last_installment_date)->format('Y-m-d')){
                $stripe = new \Stripe\StripeClient('sk_test_51IUAOxDEynyFfDVQhYFIP5tHNuSiXgPQiyVTVy0VzF1JpUNPBGGOrxR3GG3s6pPbOvkTAg8GsapV876tI1nCmfML00xDnOZ4WM');
                $stripe->subscriptions->cancel(
                    $subscription_id,
                []
                );

            }
            return response()->json(['message'=>'Status updated successfully'],200);

        }else{
            return response()->json(['message'=>'Something went wrong'],500);
        }

    }

}
