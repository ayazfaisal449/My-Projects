<?php

namespace App\Http\Controllers\APIs\Driver\Order;


use Exception;
use Carbon\Carbon;
use Stripe\Stripe;
use App\Models\Order;
use App\Models\PromoCode;
use Stripe\PaymentIntent;
use App\Models\ChatTicket;
use App\Helpers\FileUpload;
use App\Models\OrderRequest;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\PaymentHistory;
use App\Helpers\ResponseMessage;
use App\Models\PlacementPricing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Http\Resources\TimesResource;
use Illuminate\Support\Facades\Crypt;
use App\Http\Resources\OrdersResource;
use Stripe\Exception\ApiErrorException;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\SignsValuesResource;
use App\Http\Resources\OrdersReviewResource;
use App\Http\Controllers\APIs\BaseController;
use App\Http\Resources\PaymentMethodResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class OrderController extends BaseController
{
    //Get Accepted Orders
    // public function getAcceptedOrders(): \Illuminate\Http\JsonResponse
    // {
    //     try {
    //         $driverId = auth()->id();

    //         // Get only accepted orders that are NOT in "Started" status
    //         $accepted = OrderRequest::with([
    //             'order' => function ($query) {
    //                 $query->whereNotIn('status', ['Started', 'Completed', 'Cancelled']);
    //             }
    //         ])
    //             ->where('driver_id', $driverId)
    //             ->whereNotNull('accepted_at')
    //             ->orderByDesc('accepted_at')
    //             ->get()
    //             ->pluck('order')
    //             ->filter();

    //         $response = [
    //             'accepted' => OrdersResource::collection($accepted),
    //         ];

    //         Log::info('Driver accepted orders retrieved successfully');
    //         return $this->sendResponse($response, 'Driver accepted orders retrieved successfully.');

    //     } catch (Exception $e) {
    //         Log::error('Unable to get driver accepted orders', ['error' => $e->getMessage()]);
    //         return $this->sendError('Unable to get driver accepted orders. Please try again later.', $e->getMessage(), 422);
    //     }
    // }

    public function getAcceptedOrders(): \Illuminate\Http\JsonResponse
    {
        try {
            $driverId = auth()->id();

            // Get only PENDING orders that are accepted
            $accepted = OrderRequest::with([
                'order' => function ($query) {
                    $query->where('status', 'Pending'); // Only Pending status
                }
            ])
                ->where('driver_id', $driverId)
                ->whereNotNull('accepted_at')
                ->orderByDesc('accepted_at')
                ->get()
                ->pluck('order')
                ->filter();

            $response = [
                'accepted' => OrdersResource::collection($accepted),
            ];

            Log::info('Driver accepted orders retrieved successfully');
            return $this->sendResponse($response, 'Driver accepted orders retrieved successfully.');

        } catch (Exception $e) {
            Log::error('Unable to get driver accepted orders', ['error' => $e->getMessage()]);
            return $this->sendError('Unable to get driver accepted orders. Please try again later.', $e->getMessage(), 422);
        }
    }

    //Get Active Orders

    public function getActiveOrders(Request $request)
    {
        try {
            $driverId = auth()->id();

            // Get all orders with status from Started to Signs Dropped Off To Agent
            $activeOrders = OrderRequest::with([
                'order' => function ($query) {
                    $query->whereIn('status', [
                        'Started',
                        'Signs Picked Up From Agent',
                        'Signs Placed For Open House',
                        'Review by Agent',
                        'Approved By Agent',
                        'Signs Dropped Off To Agent'
                    ]);
                }
            ])
                ->where('driver_id', $driverId)
                ->whereNotNull('accepted_at')
                ->orderByDesc('accepted_at')
                ->get()
                ->pluck('order')
                ->filter();

            $response = [
                'active_orders' => OrdersResource::collection($activeOrders),
            ];

            Log::info('Driver active orders retrieved successfully');
            return $this->sendResponse($response, 'Driver active orders retrieved successfully.');

        } catch (\Exception $e) {
            Log::error('Unable to get driver active orders', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->sendError('Unable to get driver active orders.', $e->getMessage(), 422);
        }
    }

    //Get History
    public function getHistory(Request $request)
    {
        try {
            $status = $request->input('status', 'all');
            $driverId = auth()->id();

            // Get all orders with Completed or Cancelled status
            $query = Order::whereIn('status', ['Completed', 'Cancelled'])
                ->orderBy('id', 'desc');

            // If specific status requested, filter further
            if ($status !== 'all' && in_array($status, ['Completed', 'Cancelled'])) {
                $query->where('status', $status);
            }

            // Get driver's accepted orders that are completed or cancelled
            $acceptedOrders = OrderRequest::with([
                'order' => function ($query) {
                    $query->whereIn('status', ['Completed', 'Cancelled']);
                }
            ])
                ->where('driver_id', $driverId)
                ->whereNotNull('accepted_at')
                ->orderByDesc('accepted_at')
                ->get()
                ->pluck('order')
                ->filter();

            // Combine both new orders and accepted orders
            $allHistoryOrders = $query->get()->merge($acceptedOrders)->unique('id');

            $response = [
                'history' => OrdersResource::collection($allHistoryOrders),
            ];

            Log::info('Driver history data retrieved successfully', [
                'total_orders' => $allHistoryOrders->count(),
                'status_filter' => $status
            ]);

            return $this->sendResponse($response, 'Driver history data retrieved successfully.');

        } catch (\Exception $e) {
            Log::error('Unable to get driver history data', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'driver_id' => auth()->id()
            ]);
            return $this->sendError('Unable to get driver history data.', $e->getMessage(), 422);
        }
    }

    //Order Cancel Penalty Check
    public function ordersCancelPenaltyCheck(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_uid' => ['required', 'string', 'exists:orders,id'],
        ]);

        if ($validator->fails()) {
            Log::error('Order cancel penalty validation error', ['error' => $validator->errors(), 'request' => $request->all()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {
            // Step 1: Verify order exists and isn't cancelled
            $orderInfo = Order::where('id', $request->order_uid)
                ->where('status', '!=', 'Cancelled')
                ->firstOrFail();

            // Step 2: Get related order_request with accepted_at
            $orderRequest = OrderRequest::where('order_id', $orderInfo->id)
                ->whereNotNull('accepted_at')
                ->firstOrFail();

            // Step 3: Check if acceptance time is older than 24 hours (using order_request's accepted_at)
            $isOlderThan24Hours = Carbon::parse($orderRequest->accepted_at)
                ->lte(Carbon::now()->subHours(24));

            $response = [
                'older_24_hours' => $isOlderThan24Hours ? 'yes' : 'no',
                'accepted_at' => $orderRequest->accepted_at,
                'current_time' => Carbon::now(),
                'hours_since_acceptance' => Carbon::parse($orderRequest->accepted_at)->diffInHours(Carbon::now()),
            ];

            Log::info('Successfully checked order cancellation penalty status', [
                'order_id' => $orderInfo->id,
                'older_24_hours' => $response['older_24_hours'],
                'hours_since_acceptance' => $response['hours_since_acceptance']
            ]);

            return $this->sendResponse($response, 'Successfully checked order cancellation penalty status.');
        } catch (ModelNotFoundException $e) {
            Log::error('Order or order request not found', [
                'order_uid' => $request->order_uid,
                'error' => $e->getMessage()
            ]);
            return $this->sendError('Order information not found.', [], 404);
        } catch (Exception $e) {
            Log::error('System error while checking order cancellation penalty', [
                'order_uid' => $request->order_uid,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->sendError('System error. Please try again later.', [], 500);
        }
    }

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
            $orderInfo = Order::where('id', $request->order_uid)->where('status', '!=', 'Cancelled')->first();

            if ($orderInfo === null) {
                Log::info('Unable to get the orders info.', ['Order Info' => 'no found']);
                return $this->sendError('Unable to get the orders info. Please try again later.', [], 404);
            }

            $paymentDescription = 'Order cancellation penalty payment of a Corner Sign';

            $paymentMade = $this->stripePayment(auth()->user()->stripe_customer_id, $penaltyAmount, $paymentDescription);
            $data = $paymentMade->getData();

            if ($data->success) {
                $paymentIntentId = $data->payment_intent_id;

                //Save Payment History
                $newOrderPaymentHistory = new PaymentHistory;
                $newOrderPaymentHistory->payment_id = $paymentIntentId;
                $newOrderPaymentHistory->payment_method = 'Stripe';
                $newOrderPaymentHistory->type = 'Penalty';
                $newOrderPaymentHistory->order_id = $orderInfo->id;
                $newOrderPaymentHistory->save();

                //Update Order Status
                $orderInfo->status = 'Cancelled';
                $orderInfo->cancelled_at = Carbon::now();
                $orderInfo->save();

                //Create order for Cancelled order
            if ($orderInfo->status === 'Cancelled') {
                $this->createCancelledRequest($orderInfo);
                $orderInfo->status = 'Cancelled';
                $orderInfo->save();
            }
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

    // public function ordersCancel($id): \Illuminate\Http\JsonResponse
    // {
    //     try {
    //         DB::beginTransaction();

    //         $orderInfo = Order::find(Crypt::decrypt($id));

    //         // $orderInfo = Order::find(Crypt::decrypt($id));
    //         if (!$orderInfo) {
    //             Log::info('Unable to get the orders info.', ['Order Info' => 'not found']);
    //             return response()->json(ResponseMessage::ResponseNotifyError('Error!', 'Unable to get the orders info. Please try again later.'), 404);
    //         }

    //         $orderInfo->status = 'Cancelled';
    //         $orderInfo->cancelled_at = Carbon::now();
    //         $orderInfo->save();

    //         $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Order cancelled successfully.');
    //         $response['redirect_url'] = route('agent.orders') . "?tab=all-orders";
    //         Log::info('Successfully cancelled the order', ['removed' => 'success' ?? '']);

    //         DB::commit();
    //         return response()->json($response);
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to cancelled the order. Please try again later.');
    //         Log::info('The system is unable to cancelled the order. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

    //         return response()->json($response);
    //     }
    // }

    public function ordersCancel(Request $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();

        try {
            // 1. Get the order_uid from request
            $encryptedId = $request->input('order_uid');

            if (!$encryptedId) {
                throw new \Exception('Order ID is required');
            }

            // 2. Handle both encrypted and numeric IDs
            try {
                $orderId = Crypt::decrypt($encryptedId);
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                $orderId = is_numeric($encryptedId) ? $encryptedId : throw new \Exception('Invalid order ID format');
            }

            // 3. Verify order exists
            $order = Order::find($orderId);
            if (!$order) {
                throw new \Exception('Order not found');
            }

            // 4. Update orders table
            $order->status = 'Cancelled';
            $order->cancelled_at = Carbon::now();

            // 5. Update order_request table
            $orderRequest = OrderRequest::where('order_id', $orderId)->first();
            if ($orderRequest) {
                $orderRequest->status = 'Cancelled';
                $orderRequest->save();
            }

            //Create order for Cancelled order
            if ($order->status === 'Cancelled') {
                $this->createCancelledRequest($order);
                $order->status = 'Cancelled';
                $order->save();
            }

            // 6. Save changes
            if (!$order->save()) {
                throw new \Exception('Failed to save order changes');
            }

            // 7. Verify updates
            $order->refresh();
            if ($order->status !== 'Cancelled' || $order->cancelled_at === null) {
                throw new \Exception('Order changes not persisted');
            }

            if ($orderRequest) {
                $orderRequest->refresh();
                if ($orderRequest->status !== 'Cancelled') {
                    throw new \Exception('OrderRequest changes not persisted');
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Successfully cancelled the order',
                'data' => [
                    'order_id' => $orderId,
                    'status' => $order->status,
                    'cancelled_at' => $order->cancelled_at,
                    'request_status' => $orderRequest ? $orderRequest->status : null
                ],
                'redirect_url' => route('agent.orders') . "?tab=all-orders"
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Order cancellation failed', [
                'error' => $e->getMessage(),
                'input_id' => $encryptedId ?? null,
                'order_id' => $orderId ?? null,
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel order: ' . $e->getMessage()
            ], 500);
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

            $customer = \Stripe\Customer::retrieve($customer_id);
            $paymentMethodId = $customer->invoice_settings->default_payment_method;

            $paymentIntent = PaymentIntent::create([
                'amount' => $amount * 100,
                'currency' => 'usd',
                'customer' => $customer_id,
                'payment_method' => $paymentMethodId,
                'off_session' => true, // Use saved card without customer interaction
                'confirm' => true,
                'description' => $description,
            ]);

            Log::info('Payment successful', ['payment_intent_id' => $paymentIntent->id]);

            return response()->json([
                'success' => true,
                'payment_intent_id' => $paymentIntent->id,
                'status' => $paymentIntent->status,
            ]);
        } catch (\Stripe\Exception\CardException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'requires_action' => $e->getError()->payment_intent->status === 'requires_action',
            ]);
        }
    }


    //When Order Complete closed chat
    public function completeOrder($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->status = 'Completed';
        $order->save();

        // Close the chat session
        ChatTicket::where('order_id', $order->id)->update(['status' => 'Closed']);

        return response()->json(['message' => 'Order completed. Chat closed.']);
    }

    //When Driver Cancel Order
    protected function createCancelledRequest($order)
    {
        // Create a new order record for the dropoff
        $cancelledOrder = new Order();
        $cancelledOrder->order_id = $order->order_id;
        $cancelledOrder->open_house_address = $order->open_house_address;
        $cancelledOrder->open_house_address_lat_long = $order->open_house_address_lat_long;
        $cancelledOrder->open_house_address_date = $order->open_house_address_date;
        $cancelledOrder->open_house_address_time = $order->open_house_address_time;
        $cancelledOrder->open_house_address_sign_placement_time = $order->open_house_address_sign_placement_time;
        $cancelledOrder->signs_pick_up_address_from_agent = $order->signs_pick_up_address_from_agent;
        $cancelledOrder->signs_pick_up_address_from_agent_lat_long = $order->signs_pick_up_address_from_agent_lat_long;
        $cancelledOrder->signs_pick_up_address_from_agent_date = $order->signs_pick_up_address_from_agent_date;
        $cancelledOrder->signs_pick_up_address_from_agent_time = $order->signs_pick_up_address_from_agent_time;
        $cancelledOrder->signs_drop_off_address_to_agent = $order->signs_drop_off_address_to_agent;
        $cancelledOrder->signs_drop_off_address_to_agent_lat_long = $order->signs_drop_off_address_to_agent_lat_long;
        $cancelledOrder->signs_drop_off_address_to_agent_date = $order->signs_drop_off_address_to_agent_date;
        $cancelledOrder->signs_drop_off_address_to_agent_time = $order->signs_drop_off_address_to_agent_time;
        $cancelledOrder->placement_pricing_id = $order->placement_pricing_id;
        $cancelledOrder->charges = $order->charges;
        $cancelledOrder->original_amount = $order->original_amount;
        $cancelledOrder->signs_location = $order->signs_location;
        $cancelledOrder->attachments = $order->attachments;
        $cancelledOrder->instructions = $order->instructions;
        $cancelledOrder->no_of_signs = $order->no_of_signs;
        $cancelledOrder->status = 'Pending';
        $cancelledOrder->request_status = 'Pending';
        $cancelledOrder->added_by = $order->added_by;
        $cancelledOrder->sign_placed = $order->sign_placed;
        $cancelledOrder->save();
    }

}
