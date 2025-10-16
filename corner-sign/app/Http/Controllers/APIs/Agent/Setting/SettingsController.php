<?php

namespace App\Http\Controllers\APIs\Agent\Setting;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Agent\Payment\StripePaymentController;
use App\Http\Controllers\APIs\BaseController;
use App\Http\Resources\ProfileResource;
use App\Models\Exam;
use App\Models\InstructionVideo;
use App\Models\MainFirstVideo;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Result;
use App\Models\ResultDetail;
use App\Models\Student;
use App\Models\Testes;
use App\Models\TestOptions;
use App\Models\User;
use App\Models\UserDetail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class SettingsController extends BaseController
{
    public function profileGet(): \Illuminate\Http\JsonResponse
    {
        try {
            $profile = auth()->user();

            Log::info('Profile information get successfully', ['Orders List' => 'success']);
            return $this->sendResponse(new ProfileResource($profile), 'Profile information get successfully.');

        } catch (Exception $e) {
            Log::info('Unable to get the profile information.', ['Error' => $e->getMessage()]);
            return $this->sendError('Unable to get the profile information. Please try again later.', $e->getMessage(), 422);
        }
    }

    //------------Profile Information Start------------\\
    public function profileUpdate(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(
            $request->all(),
            [
                'first_name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . auth()->user()->id],
                'gender' => ['nullable', 'in:Male,Female'],
            ],
            [
                'gender.in' => 'The gender must be either Male or Female.',
            ]
        );

        if ($validator->fails()) {
            Log::info('Profile update validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }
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
            Log::info('User profile information updated successfully.', ['update' => 'success' ?? '']);
            return $this->sendResponse(new ProfileResource($userInfo), 'User profile information updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::info('The system is unable to update the user profile information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to update the user profile information. Please try again later.', $e->getMessage(), 422);
        }
    }

    public function profileImageUpdate(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'image' => 'The image must be a jpeg, png, jpg, gif, or svg file and not exceed 2 MB.',
        ]);

        if ($validator->fails()) {
            Log::info('Profile image validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }
        try {
            DB::beginTransaction();

            $profile_image = null;
            if ($image = $request->file('image')) {
                $profile_image = FileUpload::FileUpload($image, "profile-images", auth()->user()->profile ?? null);
            }

            $user_update = auth()->user()?->userDetailInfo;
            $user_update->profile = $profile_image;
            $user_update->save();

            $response['pitcher'] = auth()->user()->getUserPic() ?? '';

            DB::commit();
            Log::info('Successfully update the user profile image', ['update' => 'success' ?? '']);
            return $this->sendResponse($response, 'User profile image updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::info('The system is unable to update the user profile image. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to update the user profile image. Please try again later.', $e->getMessage(), 422);
        }
    }
    //------------Profile Information End------------\\

    //------------Update Password Start------------\\
    public function changeProfilePassword(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            Log::info('Change password validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        if (!(Hash::check($request->get('current_password'), auth()->user()->password))) {
            return $this->sendError('Your current password does not matches with the password.', [], 422);
        }

        try {
            DB::beginTransaction();

            $changePassword = auth()->user();
            $changePassword->password = bcrypt($request->get('password'));
            $changePassword->save();

            DB::commit();
            return $this->sendResponse([], 'Your password updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::info('The system is unable to update your password. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to update your password. Please try again later.', ['title' => $e->getMessage(), 'error', $e], 422);
        }
    }
    //------------Update Password End------------\\

    //------------Payment Method Start------------\\
    public function paymentMethodGet(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|string|in:Stripe,PayPal',
        ]);

        if ($validator->fails()) {
            Log::info('Payment method validation error', ['Error' => $validator->errors()]);
            return $this->sendError('Validation error.', $validator->errors(), 422);
        }

        try {

            $paymentMethod = $request->payment_method ?? null;

            if ($paymentMethod === 'PayPal') {
                Log::info('Successfully get the payment method information', ['status' => 'success' ?? '']);
                return $this->sendResponse(['image' => asset('portal/assets/img/no-data-found.png')], 'Currently PayPal is not active');

            } elseif ($paymentMethod === 'Stripe') {
                $paymentMethodDetail = PaymentMethod::where('added_by', auth()->user()->id)->where('method', $paymentMethod)->first();
                if ($paymentMethodDetail === null) {
                    Log::info('Payment method not found', ['status' => 'error' ?? '']);
                    return $this->sendResponse('Payment method not found. Please add card details', []);
                } else {
                    $details = json_decode($paymentMethodDetail->details, true);

                    $method = $paymentMethodDetail->method ?? null;
                    $brand = $details['brand'] ?? null;
                    $last4 = $details['last4'] ?? null;
                    $exp_month = $details['exp_month'] ?? null;
                    $exp_year = $details['exp_year'] ?? null;
                    $status = $method === 'Stripe' ? 'Active' : 'Inactive';

                    $paymentMethods = [
                        'method' => $method,
                        'brand' => $brand,
                        'last4' => $last4,
                        'exp_month' => $exp_month,
                        'exp_year' => $exp_year,
                        'status' => $status,
                    ];
                }
            } else {
                Log::info('Invalid payment method', ['status' => 'error' ?? '']);
                return $this->sendError('Invalid payment method.', [], 422);
            }

            Log::info('Successfully get the payment method information', ['update' => 'success' ?? '']);
            return $this->sendResponse($paymentMethods, 'Successfully get the payment method information');
        } catch (Exception $e) {
            Log::info('The system is unable to get the payment method information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to get the payment method information. Please try again later.', ['title' => $e->getMessage(), 'error', $e], 422);
        }
    }

    public function paymentMethodUpdate(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'payment_method' => 'required|string|in:Stripe,PayPal',
            'card_number' => ['required', 'string', 'max:255'],
            'card_expiry' => ['required', 'string', 'max:255'],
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

    //------------Setup Intent Start------------\\
    public function getStripeSetupIntent(Request $request, StripePaymentController $paymentController): \Illuminate\Http\JsonResponse
    {
        try {
            $originalResponse = $paymentController->createSetupIntent($request);
            $data = $originalResponse->getData(true);
            $stripe_intent = $data['client_secret'] ?? null;
            $response = ['stripe_intent' => $stripe_intent];

            Log::info('Successfully get the stripe payment intent information', ['update' => 'success' ?? '']);
            return $this->sendResponse($response, 'Successfully get the stripe payment intent information');
        } catch (Exception $e) {
            DB::rollBack();
            Log::info('The system is unable to get the stripe payment intent information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);
            return $this->sendError('The system is unable to get the stripe payment intent information. Please try again later.', ['title' => $e->getMessage(), 'error', $e], 422);
        }
    }
    //------------Setup Intent End------------\\

    //------------Stripe Card Start------------\\
    public function saveStripeCard(Request $request, StripePaymentController $paymentController): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'payment_method' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            // Save card to Stripe and DB
            $cardDetails = $paymentController->saveStripeCardInfo($request);
            $stripe_card = json_decode($cardDetails['details'] ?? null, true);

            $stripeResponse['method'] = 'Stripe';
            $stripeResponse['brand'] = $stripe_card['brand'] ?? null;
            $stripeResponse['last4'] = $stripe_card['last4'] ?? null;
            $stripeResponse['exp_month'] = $stripe_card['exp_month'] ?? null;
            $stripeResponse['exp_year'] = $stripe_card['exp_year'] ?? null;
            $stripeResponse['staus'] = 'Active';

            if (!$cardDetails) {
                return $this->sendError('Failed to save the payment method. Please try again.');
            }

            DB::commit();
            Log::info('Stripe card saved successfully', ['card' => $cardDetails]);

            return $this->sendResponse($stripeResponse, 'Stripe card saved successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error saving Stripe card', ['error' => $e->getMessage()]);
            return $this->sendError('Something went wrong while saving the Stripe card.', $e->getMessage(), 500);
        }
    }
    //------------Stripe Card End------------\\
}
