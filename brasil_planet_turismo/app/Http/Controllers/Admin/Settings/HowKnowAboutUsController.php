<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\HowKnowAboutUs;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HowKnowAboutUsController extends Controller
{

    public function create()
    {
        return view('admin.settings.how-know-about-us.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:how_know_about_us,name',
        ]);

        try {
            DB::beginTransaction();

            HowKnowAboutUs::create([
                'name' => $request->name,
                'added_by' => auth()->user()->id,
            ]);

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'How you hear from us option added successfully.');
            $response['redirect_url'] = route('admin.profile.view', ['tab' => 'how-know-about-us']);
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('How know about us creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the information. Please try again later.');
            return response()->json($response);
        }
    }


    public function edit($id)
    {
        $how_know_about_us = HowKnowAboutUs::findOrFail(Crypt::decrypt($id));
        
        return view('admin.settings.how-know-about-us.edit', compact('how_know_about_us'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:how_know_about_us,name,' . Crypt::decrypt($id),
        ]);

        try {
            DB::beginTransaction();

            $how_know_about_us = HowKnowAboutUs::findOrFail(Crypt::decrypt($id));
            $how_know_about_us->update([
                'name' => $request->name,
            ]);

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'How you hear from us option updated successfully.');
            $response['redirect_url'] = route('admin.profile.view', ['tab' => 'how-know-about-us']);
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('How know about us update failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the information. Please try again later.');
            return response()->json($response);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $how_know_about_us = HowKnowAboutUs::findOrFail(Crypt::decrypt($id));
            $how_know_about_us->delete();

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'How you hear from us option deleted successfully.');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('How know about us deletion failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to delete the option. Please try again later.');
            return response()->json($response);
        }
    }
}