<?php
namespace App\Http\Controllers\Agent\Order;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderRequest;
use App\Models\PaymentHistory;
use App\Models\PaymentMethod;
use App\Models\PlacementPricing;
use App\Models\PromoCode;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class OrderController extends Controller
{
    public function orders(): \Illuminate\Contracts\View\Factory  | \Illuminate\Contracts\View\View  | \Illuminate\Contracts\Foundation\Application
    {
        $ordersList   = Order::where('added_by', auth()->user()->id ?? '')->orderBy('id', 'desc')->get();
        $activeOrders = Order::where('added_by', auth()->id())->whereNotIn('status', ['Pending', 'Completed', 'Cancelled'])->orderBy('id', 'desc')->get();
        // $completedOrders = Order::where('added_by', auth()->user()->id ?? '')->where('status', 'Completed')->orderBy('id', 'desc')->get();
        $completedOrders = Order::where('added_by', auth()->user()->id ?? '')
            ->whereIn('status', ['Completed', 'Cancelled'])
            ->orderBy('id', 'desc')
            ->get();

        $penalty = '10';

        return view('agent.orders.list', compact('ordersList', 'penalty', 'activeOrders', 'completedOrders'));
    }

    public function ordersCreate(): \Illuminate\Contracts\View\Factory  | \Illuminate\Contracts\View\View  | \Illuminate\Contracts\Foundation\Application
    {
        $times              = [];
        $no_of_signs_values = PlacementPricing::all();

        $times = $this->generateTimeSlots();

        return view('agent.orders.create', compact('times', 'no_of_signs_values'));
    }

    public function ordersReviewDetail(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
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

            'no_of_signs'                                             => ['required'],

            'signs_value'                                             => ['nullable', 'array'],
            'signs_value.*'                                           => ['nullable', 'string', 'max:255'],

            'signs_value_lat'                                         => ['nullable', 'array'],
            'signs_value_lat.*'                                       => ['nullable', 'numeric'],

            'signs_value_lng'                                         => ['nullable', 'array'],
            'signs_value_lng.*'                                       => ['nullable', 'numeric'],

            // New dynamic sign fields
            'agent_requested_sign_count'                              => ['nullable', 'integer', 'min:1'],
            'additional_cost'                                         => ['nullable', 'numeric', 'min:0'],
            'total_calculated_price'                                  => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $reviewOrderInfo = $request->all();
            $no_of_sign      = PlacementPricing::find(Crypt::decrypt($reviewOrderInfo['no_of_signs']));
            $start           = $no_of_sign->no_of_signs_start ?? 0;
            $end             = $no_of_sign->no_of_signs_end ?? 0;

            $reviewOrderInfo['no_of_signs_id'] = Crypt::encrypt($no_of_sign->id);

            //No of Signs
            $reviewOrderInfo['no_of_signs'] = $start . '-' . $end;

            //Order Id
            $orderCount  = Order::count() ?? 0;
            
            // Handle dynamic pricing
            $basePrice = $no_of_sign->total_cost ?? 0;
            $additionalCost = $request->additional_cost ?? 0;
            $totalPrice = $basePrice + $additionalCost;
            
            $orderPrice  = number_format($totalPrice, 2);
            $orderNumber = 'ID-' . str_pad($orderCount + 1, 3, '0', STR_PAD_LEFT);

            $paymentMethods = [];
            foreach (PaymentMethod::where('added_by', auth()->user()->id)->get() as $payment_method) {
                $paymentMethods[$payment_method->method ?? 'Stripe'] = json_decode($payment_method->details, true);
            }

            if (isset($reviewOrderInfo['order_id'])) {
                $orderInfo        = Order::find(Crypt::decrypt($reviewOrderInfo['order_id']));
                $orderImages      = $orderInfo->attachments ?? [];
                $orderAttachments = $orderImages ? json_decode($orderImages, true) : [];

                foreach ($orderAttachments as $key => $attachment) {
                    $reviewOrderInfo['order_attachments'][$key] = $orderInfo->getOrderPic($attachment);
                }
            }

            // Process sign locations for the review page
            $signsLocation = [];
            if (isset($reviewOrderInfo['signs_value']) && is_array($reviewOrderInfo['signs_value'])) {
                foreach ($reviewOrderInfo['signs_value'] as $key => $signValue) {
                    if (! empty($signValue)) {
                        $signsLocation[$key] = [
                            'address' => $signValue,
                            'lat'     => $reviewOrderInfo['signs_value_lat'][$key] ?? null,
                            'lng'     => $reviewOrderInfo['signs_value_lng'][$key] ?? null,
                        ];
                    }
                }
            }

            // Prepare dynamic pricing data for review template
            $dynamicPricingData = [];
            
            // Check if this is an existing order (edit mode) or new order (create mode)
            if (isset($reviewOrderInfo['order_id'])) {
                // Edit mode - get existing order data
                $existingOrder = Order::find(Crypt::decrypt($reviewOrderInfo['order_id']));
                if ($existingOrder && $existingOrder->additional_cost > 0) {
                    $dynamicPricingData = [
                        'base_price' => $basePrice,
                        'additional_cost' => $existingOrder->additional_cost,
                        'total_price' => $existingOrder->total_calculated_price ?? $existingOrder->charges,
                        'agent_requested_sign_count' => $existingOrder->agent_requested_sign_count,
                        'base_sign_count' => $start . '-' . $end,
                        'additional_sign_count' => $existingOrder->additional_sign_count ?? 0,
                    ];
                }
            } else {
                // Create mode - use request data
                if ($additionalCost > 0) {
                    $dynamicPricingData = [
                        'base_price' => $basePrice,
                        'additional_cost' => $additionalCost,
                        'total_price' => $totalPrice,
                        'agent_requested_sign_count' => $request->agent_requested_sign_count ?? ($start . '-' . $end),
                        'base_sign_count' => $start . '-' . $end,
                        'additional_sign_count' => $request->agent_requested_sign_count ? max(0, $request->agent_requested_sign_count - $end) : 0,
                    ];
                }
            }

            //Render Data
            $renderData = view('agent.orders.render.review', compact('reviewOrderInfo', 'orderNumber', 'orderPrice', 'paymentMethods', 'signsLocation', 'dynamicPricingData'))->render();

            $response                  = ResponseMessage::ResponseNotifySuccess('Success!', 'Order review information get successfully.');
            $response['rendered_info'] = $renderData;
            Log::info('Successfully get the order review information', ['update' => 'success' ?? '']);

            return response()->json($response);
        } catch (Exception $e) {
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to get the order review information. Please try again later.');
            Log::info('The system is unable to get the order review information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    public function promoCodeAdd(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'promo_code'         => ['required'],
            'placement_price_id' => ['required'],
            'total_calculated_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $promo_code            = PromoCode::where('title', $request->promo_code ?? '')->first();
            $placementPricing_info = PlacementPricing::find(Crypt::decrypt($request->placement_price_id));

            $placementPricing_id = $request->placement_price_id;

            /*
            // Old implementation (kept for reference):
            $promo_code_id = Crypt::encrypt($promo_code->id);
            if ($promo_code) {
                $now = Carbon::now();
                if ($promo_code->start_date <= $now && $promo_code->end_date >= $now) {
                    $amount = (int) $promo_code->amount ?? 0;
                    $order_payment = (int) $placementPricing_info->total_cost ?? 0;
                    $discount_amount = number_format($order_payment - $amount, 2);
                    $order_payment = number_format($order_payment, 2);
                    $action_url = route('agent.orders.promo.code.remove');
                    $renderData = '<span>' . $discount_amount . '</span> <del class="text-muted" style="font-size: 25px;">$' . $order_payment . '</del> <span class="promoCodeRemove-info" data-action-url="' . $action_url . '" data-placementPricing-id="' . $placementPricing_id . '" data-promo-code-id="' . $promo_code_id . '"  style="font-size: 14px;margin-left: 6px;color: #0e1326;border-bottom: 1px solid #0e1326;cursor: pointer;">Remove</span><span id="promoCodeRemove-loader" class="d-none"><span style="font-size: 15px; margin-left: 5px;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span></span>';
                    $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Promo code is applied successfully.');
                    $response['rendered_info'] = $renderData;
                    Log::info('Successfully applied the promo code', ['success' => 'success' ?? '']);
                } else {
                    if ($now->lt($promo_code->start_date)) {
                        $response = ResponseMessage::ResponseNotifyError('Error!', 'Promo code is not active yet.');
                        Log::info('Promo code is not active yet', ['error' => 'Not active promo code' ?? '']);
                    }
                    if ($now->gt($promo_code->end_date)) {
                        $response = ResponseMessage::ResponseNotifyError('Error!', 'Promo code has expired.');
                        Log::info('Promo code has expired.', ['error' => 'Promo code expired' ?? '']);
                    }
                }
            } else {
                $response = ResponseMessage::ResponseNotifyError('Error!', 'Promo code not found.');
                Log::info('Promo code not found.', ['error' => 'Not found' ?? '']);
            }
            */

            if ($promo_code && $placementPricing_info) {
                $now   = Carbon::now();
                $start = Carbon::parse($promo_code->start_date);
                $end   = Carbon::parse($promo_code->end_date);

                if ($now->between($start, $end, true)) {
                    $promo_code_id   = Crypt::encrypt($promo_code->id);
                    $amount          = (int) ($promo_code->amount ?? 0);
                    
                    // Use dynamic pricing if available, otherwise fallback to static
                    $order_payment   = $request->total_calculated_price ? 
                        (float) $request->total_calculated_price : 
                        (int) ($placementPricing_info->total_cost ?? 0);
                    
                    $discount_amount = number_format(max($order_payment - $amount, 0), 2);
                    $order_payment   = number_format($order_payment, 2);
                    $action_url      = route('agent.orders.promo.code.remove');

                    $renderData = '<span>' . $discount_amount . '</span> <del class="text-muted" style="font-size: 25px;">$' . $order_payment . '</del> <span class="promoCodeRemove-info" data-action-url="' . $action_url . '" data-placementPricing-id="' . $placementPricing_id . '" data-promo-code-id="' . $promo_code_id . '"  style="font-size: 14px;margin-left: 6px;color: #0e1326;border-bottom: 1px solid #0e1326;cursor: pointer;">Remove</span><span id="promoCodeRemove-loader" class="d-none"><span style="font-size: 15px; margin-left: 5px;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span></span>';

                    $response                  = ResponseMessage::ResponseNotifySuccess('Success!', 'Promo code is applied successfully.');
                    $response['rendered_info'] = $renderData;
                    Log::info('Successfully applied the promo code', ['success' => 'success' ?? '']);
                } else {
                    if ($now->lt($start)) {
                        $response = ResponseMessage::ResponseNotifyError('Error!', 'Promo code is not active yet.');
                        Log::info('Promo code is not active yet', ['error' => 'Not active promo code' ?? '']);
                    } elseif ($now->gt($end)) {
                        $response = ResponseMessage::ResponseNotifyError('Error!', 'Promo code has expired.');
                        Log::info('Promo code has expired.', ['error' => 'Promo code expired' ?? '']);
                    }
                }
            } else {
                // Promo code doesn't exist
                $response = ResponseMessage::ResponseNotifyError('Error!', 'Promo code not found.');
                Log::info('Promo code not found.', ['error' => 'Not found' ?? '']);
            }

            return response()->json($response);
        } catch (Exception $e) {
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to get the order review information. Please try again later.');
            Log::info('The system is unable to get the order review information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    public function promoCodeRemove(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'promo_code_id'      => ['required'],
            'placement_price_id' => ['required'],
            'total_calculated_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $promo_code            = PromoCode::find(Crypt::decrypt($request->promo_code_id));
            $placementPricing_info = PlacementPricing::find(Crypt::decrypt($request->placement_price_id));

            if ($promo_code && $placementPricing_info) {
                // Use dynamic pricing if available, otherwise fallback to static
                $order_payment = $request->total_calculated_price ? 
                    (float) $request->total_calculated_price : 
                    (int) ($placementPricing_info->total_cost ?? 0);
                $order_payment = number_format($order_payment, 2);

                $renderData = '<span>' . $order_payment . '</span>';

                $response                  = ResponseMessage::ResponseNotifySuccess('Success!', 'Promo code is removed successfully.');
                $response['rendered_info'] = $renderData;
                Log::info('Successfully removed the promo code', ['success' => 'success' ?? '']);
            } else {
                // Promo code doesn't exist
                $response = ResponseMessage::ResponseNotifyError('Error!', 'Unable to remove the promo code as order or promo code not found.');
                Log::info('Unable to remove the promo code as order or promo code not found.', ['error' => 'Not found' ?? '']);
            }

            return response()->json($response);
        } catch (Exception $e) {
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the promo code. Please try again later.');
            Log::info('The system is unable to remove the promo code. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    /**
     * @throws ApiErrorException
     */
    public function transferPaymentGenerateOrder(Request $request): \Illuminate\Http\JsonResponse
    {
        // Add validation for dynamic sign fields
        $request->validate([
            'no_of_signs' => ['required'],
            'agent_requested_sign_count' => ['nullable', 'integer', 'min:1'],
            'additional_cost' => ['nullable', 'numeric', 'min:0'],
            'total_calculated_price' => ['nullable', 'numeric', 'min:0'],
        ]);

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

            $promo_code = PromoCode::where('title', $request->promo_code ?? '')->first();
            /*
            // Old implementation (kept for reference):
            $promoCodeAmount = $promo_code ? (int) $promo_code->amount : 0;
            */
            $now          = Carbon::now();
            $isPromoValid = false;
            if ($promo_code) {
                $start        = Carbon::parse($promo_code->start_date);
                $end          = Carbon::parse($promo_code->end_date);
                $isPromoValid = $now->between($start, $end, true);
            }
            $promoCodeAmount = $isPromoValid ? (int) ($promo_code->amount ?? 0) : 0;

            $orderCount  = Order::count() ?? 0;
            $orderNumber = 'ID-' . str_pad($orderCount + 1, 3, '0', STR_PAD_LEFT);

            $placementPricing = PlacementPricing::find(Crypt::decrypt($request->no_of_signs));
            $start            = $placementPricing->no_of_signs_start ?? 0;
            $end              = $placementPricing->no_of_signs_end ?? 0;
            $noSign           = $start . '-' . $end;

            //Payment Info - Handle dynamic pricing
            $payment_method     = $request->payment_method ?? '';
            $basePrice          = (int) $placementPricing->total_cost ?? 0;
            $additionalCost     = (float) $request->additional_cost ?? 0;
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
                    $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to make the order payment. Please try again later.');
                    Log::info('The system is unable to make the order payment. Please try again later.', ['payment' => 'error']);
                    return response()->json($response);
                }
            } else {
                $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to make the order payment. Please try again later.');
                Log::info('The system is unable to make the order payment. Please try again later.', ['payment' => 'error']);
                return response()->json($response);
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
            
            // Save dynamic sign fields
            $newOrder->agent_requested_sign_count = $request->agent_requested_sign_count ?? null;
            $newOrder->additional_sign_count     = $request->agent_requested_sign_count ? max(0, $request->agent_requested_sign_count - $end) : 0;
            $newOrder->additional_cost           = $additionalCost;
            $newOrder->total_calculated_price    = $totalPrice;
            /*
            // Old implementation (kept for reference):
            $newOrder->promo_code_id = $promo_code->id ?? null;
            $newOrder->promo_code_amount = $promo_code->amount ?? null;
            */
            $newOrder->promo_code_id     = $isPromoValid ? ($promo_code->id ?? null) : null;
            $newOrder->promo_code_amount = $isPromoValid ? ($promo_code->amount ?? null) : null;
            $newOrder->signs_location    = json_encode($signs_location);

            $newOrder->attachments  = json_encode($attachments);
            $newOrder->instructions = $request->instructions;
            $newOrder->added_by     = auth()->id();

            $newOrder->save();

            //Update the Order Payment History Information
            $newOrderPaymentHistory->order_id = $newOrder->id;
            $newOrderPaymentHistory->save();

            // System Notification: New Order Created → Admin
            try {
                app(\App\Services\AdminNotificationService::class)->notifyAdminsOrderCreated($newOrder, auth()->user());
            } catch (\Exception $e) {
                Log::warning('Failed to send new order notification to admin', ['error' => $e->getMessage()]);
            }

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Successfully save the new order information.');
            Log::info('Successfully save the order information', ['update' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to save the order information. Please try again later.');
            Log::info('The system is unable to save the order information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    public function ordersEdit($id): \Illuminate\Contracts\View\Factory  | \Illuminate\Contracts\View\View  | \Illuminate\Contracts\Foundation\Application
    {
        $orderId   = Crypt::decrypt($id);
        $orderInfo = Order::find($orderId);

        $times              = [];
        $no_of_signs_values = PlacementPricing::all();
        $times              = $this->generateTimeSlots();

        return view('agent.orders.edit', compact('times', 'no_of_signs_values', 'orderInfo'));
    }

    /**
     * @throws ApiErrorException
     */
    public function ordersUpdate(Request $request): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();
            $updateOrder = Order::find(Crypt::decrypt($request->order_id));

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
                    $removeImage = Crypt::decrypt($image);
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

            // Update dynamic sign fields if provided
            if ($request->has('agent_requested_sign_count')) {
                $updateOrder->agent_requested_sign_count = $request->agent_requested_sign_count;
            }
            if ($request->has('additional_cost')) {
                $updateOrder->additional_cost = $request->additional_cost;
            }
            if ($request->has('total_calculated_price')) {
                $updateOrder->total_calculated_price = $request->total_calculated_price;
            }
            if ($request->has('agent_requested_sign_count') && $request->has('no_of_signs')) {
                $placementPricing = PlacementPricing::find(Crypt::decrypt($request->no_of_signs));
                $baseMax = $placementPricing->no_of_signs_end ?? 0;
                $updateOrder->additional_sign_count = max(0, $request->agent_requested_sign_count - $baseMax);
            }

            $updateOrder->attachments  = json_encode($updatedAttachments);
            $updateOrder->instructions = $request->instructions;

            $updateOrder->save();

            $response                 = ResponseMessage::ResponseNotifySuccess('Success!', 'Successfully update the order information.');
            $response['redirect_url'] = route('agent.orders') . "?tab=all-orders";

            Log::info('Successfully update the order information', ['update' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the order information. Please try again later.');
            Log::info('The system is unable to update the order information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    public function ordersDetail($id): \Illuminate\Contracts\View\Factory  | \Illuminate\Contracts\View\View  | \Illuminate\Contracts\Foundation\Application
    {
        $orderId   = Crypt::decrypt($id);
        $orderInfo = Order::find($orderId);

        // Process sign locations for the review page
        $signsLocation = [];
        if ($orderInfo && $orderInfo->signs_location) {
            $signsLocationData = json_decode($orderInfo->signs_location, true);
            if (is_array($signsLocationData)) {
                foreach ($signsLocationData as $key => $location) {
                    if (isset($location['address']) && ! empty($location['address'])) {
                        $signsLocation[$key] = [
                            'address' => $location['address'],
                            'lat'     => $location['lat'] ?? null,
                            'lng'     => $location['lng'] ?? null,
                        ];
                    }
                }
            }
        }

        return view('agent.orders.detail', compact('orderInfo', 'signsLocation'));
    }

    public function approveOrComplete(Request $request, $orderId)
    {
        // dd($request->all());
        try {
            $orderInfo = Order::find($orderId);

            if (! $orderInfo) {
                return redirect()->back()->with('error', 'Order not found.');
            }

            $now           = now();
            $updatedAt     = $orderInfo->updated_at;
            $statusChanged = false;
            $updateData    = ['status' => $orderInfo->status]; // Initialize update data

            // Handle Signs Placed For Open House status (agent review)
            if ($orderInfo->status === 'Signs Placed For Open House') {
                if ($request->action === 'approve') {
                    $orderInfo->status      = 'Approved By Agent';
                    $orderInfo->reviewed_by = auth()->id();
                    $statusChanged          = true;
                    $updateData['status']   = 'Approved By Agent';
                    Log::info('Agent approved work via web', ['order_id' => $orderId]);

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

                } elseif ($request->action === 'review') {
                    $orderInfo->status             = 'Review by Agent';
                    $orderInfo->review_feedback    = $request->feedback;
                    $orderInfo->review_rejected_at = now();
                    $orderInfo->reviewed_by        = auth()->id();
                    $orderInfo->rejection_count    = $orderInfo->rejection_count + 1;
                    $statusChanged                 = true;
                    $updateData['status']          = 'Review by Agent';
                    Log::info('Agent rejected work via web', ['order_id' => $orderId]);

                    // Send rejection notification to driver
                    $this->sendRejectionNotification($orderInfo, $request->feedback);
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
                Log::info('Auto-approved work after 3 hours via web', ['order_id' => $orderId]);
            }

            // Similar logic for completion
            if ($orderInfo->status === 'Signs Dropped Off To Agent') {
                $orderInfo->status    = 'Completed';
                $statusChanged        = true;
                $updateData['status'] = 'Completed';
                Log::info('Agent manually completed order via web', ['order_id' => $orderId]);

                // Store tip and rating when manually completing the order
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
                $orderInfo->status    = 'Completed';
                $statusChanged        = true;
                $updateData['status'] = 'Completed';
                Log::info('Auto-completed order after 24 hours via web', ['order_id' => $orderId]);
            }

            if ($statusChanged) {
                $orderInfo->save();

                // Update corresponding OrderRequest with all collected data
                OrderRequest::where('order_id', $orderId)
                    ->update($updateData);

                //Create order for Sign Placement (Split Order)
                if ($orderInfo->status === 'Approved By Agent' && $orderInfo->request_status === 'Sign Pickup only') {
                    $this->createDropoffRequest($orderInfo);
                    $orderInfo->status = 'Completed';
                    $orderInfo->save();
                }

            }

            return redirect()->back()->with('success', 'Order status updated successfully.');

        } catch (\Exception $e) {
            Log::error('Error processing order via web', [
                'error'    => $e->getMessage(),
                'order_id' => $orderId,
            ]);
            return redirect()->back()->with('error', 'Unable to process order: ' . $e->getMessage());
        }
    }

    public function ordersCancelPenalty($id): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();

            $orderInfo          = Order::find(Crypt::decrypt($id));
            $createdAt          = Carbon::parse($orderInfo->created_at);
            $isOlderThan24Hours = $createdAt->lte(Carbon::now()->subHours(24));

            if ($isOlderThan24Hours) {
                $older24Hours = 'yes';
            } else {
                $older24Hours = 'no';
            }
            $response                   = ResponseMessage::ResponseNotifySuccess('Success!', 'Order cancelled successfully.');
            $response['older_24_hours'] = $older24Hours;
            Log::info('Successfully cancelled the order', ['removed' => 'success' ?? '']);

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to cancelled the order. Please try again later.');
            Log::info('The system is unable to cancelled the order. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    /**
     * @throws ApiErrorException
     */
    public function ordersCancelPenaltyPayment($id): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();

            $penaltyAmount      = 10;
            $orderInfo          = Order::find(Crypt::decrypt($id));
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
                $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to make the penalty payment. Please try again later.');
                Log::info('The system is unable to make the penalty payment. Please try again later.', ['payment' => 'error']);
                return response()->json($response);
            }

            $response                 = ResponseMessage::ResponseNotifySuccess('Success!', 'Order cancelled successfully.');
            $response['redirect_url'] = route('agent.orders') . "?tab=all-orders";
            Log::info('Successfully cancelled the order', ['removed' => 'success' ?? '']);

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to cancelled the order. Please try again later.');
            Log::info('The system is unable to cancelled the order. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function ordersCancel($id): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();

            $orderInfo               = Order::find(Crypt::decrypt($id));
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

            //Create order for Sign Placement (Split Order)
            if ($orderInfo->status === 'Approved By Agent' && $orderInfo->request_status === 'Sign Pickup only') {
                $this->createDropoffRequest($orderInfo);
                $orderInfo->status = 'Completed';
                $orderInfo->save();
            }

            $response                 = ResponseMessage::ResponseNotifySuccess('Success!', 'Order cancelled successfully.');
            $response['redirect_url'] = route('agent.orders') . "?tab=all-orders";
            Log::info('Successfully cancelled the order', ['removed' => 'success' ?? '']);

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to cancelled the order. Please try again later.');
            Log::info('The system is unable to cancelled the order. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function ordersDelete($id): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();

            $orders_id = Crypt::decrypt($id);
            Order::where('id', $orders_id)->delete();

            $response                 = ResponseMessage::ResponseNotifySuccess('Success!', 'Order information removed successfully.');
            $response['redirect_url'] = route('agent.orders') . "?tab=all-orders";
            Log::info('Successfully removed the order info', ['removed' => 'success' ?? '']);

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the order information. Please try again later.');
            Log::info('The system is unable to remove the order information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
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

        // // Create corresponding order request
        // OrderRequest::create([
        //     'order_id' => $dropoffOrder->id,
        //     'driver_id' => auth()->id(),
        //     'request_status' => 'Sign Dropoff only',
        //     'order_type' => 'Sign Dropoff only',
        //     'status' => 'Pending',
        //     'accepted_at' => now(),
        // ]);
    }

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
