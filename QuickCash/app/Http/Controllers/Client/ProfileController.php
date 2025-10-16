<?php
namespace App\Http\Controllers\Client;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\StripeAccount;
use App\Models\UserBusinessInformation;
use App\Services\StripeService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

// Assuming you have a User model

class ProfileController extends Controller
{
    public function view()
    {
        $user = auth()->user()->load(['businessInformation', 'stripeAccount']);

        return view('client.profile.view', [
            'user'          => $user,
            'stripeAccount' => $user->stripeAccount,
        ]);
    }

    public function updateProfile(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => [
                'required',
                'email',
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@(?!.*\.([a-z]{2,})\.\1(?:\.|$))[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i',
            ],
            'city'    => 'nullable|string|max:255',
            'state'   => 'nullable|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'country' => 'required|string|max:255',

        ]);

        if ($validator->fails()) {

            return back()
                ->withErrors($validator)
                ->withInput()->with('active_tab', 'profile');
        }

        $user             = auth()->user();
        $firstNameParts   = explode(' ', $request->input('name'));
        $user->first_name = $firstNameParts[0] ?? '';
        $user->last_name  = count($firstNameParts) > 1 ? end($firstNameParts) : '';
        $user->email      = $request->input('email');
        $user->phone      = $request->input('phone');
        $user->save();
        $userInfo          = $user->businessInformation ?? new UserBusinessInformation();
        $userInfo->user_id = $user->id;
        $userInfo->city    = $request->input('city');
        $userInfo->state   = $request->input('state');
        $userInfo->country = $request->input('country');
        $userInfo->save();

        return redirect()->route('client.profile.view')->with('success', 'Profile updated successfully.');
    }
    public function profileChangePassword(Request $request)
    {
        $user = auth()->user();

        $validate = Validator::make(request()->all(), [
            'current_password' => 'required|string',
            'password'         => [
                'required',
                'string',
                'min:6',
                'confirmed',
                'regex:/[!@#$%^&*(),.?":{}|<>]/',
                'regex:/\d/',

            ],
        ], [
            'password.regex' => 'The password must contain at least one special character and one number.',
        ]);
        if ($validate->fails()) {
            return redirect()->back()
                ->withErrors($validate)
                ->withInput()->with('active_tab', 'change_password');
        }

        if (! Hash::check($request->input('current_password'), $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.'])->with('active_tab', 'change_password');
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return redirect()->route('client.profile.view')->with('success', 'Password changed successfully.');
    }

    public function profileImageUpdate(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate(
            [
                'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ],
            [
                'profile_picture' => 'The image must be a jpeg, png, jpg, gif, or svg file and not exceed 2 MB.',
            ],
        );

        try {
            DB::beginTransaction();

            $user_update   = auth()->user();
            $profile_image = $user_update->profile_picture ?? null;

            if ($image = $request->file('profile_picture')) {
                $profile_image = FileUpload::FileUpload($image, 'profile-images/client', $user_update->profile_picture);
            }

            $user_update->profile_picture = 'client/' . $profile_image;
            $user_update->save();

            $response                      = ResponseMessage::ResponseNotifySuccess('Success!', 'User profile image updated successfully.');
            $response['profile_pic_value'] = auth()->user()->getUserPic() ?? '';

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

    public function connectStripeAccount(StripeService $stripeService)
    {
        $user = auth()->user();

        // Create account if doesn't exist
        if (! $user->stripeAccount) {
            $account = $stripeService->createConnectAccount($user);
        } else {
            $account = $user->stripeAccount;
        }

        // Create onboarding link
        $onboardingUrl = $stripeService->createAccountLink(
            $account->account_id,
            route('client.profile.view'),            // Refresh URL
            route('client.profile.payment.callback') // Return URL
        );

        return redirect($onboardingUrl);
    }

    public function stripeCallback(StripeService $stripeService)
    {
        $user = auth()->user();

        if (! $user->stripeAccount) {
            return redirect()->route('client.profile.view')
                ->with('warning', 'Stripe account not found. Please try again.');
        }
        // dd($user->stripeAccount);
        // Update account status
        $stripeAccount = $stripeService->retrieveAccount($user->stripeAccount->account_id);

        $user->stripeAccount->update([
            'charges_enabled' => $stripeAccount->charges_enabled,
            'payouts_enabled' => $stripeAccount->payouts_enabled,
            'requirements'    => $stripeAccount->requirements,
            'status'          => $stripeAccount->status ?? 'incomplete',
        ]);

        return redirect()->route('client.profile.view')
            ->with('success', 'Stripe account connected successfully!');
    }

    // Add this new method
    public function showPaymentSetup()
    {
        $user = auth()->user()->load(['businessInformation', 'stripeAccount']);

        return view('client.profile.view', [
            'user'          => $user,
            'stripeAccount' => $user->stripeAccount,
            'activeTab'     => 'payment',
        ]);
    }
}
