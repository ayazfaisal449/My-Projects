<?php

namespace App\Http\Controllers\Admin\Driver;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DriverController extends Controller
{
    public function drivers(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $drivers = User::where('type', 'Driver')->get();
        return view('admin.drivers.list', compact('drivers'));
    }

    public function driversDetail($driverId): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $driverDetail = User::where('id', Crypt::decrypt($driverId))->first();
        return view('admin.drivers.detail', compact('driverDetail'));
    }

    public function driversEdit($driverId): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $driverDetail = User::where('id', Crypt::decrypt($driverId))->first();
        return view('admin.drivers.edit', compact('driverDetail'));
    }

    public function driversProfileImageUpdate(Request $request, $driverId): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'image' => 'The image must be a jpeg, png, jpg, gif, or svg file and not exceed 2 MB.',
        ]);

        try {
            DB::beginTransaction();

            $profile_image = null;
            if ($image = $request->file('image')) {
                $profile_image = FileUpload::FileUpload($image, "profile-images", auth()->user()->profile ?? null);
            }

            $driver_update = UserDetail::where('user_id', Crypt::decrypt($driverId))->first();
            $driver_update->profile = $profile_image;
            $driver_update->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Driver profile image updated successfully.');
            $response['show_val'] = $driver_update->userInfo?->getUserPic() ?? '';

            Log::info('Successfully update the driver profile image', ['upload' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the user profile image. Please try again later.');
            Log::info('The system is unable to update the user profile image. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function driversUpdate(Request $request, $driverId): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'driver_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . Crypt::decrypt($driverId)],
        ]);
        try {
            DB::beginTransaction();
            $userDetail = UserDetail::where('user_id', Crypt::decrypt($driverId) ?? null)->first();

            //---User Login Info---\\
            $userInfo = $userDetail->userInfo;
            $userInfo->first_name = $request->driver_name ?? null;
            $userInfo->last_name = null;
            $userInfo->email = $request->email ?? null;
            $userInfo->save();

            //---User Detail---\\
            $userDetail->phone_number = $request->phone_number ?? null;
            $userDetail->save();
            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Driver profile information updated successfully.');
            Log::info('Driver profile information updated successfully.', ['update' => 'success' ?? '']);

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the driver profile information. Please try again later.');
            Log::info('The system is unable to update the driver profile information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function driversUpdateStatus(Request $request, $driverId): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();

            $userStatus = User::find(Crypt::decrypt($driverId) ?? null);
            $userStatus->status = $userStatus->status == 'Active' ? 'In-active' : 'Active';
            $userStatus->save();

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Driver status updated successfully.');
            $response['redirect_url'] = route('admin.drivers.detail', $driverId);
            Log::info('Driver status updated successfully.', ['update' => 'success' ?? '']);

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the driver status. Please try again later.');
            Log::info('The system is unable to update the driver status. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function driversDelete($id): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();

            $drivers_id = Crypt::decrypt($id);
            User::where('id', $drivers_id)->delete();
            UserDetail::where('user_id', $drivers_id)->delete();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Driver information removed successfully.');
            Log::info('Successfully removed the driver info', ['removed' => 'success' ?? '']);

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the driver information. Please try again later.');
            Log::info('The system is unable to remove the driver information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
}
