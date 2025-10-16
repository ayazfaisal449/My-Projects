<?php

namespace App\Http\Resources\EmployeeManagement;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccrualHistoryRescource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): ?array
    {
        $total = (float) $this->yearly_total;
        $rounded = (int) $total == $total ? (int) $total : number_format($total, 2);
        $label = $rounded == 1 ? 'Day' : 'Days';

        return [
            'id' => $this->id,
            'leave_type' => ucwords($this->leaveType->title ?? ''),
            'yearly_total' => $rounded .' ' . $label,
            'accrued' => number_format($this->accrued, 1).' Days' ?? '',
            'used' => number_format($this->used, 1).' Days' ?? '',
            'reserved' => number_format($this->reserved, 1).' Days' ?? '',
            'rollover' => number_format($this->rollover, 1).' Days' ?? '',
            'lost' => number_format($this->lost, 1). ' Days' ?? '',
            'borrowed_last_year' => number_format($this->borrowed_last_year, 1). ' Days' ?? '',
            'pending_approval' => number_format($this->pending_approval, 1). ' Days' ?? '',
            'available_now' => number_format($this->available_now, 2). ' Days' ?? '',
        ];
    }
}
