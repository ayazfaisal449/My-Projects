<?php

namespace App\Http\Controllers\APIs\Agent\PlacementPricing;

use App\Http\Controllers\APIs\BaseController;
use Illuminate\Http\Request;
use App\Models\PlacementPricing;
use Illuminate\Http\JsonResponse;

class PlacementPricingController extends BaseController
{
    public function getPlacementPricing()
    {
        $placementPricings = PlacementPricing::all();

        $data = $placementPricings->map(function ($item, $index) {
            $pickupOnlyPay = $item->drivers_pay > 0 ? $item->drivers_pay / 2 : 0.0;
            $dropoffOnlyPay = $item->drivers_pay > 0 ? $item->drivers_pay / 2 : 0.0;
            $allAssetGross = $item->total_cost - ($pickupOnlyPay + $dropoffOnlyPay);

            return [
                'id' => 'ID-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'sign_range' => ($item->no_of_signs_start ?? 0) . '-' . ($item->no_of_signs_end ?? 0),
                'total_cost' => round($item->total_cost ?? 0, 2),
                'drivers_pay_percent' => $item->drivers_pay ?? 0.0,
                'pickup_only_pay' => number_format($pickupOnlyPay, 2),
                'dropoff_only_pay' => number_format($dropoffOnlyPay, 2),
                'all_asset_gross' => number_format($allAssetGross, 2),
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Placement pricing fetched successfully.',
            'data' => $data,
        ]);
    }
}
