<?php

namespace App\Http\Controllers\Admin\Holiday;

use App\Models\Holiday;
use Illuminate\Http\Request;
use App\Helpers\ResponseMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class HolidayController extends Controller
{
    public function upcomingHoliday()
    {
        $holidays = Holiday::where('start_date', '>', now())->where('status', 'Active')->orderBy('start_date', 'asc')->get();
        return view('admin.dashboard.upcoming_holiday', compact('holidays'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'title' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
            ],
            [
                'title' => 'Title is required.',
                'start_date' => 'Start date is required.',
                'end_date' => 'End date is required.',
            ],
        );

        try {
            DB::beginTransaction();

            $service = Holiday::create([
                'title' => $request->title,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'added_by' => auth()->id(),
            ]);

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Holiday added successfully.');
            $response['redirect_url'] = route('admin.dashboard.upcoming.holiday');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Holiday creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the Holiday information. Please try again later.');
            return response()->json($response);
        }
    }
}
