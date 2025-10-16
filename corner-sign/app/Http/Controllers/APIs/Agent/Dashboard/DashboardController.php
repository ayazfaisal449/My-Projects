<?php

namespace App\Http\Controllers\APIs\Agent\Dashboard;

use Exception;
use Carbon\Carbon;
use Stripe\Stripe;
use App\Models\Guide;
use App\Models\Order;
use App\Models\PromoCode;
use Stripe\PaymentIntent;
use App\Helpers\FileUpload;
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

class DashboardController extends BaseController
{
    public function Dashboard(): \Illuminate\Http\JsonResponse
    {
        try {
            // Get the latest 4 orders
            $latestOrders = Order::where('added_by', auth()->user()->id ?? '')
                ->orderBy('id', 'desc')
                ->take(4)
                ->get();

            // Get counts for the dashboard
            $totalOrders = Order::where('added_by', auth()->id())->count();
            $deliveredOrders = Order::where('added_by', auth()->id())
                ->where('status', 'Delivered')
                ->count();
            $completedOrders = Order::where('added_by', auth()->id())
                ->where('status', 'Completed')
                ->count();
            $completedOrders = Order::where('added_by', auth()->id())
                ->where('status', 'Completed')
                ->count();
            $inProgress = Order::where('added_by', auth()->id())
                ->whereNotIn('status', ['Cancelled', 'Pending', 'Completed'])
                ->count();


            // Prepare the response data
            $response = [
                'counts' => [
                    'total_orders' => $totalOrders,
                    'delivered_orders' => $deliveredOrders,
                    'completed_orders' => $completedOrders,
                    'in_progress' => $inProgress,
                ],
                'latest_orders' => OrdersResource::collection($latestOrders),
            ];

            Log::info('Dashboard data retrieved successfully');
            return $this->sendResponse($response, 'Dashboard data retrieved successfully.');

        } catch (Exception $e) {
            Log::error('Unable to get dashboard data.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to get dashboard data. Please try again later.', $e->getMessage(), 422);
        }
    }

    //Guide Video Function
    public function getAgentGuide(Request $request): \Illuminate\Http\JsonResponse
    {
        try {
            $guide = Guide::where('tutorial_for', 'Agents')
                ->whereNull('deleted_at')
                ->latest()
                ->first();

            if (!$guide) {
                return response()->json([
                    'status' => false,
                    'message' => 'No guide found for agents.',
                ], 200);
            }

            return response()->json([
                'status' => true,
                'message' => 'Guide fetched successfully.',
                'data' => [
                    'title' => $guide->title,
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
