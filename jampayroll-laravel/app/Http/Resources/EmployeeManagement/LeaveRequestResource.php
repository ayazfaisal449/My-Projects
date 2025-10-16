<?php

namespace App\Http\Resources\EmployeeManagement;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeaveRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): ?array
    {
        if($this->resource) {
            $totalDays = Carbon::parse($this->start_date)->diffInDays(Carbon::parse($this->end_date));

            // Determine status text
            $statusText = '';
            if ($this->status === 'pending') {
                $statusText = 'Pending';
            } elseif ($this->status === 'approved') {
                $statusText = 'Approved';
            } elseif ($this->status === 'cancelled') {
                $statusText = 'Cancelled';
            }

            return [
                'id' => $this->id,
                'leave_type' => $this->leaveType->title ?? '',
                'duration' => $totalDays.' '.($totalDays == 1 ? 'day' : 'days'),
                'start_date' => Carbon::parse($this->start_date)->format('d F Y'),
                'end_date' => Carbon::parse($this->end_date)->format('d F Y'),
                'status' => $statusText,
                'reason' => $this->reason,
            ];
        }

        return null;
    }
}
