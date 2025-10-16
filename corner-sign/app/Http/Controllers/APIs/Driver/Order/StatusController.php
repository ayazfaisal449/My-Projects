<?php

namespace App\Http\Controllers\APIs\Driver\Order;

use App\Models\Order;
use App\Helpers\FileUpload;
use App\Models\OrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\OrdersResource;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\APIs\BaseController;
use App\Http\Resources\Driver\DriverResource;
use App\Services\NotificationService;
use App\Models\User;

class StatusController extends BaseController
{
    // Update Request Status (Full Service, Sign Pickup only, Sign Dropoff only)
    public function update(Request $request)
    {
        try {
            $validator = Validator::make([
                'request_status' => $request->request_status,
                'status_reason' => $request->status_reason
            ], [
                'request_status' => ['required', 'in:Pending,Full Service,Sign Pickup only,Sign Dropoff only'],
                'status_reason' => ['nullable', 'string', 'max:255'],
            ]);

            if ($validator->fails()) {
                Log::info('Update order status validation error', ['Error' => $validator->errors()]);
                return $this->sendError('Validation error.', $validator->errors(), 422);
            }

            $orderId = $request->order_uid ?? null;
            $order = Order::find($orderId);

            if (!$order) {
                Log::info('Order not found', ['order_id' => $orderId]);
                return $this->sendError('Order not found.', [], 404);
            }

            $order->request_status = $request->request_status;

            if ($request->request_status === 'Completed') {
                $order->completed_at = now();
            } elseif ($request->request_status === 'Cancelled') {
                $order->cancelled_at = now();
                $order->status_reason = $request->status_reason;
            }

            $order->save();

            // Prepare data for order_requests table
            $orderRequestData = [
                'request_status' => $request->request_status,
                'status' => 'Pending',
                'accepted_at' => now(),
            ];

            // Set order_type based on request_status
            if ($request->request_status === 'Sign Pickup only') {
                $orderRequestData['order_type'] = 'Sign Pickup only';
            } elseif ($request->request_status === 'Sign Dropoff only') {
                $orderRequestData['order_type'] = 'Sign Dropoff only';
            }

            // ✅ Create or update `order_requests` table record
            OrderRequest::updateOrCreate(
                [
                    'order_id' => $order->id,
                    'driver_id' => auth()->id(),
                ],
                $orderRequestData
            );

            // Realtime Notification: Driver accepted/updated request → Agent
            try {
                if ($order->added_by) {
                    $agent = User::find($order->added_by);
                    if ($agent && $agent->email) {
                        $msg = $request->request_status === 'Full Service'
                            ? 'Driver accepted your order'
                            : 'Request status updated to ' . $request->request_status;
                        app(NotificationService::class)->sendCustomNotification(
                            $agent,
                            $msg,
                            ['order_id' => $order->id, 'request_status' => $request->request_status]
                        );
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Failed to send driver request notification to agent', ['error' => $e->getMessage()]);
            }

            return $this->sendResponse(
                new DriverResource($order),
                'Order status updated successfully.'
            );
        } catch (\Exception $e) {
            Log::error('Unable to update order status', [
                'Error' => $e->getMessage(),
                'order_id' => $orderId
            ]);
            return $this->sendError('Unable to update order status.', $e->getMessage(), 422);
        }
    }

    public function updateOrderStatus(Request $request)
    {
        try {
            $orderId = $request->order_uid ?? null;
            $order = Order::find($orderId);

            if (!$order) {
                Log::info('Order not found', ['order_id' => $orderId]);
                return $this->sendError('Order not found.', [], 404);
            }

            // Get the associated order request
            $orderRequest = OrderRequest::where('order_id', $orderId)
                ->where('driver_id', auth()->id())
                ->first() ?? [];

            // Determine which status flow to use based on request_status
            $statusFlow = $this->getStatusFlow($orderRequest);

            $currentStatus = $order->status;
            $futureStatus = null;

            // Handle "Review by Agent" status FIRST to prevent auto-approval
            if ($currentStatus === 'Review by Agent') {
                // For resubmission, go back to "Signs Placed For Open House"
                $futureStatus = 'Signs Placed For Open House';
            }
            // Handle "Approved By Agent" case
            elseif ($currentStatus === 'Approved By Agent') {
                //split order pickup
                if ($orderRequest && $orderRequest->order_type === 'Sign Pickup only') {
                    // Handle pickup-only completion
                    $futureStatus = 'Completed';
                    $order->status = $futureStatus;
                    // $order->status = now();
                } else {
                    // For other services, continue normal flow
                    $currentIndex = array_search($currentStatus, $statusFlow);
                    if ($currentIndex !== false && isset($statusFlow[$currentIndex + 1])) {
                        $futureStatus = $statusFlow[$currentIndex + 1];
                    }
                }
            } else {
                // Normal flow progression for other statuses
                $currentIndex = array_search($currentStatus, $statusFlow);
                if ($currentIndex !== false && isset($statusFlow[$currentIndex + 1])) {
                    $futureStatus = $statusFlow[$currentIndex + 1];
                }
            }


            // ✅ FIXED: Validate images BEFORE updating status
            $this->validateStatusImages($request, $futureStatus, $orderRequest);

            // ✅ FIXED: Update status only after successful validation
            if ($futureStatus) {
                $order->status = $futureStatus;

                // Set timestamps for completion/cancellation
                if ($futureStatus === 'Completed') {
                    $order->status = now();
                } elseif ($futureStatus === 'Cancelled') {
                    $order->cancelled_at = now();
                    $order->status_reason = $request->status_reason;
                }
            }

            // ✅ Handle image uploads after validation
            $this->handleStatusImages($order, $request, $futureStatus);

            $order->save();

            // Update order request if exists
            if ($orderRequest) {
                $orderRequest->status = $order->status;
                $orderRequest->save();
            }

            // Send notifications
            $this->sendStatusNotification($order);

            // Send specific notification for Review by Agent status
            if ($futureStatus === 'Review by Agent') {
                $this->sendReviewNotification($order);
            }

            return $this->sendResponse(
                new OrdersResource($order),
                'Order status updated successfully.'
            );
        } catch (\Exception $e) {
            Log::error('Unable to update order status', [
                'Error' => $e->getMessage(),
                'order_id' => $orderId
            ]);
            return $this->sendError('Unable to update order status.', $e->getMessage(), 422);
        }
    }

    protected function getStatusFlow($orderRequest)
    {
        switch ($orderRequest->request_status) {
            case 'Sign Pickup only':
                return [
                    'Pending',
                    'Started',
                    'Signs Picked Up From Agent',
                    'Signs Placed For Open House',
                    'Review by Agent', // Driver can resubmit from this status
                    'Approved By Agent',
                ];

            case 'Sign Dropoff only':
                return [
                    'Pending',
                    'Started',
                    'Signs Dropped Off To Agent',
                ];

            default: // Full Service
                return [
                    'Pending',
                    'Started',
                    'Signs Picked Up From Agent',
                    'Signs Placed For Open House',
                    'Review by Agent', // Driver can resubmit from this status
                    'Approved By Agent',
                    'Signs Dropped Off To Agent',
                ];
        }
    }

    protected function validateStatusImages($request, $futureStatus, $orderRequest)
    {
        $rules = [];

        if ($futureStatus === 'Signs Placed For Open House') {
            $rules['sign_placed_images'] = 'required|array|min:1';
            $rules['sign_placed_images.*'] = 'image|mimes:jpeg,png,jpg|max:2048';
        }

        if ($futureStatus === 'Signs Dropped Off To Agent') {
            $rules['sign_dropoff_images'] = 'required|array|min:1';
            $rules['sign_dropoff_images.*'] = 'image|mimes:jpeg,png,jpg|max:2048';
        }

        if (!empty($rules)) {
            validator($request->all(), $rules)->validate();
        }
    }

    protected function handleStatusImages($order, $request, $futureStatus)
    {
        if (
            $futureStatus === 'Signs Placed For Open House' &&
            $request->hasFile('sign_placed_images')
        ) {

            $attachments = [];
            foreach ($request->file('sign_placed_images') as $key => $image) {
                $attachments[$key] = FileUpload::FileUpload($image, "order-images");
            }
            $order->sign_placed = json_encode($attachments);
        }

        if (
            $futureStatus === 'Signs Dropped Off To Agent' &&
            $request->hasFile('sign_dropoff_images')
        ) {

            $attachments = [];
            foreach ($request->file('sign_dropoff_images') as $key => $image) {
                $attachments[$key] = FileUpload::FileUpload($image, "order-images");
            }
            $order->sign_dropoff = json_encode($attachments);
        }
    }

    protected function sendStatusNotification($order)
    {
        try {
            if ($order->added_by) {
                $agent = User::find($order->added_by);
                if ($agent && $agent->email) {
                    $msg = in_array($order->status, [
                        'Started',
                        'Signs Picked Up From Agent',
                        'Signs Placed For Open House',
                        'Review by Agent',
                        'Signs Dropped Off To Agent'
                    ])
                        ? 'Order status updated to ' . $order->status
                        : 'Order status updated';
                    app(NotificationService::class)->sendCustomNotification(
                        $agent,
                        $msg,
                        ['order_id' => $order->id, 'status' => $order->status]
                    );
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to send driver status notification to agent', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Send specific notification for Review by Agent status
     */
    protected function sendReviewNotification($order)
    {
        try {
            if ($order->added_by) {
                $agent = User::find($order->added_by);
                if ($agent && $agent->email) {
                    app(NotificationService::class)->sendCustomNotification(
                        $agent,
                        'Work submitted for review - Order #' . $order->order_id,
                        [
                            'order_id' => $order->id,
                            'status' => 'Review by Agent',
                            'event' => 'work_submitted_for_review'
                        ]
                    );
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to send review notification to agent', ['error' => $e->getMessage()]);
        }
    }
}
