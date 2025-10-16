<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'documents_count' => $this['documentsCount'],
            'payments_count'  => $this['paymentsCount'],
            'invoices_count'  => $this['invoicesCount'],
            'brokers_count'   => $this['brokersCount'],
        ];
    }
}
