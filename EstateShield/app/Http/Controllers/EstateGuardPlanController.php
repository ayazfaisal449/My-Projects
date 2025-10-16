<?php

namespace App\Http\Controllers;

use App\Models\EstateGuardSubscription;
use App\Models\Plan;
use App\Models\User;
use Carbon\Carbon;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EstateGuardPlanController extends Controller
{

    public function EstateGuardPlanFull($id,$price,$package_id){
        $amount=$price;
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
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
                            "name" => "estate guard one time ",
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
        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }
            return redirect()->to('/client/payment/estate_guard/failed/'.$id)->with('error', 'Something went wrong.');
        } else {
            return redirect()->to('/client/payment/estate_guard/success/'.$id.'/'.$package_id)->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }
    public function Subscription(Request $request){
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
        $get_plan=Plan::where('id',base64_decode($request->package_id))->first();
        $get_user=User::where('id',Auth::user()->id)->first();
        $plan_name=$get_plan->name;
        $amount=$get_plan->amount;
        $plan_details=$get_plan->details;
        $startDate = Carbon::now('America/New_York')->addMonth()->format('Y-m-d');
        $response = $provider->addSetupFee($amount)->addProduct($plan_name, $plan_details, 'SERVICE', 'SOFTWARE')
                ->addMonthlyPlan($plan_name, $plan_name, $amount)
                ->setReturnAndCancelUrl(url('/client/payment/estate_guard/success/'.Auth::user()->id.'/'.$request->package_id), url('/client/payment/estate_guard/failed/'.Auth::user()->id))
                ->setupSubscription($get_user->full_name, $get_user->email, $startDate);
        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }
            return redirect()->to('/client/payment/estate_guard/failed/'.Auth::user()->id)->with('error', 'Something went wrong.');
        } else {
            return redirect()->to('/client/payment/estate_guard/success/'.Auth::user()->id.'/'.$request->package_id)->with('error', $response['message'] ?? 'Something went wrong.');
        }
        dd("hello world");
    }
    public function executePayment(Request $request,$id,$package_id)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($request['token']);
        $plan=Plan::where('id',$package_id)->first();
        dd($response);
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {

            $store_subscription_details=new EstateGuardSubscription();
            $store_subscription_details->user_id=$id;
            $store_subscription_details->plan_id=$package_id;
            $store_subscription_details->payment_type=$plan->plan_type;
            $store_subscription_details->month=now()->format('F');
            $store_subscription_details->payment_id=(isset($response['purchase_units'][0]['payments']['captures'][0]['id']) ? $response['purchase_units'][0]['payments']['captures'][0]['id'] : '');
            $store_subscription_details->status='paid';
            $store_subscription_details->save();
        }
        return redirect('client/csetting')->with('info', 'Transaction complete.');
    }
    public function paymentFailed(){
        return redirect('client/csetting')->withErrors(['failed_payment' => 'payment not done']);
    }
}
