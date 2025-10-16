<?php

namespace App\Http\Controllers\Agent\Payment;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\PromoCode;
use App\Helpers\FileUpload;
use Illuminate\Http\Request;
use App\Models\PaymentHistory;
use App\Helpers\ResponseMessage;
use App\Models\PlacementPricing;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalController extends Controller
{
    private function deleteAttachmentsFromSession()
    {
        $formData = session('paypal_order_data');

        if (isset($formData['attachments']) && is_array($formData['attachments'])) {
            foreach ($formData['attachments'] as $fileName) {
                // Use your FileUpload helper
                FileUpload::FileDelete($fileName, 'order-images');
            }
        }
    }

    public function createPayment(Request $request): JsonResponse
    {
        try {
            $data = $request->except(['attachments']);
            if ($request->hasFile('attachments')) {
                $attachments = [];
                foreach ($request->file('attachments') as $key => $image) {
                    $attachments[$key] = FileUpload::FileUpload($image, "order-images");
                }
                $data['attachments'] = $attachments;
                // Store all form data in session temporarily
                session(['paypal_order_data' => $data]);
            } else {
                // Store all form data in session temporarily
                session(['paypal_order_data' => $data]);
            }

            // Prepare order amount and info
            $placementPricing = PlacementPricing::find(Crypt::decrypt($request->no_of_signs));
            $promo_code = PromoCode::where('title', $request->promo_code ?? '')->first();

            $now = Carbon::now();
            $isPromoValid = false;
            if ($promo_code) {
                $start = Carbon::parse($promo_code->start_date);
                $end   = Carbon::parse($promo_code->end_date);
                $isPromoValid = $now->between($start, $end, true);
            }

            $promoCodeAmount = $isPromoValid ? (int) ($promo_code->amount ?? 0) : 0;
            
            // Handle dynamic pricing
            $basePrice = (int) ($placementPricing->total_cost ?? 0);
            $additionalCost = (float) ($request->additional_cost ?? 0);
            $totalPrice = $basePrice + $additionalCost;
            $totalAmount = $totalPrice - $promoCodeAmount;
            $paymentDescription = 'Order payment of a Corner Sign';

            // Create PayPal order
            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $paypalToken = $provider->getAccessToken();

            $response = $provider->createOrder([
                "intent" => "CAPTURE",
                "purchase_units" => [
                    [
                        "amount" => [
                            "currency_code" => "USD",
                            "value" => number_format($totalAmount, 2, '.', '')
                        ],
                        "description" => $paymentDescription
                    ]
                ],
                "application_context" => [
                    "return_url" => route('paypal.success'),
                    "cancel_url" => route('paypal.cancel'),
                ]
            ]);

            //  Redirect user to PayPal approval page
            if (isset($response['id']) && $response['id'] != null) {
                foreach ($response['links'] as $link) {
                    if ($link['rel'] === 'approve') {
                        session(['paypal_order_id' => $response['id']]);
                        $responseMessage = ResponseMessage::ResponseNotifySuccess(
                            'Success!',
                            'Preparing PayPal payment — please wait...'
                        );
                        return response()->json(['status' => true,'redirect_url' => $link['href'], 'message'=> $responseMessage]);
                    }
                }
            }

            $response = ResponseMessage::ResponseNotifyError('Error!', 'Unable to create PayPal order.');
            return response()->json(['status' => false, 'show_btn' => false, 'message' => $response]);
        } catch (\Exception $e) {
            $this->deleteAttachmentsFromSession();
            session()->forget(['paypal_order_data', 'paypal_order_id']);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'Unable to create PayPal order. '.$e->getMessage());
             return response()->json(['status' => false, 'show_btn' => true, 'message' => $response]);
        }
    }

    public function success(Request $request)
    {
        try {
            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $provider->getAccessToken();

            $response = $provider->capturePaymentOrder($request['token']);

            if (isset($response['status']) && $response['status'] == 'COMPLETED') {
                // Retrieve the session data (your full form)
                $formData = session('paypal_order_data');
                $paypalOrderId = session('paypal_order_id');

                if (!$formData) {
                    return redirect()->route('agent.orders',['tab'=>'all-orders'])->with('paypal_message', 'Order data not found in session.');
                }

                DB::beginTransaction();
                // === existing order save logic ===
                $signs_location = [];
                if (isset($formData['signs_value'])) 
                {
                    foreach ($formData['signs_value'] as $key => $signValue) {
                        if ($formData['signs_value'][$key] !== null) {
                            $signs_location[$key] = [
                                'address' => $formData['signs_value'][$key],
                                'lat' => $formData['signs_value_lat'][$key],
                                'lng' => $formData['signs_value_lng'][$key],
                            ];
                        }
                    }
                }

                $placementPricing = PlacementPricing::find(Crypt::decrypt($formData['no_of_signs']));
                $promo_code = PromoCode::where('title', $formData['promo_code'] ?? '')->first();

                $now = Carbon::now();
                $isPromoValid = false;
                if ($promo_code) {
                    $start = Carbon::parse($promo_code->start_date);
                    $end   = Carbon::parse($promo_code->end_date);
                    $isPromoValid = $now->between($start, $end, true);
                }

                $promoCodeAmount = $isPromoValid ? (int) ($promo_code->amount ?? 0) : 0;

                $orderCount = Order::count() ?? 0;
                $orderNumber = 'ID-' . str_pad($orderCount + 1, 3, '0', STR_PAD_LEFT);
                $start = $placementPricing->no_of_signs_start ?? 0;
                $end   = $placementPricing->no_of_signs_end ?? 0;
                $noSign = $start . '-' . $end;

                // Handle dynamic pricing
                $basePrice = (int) ($placementPricing->total_cost ?? 0);
                $additionalCost = (float) ($formData['additional_cost'] ?? 0);
                $totalPrice = $basePrice + $additionalCost;
                $totalAmount = $totalPrice - $promoCodeAmount;

                // Save Payment History
                $paymentHistory = new PaymentHistory();
                $paymentHistory->payment_id = $paypalOrderId;
                $paymentHistory->payment_method = 'PayPal';
                $paymentHistory->save();

                // Save Order
                $newOrder = new Order();
                $newOrder->order_id = $orderNumber;
                $newOrder->open_house_address = $formData['open_house_address'];
                $newOrder->open_house_address_lat_long = json_encode([
                    'lat' => $formData['open_house_address_lat'],
                    'lng' => $formData['open_house_address_lng'],
                ]);
                $newOrder->open_house_address_date = $formData['open_house_address_date'];
                $newOrder->open_house_address_time = $formData['open_house_address_time'];
                $newOrder->open_house_address_sign_placement_time = $formData['open_house_address_sign_placement_time'];
                $newOrder->signs_pick_up_address_from_agent = $formData['signs_pick_up_address_from_agent'];
                $newOrder->signs_pick_up_address_from_agent_lat_long = json_encode([
                    'lat' => $formData['signs_pick_up_address_from_agent_lat'],
                    'lng' => $formData['signs_pick_up_address_from_agent_lng'],
                ]);
                $newOrder->signs_pick_up_address_from_agent_date = $formData['signs_pick_up_address_from_agent_date'];
                $newOrder->signs_pick_up_address_from_agent_time = $formData['signs_pick_up_address_from_agent_time'];
                $newOrder->signs_drop_off_address_to_agent = $formData['signs_drop_off_address_to_agent'];
                $newOrder->signs_drop_off_address_to_agent_lat_long = json_encode([
                    'lat' => $formData['signs_drop_off_address_to_agent_lat'],
                    'lng' => $formData['signs_drop_off_address_to_agent_lng'],
                ]);
                $newOrder->signs_drop_off_address_to_agent_date                    = $formData['signs_drop_off_address_to_agent_date'];
                $newOrder->signs_drop_off_address_to_agent_time                    = $formData['signs_drop_off_address_to_agent_time'];
                $newOrder->signs_drop_off_address_to_agent_same_as_pick_up_address = $formData['signs_drop_off_address_to_agent_same_as_pick_up_address'] ?? 'No';
                $newOrder->placement_pricing_id = $placementPricing->id ?? null;
                $newOrder->no_of_signs = $noSign;
                $newOrder->charges = $totalAmount;
                $newOrder->original_amount = $placementPricing->total_cost ?? null;
                $newOrder->promo_code_id = $isPromoValid ? ($promo_code->id ?? null) : null;
                $newOrder->promo_code_amount = $isPromoValid ? ($promo_code->amount ?? null) : null;
                
                // Dynamic pricing fields
                $newOrder->agent_requested_sign_count = (int) ($formData['agent_requested_sign_count'] ?? 0);
                $newOrder->additional_sign_count = (int) ($formData['additional_sign_count'] ?? 0);
                $newOrder->additional_cost = (float) ($formData['additional_cost'] ?? 0);
                $newOrder->total_calculated_price = (float) ($formData['total_calculated_price'] ?? $totalPrice);
                $newOrder->signs_location = json_encode($signs_location);
                if (isset($formData['attachments']) && is_array($formData['attachments'])) {
                    $newOrder->attachments = json_encode($formData['attachments']);
                } else {
                    $newOrder->attachments = json_encode([]);
                }
                $newOrder->added_by = auth()->id();
                $newOrder->instructions = $formData['instructions'] ?? '';
                $newOrder->save();

                $paymentHistory->order_id = $newOrder->id;
                $paymentHistory->save();

                DB::commit();

                // Clear session
                session()->forget(['paypal_order_data', 'paypal_order_id']);

                return redirect()->route('agent.orders',['tab'=>'all-orders'])->with('paypal_success', 'Payment successful!');
            }

            return redirect()->route('paypal.cancel')->with('paypal_message', 'Payment failed.');
        } catch (Exception $e) {
            DB::rollBack();
            $this->deleteAttachmentsFromSession();
            session()->forget(['paypal_order_data', 'paypal_order_id']);
            
            Log::error('PayPal Success Error', ['error' => $e->getMessage()]);
            return redirect()->route('paypal.cancel')->with('paypal_message', 'Something went wrong.');
        }
    }

    public function cancel()
    {
        $this->deleteAttachmentsFromSession();
        session()->forget(['paypal_order_data', 'paypal_order_id']);
        return redirect()->route('agent.orders',['tab'=>'all-orders'])->with('paypal_message', 'You canceled the PayPal transaction.');
    }
}
