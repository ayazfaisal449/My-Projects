<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class AffirmClient
{
    private string $public;
    private string $private;
    private string $base;

    public function __construct()
    {
        $this->public  = config('affirm.public_key');
        $this->private = config('affirm.private_key');
        $mode          = config('affirm.mode', 'sandbox');
        $this->base    = rtrim(config("affirm.base_urls.$mode"), '/');
    }

    private function client()
    {
        return Http::withBasicAuth($this->public, $this->private)
            ->asJson()
            ->acceptJson()
            ->timeout(20);
    }

    public function authorize(string $checkoutToken, string $orderId)
    {
        return $this->client()->post($this->base . '/api/v1/transactions', [
            'transaction_id' => $checkoutToken, // yes, this is the checkout_token
            'order_id'       => $orderId,
        ]);
    }

    public function capture(string $transactionId, int $amount, ?string $carrier = null, ?string $tracking = null, ?string $orderId = null)
    {
        $payload = ['amount' => $amount];
        if ($orderId) {
            $payload['order_id'] = $orderId;
        }

        if ($carrier) {
            $payload['shipping_carrier'] = $carrier;
        }

        if ($tracking) {
            $payload['shipping_confirmation'] = $tracking;
        }

        return $this->client()->post($this->base . "/api/v1/transactions/{$transactionId}/capture", $payload);
    }

    public function refund(string $transactionId, int $amount)
    {
        return $this->client()->post($this->base . "/api/v1/transactions/{$transactionId}/refund", [
            'amount' => $amount,
        ]);
    }

    public function void(string $transactionId)
    {
        return $this->client()->post($this->base . "/api/v1/transactions/{$transactionId}/void");
    }

    public function get(string $transactionId)
    {
        return $this->client()->get($this->base . "/api/v1/transactions/{$transactionId}");
    }
}
