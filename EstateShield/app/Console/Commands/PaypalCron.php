<?php

namespace App\Console\Commands;

use App\Models\Installment;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaypalCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'paypal:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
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

        return Command::SUCCESS;
    }
}
