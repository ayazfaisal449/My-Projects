<?php

namespace App\Http\Controllers\Api\Settings;

use App\Models\EmployeeBank;
use Illuminate\Http\Request;
use App\Services\FileUploadService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Settings\ProfileResource;
use App\Http\Requests\Api\Setting\ProfileRequest;
use App\Http\Requests\Api\Setting\BankInfoRequest;

class SettingController extends Controller
{
    public function index(): ProfileResource
    {
        try {
            $user = auth()->user();
            return ProfileResource::make($user)
                ->additional([
                    'success' => true,
                    'message' => 'Data Retrieved Successfully',
                ]);
        }catch (\Exception $e) {
            return ProfileResource::make(null)
                ->additional([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later.',
                ]);
        }
    }

    public function store(ProfileRequest $request): ProfileResource
    {
        try {
            $user = auth()->user();
            $employee = $user->employee;
            $employee->update($request->safe()->only(['trn', 'first_name', 'last_name', 'dob', 'mobile', 'email', 'gender', 'martial_status', 'nationality', 'comment']));
            $employee->address->update($request->safe()->only(['city', 'street_address', 'post_office', 'parish_city']));

            if ($request->hasFile('profile_image')) {
                if($user->documents()->where('type', 'emp_profile')->exists()) {
                    $existenceFile = $user->documents()->where('type','emp_profile')->value('path');
                    $exploadeFile = explode('/', $existenceFile);
                    FileUploadService::delete($exploadeFile[1].'/'.$exploadeFile[2]);
                    $user->documents()->where('type','emp_profile')->delete();
                }
                $result = FileUploadService::upload($request->file('profile_image'), 'employee');
                $filePath = $result->uploaded_path.'/'.$result->uploaded_name;
                $user->documents()->create(['name' => pathinfo($result->getClientOriginalName(), PATHINFO_FILENAME), 'type'=> 'emp_profile', 'extension' => $result->getClientOriginalExtension(), 'path' => $filePath]);
            }

            return ProfileResource::make($employee)
            ->additional([
                    'success' => true,
                    'message' => 'Profile updated successfully',
                ]);
        } catch (\Exception $e) {
            return ProfileResource::make(null)
                ->additional([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later.',
                ]);
        }
    }

    public function bankDetail(BankInfoRequest $request): ProfileResource
    {
        try {
            $validated = $request->validated();
            $employee =  auth()->user()->employee;
            $validated['employee_id'] = $employee->id;
            $id = $employee->bank ? $employee->bank->id : 0;

            if (!$request->has('cheque')) {
                $validated['cheque'] = 'no';
            }
            $emp=EmployeeBank::updateOrCreate(
                ['id' => $id],
                $validated,
            );
            return ProfileResource::make($emp)
            ->additional([
                'success' => true,
                'message' => 'Bank detail updated successfully',
            ]);
        } catch (\Exception $e) {
            return ProfileResource::make(null)
                ->additional([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later.',
                ]);
        }
    }
}
