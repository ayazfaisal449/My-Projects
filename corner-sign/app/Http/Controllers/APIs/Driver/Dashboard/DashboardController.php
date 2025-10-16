<?php

namespace App\Http\Controllers\APIs\Driver\Dashboard;

use App\Models\Guide;
use App\Models\Order;
use App\Models\OrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\OrdersResource;
use App\Http\Controllers\APIs\BaseController;

class DashboardController extends BaseController
{

    public function index(Request $request)
    {
        try {
            $status = $request->input('status', 'all');
            $driverId = auth()->id();

            $availableOrders = Order::available()->get();

            $response = [
                'all_orders' => OrdersResource::collection($availableOrders),
            ];

            Log::info('Driver dashboard data retrieved successfully');
            return $this->sendResponse($response, 'Driver dashboard data retrieved successfully.');

        } catch (\Exception $e) {
            Log::error('Unable to get driver dashboard data', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->sendError('Unable to get driver dashboard data.', $e->getMessage(), 422);
        }
    }

    //Guided video testing
    public function getDriverGuide(Request $request): \Illuminate\Http\JsonResponse
    {
        try {
            $guide = Guide::where('tutorial_for', 'Drivers')
                ->whereNull('deleted_at')
                ->latest()
                ->first();

            if (!$guide) {
                return response()->json([
                    'status' => false,
                    'message' => 'No guide found for drivers.',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Guide fetched successfully.',
                'data' => [
                    'title' => $guide->title,
                    // Since it's saved in public path:
                    'video_url' => url('portal/assets/upload/guide-tutorial/' . basename($guide->file)),
                    'created_at' => $guide->created_at->toDateTimeString(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
