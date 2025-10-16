<?php

namespace App\Http\Controllers\APIs\Guest\Dashboard;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Controllers\APIs\BaseController;
use App\Http\Resources\OrdersResource;

class DashboardController extends BaseController
{
    //
    public function index(Request $request)
    {
        try {
            $status = $request->input('status', 'all');

            $availableOrders = Order::available()->get();

            $response = [
                'all_orders' => OrdersResource::collection($availableOrders),
            ];

            Log::info('Guest dashboard data retrieved successfully');
            return $this->sendResponse($response, 'Guest dashboard data retrieved successfully.');

        } catch (\Exception $e) {
            Log::error('Unable to get Guest dashboard data', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->sendError('Unable to get Guest dashboard data.', $e->getMessage(), 422);
        }
    }
}
