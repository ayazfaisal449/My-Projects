<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Installment;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Stripe\StripeClient;

class StripeInstallmentController extends Controller
{
    public function InstallmentRegister($id,$package_id){

        // $amount=base64_decode($price)."00";

        $priceID = 'price_1O9MtpDEynyFfDVQYJw47png';
        $stripe = new StripeClient('sk_test_51IUAOxDEynyFfDVQhYFIP5tHNuSiXgPQiyVTVy0VzF1JpUNPBGGOrxR3GG3s6pPbOvkTAg8GsapV876tI1nCmfML00xDnOZ4WM');

            $checkout_session = $stripe->checkout->sessions->create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price' => $priceID,
                    'quantity' => 1, // Set the quantity to 1 for a standard subscription
                ]],
                'mode' => 'subscription',
                'success_url' => url('/client/payment/installment/success/'.$id.'/'.$package_id.'?session_id={CHECKOUT_SESSION_ID}'),
                'cancel_url' => url('/client/payment/installment/failed/'.$id),
            ]);

            // dd($checkout_session->id);
            return redirect($checkout_session->url);
    }
    public function InstallmentSuccess($id,$package_id){
        // dd(request()->session_id);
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

        if(base64_decode($package_id) == '4'){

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
                $store_installment_details->last_installment_date=Carbon::now()->addMonths(5);
                $store_installment_details->save();

                $i=1;
            for($i; $i<6; $i++){

                $store_installment_details=new Installment();
                $store_installment_details->system_sub_id=$store_subscription_details->id;
                $store_installment_details->payment_schedule_date=Carbon::now()->addMonths($i);
                $store_installment_details->payment_month=Carbon::now()->addMonths($i)->format('F');
                $store_installment_details->installment_type="";
                $store_installment_details->stripe_cus_id=$session->customer;
                $store_installment_details->stripe_sub_id=$session->subscription;
                $store_installment_details->stripe_payment_status="unpaid";
                $store_installment_details->stripe_amount_total=number_format(($session->amount_total /100), 2, '.', ' ');
                $store_installment_details->last_installment_date=Carbon::now()->addMonths(5);
                $store_installment_details->save();


            }
        }
        return redirect('/client/package/'.$id)->withErrors(['failed_payment' => 'payment not done']);


    }
    public function paymentInstallmentFailed($id){
        return redirect('/client/package/'.$id)->withErrors(['failed_payment' => 'payment not done']);
    }

}
