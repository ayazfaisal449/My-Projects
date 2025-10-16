<?php
namespace App\Http\Controllers\Admin;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function view()
    {
        $user      = auth()->user()->load('admin');
        $adminData = $user->admin;

        $currentDate        = now();
        $currentYear        = $currentDate->year;
        $currentMonth       = $currentDate->month;
        $daysInCurrentMonth = $currentDate->daysInMonth;

        // Generate months array
        $months = [
            1  => 'January',
            2  => 'February',
            3  => 'March',
            4  => 'April',
            5  => 'May',
            6  => 'June',
            7  => 'July',
            8  => 'August',
            9  => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];

        // Generate years (current year back to 1900)
        $years = range($currentYear, 1900);

        // Generate days for current month
        $days = range(1, $daysInCurrentMonth);
        return view('admin.profile.view', [
            'admin'  => $adminData,
            'user'   => $user,
            'months' => $months,
            'years'  => $years,
            'days'   => $days,
        ]);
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

        return redirect()->route('admin.profile.view')->with('success', 'Password changed successfully.');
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
                $profile_image = FileUpload::FileUpload($image, 'profile-images/admin', $user_update->profile_picture);
            }

            $user_update->profile_picture = 'admin/' . $profile_image;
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
    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'email'         => [
                'required',
                'email',
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@(?!.*\.([a-z]{2,})\.\1(?:\.|$))[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i',
                'unique:users,email,' . auth()->user()->id,
            ],
            'your_location' => 'nullable|string|max:255',
            'dob_month'     => 'nullable|in:1,2,3,4,5,6,7,8,9,10,11,12',
            'dob_day'       => 'nullable|integer|min:1|max:31',
            'dob_year'      => 'nullable|integer|min:1900',
            'gender'        => 'nullable|in:Male,Female',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()->with('active_tab', 'profile');
        }
        $user = auth()->user();

        $nameParts        = explode(' ', $request->input('name'), 2);
        $user->first_name = $nameParts[0];
        $user->last_name  = $nameParts[1] ?? '';
        $user->email      = $request->input('email');
        $user->save();

        $admin = $user->admin ?? new Admin();

        $admin->user_id       = $user->id;
        $admin->phone_number  = $request->input('phone_number');
        $admin->your_location = $request->input('your_location');
        $admin->dob_month     = $request->input('dob_month');
        $admin->dob_day       = $request->input('dob_day');
        $admin->dob_year      = $request->input('dob_year');
        $admin->gender        = $request->input('gender');
        $admin->save();

        return redirect()->route('admin.profile.view')->with('success', 'Profile updated successfully.');
    }
}
