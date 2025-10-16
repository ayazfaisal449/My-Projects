<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Helpers\InitS;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Services\FileUploadService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Setting\PasswordUpdateRequest;

class AccountConfigurationController extends Controller
{

    public function accountConfigurtionlList()
    {
        try {
            $user = Auth::user();
            return view('admin.settings.account', compact('user'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Company not found.');
        } catch (\Error $e) {
            return to_route('settings.account_configurtion')->with('error', 'Something went wrong. Please try again.');
        }
    }


    public function updateAccountConfigurtion(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);
        try {
            $user = Auth::user();
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            if ($request->hasFile('profile_image')) {
                if ($user->documents()->where('type','company_profile')->exists()) {
                    $existenceFile = $user->documents()->where('type','company_profile')->value('path');
                    $exploadeFile = explode('/', $existenceFile);
                    FileUploadService::delete($exploadeFile[1].'/'.$exploadeFile[2].'/'.$exploadeFile[3]);
                    $user->documents()->where('type','company_profile')->first()->delete();
                }
                $result = FileUploadService::upload($request->file('profile_image'), 'company/profile');
                $filePath = $result->uploaded_path.'/'.$result->uploaded_name;
                $user->documents()->create(['name' => pathinfo($result->getClientOriginalName(), PATHINFO_FILENAME), 'type'=> 'company_profile', 'extension' => $result->getClientOriginalExtension(), 'path' => $filePath]);
            }

            return redirect()->back()->with('success', 'Account updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        } catch (\Error $e) {
            return to_route('settings.account_configurtion')->with('error', 'Something went wrong. Please try again.');
        }
    }


    public function updatePassword(PasswordUpdateRequest $request)
    {
        try {
            // Check the old password is correct
            if(Hash::check($request->current_password, auth()->user()->password)) {
                $user = auth()->user();
                $user->update([
                    'password' => Hash::make($request->input('new_password'))
                ]);
                return to_route('settings.account_configurtion')->with('success', 'Password updated successfully.');
            }
        } catch (\Exception $e) {
            return to_route('settings.account_configurtion')->with('error', 'Something went wrong. Please try again.');
        } catch (\Error $e) {
            return to_route('settings.account_configurtion')->with('error', 'Something went wrong. Please try again.');
        }
    }

}
