<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class AttendanceHistoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $clockIn = Carbon::parse($this->clock_in);
        $clockOut = Carbon::parse($this->clock_out);
        $diff = $clockOut->diff($clockIn);

        // Calculate the overtime hours 
        $workedMinutes = abs($clockOut->diffInMinutes($clockIn)); // total worked time in minutes, always positive 
        $payableMinutes = ($attendance->employee->companyDetails->per_day ?? 8) * 60; // convertpayable hours to minutes 
        $overtimeMinutes = max(0, $workedMinutes - $payableMinutes); // avoid negative values 
        $overtimeHours = floor($overtimeMinutes / 60); 
        $overtimeRemainingMinutes = $overtimeMinutes % 60;

        return [
            // 'is_weekend' => $clockIn->isWeekend(),
            'clock_in' => $clockIn->format('H:i'),
            'clock_out' => $clockOut->format('H:i'),
            'attendance' => match($this->status) {
                'present' => 'P',
                'absent' => 'A',
                'leave' => 'L',
                'weekend' => 'W',
                'sick' => 'SL',
                default => '',
            },
            'attendance_full' => $this->leaveType->title ?? ucfirst($this->status),
            'total_hours' => (isset($this->clock_in) && isset($this->clock_out)) ? $diff->h . ' hrs ' . $diff->i . ' mins' : 'N/A',
            'payable_hours' => $this->employee->companyDetails->per_day ?? '',
            'overtime' => (isset($this->clock_in) && isset($this->clock_out)) ? $overtimeHours. 'hrs' .$overtimeRemainingMinutes.' mins' : 'N/A',
        ];
    }
}