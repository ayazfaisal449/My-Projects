<?php

namespace App\Http\Resources\Dashboard;

use Carbon\Carbon;
use App\Models\TimeTracking;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceStructureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $employeeId = auth()->user()->employee->id;
        $year = $request->input('year', Carbon::now()->year);
        $month = $request->input('month', Carbon::now()->month);
        $status = $request->input('status');

        // Create Carbon instances for the start and end of the requested month
        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = Carbon::create($year, $month, 1)->endOfMonth();

        // Get all days in current month
        $daysInMonth = collect();
        $currentDay = $startOfMonth->copy();

        while ($currentDay <= $endOfMonth) {
            $daysInMonth->push($currentDay->copy());
            $currentDay->addDay();
        }

        // Get all attendance for the requested month
        $query = TimeTracking::where('employee_id', $employeeId)
        ->whereBetween('clock_in', [$startOfMonth, $endOfMonth])
        ->orderBy('clock_in', 'asc');
        if($status) {
            $query->where('status', $status);
        }
        $monthlyAttendance = $query->get()->groupBy(function($item) {
            return Carbon::parse($item->clock_in)->format('Y-m-d');
        });

        // Combine days with attendance data
        $result = $daysInMonth->map(function($day) use ($monthlyAttendance) {
            $dateString = $day->format('Y-m-d');
            $attendance = $monthlyAttendance->has($dateString) ? $monthlyAttendance[$dateString] : null;
            
            return [
                'date' => $dateString,
                'day' => $day->format('l'),
                'is_weekend' => $day->isWeekend(),
                'attendance' => $attendance ? AttendanceHistoryResource::collection($attendance) : null,
                'has_attendance' => !is_null($attendance),
            ];
        });

        $finaleResponse = $result->toArray();
        return $finaleResponse;
    }
}
