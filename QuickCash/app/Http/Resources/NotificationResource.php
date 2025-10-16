<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'id'               => $this->id,
            'type'             => $this->getCleanNotificationType(),
            'message'          => $this->data['message'] ?? null,
            'data'             => [
                'action_url' => $this->data['action_url'] ?? null,
                'status'     => $this->data['status'] ?? null,
                'amount'     => $this->when(
                    isset($this->data['amount']),
                    function () {
                        return [
                            'raw'       => $this->data['amount'],
                            'formatted' => '$' . number_format($this->data['amount'], 2),
                        ];
                    }
                ),
                'reason'     => $this->data['reason'] ?? null,
                'time'       => $this->data['time'] ?? null,
            ],
            // 'icon'             => $this->getNotificationIcon(),
            'is_read'          => ! is_null($this->read_at),
            'created_at'       => $this->created_at->toISOString(),
            'created_at_human' => $this->created_at->diffForHumans(),
            'read_at'          => $this->when($this->read_at, $this->read_at?->toISOString()),
        ];
    }

    /**
     * Get the appropriate icon for the notification type
     *
     * @return array
     */
    private function getNotificationIcon(): array
    {
        if (Str::contains($this->type, 'BrokerConnection')) {
            if (isset($this->data['status']) && $this->data['status'] === 'approved') {
                return [
                    'type'  => 'fas fa-handshake',
                    'color' => 'text-success',
                ];
            } else {
                return [
                    'type'  => 'fas fa-handshake',
                    'color' => 'text-danger',
                ];
            }
        }

        if (Str::contains($this->type, 'Invoice')) {
            if (isset($this->data['status']) && $this->data['status'] === 'approved') {
                return [
                    'type'  => 'fas fa-file-invoice',
                    'color' => 'text-primary',
                ];
            } elseif (isset($this->data['status']) && $this->data['status'] === 'advance_paid') {
                return [
                    'type'  => 'fas fa-money-bill-wave',
                    'color' => 'text-success',
                ];
            } else {
                return [
                    'type'  => 'fas fa-receipt',
                    'color' => 'text-info',
                ];
            }
        }

        // Default icon
        return [
            'type'  => 'fas fa-bell',
            'color' => 'text-primary',
        ];
    }
    private function getCleanNotificationType(): string
    {
        // Extract class name from full namespace
        $className = class_basename($this->type);

        // Convert to readable format
        $cleanType = preg_replace('/([A-Z])/', ' $1', $className);
        $cleanType = trim($cleanType);
        $cleanType = str_replace('Notification', '', $cleanType);
        $cleanType = trim($cleanType);

        // Handle specific cases
        $typeMap = [
            'Invoice Status'    => 'invoice_status',
            'Broker Connection' => 'broker_connection',
            'Payment'           => 'payment',
            'Invoice'           => 'invoice',
            'User'              => 'user',
            'System'            => 'system',
        ];

        return $typeMap[$cleanType] ?? strtolower(str_replace(' ', '_', $cleanType));
    }
}
