<?php
namespace App\Http\Controllers\APIs\Agent\Order;

use App\Helpers\FileUpload;
use App\Http\Controllers\APIs\BaseController;
use App\Http\Resources\OrdersResource;
use App\Http\Resources\OrdersReviewResource;
use App\Http\Resources\SignsValuesResource;
use App\Http\Resources\TimesResource;
use App\Models\ChatTicket;
use App\Models\Order;
use App\Models\OrderRequest;
use App\Models\PaymentHistory;
use App\Models\PaymentMethod;
use App\Models\PlacementPricing;
use App\Models\PromoCode;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class OrderController extends BaseController
{
    public function orders(): \Illuminate\Http\JsonResponse
    {
        try {
            $ordersList = Order::where('added_by', auth()->user()->id ?? '')->orderBy('id', 'desc')->get();
            // $activeOrders = Order::where('added_by', auth()->id())->whereNotIn('status', ['Pending', 'Completed', 'Cancelled'])->orderBy('id', 'desc')->get();
            // $completedOrders = [];
            $activeOrders    = Order::where('added_by', auth()->id())->whereIn('status', ['Started', 'Signs Picked Up From Agent', 'Signs Placed For Open House', 'Approved By Agent', 'Signs Dropped Off To Agent'])->orderBy('id', 'desc')->get();
            $completedOrders = Order::where('added_by', auth()->id())->whereIn('status', ['Completed', 'Cancelled'])->orderBy('id', 'desc')->get();

            $orders['all_orders']    = OrdersResource::collection($ordersList);
            $orders['active_orders'] = OrdersResource::collection($activeOrders);
            $orders['history']       = OrdersResource::collection($completedOrders);

            Log::info('Orders list get successfully', ['Orders List' => 'success']);
            return $this->sendResponse($orders, 'Orders list get successfully.');

        } catch (Exception $e) {
            Log::info('Unable to get the orders list.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to get the orders list. Please try again later.', $e->getMessage(), 422);
        }
    }

    public function orderTime(): \Illuminate\Http\JsonResponse
    {
        try {
            $times = $this->generateTimeSlots();

            // Convert to the format expected by your API response
            $formattedTimes = [];
            $time_key       = 1;

            foreach ($times as $value => $display) {
                $formattedTimes[$time_key]['value'] = $value;
                $formattedTimes[$time_key]['time']  = $display;
                $time_key++;
            }

            Log::info('Times list get successfully', ['Times List' => 'success']);
            return $this->sendResponse(TimesResource::collection($formattedTimes), 'Times list get successfully.');

        } catch (Exception $e) {
            Log::info('Unable to get the times list.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to get the times list. Please try again later.', $e->getMessage(), 422);
        }
    }

    public function signsValue(): \Illuminate\Http\JsonResponse
    {
        try {
            $signs_values = PlacementPricing::all();

            Log::info('Signs value list get successfully', ['signs value list' => 'success']);
            return $this->sendResponse(SignsValuesResource::collection($signs_values), 'Signs value list get successfully.');

        } catch (Exception $e) {
            Log::info('Unable to get the signs value list.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to get the signs value list. Please try again later.', $e->getMessage(), 422);
        }
    }

    public function ordersReviewDetail(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'open_house_address'                                      => ['required', 'string', 'max:255'],
            'open_house_address_lat'                                  => ['required', 'numeric'],
            'open_house_address_lng'                                  => ['required', 'numeric'],
            'open_house_address_date'                                 => ['required', 'date'],
            'open_house_address_time'                                 => ['required', 'date_format:H:i'],
            'open_house_address_sign_placement_time'                  => ['required', 'date_format:H:i'],

            'signs_pick_up_address_from_agent'                        => ['required', 'string', 'max:255'],
            'signs_pick_up_address_from_agent_lat'                    => ['required', 'numeric'],
            'signs_pick_up_address_from_agent_lng'                    => ['required', 'numeric'],
            'signs_pick_up_address_from_agent_date'                   => ['required', 'date'],
            'signs_pick_up_address_from_agent_time'                   => ['required', 'date_format:H:i'],

            'signs_drop_off_address_to_agent'                         => ['required', 'string', 'max:255'],
            'signs_drop_off_address_to_agent_lat'                     => ['required', 'numeric'],
            'signs_drop_off_address_to_agent_lng'                     => ['required', 'numeric'],
            'signs_drop_off_address_to_agent_date'                    => ['required', 'date'],
            'signs_drop_off_address_to_agent_time'                    => ['required', 'date_format:H:i'],
            'signs_drop_off_address_to_agent_same_as_pick_up_address' => ['required', 'in:Yes,No'],

            'instructions'                                            => ['nullable', 'string'],

            'sign_uid'                                                => ['required'],

            'signs_value'                                             => ['nullable', 'array'],
            'signs_value.*'                                           => ['nullable', 'string', 'max:255'],

            'signs_value_lat'                                         => ['nullable', 'array'],
            'signs_value_lat.*'                                       => ['nullable', 'numeric'],

            'signs_value_lng'                                         => ['nullable', 'array'],
            'signs_value_lng.*'                                       => ['nullable', 'numeric'],

            // Dynamic pricing fields - Only additional signs count needed
            'additional_signs_count'                                  => ['nullable', 'integer', 'min:0'],
        ]);

        if ($validator->fails()) {
            Log::info('Orders review detail validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            $reviewOrderInfo = $request->all();
            $no_of_sign      = PlacementPricing::find($reviewOrderInfo['sign_uid']);
            $start           = $no_of_sign->no_of_signs_start ?? 0;
            $end             = $no_of_sign->no_of_signs_end ?? 0;

            $reviewOrderInfo['placement_pricing_id'] = $no_of_sign->id;

            //No of Signs
            $reviewOrderInfo['no_of_signs'] = $start . '-' . $end;

            //Order Id
            $orderCount  = Order::count() ?? 0;
            
            // Handle dynamic pricing - Calculate from additional signs count
            $basePrice = (float) ($no_of_sign->total_cost ?? 0);
            $baseMaxSigns = $no_of_sign->no_of_signs_end ?? 0;
            
            // Calculate additional cost from additional signs count
            $additionalSignsCount = (int) ($request->additional_signs_count ?? 0);
            $additionalCost = $additionalSignsCount * 10; // $10 per extra sign
            
            $totalPrice = $basePrice + $additionalCost;
            $orderPrice = number_format($totalPrice, 2);
            $orderNumber = 'ID-' . str_pad($orderCount + 1, 3, '0', STR_PAD_LEFT);

            $paymentMethods = [];
            foreach (PaymentMethod::where('added_by', auth()->user()->id)->get() as $payment_method) {
                $paymentMethods[$payment_method->method ?? 'Stripe'] = json_decode($payment_method->details, true);
            }

            if (isset($reviewOrderInfo['order_uid'])) {
                $orderInfo        = Order::find($reviewOrderInfo['order_uid']);
                $orderImages      = $orderInfo->attachments ?? [];
                $orderAttachments = $orderImages ? json_decode($orderImages, true) : [];

                foreach ($orderAttachments as $key => $attachment) {
                    $reviewOrderInfo['order_attachments'][$key] = $orderInfo->getOrderPic($attachment);
                }
            }

            $signs_location = [];
            foreach ($request->signs_value as $key => $signValue) {
                if ($request->signs_value[$key] !== null) {
                    $signs_location[$key] = [
                        'address' => $request->signs_value[$key],
                        'lat'     => $request->signs_value_lat[$key],
                        'lng'     => $request->signs_value_lng[$key],
                    ];
                }
            }

            $reviewOrderInfo['signs_location'] = $signs_location;

            // Add dynamic pricing data
            $agentRequestedSignCount = $baseMaxSigns + $additionalSignsCount;
            $dynamicPricingData = [
                'base_price' => $basePrice,
                'base_max_signs' => $baseMaxSigns,
                'additional_signs_count' => $additionalSignsCount,
                'additional_cost' => $additionalCost,
                'total_price' => $totalPrice,
                'agent_requested_sign_count' => $agentRequestedSignCount,
                'has_additional_signs' => $additionalCost > 0,
                'price_per_additional_sign' => 10.00,
            ];

            $ordersReviewData['review_order']    = $reviewOrderInfo;
            $ordersReviewData['order_number']    = $orderNumber;
            $ordersReviewData['order_price']     = $orderPrice;
            $ordersReviewData['payment_methods'] = $paymentMethods;
            $ordersReviewData['dynamic_pricing'] = $dynamicPricingData;

            Log::info('Successfully get the order review information', ['order review' => 'success' ?? '']);
            return $this->sendResponse(new OrdersReviewResource($ordersReviewData), 'Order review information get successfully.');
        } catch (Exception $e) {
            Log::info('The system is unable to get the order review information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to get the order review information. Please try again later.', $e->getMessage(), 422);
        }
    }

    public function paymentMethod(): \Illuminate\Http\JsonResponse
    {
        try {
            $paymentMethods = [];
            foreach (PaymentMethod::where('added_by', auth()->user()->id)->get() as $key => $payment_method) {

                $details   = json_decode($payment_method->details, true);
                $method    = $payment_method->method ?? null;
                $brand     = $details['brand'] ?? null;
                $last4     = $details['last4'] ?? null;
                $exp_month = $details['exp_month'] ?? null;
                $exp_year  = $details['exp_year'] ?? null;
                $status    = $method === 'Stripe' ? 'Active' : 'Inactive';

                $paymentMethods[$key] = [
                    'method'    => $method,
                    'brand'     => $brand,
                    'last4'     => $last4,
                    'exp_month' => $exp_month,
                    'exp_year'  => $exp_year,
                    'status'    => $status,
                ];
            }

            Log::info('Successfully get the payment method information', ['payment method' => 'success' ?? '']);
            return $this->sendResponse($paymentMethods, 'Payment method information get successfully.');
        } catch (Exception $e) {
            Log::info('The system is unable to get the payment method information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to get the payment method information. Please try again later.', $e->getMessage(), 422);
        }
    }

    public function promoCodeAdd(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'promo_code'          => ['required'],
            'placement_price_uid' => ['required'],
            'additional_signs_count' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($validator->fails()) {
            Log::info('Promo Code validation error', ['errors' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            $promo_code            = PromoCode::where('title', $request->promo_code)->first();
            $placementPricing_info = PlacementPricing::find($request->placement_price_uid);

            if (! $promo_code) {
                Log::info('Promo code not found.', ['promo_code' => $request->promo_code]);
                return $this->sendError('Promo code not found.', [], 404);
            }

            $now = Carbon::now();

            if ($promo_code->start_date > $now) {
                Log::info('Promo code not active yet.', ['start_date' => $promo_code->start_date]);
                return $this->sendError('Promo code is not active yet.', [], 404);
            }

            if ($promo_code->end_date < $now) {
                Log::info('Promo code expired.', ['end_date' => $promo_code->end_date]);
                return $this->sendError('Promo code has expired.', [], 404);
            }

            $amount        = (int) $promo_code->amount;
            // Calculate dynamic pricing from additional signs count
            $basePrice = (int) $placementPricing_info->total_cost;
            $additionalSignsCount = (int) ($request->additional_signs_count ?? 0);
            $additionalCost = $additionalSignsCount * 10;
            $order_payment = $basePrice + $additionalCost;

            $promoCodeData = [
                'promo_code_uid'        => $promo_code->id,
                'placement_pricing_uid' => (int) $request->placement_price_uid,
                'promo_code_amount'     => $amount,
                'order_amount'          => $order_payment,
                'discount_amount'       => $order_payment - $amount,
            ];

            Log::info('Promo code applied successfully.', ['promo_code' => $promo_code->title]);
            return $this->sendResponse($promoCodeData, 'Successfully applied the promo code.');

        } catch (Exception $e) {
            Log::error('Failed to apply promo code.', [
                'message' => $e->getMessage(),
                'stack'   => $e->getTraceAsString(),
            ]);
            return $this->sendError('Unable to add the promo code as order or promo code not found. Please try again later.', [], 500);
        }
    }

    public function promoCodeRemove(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'promo_code_uid'      => ['required'],
            'placement_price_uid' => ['required'],
            'additional_signs_count' => ['nullable', 'integer', 'min:0'],
        ]);

        try {
            $promo_code            = PromoCode::find($request->promo_code_uid);
            $placementPricing_info = PlacementPricing::find($request->placement_price_uid);

            if ($promo_code && $placementPricing_info) {
                // Calculate dynamic pricing from additional signs count
                $basePrice = (int) $placementPricing_info->total_cost ?? 0;
                $additionalSignsCount = (int) ($request->additional_signs_count ?? 0);
                $additionalCost = $additionalSignsCount * 10;
                $order_payment = $basePrice + $additionalCost;
                $order_payment = number_format($order_payment, 2);

                $promoCodeData = [
                    'placement_pricing_uid' => (int) $request->placement_price_uid,
                    'order_amount'          => $order_payment,
                ];

                Log::info('Successfully removed the promo code.', ['promo_code_removed' => 'success']);
                return $this->sendResponse($promoCodeData, 'Successfully removed the promo code.');
            } else {
                Log::info('Unable to remove the promo code as order or promo code not found.', ['error' => 'Not found' ?? '']);
                return $this->sendError('Unable to remove the promo code as order or promo code not found. Please try again later.', [], 500);
            }
        } catch (Exception $e) {
            Log::error('Failed to apply promo code.', [
                'message' => $e->getMessage(),
                'stack'   => $e->getTraceAsString(),
            ]);
            return $this->sendError('Unable to remove the promo code as order or promo code not found. Please try again later.', $e->getMessage(), 500);
        }
    }

    public function transferPaymentGenerateOrder(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'open_house_address'                                      => ['required', 'string', 'max:255'],
            'open_house_address_lat'                                  => ['required', 'numeric'],
            'open_house_address_lng'                                  => ['required', 'numeric'],
            'open_house_address_date'                                 => ['required', 'date'],
            'open_house_address_time'                                 => ['required', 'date_format:H:i'],
            'open_house_address_sign_placement_time'                  => ['required', 'date_format:H:i'],

            'signs_pick_up_address_from_agent'                        => ['required', 'string', 'max:255'],
            'signs_pick_up_address_from_agent_lat'                    => ['required', 'numeric'],
            'signs_pick_up_address_from_agent_lng'                    => ['required', 'numeric'],
            'signs_pick_up_address_from_agent_date'                   => ['required', 'date'],
            'signs_pick_up_address_from_agent_time'                   => ['required', 'date_format:H:i'],

            'signs_drop_off_address_to_agent'                         => ['required', 'string', 'max:255'],
            'signs_drop_off_address_to_agent_lat'                     => ['required', 'numeric'],
            'signs_drop_off_address_to_agent_lng'                     => ['required', 'numeric'],
            'signs_drop_off_address_to_agent_date'                    => ['required', 'date'],
            'signs_drop_off_address_to_agent_time'                    => ['required', 'date_format:H:i'],
            'signs_drop_off_address_to_agent_same_as_pick_up_address' => ['required', 'in:Yes,No'],

            'instructions'                                            => ['nullable', 'string'],

            'sign_uid'                                                => ['required'],

            'signs_value'                                             => ['nullable', 'array'],
            'signs_value.*'                                           => ['nullable', 'string', 'max:255'],

            'signs_value_lat'                                         => ['nullable', 'array'],
            'signs_value_lat.*'                                       => ['nullable', 'numeric'],

            'signs_value_lng'                                         => ['nullable', 'array'],
            'signs_value_lng.*'                                       => ['nullable', 'numeric'],
        ]);

        if ($validator->fails()) {
            Log::info('Order save validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            DB::beginTransaction();

            $signs_location = [];
            foreach ($request->signs_value as $key => $signValue) {
                if ($request->signs_value[$key] !== null) {
                    $signs_location[$key] = [
                        'address' => $request->signs_value[$key],
                        'lat'     => $request->signs_value_lat[$key],
                        'lng'     => $request->signs_value_lng[$key],
                    ];
                }
            }

            $promo_code      = PromoCode::where('title', $request->promo_code ?? '')->first();
            $promoCodeAmount = $promo_code ? (int) $promo_code->amount : 0;

            $orderCount  = Order::count() ?? 0;
            $orderNumber = 'ID-' . str_pad($orderCount + 1, 3, '0', STR_PAD_LEFT);

            $placementPricing = PlacementPricing::find($request->sign_uid);
            $start            = $placementPricing->no_of_signs_start ?? 0;
            $end              = $placementPricing->no_of_signs_end ?? 0;
            $noSign           = $start . '-' . $end;

            //Payment Info - Handle dynamic pricing
            $payment_method     = $request->payment_method ?? '';
            $basePrice          = (int) $placementPricing->total_cost ?? 0;
            $baseMaxSigns        = $placementPricing->no_of_signs_end ?? 0;
            
            // Calculate additional cost from additional signs count
            $additionalSignsCount = (int) ($request->additional_signs_count ?? 0);
            $additionalCost = $additionalSignsCount * 10; // $10 per extra sign
            
            $totalPrice         = $basePrice + $additionalCost;
            $totalAmount        = $totalPrice - $promoCodeAmount ?? 0;
            $paymentDescription = 'Order payment of a Corner Sign';

            if ($payment_method === 'Stripe') {
                $paymentMade = $this->stripePayment(auth()->user()->stripe_customer_id, $totalAmount, $paymentDescription);
                $data        = $paymentMade->getData();

                if ($data->success) {
                    $paymentIntentId = $data->payment_intent_id;

                    //Save Payment History
                    $newOrderPaymentHistory                 = new PaymentHistory;
                    $newOrderPaymentHistory->payment_id     = $paymentIntentId;
                    $newOrderPaymentHistory->payment_method = $payment_method;
                    $newOrderPaymentHistory->save();
                } else {
                    Log::info('The system is unable to make the order payment. Please try again later.', ['payment' => 'error']);
                    return $this->sendError('The system is unable to make the order payment. Please try again later.', [], 500);
                }
            } else {
                Log::info('The system is unable to make the order payment. Please try again later.', ['payment' => 'error']);
                return $this->sendError('The system is unable to make the order payment. Please try again later.', [], 500);
            }

            //Attachments or Order Images
            $attachments = [];
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $key => $image) {
                    $attachments[$key] = FileUpload::FileUpload($image, "order-images");
                }
            }

            $newOrder = new Order();

            $newOrder->order_id                    = $orderNumber;
            $newOrder->open_house_address          = $request->open_house_address;
            $newOrder->open_house_address_lat_long = json_encode([
                'lat' => $request->open_house_address_lat,
                'lng' => $request->open_house_address_lng,
            ]);
            $newOrder->open_house_address_date                = $request->open_house_address_date;
            $newOrder->open_house_address_time                = $request->open_house_address_time;
            $newOrder->open_house_address_sign_placement_time = $request->open_house_address_sign_placement_time;

            $newOrder->signs_pick_up_address_from_agent          = $request->signs_pick_up_address_from_agent;
            $newOrder->signs_pick_up_address_from_agent_lat_long = json_encode([
                'lat' => $request->signs_pick_up_address_from_agent_lat,
                'lng' => $request->signs_pick_up_address_from_agent_lng,
            ]);
            $newOrder->signs_pick_up_address_from_agent_date = $request->signs_pick_up_address_from_agent_date;
            $newOrder->signs_pick_up_address_from_agent_time = $request->signs_pick_up_address_from_agent_time;

            $newOrder->signs_drop_off_address_to_agent          = $request->signs_drop_off_address_to_agent;
            $newOrder->signs_drop_off_address_to_agent_lat_long = json_encode([
                'lat' => $request->signs_drop_off_address_to_agent_lat,
                'lng' => $request->signs_drop_off_address_to_agent_lng,
            ]);
            $newOrder->signs_drop_off_address_to_agent_date                    = $request->signs_drop_off_address_to_agent_date;
            $newOrder->signs_drop_off_address_to_agent_time                    = $request->signs_drop_off_address_to_agent_time;
            $newOrder->signs_drop_off_address_to_agent_same_as_pick_up_address = $request->signs_drop_off_address_to_agent_same_as_pick_up_address ?? 'No';

            $newOrder->placement_pricing_id = $placementPricing->id ?? null;
            $newOrder->no_of_signs          = $noSign;
            $newOrder->charges              = $totalAmount ?? null;
            $newOrder->original_amount      = $placementPricing->total_cost ?? null;
            $newOrder->promo_code_id        = $promo_code->id ?? null;
            $newOrder->promo_code_amount    = $promo_code->amount ?? null;
            $newOrder->signs_location       = json_encode($signs_location);
            
            // Dynamic pricing fields - Calculate from additional signs count
            $agentRequestedSignCount = $baseMaxSigns + $additionalSignsCount;
            $newOrder->agent_requested_sign_count = $agentRequestedSignCount;
            $newOrder->additional_sign_count     = $additionalSignsCount;
            $newOrder->additional_cost           = $additionalCost;
            $newOrder->total_calculated_price    = $totalPrice;

            $newOrder->attachments  = json_encode($attachments);
            $newOrder->instructions = $request->instructions;
            $newOrder->status       = 'Pending';
            $newOrder->added_by     = auth()->id();

            $newOrder->save();

            //Update the Order Payment History Information
            $newOrderPaymentHistory->order_id = $newOrder->id;
            $newOrderPaymentHistory->save();

            // Realtime Notification: New Order Available → Drivers
            try {
                $driverEmails = User::where('type', 'Driver')
                    ->whereNotNull('email')
                    ->pluck('email')
                    ->toArray();
                if (! empty($driverEmails)) {
                    app(NotificationService::class)->sendBulkNotificationByEmails(
                        $driverEmails,
                        'New order available',
                        [
                            'order_id'   => $newOrder->id,
                            'actor_id'   => auth()->id(),
                            'actor_role' => 'Agent',
                            'event'      => 'order_created',
                        ]
                    );
                }
            } catch (\Exception $e) {
                Log::warning('Failed to send new order notification to drivers', ['error' => $e->getMessage()]);
            }

            // System Notification: New Order Created → Admin
            try {
                app(\App\Services\AdminNotificationService::class)->notifyAdminsOrderCreated($newOrder, auth()->user());
            } catch (\Exception $e) {
                Log::warning('Failed to send new order notification to admin', ['error' => $e->getMessage()]);
            }

            DB::commit();
            Log::info('Successfully save the order information', ['update' => 'success' ?? '']);
            return $this->sendResponse(new OrdersResource($newOrder), 'Successfully save the order information');
        } catch (Exception $e) {
            DB::rollBack();
            Log::info('The system is unable to save the order information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to save the order information. Please try again later.', $e->getMessage(), 500);
        }
    }

    public function ordersEdit(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_uid' => ['required'],
        ]);

        if ($validator->fails()) {
            Log::info('Order edit validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            $orderInfo = Order::where('id', $request->order_uid)->where('status', '!=', 'Cancelled')->first();

            if ($orderInfo === null) {
                Log::info('Unable to get the orders info.', ['Order Info' => 'no found']);
                return $this->sendError('Unable to get the orders info. Please try again later.', [], 404);
            }

            Log::info('Order edit info get successfully', ['Order Info' => 'success']);
            return $this->sendResponse(new OrdersResource($orderInfo), 'Orders info get successfully.');

        } catch (Exception $e) {
            Log::info('Unable to get the orders info.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to get the orders info. Please try again later.', $e->getMessage(), 422);
        }
    }

    /**
     * @throws ApiErrorException
     */
    public function ordersUpdate(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_uid'                                               => ['required'],
            'open_house_address'                                      => ['required', 'string', 'max:255'],
            'open_house_address_lat'                                  => ['required', 'numeric'],
            'open_house_address_lng'                                  => ['required', 'numeric'],
            'open_house_address_date'                                 => ['required', 'date'],
            'open_house_address_time'                                 => ['required', 'date_format:H:i'],
            'open_house_address_sign_placement_time'                  => ['required', 'date_format:H:i'],

            'signs_pick_up_address_from_agent'                        => ['required', 'string', 'max:255'],
            'signs_pick_up_address_from_agent_lat'                    => ['required', 'numeric'],
            'signs_pick_up_address_from_agent_lng'                    => ['required', 'numeric'],
            'signs_pick_up_address_from_agent_date'                   => ['required', 'date'],
            'signs_pick_up_address_from_agent_time'                   => ['required', 'date_format:H:i'],

            'signs_drop_off_address_to_agent'                         => ['required', 'string', 'max:255'],
            'signs_drop_off_address_to_agent_lat'                     => ['required', 'numeric'],
            'signs_drop_off_address_to_agent_lng'                     => ['required', 'numeric'],
            'signs_drop_off_address_to_agent_date'                    => ['required', 'date'],
            'signs_drop_off_address_to_agent_time'                    => ['required', 'date_format:H:i'],
            'signs_drop_off_address_to_agent_same_as_pick_up_address' => ['required', 'in:Yes,No'],

            'instructions'                                            => ['nullable', 'string'],

            'sign_uid'                                                => ['required'],

            'signs_value'                                             => ['nullable', 'array'],
            'signs_value.*'                                           => ['nullable', 'string', 'max:255'],

            'signs_value_lat'                                         => ['nullable', 'array'],
            'signs_value_lat.*'                                       => ['nullable', 'numeric'],

            'signs_value_lng'                                         => ['nullable', 'array'],
            'signs_value_lng.*'                                       => ['nullable', 'numeric'],
        ]);

        if ($validator->fails()) {
            Log::info('Order update validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            DB::beginTransaction();
            $updateOrder = Order::where('id', $request->order_uid)->where('status', '!=', 'Cancelled')->first();

            $signs_location = [];
            foreach ($request->signs_value as $key => $signValue) {
                if ($request->signs_value[$key] !== null) {
                    $signs_location[$key] = [
                        'address' => $request->signs_value[$key],
                        'lat'     => $request->signs_value_lat[$key],
                        'lng'     => $request->signs_value_lng[$key],
                    ];
                }
            }

            //Remove Images
            $savedAttachments = [];
            if ($request->delete_image && count($request->delete_image) > 0) {
                $savedAttachments = json_decode($updateOrder->attachments, true);
                foreach ($request->delete_image as $image) {
                    $removeImage = $image;
                    $filePath    = public_path("portal/assets/upload/order-images/{$savedAttachments[$removeImage]}");

                    if (File::exists($filePath)) {
                        File::delete($filePath);
                    }

                    if (isset($savedAttachments[$removeImage])) {
                        unset($savedAttachments[$removeImage]);
                    }
                }
            }

            //Attachments or Order Images
            $attachments = [];
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $key => $image) {
                    $attachments[$key] = FileUpload::FileUpload($image, "order-images");
                }
            }

            $updatedAttachments = array_merge($savedAttachments, $attachments);

            $updateOrder->open_house_address          = $request->open_house_address;
            $updateOrder->open_house_address_lat_long = json_encode([
                'lat' => $request->open_house_address_lat,
                'lng' => $request->open_house_address_lng,
            ]);
            $updateOrder->open_house_address_date                = $request->open_house_address_date;
            $updateOrder->open_house_address_time                = $request->open_house_address_time;
            $updateOrder->open_house_address_sign_placement_time = $request->open_house_address_sign_placement_time;

            $updateOrder->signs_pick_up_address_from_agent          = $request->signs_pick_up_address_from_agent;
            $updateOrder->signs_pick_up_address_from_agent_lat_long = json_encode([
                'lat' => $request->signs_pick_up_address_from_agent_lat,
                'lng' => $request->signs_pick_up_address_from_agent_lng,
            ]);
            $updateOrder->signs_pick_up_address_from_agent_date = $request->signs_pick_up_address_from_agent_date;
            $updateOrder->signs_pick_up_address_from_agent_time = $request->signs_pick_up_address_from_agent_time;

            $updateOrder->signs_drop_off_address_to_agent          = $request->signs_drop_off_address_to_agent;
            $updateOrder->signs_drop_off_address_to_agent_lat_long = json_encode([
                'lat' => $request->signs_drop_off_address_to_agent_lat,
                'lng' => $request->signs_drop_off_address_to_agent_lng,
            ]);
            $updateOrder->signs_drop_off_address_to_agent_date                    = $request->signs_drop_off_address_to_agent_date;
            $updateOrder->signs_drop_off_address_to_agent_time                    = $request->signs_drop_off_address_to_agent_time;
            $updateOrder->signs_drop_off_address_to_agent_same_as_pick_up_address = $request->signs_drop_off_address_to_agent_same_as_pick_up_address ?? 'No';

            $updateOrder->signs_location = json_encode($signs_location);

            $updateOrder->attachments  = json_encode($updatedAttachments);
            $updateOrder->instructions = $request->instructions;

            $updateOrder->save();

            DB::commit();
            Log::info('Successfully update the order information', ['update' => 'success' ?? '']);
            return $this->sendResponse(new OrdersResource($updateOrder), 'Successfully update the order information');
        } catch (Exception $e) {
            DB::rollBack();
            Log::info('The system is unable to update the order information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to update the order information. Please try again later.', $e->getMessage(), 500);
        }
    }

    //Detail and update order status
    public function ordersDetail(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_uid' => ['required'],
        ]);

        if ($validator->fails()) {
            Log::info('Order details validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            $orderId   = $request->get('order_uid');
            $orderInfo = Order::find($orderId);

            if ($orderInfo === null) {
                Log::info('Unable to get the order details.', ['Order Info' => 'no found']);
                return $this->sendError('Unable to get the order details. Please try again later.', [], 404);
            }

            Log::info('Successfully get the order details', ['update' => 'success' ?? '']);
            return $this->sendResponse(new OrdersResource($orderInfo), 'Successfully get the order details');
        } catch (Exception $e) {
            Log::info('The system is unable to get the order details. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to get the order details. Please try again later.', $e->getMessage(), 500);
        }
    }
    //Approve Placement and Complete order
    public function approval(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_uid'  => ['required'],
            'driver_tip' => ['sometimes', 'integer', 'min:0'],
            'rating'     => ['sometimes', 'integer', 'between:1,5'],
            'comments'   => ['sometimes', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            Log::info('Order details validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            $orderId   = $request->get('order_uid');
            $orderInfo = Order::find($orderId);

            if (! $orderInfo) {
                Log::info('Order not found', ['order_id' => $orderId]);
                return $this->sendError('Order not found.', [], 404);
            }

            $now           = now();
            $updatedAt     = $orderInfo->updated_at;
            $statusChanged = false;
            $updateData    = ['status' => $orderInfo->status];

            // Handle Signs Placed For Open House status (agent approval)
            if ($orderInfo->status === 'Signs Placed For Open House') {
                $orderInfo->status      = 'Approved By Agent';
                $orderInfo->reviewed_by = auth()->id();
                $statusChanged          = true;
                $updateData['status']   = 'Approved By Agent';
                Log::info('Agent approved work via API', ['order_id' => $orderId]);

                // Store tip and rating when approving for sign pickup requests
                if ($orderInfo->request_status === 'Sign Pickup only') {
                    if ($request->has('driver_tip')) {
                        $updateData['tip'] = $request->driver_tip;
                    }
                    if ($request->has('rating')) {
                        $updateData['rating'] = $request->rating;
                    }
                    if ($request->has('comments')) {
                        $updateData['comments'] = $request->comments;
                    }
                }
            }
            // Handle Review by Agent status (driver resubmission)
            elseif ($orderInfo->status === 'Review by Agent') {
                // Driver can resubmit work, status goes back to Signs Placed For Open House
                // This is handled by the driver status update
            }
            // Auto-approve after 3 hours (only if not manually approved)
            elseif (
                $orderInfo->status === 'Signs Placed For Open House' &&
                $updatedAt->diffInHours($now) >= 3
            ) {
                $orderInfo->status      = 'Approved By Agent';
                $orderInfo->reviewed_by = auth()->id();
                $statusChanged          = true;
                $updateData['status']   = 'Approved By Agent';
                Log::info('Auto-approved work after 3 hours via API', ['order_id' => $orderId]);
            }

            // Similar logic for completion
            if ($orderInfo->status === 'Signs Dropped Off To Agent') {
                $orderInfo->status = 'Completed';
                // $orderInfo->completed_at = $now;
                $statusChanged        = true;
                $updateData['status'] = 'Completed';
                Log::info('Agent manually completed order', ['order_id' => $orderId]);
                // Store tip and feedback if provided
                if ($request->has('driver_tip')) {
                    $updateData['tip'] = $request->driver_tip;
                }
                if ($request->has('rating')) {
                    $updateData['rating'] = $request->rating;
                }
                if ($request->has('comments')) {
                    $updateData['comments'] = $request->comments;
                }
            } elseif (
                $orderInfo->status === 'Signs Dropped Off To Agent' &&
                $updatedAt->diffInHours($now) >= 24
            ) {
                $orderInfo->status = 'Completed';
                // $orderInfo->completed_at = $now;
                $statusChanged        = true;
                $updateData['status'] = 'Completed';
                Log::info('Auto-completed order after 24 hours', ['order_id' => $orderId]);
            }

            if ($statusChanged) {
                $orderInfo->save();

                // Update corresponding OrderRequest
                OrderRequest::where('order_id', $orderId)
                    ->update($updateData);

                //Create order for Sign Placement (Split Order)
                if ($orderInfo->status === 'Approved By Agent' && $orderInfo->request_status === 'Sign Pickup only') {
                    $this->createDropoffRequest($orderInfo);
                    $orderInfo->status = 'Completed';
                    $orderInfo->save();
                }

                // Realtime Notifications on Agent actions
                try {
                    if ($orderInfo->driver_id) {
                        $driver = User::find($orderInfo->driver_id);
                        if ($driver && $driver->email) {
                            $message = $orderInfo->status === 'Approved By Agent'
                                ? 'Order placement approved'
                                : ($orderInfo->status === 'Completed' ? 'Order marked completed' : null);
                            if ($message) {
                                app(NotificationService::class)->sendCustomNotification(
                                    $driver,
                                    $message,
                                    [
                                        'order_id'   => $orderInfo->id,
                                        'status'     => $orderInfo->status,
                                        'actor_id'   => auth()->id(),
                                        'actor_role' => 'Agent',
                                        'event'      => $orderInfo->status === 'Approved By Agent' ? 'placement_approved' : 'order_completed',
                                    ]
                                );

                                // Add notification for tip if provided
                                if ($request->has('driver_tip')) {
                                    app(NotificationService::class)->sendCustomNotification(
                                        $driver,
                                        'You received a $' . $request->driver_tip . ' tip for order #' . $orderInfo->order_id,
                                        [
                                            'order_id' => $orderInfo->id,
                                            'status'   => 'Tip Received',
                                            'amount'   => $request->driver_tip,
                                            'event'    => 'driver_tip_received',
                                        ]
                                    );
                                }
                            }
                        }
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to send agent status notification to driver', ['error' => $e->getMessage()]);
                }
            }

            return $this->sendResponse(
                new OrdersResource($orderInfo),
                'Order details retrieved successfully'
            );

        } catch (\Exception $e) {
            Log::error('Error processing order', [
                'error'    => $e->getMessage(),
                'order_id' => $orderId,
            ]);
            return $this->sendError('Unable to process order.', $e->getMessage(), 500);
        }
    }

    /**
     * Review and Reject order
     */
    public function review(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_uid' => ['required', 'integer'],
            'feedback'  => ['required', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            $orderId   = $request->get('order_uid');
            $orderInfo = Order::find($orderId);

            if (! $orderInfo) {
                return $this->sendError('Order not found.', [], 404);
            }

            // Only allow review for "Signs Placed For Open House" status
            if ($orderInfo->status !== 'Signs Placed For Open House') {
                return $this->sendError('Order is not in reviewable status.', [], 422);
            }

            // Reject the order with feedback
            $orderInfo->status             = 'Review by Agent';
            $orderInfo->review_feedback    = $request->feedback;
            $orderInfo->review_rejected_at = now();
            $orderInfo->reviewed_by        = auth()->id();
            $orderInfo->rejection_count    = $orderInfo->rejection_count + 1;
            $orderInfo->save();

            // Update corresponding OrderRequest (only status, review columns don't exist in order_requests table)
            OrderRequest::where('order_id', $orderId)
                ->update([
                    'status' => 'Review by Agent',
                ]);

            // Send rejection notification to driver
            $this->sendRejectionNotification($orderInfo, $request->feedback);

            return $this->sendResponse([], 'Order rejected for review. Driver has been notified.');

        } catch (Exception $e) {
            Log::error('Review order error', ['error' => $e->getMessage()]);
            return $this->sendError('Unable to review order.', $e->getMessage(), 500);
        }
    }

    public function ordersCancelPenaltyCheck(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_uid' => ['required'],
        ]);

        if ($validator->fails()) {
            Log::info('Order cancel penalty validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            $orderInfo = Order::where('id', $request->order_uid)->where('status', '!=', 'Cancelled')->first();

            if ($orderInfo === null) {
                Log::info('Unable to get the orders info.', ['Order Info' => 'no found']);
                return $this->sendError('Unable to get the orders info. Please try again later.', [], 404);
            }

            $createdAt          = Carbon::parse($orderInfo->created_at);
            $isOlderThan24Hours = $createdAt->lte(Carbon::now()->subHours(24));

            if ($isOlderThan24Hours) {
                $older24Hours = 'yes';
            } else {
                $older24Hours = 'no';
            }

            Log::info('Successfully get cancelled the order hours status.', ['update' => 'success' ?? '']);
            $response['older_24_hours'] = $older24Hours;
            return $this->sendResponse($response, 'Successfully get cancelled the order hours status.');
        } catch (Exception $e) {
            Log::info('The system is unable to get the cancelled the order hours status. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to get cancelled the order hours. Please try again later.', $e->getMessage(), 500);
        }
    }

    /**
     * @throws ApiErrorException
     */
    public function ordersCancelPenaltyPayment(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_uid' => ['required'],
        ]);

        if ($validator->fails()) {
            Log::info('Order cancel penalty payment validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            DB::beginTransaction();

            $penaltyAmount = 10;
            $orderInfo     = Order::where('id', $request->order_uid)->where('status', '!=', 'Cancelled')->first();

            if ($orderInfo === null) {
                Log::info('Unable to get the orders info.', ['Order Info' => 'no found']);
                return $this->sendError('Unable to get the orders info. Please try again later.', [], 404);
            }

            $paymentDescription = 'Order cancellation penalty payment of a Corner Sign';

            $paymentMade = $this->stripePayment(auth()->user()->stripe_customer_id, $penaltyAmount, $paymentDescription);
            $data        = $paymentMade->getData();

            if ($data->success) {
                $paymentIntentId = $data->payment_intent_id;

                //Save Payment History
                $newOrderPaymentHistory                 = new PaymentHistory;
                $newOrderPaymentHistory->payment_id     = $paymentIntentId;
                $newOrderPaymentHistory->payment_method = 'Stripe';
                $newOrderPaymentHistory->type           = 'Penalty';
                $newOrderPaymentHistory->save();

                //Update Order Status
                $orderInfo->status       = 'Cancelled';
                $orderInfo->cancelled_at = Carbon::now();
                $orderInfo->save();

                // Also cancel related order request(s)
                if ($orderInfo->orderRequest) {
                    $orderInfo->orderRequest->status = 'Cancelled';
                    $orderInfo->orderRequest->save();
                }

                // //Create order for Cancelled order
                // if ($orderInfo->status === 'Cancelled') {
                //     $this->createCancelledRequest($orderInfo);
                //     $orderInfo->status = 'Cancelled';
                //     $orderInfo->save();
                // }
            } else {
                Log::info('The system is unable to make the penalty payment. Please try again later.', ['payment' => 'error']);
                return $this->sendError('The system is unable to make the penalty payment. Please try again later.', [], 500);
            }

            DB::commit();
            Log::info('Successfully cancelled the order', ['removed' => 'success' ?? '']);
            return $this->sendResponse([], 'Successfully cancelled the order.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::info('The system is unable to cancelled the order. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to cancelled the order. Please try again later.', $e->getMessage(), 500);

        }
    }

    public function ordersCancel(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_uid' => ['required'],
        ]);

        if ($validator->fails()) {
            Log::info('Order cancel validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }
        try {
            DB::beginTransaction();

            $orderInfo = Order::where('id', $request->order_uid)->where('status', '!=', 'Cancelled')->first();

            if ($orderInfo === null) {
                Log::info('Unable to get the orders info.', ['Order Info' => 'no found']);
                return $this->sendError('Unable to get the orders info. Please try again later.', [], 404);
            }

            $orderInfo->status       = 'Cancelled';
            $orderInfo->cancelled_at = Carbon::now();
            $orderInfo->save();

            // Also cancel related order request(s)
            if ($orderInfo->orderRequest) {
                $orderInfo->orderRequest->status = 'Cancelled';
                $orderInfo->orderRequest->save();
            }

            // //Create order for Cancelled order
            // if ($orderInfo->status === 'Cancelled') {
            //     $this->createCancelledRequest($orderInfo);
            //     $orderInfo->status = 'Cancelled';
            //     $orderInfo->save();
            // }

            Log::info('Successfully cancelled the order', ['removed' => 'success' ?? '']);
            return $this->sendResponse([], 'Successfully cancelled the order.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::info('The system is unable to cancelled the order. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to cancelled the order. Please try again later.', $e->getMessage(), 500);

        }
    }

    public function ordersDelete(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_uid' => ['required'],
        ]);

        if ($validator->fails()) {
            Log::info('Order cancel validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }
        try {
            DB::beginTransaction();

            $orderInfo = Order::where('id', $request->order_uid)->where('status', '!=', 'Cancelled')->first();

            if ($orderInfo === null) {
                Log::info('Unable to get the orders info.', ['Order Info' => 'no found']);
                return $this->sendError('Unable to get the orders info. Please try again later.', [], 404);
            }

            $orderInfo->delete();

            Log::info('Successfully removed the order', ['removed' => 'success' ?? '']);
            return $this->sendResponse([], 'Successfully removed the order.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::info('The system is unable to removed the order. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to removed the order. Please try again later.', $e->getMessage(), 500);

        }
    }

    /*------------------------------ Functions ------------------------------*/
    /**
     * @throws ApiErrorException
     */
    public function stripePayment($customer_id, $amount, $description): \Illuminate\Http\JsonResponse
    {
        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $customer        = \Stripe\Customer::retrieve($customer_id);
            $paymentMethodId = $customer->invoice_settings->default_payment_method;

            $paymentIntent = PaymentIntent::create([
                'amount'         => $amount * 100,
                'currency'       => 'usd',
                'customer'       => $customer_id,
                'payment_method' => $paymentMethodId,
                'off_session'    => true, // Use saved card without customer interaction
                'confirm'        => true,
                'description'    => $description,
            ]);

            Log::info('Payment successful', ['payment_intent_id' => $paymentIntent->id]);

            return response()->json([
                'success'           => true,
                'payment_intent_id' => $paymentIntent->id,
                'status'            => $paymentIntent->status,
            ]);
        } catch (\Stripe\Exception\CardException $e) {
            return response()->json([
                'success'         => false,
                'error'           => $e->getMessage(),
                'requires_action' => $e->getError()->payment_intent->status === 'requires_action',
            ]);
        }
    }

    //When Order Complete closed chat
    public function completeOrder($orderId)
    {
        $order         = Order::findOrFail($orderId);
        $order->status = 'Completed';
        $order->save();

        // Close the chat session
        ChatTicket::where('order_id', $order->id)->update(['status' => 'Closed']);

        return response()->json(['message' => 'Order completed. Chat closed.']);
    }

    //When Order Pickup is completed
    protected function createDropoffRequest($order)
    {
        // Create a new order record for the dropoff
        $dropoffOrder                                            = new Order();
        $dropoffOrder->order_id                                  = $order->order_id . '-D';
        $dropoffOrder->open_house_address                        = $order->open_house_address;
        $dropoffOrder->open_house_address_lat_long               = $order->open_house_address_lat_long;
        $dropoffOrder->open_house_address_date                   = $order->open_house_address_date;
        $dropoffOrder->open_house_address_time                   = $order->open_house_address_time;
        $dropoffOrder->open_house_address_sign_placement_time    = $order->open_house_address_sign_placement_time;
        $dropoffOrder->signs_pick_up_address_from_agent          = $order->signs_pick_up_address_from_agent;
        $dropoffOrder->signs_pick_up_address_from_agent_lat_long = $order->signs_pick_up_address_from_agent_lat_long;
        $dropoffOrder->signs_pick_up_address_from_agent_date     = $order->signs_pick_up_address_from_agent_date;
        $dropoffOrder->signs_pick_up_address_from_agent_time     = $order->signs_pick_up_address_from_agent_time;
        $dropoffOrder->signs_drop_off_address_to_agent           = $order->signs_drop_off_address_to_agent;
        $dropoffOrder->signs_drop_off_address_to_agent_lat_long  = $order->signs_drop_off_address_to_agent_lat_long;
        $dropoffOrder->signs_drop_off_address_to_agent_date      = $order->signs_drop_off_address_to_agent_date;
        $dropoffOrder->signs_drop_off_address_to_agent_time      = $order->signs_drop_off_address_to_agent_time;
        $dropoffOrder->placement_pricing_id                      = $order->placement_pricing_id;
        $dropoffOrder->charges                                   = $order->charges;
        $dropoffOrder->original_amount                           = $order->original_amount;
        $dropoffOrder->signs_location                            = $order->signs_location;
        $dropoffOrder->attachments                               = $order->attachments;
        $dropoffOrder->instructions                              = $order->instructions;
        $dropoffOrder->no_of_signs                               = $order->no_of_signs;
        $dropoffOrder->status                                    = 'Pending';
        $dropoffOrder->request_status                            = 'Pending';
        $dropoffOrder->added_by                                  = $order->added_by;
        $dropoffOrder->sign_placed                               = $order->sign_placed;
        $dropoffOrder->save();
    }

    //When Order Cancelled
    protected function createCancelledRequest($order)
    {
        // Create a new order record for the dropoff
        $cancelledOrder                                            = new Order();
        $cancelledOrder->order_id                                  = $order->order_id;
        $cancelledOrder->open_house_address                        = $order->open_house_address;
        $cancelledOrder->open_house_address_lat_long               = $order->open_house_address_lat_long;
        $cancelledOrder->open_house_address_date                   = $order->open_house_address_date;
        $cancelledOrder->open_house_address_time                   = $order->open_house_address_time;
        $cancelledOrder->open_house_address_sign_placement_time    = $order->open_house_address_sign_placement_time;
        $cancelledOrder->signs_pick_up_address_from_agent          = $order->signs_pick_up_address_from_agent;
        $cancelledOrder->signs_pick_up_address_from_agent_lat_long = $order->signs_pick_up_address_from_agent_lat_long;
        $cancelledOrder->signs_pick_up_address_from_agent_date     = $order->signs_pick_up_address_from_agent_date;
        $cancelledOrder->signs_pick_up_address_from_agent_time     = $order->signs_pick_up_address_from_agent_time;
        $cancelledOrder->signs_drop_off_address_to_agent           = $order->signs_drop_off_address_to_agent;
        $cancelledOrder->signs_drop_off_address_to_agent_lat_long  = $order->signs_drop_off_address_to_agent_lat_long;
        $cancelledOrder->signs_drop_off_address_to_agent_date      = $order->signs_drop_off_address_to_agent_date;
        $cancelledOrder->signs_drop_off_address_to_agent_time      = $order->signs_drop_off_address_to_agent_time;
        $cancelledOrder->placement_pricing_id                      = $order->placement_pricing_id;
        $cancelledOrder->charges                                   = $order->charges;
        $cancelledOrder->original_amount                           = $order->original_amount;
        $cancelledOrder->signs_location                            = $order->signs_location;
        $cancelledOrder->attachments                               = $order->attachments;
        $cancelledOrder->instructions                              = $order->instructions;
        $cancelledOrder->no_of_signs                               = $order->no_of_signs;
        $cancelledOrder->status                                    = 'Pending';
        $cancelledOrder->request_status                            = 'Pending';
        $cancelledOrder->added_by                                  = $order->added_by;
        $cancelledOrder->sign_placed                               = $order->sign_placed;
        $cancelledOrder->save();
    }

    /**
     * Send rejection notification to driver
     */
    protected function sendRejectionNotification($order, $feedback)
    {
        try {
            if ($order->driver_id) {
                $driver = User::find($order->driver_id);
                if ($driver && $driver->email) {
                    app(\App\Services\NotificationService::class)->sendCustomNotification(
                        $driver,
                        'Work rejected for review - Please resubmit',
                        [
                            'order_id' => $order->id,
                            'feedback' => $feedback,
                            'action'   => 'resubmit_required',
                        ]
                    );
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to send rejection notification to driver', ['error' => $e->getMessage()]);
        }
    }
    private function generateTimeSlots(): array
    {
        $times = [];

        // Start from 7 AM (hour 7) and go until 6 PM (hour 18)
        for ($hour = 7; $hour <= 18; $hour++) {
            foreach ([0, 15, 30, 45] as $minute) {
                // Skip times after 6:00 PM (18:00)
                if ($hour == 18 && $minute > 0) {
                    break;
                }

                $time         = sprintf('%02d:%02d', $hour, $minute); // value: 24-hr format
                $display      = date('h:i A', strtotime($time));      // display: 12-hr with leading 0
                $times[$time] = $display;
            }
        }

        return $times;
    }

}
