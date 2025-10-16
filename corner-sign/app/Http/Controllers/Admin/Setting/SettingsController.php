<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Guide;
use App\Models\InstructionVideo;
use App\Models\MainFirstVideo;
use App\Models\Payment;
use App\Models\PromoCode;
use App\Models\Result;
use App\Models\ResultDetail;
use App\Models\PlacementPricing;
use App\Models\Student;
use App\Models\Testes;
use App\Models\TestOptions;
use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    public function settings(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $settings['personal_information'] = User::with('userDetailInfo')->find(auth()->user()->id);
        $settings['placement_pricing'] = PlacementPricing::where('added_by', auth()->user()->id)->get();
        $settings['guide']['agents'] = Guide::where('tutorial_for', 'Agents')->where('added_by', auth()->user()->id)->first();
        $settings['guide']['drivers'] = Guide::where('tutorial_for', 'Drivers')->where('added_by', auth()->user()->id)->first();
        $settings['promo_codes'] = PromoCode::where('added_by', auth()->user()->id)->get();

        return view('admin.settings.index', compact('settings'));
    }

    //------------Profile Information Start------------\\
    public function profileUpdate(Request $request): \Illuminate\Http\JsonResponse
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
            $response['redirect_url'] = route('admin.settings') . '?tab=personal-information';
            Log::info('User profile information updated successfully.', ['update' => 'success' ?? '']);

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the user profile information. Please try again later.');
            Log::info('The system is unable to update the user profile information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function profileImageUpdate(Request $request): \Illuminate\Http\JsonResponse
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
    public function changeProfilePassword(Request $request): \Illuminate\Http\JsonResponse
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

    //------------Placement Pricing Start------------\\
    public function placementPricingSave(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'no_of_signs_start' => ['required', 'numeric', 'min:0'],
            'no_of_signs_end' => ['required', 'numeric', 'gt:no_of_signs_start'],
            'total_cost' => ['required', 'numeric', 'min:0'],
            'drivers_pay' => ['required', 'numeric', 'min:0'],
        ], [
            'no_of_signs_end.gt' => 'The ending number of signs must be greater than the starting number.',
        ]);
        try {
            DB::beginTransaction();

            $placementPricingInfoSave = new PlacementPricing;
            $placementPricingInfoSave->no_of_signs_start = $request->no_of_signs_start ?? null;
            $placementPricingInfoSave->no_of_signs_end = $request->no_of_signs_end ?? null;
            $placementPricingInfoSave->total_cost = $request->total_cost ?? null;
            $placementPricingInfoSave->drivers_pay = $request->drivers_pay ?? null;
            $placementPricingInfoSave->added_by = auth()->user()?->id ?? null;
            $placementPricingInfoSave->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Placement pricing information save successfully.');
            $response['redirect_url'] = route('admin.settings') . '?tab=placement-pricing';
            Log::info('Successfully save the placement pricing information', ['update' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to save the placement pricing information. Please try again later.');
            Log::info('The system is unable to save the placement pricing information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    public function placementPricingUpdate(Request $request, $placementPricingId): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'no_of_signs_start' => ['required', 'string', 'max:255'],
            'no_of_signs_end' => ['required', 'string', 'max:255'],
            'total_cost' => ['required', 'string', 'max:255'],
            'drivers_pay' => ['required', 'string', 'max:255'],
        ]);

        try {
            DB::beginTransaction();

            $placementPricing_id = Crypt::decrypt($placementPricingId);

            $placementPricingInfoUpdate = PlacementPricing::find($placementPricing_id);
            $placementPricingInfoUpdate->no_of_signs_start = $request->no_of_signs_start ?? null;
            $placementPricingInfoUpdate->no_of_signs_end = $request->no_of_signs_end ?? null;
            $placementPricingInfoUpdate->total_cost = $request->total_cost ?? null;
            $placementPricingInfoUpdate->drivers_pay = $request->drivers_pay ?? null;
            $placementPricingInfoUpdate->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Placement pricing information updated successfully.');
            $response['redirect_url'] = route('admin.settings') . '?tab=placement-pricing';
            Log::info('Successfully updated the placement pricing information', ['update' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to updated the placement pricing information. Please try again later.');
            Log::info('The system is unable to updated the placement pricing information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    public function placementPricingDelete($id): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();

            $placementPricing_id = Crypt::decrypt($id);
            PlacementPricing::find($placementPricing_id)->delete();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Placement pricing information removed successfully.');
            Log::info('Successfully removed the placement pricing info', ['removed' => 'success' ?? '']);

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the placement pricing information. Please try again later.');
            Log::info('The system is unable to remove the placement pricing information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
    //------------Placement Pricing End------------\\

    //------------Guide Start------------\\
    public function guideSave(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'tutorial_for' => ['required', 'string', 'max:255'],
            'guide_title' => ['required', 'string', 'max:255'],
            'guide_tutorial' => 'required|file|mimes:mp4,mkv,avi,mov,wmv|max:10240',
        ], [
            'guide_tutorial' => 'The image must be a mp4, mkv, avi, mov or wmv file and not exceed 10 MB.',
        ]);
        try {
            DB::beginTransaction();

            $guide_tutorial = null;
            if ($tutorial = $request->file('guide_tutorial')) {
                $guide_tutorial = FileUpload::FileUpload($tutorial, "guide-tutorial");
            }

            $guideInfoSave = new Guide;
            $guideInfoSave->tutorial_for = $request->tutorial_for ?? null;
            $guideInfoSave->title = $request->guide_title ?? null;
            $guideInfoSave->file = $guide_tutorial;
            $guideInfoSave->added_by = auth()->user()?->id ?? null;
            $guideInfoSave->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Guide information save successfully.');
            $response['redirect_url'] = route('admin.settings') . '?tab=guide';
            Log::info('Successfully save the guide information', ['update' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to save the guide information. Please try again later.');
            Log::info('The system is unable to save the guide information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }
    //------------Guide End------------\\

    //------------Promo Code Start------------\\
    public function promoCodeSave(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'string', 'max:255'],
            'end_date' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'string', 'max:255'],
            'allow_user' => ['required', 'string', 'max:255'],
            'description' => ['required'],
        ]);
        try {
            DB::beginTransaction();

            $promoCodeInfoSave = new PromoCode;
            $promoCodeInfoSave->title = $request->title ?? null;
            $promoCodeInfoSave->start_date = $request->start_date ?? null;
            $promoCodeInfoSave->end_date = $request->end_date ?? null;
            $promoCodeInfoSave->amount = $request->amount ?? null;
            $promoCodeInfoSave->allow_user = $request->allow_user ?? null;
            $promoCodeInfoSave->description = $request->description ?? null;
            $promoCodeInfoSave->added_by = auth()->user()?->id ?? null;
            $promoCodeInfoSave->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Promo code information save successfully.');
            $response['redirect_url'] = route('admin.settings') . '?tab=promo-code';
            Log::info('Successfully save the promo code information', ['update' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to save the promo code information. Please try again later.');
            Log::info('The system is unable to save the promo code information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    public function promoCodeUpdate(Request $request, $promoCodeId): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'string', 'max:255'],
            'end_date' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'string', 'max:255'],
            'allow_user' => ['required', 'string', 'max:255'],
            'description' => ['required'],
        ]);
        try {
            DB::beginTransaction();

            $promoCode_id = Crypt::decrypt($promoCodeId);

            $promoCodeInfoUpdate = PromoCode::find($promoCode_id);
            $promoCodeInfoUpdate->title = $request->title ?? null;
            $promoCodeInfoUpdate->start_date = $request->start_date ?? null;
            $promoCodeInfoUpdate->end_date = $request->end_date ?? null;
            $promoCodeInfoUpdate->amount = $request->amount ?? null;
            $promoCodeInfoUpdate->allow_user = $request->allow_user ?? null;
            $promoCodeInfoUpdate->description = $request->description ?? null;
            $promoCodeInfoUpdate->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Promo code information updated successfully.');
            $response['redirect_url'] = route('admin.settings') . '?tab=promo-code';
            Log::info('Successfully updated the promo code information', ['update' => 'success' ?? '']);
            DB::commit();

            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to updated the promo code information. Please try again later.');
            Log::info('The system is unable to updated the promo code information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return response()->json($response);
        }
    }

    public function promoCodeDelete($id): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();

            $promoCode_id = Crypt::decrypt($id);
            PromoCode::find($promoCode_id)->delete();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Promo code information removed successfully.');
            Log::info('Successfully removed the promo code info', ['removed' => 'success' ?? '']);

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the promo code information. Please try again later.');
            Log::info('The system is unable to remove the promo code information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
    //------------Promo Code End------------\\

}
