<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\BoostPlanResource;
use App\Models\BoostPlan;
use Illuminate\Http\Request;

class BoostPlanController extends BaseController
{
    /**
     * Get all available boost plans for users
     */
    public function index(Request $request)
    {
        try {
            $boostPlans = BoostPlan::where('is_active', true)
                ->orderBy('credits_required', 'asc')
                ->get();

            return $this->success(
                BoostPlanResource::collection($boostPlans),
                'Boost plans retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve boost plans');
        }
    }

    /**
     * Get a specific boost plan
     */
    public function show($id)
    {
        try {
            $boostPlan = BoostPlan::where('is_active', true)
                ->findOrFail($id);

            return $this->success(
                new BoostPlanResource($boostPlan),
                'Boost plan retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve boost plan');
        }
    }
}
