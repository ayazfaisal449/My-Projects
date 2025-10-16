<?php
namespace App\Http\Controllers;

use App\Models\StripeAccount;
use App\Models\StripeTransfer;
use App\Models\User;
use App\Notifications\TransferNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class StripeWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        try {
            $event        = $this->verifyWebhook($request);
            $stripeObject = $event->data->object;

            Log::info("Stripe webhook: {$event->type}", ['id' => $stripeObject->id]);

            return match ($event->type) {
                'account.updated' => $this->handleAccountUpdated($stripeObject),
                'transfer.created' => $this->handleTransferPaid($stripeObject),
                'transfer.failed' => $this->handleTransferFailed($stripeObject),
                'transfer.reversed' => $this->handleTransferReversed($stripeObject),
                default => response()->json(['status' => 'unhandled'])
            };

        } catch (\Exception $e) {
            Log::error("Webhook error: {$e->getMessage()}");
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    private function verifyWebhook(Request $request): \Stripe\Event
    {
        return \Stripe\Webhook::constructEvent(
            $request->getContent(),
            $request->header('Stripe-Signature'),
            config('services.stripe.webhook_secret')
        );
    }

    protected function handleAccountUpdated(\Stripe\Account $account)
    {
        StripeAccount::where('account_id', $account->id)->update([
            'charges_enabled' => $account->charges_enabled,
            'payouts_enabled' => $account->payouts_enabled,
            'status'          => $account->status,
        ]);

        return response()->json(['status' => 'success']);
    }

    protected function handleTransferPaid(\Stripe\Transfer $transfer)
    {
        $transferRecord = $this->updateTransferStatus($transfer->id, 'paid');

        $transferRecord->user->notify(new TransferNotification(
            status: 'paid',
            amount: $transfer->amount / 100,
            currency: $transfer->currency,
            transferId: $transfer->id,
        ));

        return response()->json(['status' => 'success']);
    }

    protected function handleTransferFailed(\Stripe\Transfer $transfer)
    {
        $transferRecord = $this->updateTransferStatus($transfer->id, 'failed');

        $transferRecord->user->notify(new TransferNotification(
            status: 'failed',
            amount: $transfer->amount / 100,
            currency: $transfer->currency,
            transferId: $transfer->id,
            reason: $transfer->failure_message ?? 'Unknown error'
        ));

        return response()->json(['status' => 'success']);
    }

    protected function handleTransferReversed(\Stripe\Transfer $transfer)
    {
        $transferRecord = $this->updateTransferStatus($transfer->id, 'reversed');

        $transferRecord->user->notify(new TransferNotification(
            status: 'reversed',
            amount: $transfer->amount / 100,
            currency: $transfer->currency,
            transferId: $transfer->id,
        ));

        return response()->json(['status' => 'success']);
    }

    protected function updateTransferStatus(string $stripeTransferId, string $status): StripeTransfer
    {
        $transfer = StripeTransfer::with('user')
            ->where('stripe_transfer_id', $stripeTransferId)
            ->firstOrFail();

        $transfer->update(['status' => $status]);
        return $transfer;
    }
}
