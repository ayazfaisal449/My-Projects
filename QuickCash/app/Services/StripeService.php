<?php
// app/Services/StripeService.php

namespace App\Services;

namespace App\Services;

use App\Models\Payment;
use App\Models\StripeAccount;
use App\Models\StripeTransfer;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;

class StripeService
{
    protected $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    public function createConnectAccount(User $user): StripeAccount
    {
        $account = $this->stripe->accounts->create([
            'type'             => 'express',
            'country'          => 'US',
            'email'            => $user->email,
            'capabilities'     => [
                'transfers' => ['requested' => true],
            ],
            'business_type'    => 'individual',
            'business_profile' => [
                'url' => config('app.url'),
            ],
        ]);
        // dd($account);
        return StripeAccount::create([
            'user_id'         => $user->id,
            'account_id'      => $account->id,
            'charges_enabled' => $account->charges_enabled,
            'payouts_enabled' => $account->payouts_enabled,
            'requirements'    => $account->requirements,
            'status'          => $account->status ?? 'incomplete',
        ]);
    }

    public function createAccountLink(string $accountId, string $refreshUrl, string $returnUrl): string
    {
        $link = $this->stripe->accountLinks->create([
            'account'     => $accountId,
            'refresh_url' => $refreshUrl,
            'return_url'  => $returnUrl,
            'type'        => 'account_onboarding',
        ]);

        return $link->url;
    }

    public function retrieveAccount(string $accountId): \Stripe\Account
    {
        return $this->stripe->accounts->retrieve($accountId);
    }
    // app/Services/StripeService.php

    public function connectExistingAccount(User $user, string $accountId): StripeAccount
    {
        // Verify the account exists
        $account = $this->stripe->accounts->retrieve($accountId);

        return StripeAccount::updateOrCreate(
            ['user_id' => $user->id],
            [
                'account_id'      => $account->id,
                'charges_enabled' => $account->charges_enabled,
                'payouts_enabled' => $account->payouts_enabled,
                'requirements'    => $account->requirements ? json_encode($account->requirements) : null,
                'status'          => $account->status ?? 'complete',
            ]
        );
    }

    public function createLoginLink(string $accountId): string
    {
        $link = $this->stripe->accounts->createLoginLink($accountId);
        return $link->url;
    }

    /**
     * Create a transfer to a connected account
     */
    public function createTransfer(string $destinationAccountId, float $amount, string $currency = 'usd', array $metadata = []): array
    {
        try {
            // Convert amount to cents for Stripe
            $amountInCents = (int) ($amount * 100);

            $transfer = $this->stripe->transfers->create([
                'amount'      => $amountInCents,
                'currency'    => $currency,
                'destination' => $destinationAccountId,
                'metadata'    => $metadata,
            ]);

            return [
                'success'  => true,
                'transfer' => $transfer,
                'message'  => 'Transfer created successfully',
            ];

        } catch (\Stripe\Exception\ApiErrorException $e) {
            Log::error('Stripe transfer failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
                'message' => 'Transfer failed: ' . $e->getMessage(),
            ];
        }
    }
    public function getPlatformBalance(): array
    {
        try {
            $balance = $this->stripe->balance->retrieve();

            return [
                'success'          => true,
                'balance'          => $balance,
                'available_amount' => $balance->available[0]->amount ?? 0, // in cents
                'pending_amount'   => $balance->pending[0]->amount ?? 0,   // in cents
            ];
        } catch (\Stripe\Exception\ApiErrorException $e) {
            Log::error('Failed to retrieve platform balance: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }
    /**
     * Check if platform has sufficient funds for transfer
     */
    public function hasSufficientFunds(float $amount): bool
    {
        $balance = $this->getPlatformBalance();

        if (! $balance['success']) {
            return false;
        }

        $amountInCents = (int) ($amount * 100);
        return $balance['available_amount'] >= $amountInCents;
    }

    /**
     * Process payment transfer for a specific payment
     */
    /**
     * Process payment transfer for a specific payment
     */
    public function processPaymentTransfer(Payment $payment, bool $isAdvance = false): array
    {
        try {
            // Determine transfer amount based on payment type
            $transferAmount = $isAdvance ? $payment->advance_received : $payment->final_amount;

            // First check if platform has sufficient funds
            if (! $this->hasSufficientFunds($transferAmount)) {
                return [
                    'success' => false,
                    'message' => 'Insufficient platform funds to complete the transfer',
                ];
            }

            // Get the user's Stripe account
            $stripeAccount = StripeAccount::where('user_id', $payment->user_id)->first();

            if (! $stripeAccount) {
                return [
                    'success' => false,
                    'message' => 'No Stripe account found for this user',
                ];
            }

            // Check if account can receive transfers
            if (! $stripeAccount->charges_enabled || ! $stripeAccount->payouts_enabled) {
                return [
                    'success' => false,
                    'message' => 'Stripe account is not fully activated for transfers',
                ];
            }

            // Create metadata for the transfer
            $metadata = [
                'payment_id' => $payment->id,
                'invoice_id' => $payment->invoice_id,
                'invoice_no' => $payment->invoice->invoice_no ?? 'N/A',
                'user_id'    => $payment->user_id,
                'type'       => $isAdvance ? 'advance_payment' : 'final_payment',
            ];

            // Create the transfer
            $transferResult = $this->createTransfer(
                $stripeAccount->account_id,
                $transferAmount,
                'usd',
                $metadata
            );

            if ($transferResult['success']) {
                // Save transfer record to database
                $this->saveTransferRecord($payment, $transferResult['transfer'], $isAdvance);

                return [
                    'success'     => true,
                    'transfer_id' => $transferResult['transfer']->id,
                    'message'     => 'Payment transferred successfully',
                ];
            }

            return $transferResult;

        } catch (\Exception $e) {
            Log::error('Payment transfer failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Transfer processing failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Save transfer record to database
     */
    private function saveTransferRecord(Payment $payment, $stripeTransfer, bool $isAdvance = false): void
    {
        StripeTransfer::create([
            'payment_id'          => $payment->id,
            'user_id'             => $payment->user_id,
            'stripe_transfer_id'  => $stripeTransfer->id,
            'destination_account' => $stripeTransfer->destination,
            'amount'              => $stripeTransfer->amount / 100, // Convert back from cents
            'currency'            => $stripeTransfer->currency,
            'status'              => 'pending',
            'metadata'            => json_encode($stripeTransfer->metadata),
            'transfer_type'       => $isAdvance ? 'advance' : 'final',
            'created_at'          => now(),
        ]);
    }

    /**
     * Get transfer status from Stripe
     */
    public function getTransferStatus(string $transferId): array
    {
        try {
            $transfer = $this->stripe->transfers->retrieve($transferId);

            return [
                'success'  => true,
                'transfer' => $transfer,
                'status'   => $transfer->status ?? 'unknown',
            ];

        } catch (\Stripe\Exception\ApiErrorException $e) {
            Log::error('Failed to retrieve transfer status: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Update transfer status in database
     */
    public function updateTransferStatus(string $stripeTransferId, string $status): bool
    {
        try {
            $transfer = StripeTransfer::where('stripe_transfer_id', $stripeTransferId)->first();

            if ($transfer) {
                $transfer->update(['status' => $status]);
                return true;
            }

            return false;

        } catch (\Exception $e) {
            Log::error('Failed to update transfer status: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get account balance
     */
    public function getAccountBalance(string $accountId): array
    {
        try {
            $balance = $this->stripe->balance->retrieve([
                'stripeAccount' => $accountId,
            ]);

            return [
                'success' => true,
                'balance' => $balance,
            ];

        } catch (\Stripe\Exception\ApiErrorException $e) {
            Log::error('Failed to retrieve account balance: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Reverse a transfer (if possible)
     */
    public function reverseTransfer(string $transferId, float $amount = null, array $metadata = []): array
    {
        try {
            $reverseData = [
                'metadata' => $metadata,
            ];

            if ($amount !== null) {
                $reverseData['amount'] = (int) ($amount * 100); // Convert to cents
            }

            $reversal = $this->stripe->transfers->createReversal($transferId, $reverseData);

            return [
                'success'  => true,
                'reversal' => $reversal,
                'message'  => 'Transfer reversed successfully',
            ];

        } catch (\Stripe\Exception\ApiErrorException $e) {
            Log::error('Transfer reversal failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
                'message' => 'Transfer reversal failed: ' . $e->getMessage(),
            ];
        }
    }

}
