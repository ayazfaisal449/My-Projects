<?php

namespace App\Http\Controllers\Agent\Setting;

use App\Models\Exam;
use App\Models\User;
use App\Models\Result;
use App\Models\Testes;
use App\Models\Payment;
use App\Models\Student;
use App\Models\UserDetail;
use App\Helpers\FileUpload;
use App\Models\TestOptions;
use App\Models\ResultDetail;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\MainFirstVideo;
use App\Helpers\ResponseMessage;
use App\Models\InstructionVideo;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;
use App\Http\Controllers\Admin\Setting\Exception;

class SettingsController extends Controller
{
    public function settings(): Factory|View|Application
    {
        $settings['personal_information'] = User::with('userDetailInfo')->find(auth()->user()->id);

        return view('agent.settings.index', compact('settings'));
    }

    //------------Profile Information Start------------\\
    public function profileUpdate(Request $request): JsonResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . auth()->user()->id],
        ]);
        try {
            DB::beginTransaction();

            //---User Login Info---\\
            $userInfo = User::find(auth()->user()->id ?? null);
            $userInfo->first_name = $request->first_name ?? null;
            $userInfo->last_name = $request->last_name ?? null;
            $userInfo->user_name = $request->user_name ?? null;
            $userInfo->email = $request->email ?? null;
            $userInfo->save();

            //---User Detail---\\
            $userDetail = UserDetail::where('user_id', auth()->user()->id ?? null)->first();
            if ($userDetail == null) {
                $userDetailAdd = new UserDetail;
                $userDetailAdd->user_id = auth()->user()->id ?? null;
                $userDetailAdd->phone_number = $request->phone_number ?? null;
                $userDetailAdd->gender = $request->gender ?? null;
                $userDetailAdd->save();
            } else {
                $userDetail->phone_number = $request->phone_number ?? null;
                $userDetail->gender = $request->gender ?? null;
                $userDetail->save();
            }
            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'User profile information updated successfully.');
            $response['redirect_url'] = route('agent.settings') . '?tab=personal-information';
            Log::info('User profile information updated successfully.', ['update' => 'success' ?? '']);

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the user profile information. Please try again later.');
            Log::info('The system is unable to update the user profile information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function profileImageUpdate(Request $request): JsonResponse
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

            $user_update = auth()->user()?->userDetailInfo;
            $user_update->profile = $profile_image;
            $user_update->image_upload_by = 'custom';
            $user_update->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'User profile image updated successfully.');
            $response['show_val'] = auth()->user()->getUserPic() ?? '';

            Log::info('Successfully update the user profile image', ['upload' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the user profile image. Please try again later.');
            Log::info('The system is unable to update the user profile image. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
    //------------Profile Information End------------\\

    //------------Update Password Start------------\\
    public function changeProfilePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!(Hash::check($request->get('current_password'), auth()->user()->password))) {
            $response = ResponseMessage::ResponseNotifyError('Error!', 'Your current password does not matches with the password.');
            return response()->json($response);
        }

        try {
            DB::beginTransaction();

            $changePassword = auth()->user();
            $changePassword->password = bcrypt($request->get('password'));
            $changePassword->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Your password updated successfully.');

            Log::info('Successfully update the user password', ['update' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update your password. Please try again later.');
            Log::info('The system is unable to update your password. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
    //------------Update Password End------------\\

    //------------Payment Method Start------------\\
    public function paymentMethodGet(Request $request): JsonResponse
    {
        $request->validate([
            'payment_method' => 'required|string|in:Stripe,PayPal',
        ]);

        try {
            $paymentMethod = $request->payment_method ?? null;
            $paymentMethodDetail = PaymentMethod::where('added_by', auth()->user()->id)->where('method', $paymentMethod)->first();
            // $paymentMethodInfo = json_decode($paymentMethodDetail->details);

            // Initialize as null if no record exists
            $paymentMethodInfo = null;

            // Only decode if the record exists and has details
            if ($paymentMethodDetail && !empty($paymentMethodDetail->details)) {
                $paymentMethodInfo = json_decode($paymentMethodDetail->details);
            }

            //Render Data
            // dd($paymentMethodInfo);
            $renderData = view('agent.settings.render.paymentMethod_data', compact('paymentMethodInfo', 'paymentMethod'))->render();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Payment method information get successfully.');
            $response['rendered_info'] = $renderData;


            Log::info('Successfully get the payment method information', ['update' => 'success' ?? '']);
            return response()->json($response);
        } catch (Exception $e) {
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to get the payment method information. Please try again later.');
            Log::info('The system is unable to get the payment method information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    public function paymentMethodUpdate(Request $request): JsonResponse
    {
        $request->validate([
            'payment_method' => 'required|string|in:Stripe,PayPal',
            'card_number' => ['required', 'string', 'max:255'],
            'card_expiry' => ['required', 'string', 'max:255'],
            /*'expiry_year' => ['required', 'string', 'max:255'],*/
            'cvc' => ['required', 'string', 'max:255'],
        ]);
        try {
            DB::beginTransaction();

            $details = [
                'card_number' => $request->card_number,
                'card_expiry' => $request->card_expiry,
                'cvc' => $request->cvc,
            ];

            if ($paymentMethodInfo = PaymentMethod::where('added_by', auth()->user()->id)->where('method', $request->payment_method ?? null)->first())
                $paymentMethodInfoSave = $paymentMethodInfo;

            else
                $paymentMethodInfoSave = new PaymentMethod;

            $paymentMethodInfoSave->method = $request->payment_method ?? null;
            $paymentMethodInfoSave->details = json_encode($details) ?? null;
            $paymentMethodInfoSave->added_by = auth()->user()?->id ?? null;
            $paymentMethodInfoSave->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Payment method information save successfully.');
            Log::info('Successfully save the payment method information', ['update' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to save the payment method information. Please try again later.');
            Log::info('The system is unable to save the payment method information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }
    //------------Payment Method End------------\\

}
