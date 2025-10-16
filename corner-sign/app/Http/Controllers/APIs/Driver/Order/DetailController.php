<?php

namespace App\Http\Controllers\APIs\Driver\Order;

use App\Http\Controllers\APIs\BaseController;
use App\Http\Resources\Driver\DriverResource;
use App\Http\Resources\OrdersResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DetailController extends BaseController
{
    public function show($orderId)
    {
        try {
            // Remove validator since we're using route model binding
            $order = Order::find($orderId);

            if (!$order) {
                Log::info('Order not found', ['order_id' => $orderId]);
                return $this->sendError('Order not found.', [], 404);
            }

            $response = new OrdersResource($order);

            Log::info('Driver order detail retrieved successfully');
            return $this->sendResponse($response, 'Driver order detail retrieved successfully.');

        } catch (\Exception $e) {
            Log::error('Unable to get driver order detail', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to get driver order detail.', $e->getMessage(), 422);
        }
    }
}
