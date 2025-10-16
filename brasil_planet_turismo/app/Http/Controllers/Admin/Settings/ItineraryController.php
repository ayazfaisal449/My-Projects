<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ItineraryController extends Controller
{

    public function create()
    {
        return view('admin.settings.itineraries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:itineraries,name',
        ]);

        try {
            DB::beginTransaction();

            Itinerary::create([
                'name' => $request->name,
                'added_by' => auth()->user()->id,
            ]);

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Itinerary added successfully.');
            $response['redirect_url'] = route('admin.profile.view', ['tab' => 'itineraries']);
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Itinerary creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the Itinerary information. Please try again later.');
            return response()->json($response);
        }
    }


    public function edit($id)
    {
        $itinerary = Itinerary::findOrFail(Crypt::decrypt($id));
        
        return view('admin.settings.itineraries.edit', compact('itinerary'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:itineraries,name,' . Crypt::decrypt($id),
        ]);

        try {
            DB::beginTransaction();

            $itinerary = Itinerary::findOrFail(Crypt::decrypt($id));
            $itinerary->update([
                'name' => $request->name,
            ]);

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Itinerary updated successfully.');
            $response['redirect_url'] = route('admin.profile.view', ['tab' => 'itineraries']);
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Itinerary update failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the Itinerary information. Please try again later.');
            return response()->json($response);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $itinerary = Itinerary::findOrFail(Crypt::decrypt($id));
            $itinerary->delete();

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Itinerary deleted successfully.');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Itinerary deletion failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to delete the Itinerary. Please try again later.');
            return response()->json($response);
        }
    }
}