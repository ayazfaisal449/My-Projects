<?php

namespace App\Http\Controllers\Admin\Staff;

use App\Models\User;
use Illuminate\Http\Request;
use App\Helpers\ResponseMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class StaffController extends Controller
{
    public function index()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:25',
            'contact_no' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        try {
            DB::beginTransaction();

            $addStaff = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'contact_no' => $request->contact_no,
                'status' => $request->status ? 'Active' : 'In-active',
                'type' => 'Staff',
                'password' => Hash::make($request->password),
                'added_by' => auth()->user()->id,
            ]);

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Staff added successfully.');
            $response['redirect_url'] = route('admin.profile.view') . '?tab=update-staff-members';
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the Staff information. Please try again later.');
            Log::info('The system is unable to add the Staff information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:25',
            'contact_no' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Crypt::decrypt($id),
        ]);
        try {
            $user_id = Crypt::decrypt($id);
            $user = User::findOrFail($user_id);

            DB::beginTransaction();

            $user->name = $request->name;
            $user->email = $request->email;
            $user->contact_no = $request->contact_no;
            $user->status = $request->status ? 'Active' : 'In-active';
            $user->city_id = $request->city_id;
            $user->state_id = $request->state;
            $user->type = 'Staff';
            $user->save();

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Staff Updated successfully.');
            $response['redirect_url'] = route('admin.profile.view') . '?tab=update-staff-members';
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the Staff information. Please try again later.');
            Log::info('The system is unable to update the Staff information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $staff = User::findOrFail($id);
            $staff->status = $request->status ? 'Active' : 'In-active';
            $staff->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Staff Status Updated successfully.');
            $response['redirect_url'] = route('admin.profile.view') . '?tab=update-staff-members';
            return response()->json($response);
        } catch (Exception $e) {
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the Staff status. Please try again later.');
            Log::info('The system is unable to update the Staff status. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $staff_id = Crypt::decrypt($id);
            $staff = User::findOrFail($staff_id);
            $staff->delete();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Staff member removed successfully.');

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the Staff member. Please try again later.');
            Log::info('The system is unable to remove the Staff member. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
}
