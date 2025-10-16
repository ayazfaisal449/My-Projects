<?php

namespace App\Http\Controllers\Admin\Booking;

use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\RoomCategory;
use App\Models\RoomType;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RoomCategoryController extends Controller
{
    public function index()
    {
        $room_categories =  RoomCategory::where('added_by', auth()->user()->id)->get();
        return view('admin.hotels.room_category', compact('room_categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:250',
        ]);

        try {
            DB::beginTransaction();

            $addRoomCategory = RoomCategory::create([
                'name' => $request->name,
                'added_by' => auth()->user()->id,
            ]);

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Room category added successfully.');
            $response['redirect_url'] = route('admin.room.category.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the room category information. Please try again later.');
            Log::info('The system is unable to add the room category information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:250',
        ]);
        try {
            $roomCategory_id = Crypt::decrypt($id);
            $roomCategory = RoomCategory::findOrFail($roomCategory_id);

            DB::beginTransaction();

            $roomCategory->name = $request->name;
            $roomCategory->save();

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Room category updated successfully.');
            $response['redirect_url'] = route('admin.room.category.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the room category information. Please try again later.');
            Log::info('The system is unable to update the room category information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $roomCategory_id = Crypt::decrypt($id);
            $roomCategory = RoomCategory::findOrFail($roomCategory_id);
            $roomCategory->delete();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Room category removed successfully.');

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the room category. Please try again later.');
            Log::info('The system is unable to remove the room category. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
}
