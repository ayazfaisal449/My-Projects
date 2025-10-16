<?php

namespace App\Http\Controllers\APIs\Search;

use App\Http\Controllers\APIs\BaseController;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SearchController extends BaseController
{
    //
    public function searchOrders(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'search_term' => 'nullable|string',
                'date_from' => 'nullable|date',
                'date_to' => 'nullable|date|after_or_equal:date_from',
                'status' => 'nullable|string',
                'request_status' => 'nullable|string',
                'order_type' => 'nullable|string',
                'min_amount' => 'nullable|numeric',
                'max_amount' => 'nullable|numeric',
                'sort_by' => 'nullable|in:created_at,updated_at,charges',
                'sort_order' => 'nullable|in:asc,desc',
            ]);

            if ($validator->fails()) {
                return $this->sendError('Validation Error', $validator->errors(), 422);
            }

            $query = Order::with(['userInfo', 'orderRequest']);

            // Search term (general search across multiple fields)
            if ($request->has('search')) {
                $searchTerm = $request->search;

                $query->where(function ($q) use ($searchTerm) {
                    $q->where('pickup_location', 'like', "%{$searchTerm}%")
                        ->orWhere('dropoff_location', 'like', "%{$searchTerm}%")
                        ->orWhere('status', 'like', "%{$searchTerm}%")
                        ->orWhere('charges', 'like', "%{$searchTerm}%")
                        ->orWhereHas('userInfo', function ($q) use ($searchTerm) {
                            // ✅ FIX: users table usually has first_name + last_name + email
                            $q->where('first_name', 'like', "%{$searchTerm}%")
                                ->orWhere('last_name', 'like', "%{$searchTerm}%")
                                ->orWhere('email', 'like', "%{$searchTerm}%");
                        });
                });
            }

            // Date range filter
            if ($request->has('date_from') && $request->has('date_to')) {
                $query->whereBetween('created_at', [
                    $request->date_from . ' 00:00:00',
                    $request->date_to . ' 23:59:59'
                ]);
            }

            // Status filters
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('request_status')) {
                $query->where('request_status', $request->request_status);
            }

            if ($request->has('order_type')) {
                $query->where('order_type', $request->order_type);
            }

            // Amount range
            if ($request->has('min_amount')) {
                $query->where('charges', '>=', $request->charges);
            }

            if ($request->has('max_amount')) {
                $query->where('charges', '<=', $request->charges);
            }

            // Sorting
            $sortBy = $request->sort_by ?? 'created_at';
            $sortOrder = $request->sort_order ?? 'desc';
            $query->orderBy($sortBy, $sortOrder);

            // Get the orders without pagination
            $orders = $query->get();

            // JSON decode specific fields in the orders
            $orders = $orders->map(function ($order) {
                // Decode JSON fields if they exist
                $order->open_house_address_lat_long = json_decode($order->open_house_address_lat_long, true);
                $order->signs_pick_up_address_from_agent_lat_long = json_decode($order->signs_pick_up_address_from_agent_lat_long, true);
                $order->signs_drop_off_address_to_agent_lat_long = json_decode($order->signs_drop_off_address_to_agent_lat_long, true);
                $order->signs_location = json_decode($order->signs_location, true);

                // Decode additional JSON fields
                $order->attachments = json_decode($order->attachments, true);
                $order->sign_placed = json_decode($order->sign_placed, true);
                $order->sign_dropoff = json_decode($order->sign_dropoff, true);

                return $order;
            });

            return $this->sendResponse($orders, 'Orders retrieved successfully with filters');

        } catch (\Exception $e) {
            Log::error('Search Error', ['error' => $e->getMessage()]);
            return $this->sendError('Search Error', $e->getMessage(), 500);
        }
    }
}
