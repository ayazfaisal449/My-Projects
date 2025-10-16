<?php
namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;

class StripeController extends Controller
{
    protected $stripeService;

    public function __construct(StripeService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

    public function connectAccount(Request $request)
    {
        try {
            $user = $request->user();

            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            // Create account if doesn't exist
            if (! $user->stripeAccount) {
                try {
                    $account = $this->stripeService->createConnectAccount($user);
                } catch (\Exception $e) {
                    Log::error('Stripe account creation failed: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to create Stripe account',
                        'error'   => $e->getMessage(),
                    ], 500);
                }
            } else {
                $account = $user->stripeAccount;
            }

            // Validate account exists
            if (! $account) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stripe account not found',
                ], 404);
            }

            // Create onboarding link
            try {
                $onboardingUrl = $this->stripeService->createAccountLink(
                    $account->account_id,
                    config('app.url') . '/api/client/stripe/callback',
                    config('app.url') . '/api/client/stripe/callback'
                );
            } catch (ApiErrorException $e) {
                Log::error('Stripe account link creation failed: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create Stripe onboarding link',
                    'error'   => $e->getMessage(),
                ], 500);
            }

            return response()->json([
                'success'        => true,
                'onboarding_url' => $onboardingUrl,
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe connect error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Callback after Stripe onboarding
     */
    public function callback(Request $request)
    {
        try {
            $user = $request->user();

            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            if (! $user->stripeAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stripe account not found',
                ], 404);
            }

            // Update account status
            try {
                $stripeAccount = $this->stripeService->retrieveAccount($user->stripeAccount->account_id);
            } catch (ApiErrorException $e) {
                Log::error('Stripe account retrieval failed: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to retrieve Stripe account information',
                    'error'   => $e->getMessage(),
                ], 500);
            }

            try {
                $user->stripeAccount->update([
                    'charges_enabled' => $stripeAccount->charges_enabled,
                    'payouts_enabled' => $stripeAccount->payouts_enabled,
                    'requirements'    => $stripeAccount->requirements,
                    'status'          => $stripeAccount->status ?? 'incomplete',
                ]);
            } catch (\Exception $e) {
                Log::error('Stripe account update failed: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update Stripe account',
                    'error'   => $e->getMessage(),
                ], 500);
            }

            return response()->json([
                'success'         => true,
                'account_status'  => $stripeAccount->status,
                'charges_enabled' => $stripeAccount->charges_enabled,
                'payouts_enabled' => $stripeAccount->payouts_enabled,
                'message'         => 'Stripe account successfully updated',
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe callback error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get current account status
     */
    public function accountStatus(Request $request)
    {
        try {
            $user = $request->user();

            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            if (! $user->stripeAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'No Stripe account found',
                ], 404);
            }

            // Refresh account status from Stripe
            try {
                $stripeAccount = $this->stripeService->retrieveAccount($user->stripeAccount->account_id);
            } catch (ApiErrorException $e) {
                Log::error('Stripe account retrieval failed: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to retrieve Stripe account information',
                    'error'   => $e->getMessage(),
                ], 500);
            }

            return response()->json([
                'success' => true,
                'account' => [
                    'status'          => $stripeAccount->status,
                    'charges_enabled' => $stripeAccount->charges_enabled,
                    'payouts_enabled' => $stripeAccount->payouts_enabled,
                    'requirements'    => $stripeAccount->requirements,
                ],
                'message' => 'Stripe account status retrieved successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe account status error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function createLoginLink(Request $request)
    {
        try {
            $user = $request->user();

            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            if (! $user->stripeAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'No Stripe account found',
                ], 404);
            }

            try {
                $loginUrl = $this->stripeService->createLoginLink($user->stripeAccount->account_id);
            } catch (ApiErrorException $e) {
                Log::error('Stripe login link creation failed: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create Stripe dashboard login link',
                    'error'   => $e->getMessage(),
                ], 500);
            }

            return response()->json([
                'success'   => true,
                'login_url' => $loginUrl,
                'message'   => 'Stripe dashboard login link created successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe login link error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
