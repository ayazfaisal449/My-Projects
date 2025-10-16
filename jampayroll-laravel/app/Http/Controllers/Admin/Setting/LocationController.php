<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Helpers\InitS;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class LocationController extends Controller
{
    public function settingLocation(Request $request)
    {
        try {
            $company_id = InitS::getCompanyId();

            if (!$company_id) {
                return redirect()->back()->with('error', 'Company ID not found.');
            }
            $locations = Location::where('company_id', $company_id)->orderBy('id','desc')->get();

            return view('admin.settings.location',compact('locations'));
        }
        catch (\Exception $e) {
            Log::error('Error fetching locations: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function storeLocation(Request $request)
    {
        $request->validate([
            'location_name' => 'required|string|max:255',
            'location_address' => 'required|string', 
        ]);

        try {
            // Save location
            Location::create([
                'company_id' => InitS::getCompanyId(),
                'created_by' => auth()->user()->id,
                'location_name' => $request->location_name,
                'location_address' => $request->location_address,
            ]);

            return redirect()->route('setting.location')->with('success', 'Location added successfully.');
        } catch (\Exception $e) {
            Log::error('Error Store Location: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function editLocation($id)
    {
        $locations = Location::findOrFail($id);
        return view('settings.location.form', compact('locations'));
    }

    public function updateLocation(Request $request, $id)
    {
        $request->validate([
            'location_name' => 'required|string|max:255',
            'location_address' => 'required|string',
        ]);

        try {
            $location = Location::findOrFail($id);
            $location->update([
                'location_name' => $request->location_name,
                'location_address' => $request->location_address,
            ]);

            return redirect()->route('setting.location')->with('success', 'Location updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error Update Location: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function delete($id)
    {
        try {
            $location = Location::findOrFail($id);
            $location->delete();

            return redirect()->route('setting.location')->with('success', 'Location deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error Delete Location : ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

}
