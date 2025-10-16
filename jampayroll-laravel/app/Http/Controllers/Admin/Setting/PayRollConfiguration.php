<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Models\Shift;
use App\Helpers\InitS;
use App\Models\Company;
use App\Models\PayType;
use App\Models\PaySchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PayRollConfiguration extends Controller
{
    public function payrollConfiguration()
    {
        try {
            $company_id = InitS::getCompanyId();
            $payroll = PaySchedule::where('company_id', $company_id)->first();

            $shifts = Shift::where('company_id', $company_id)->latest('id')->get();

            $defaultPayTypes = PayType::whereNull('company_id')->pluck('pay_type')->toArray();
            $paytypes =PayType::where('company_id', $company_id)->latest('id')->get();
            $selectedPayTypes = PayType::where('company_id', $company_id)->pluck('pay_type')->toArray();
            $uniquePayTypes = array_unique(array_merge($defaultPayTypes, $selectedPayTypes));

            return view("admin.settings.payroll_configuration", compact('payroll','shifts','paytypes','selectedPayTypes','uniquePayTypes'));
        }
        catch (\Exception $e) {
            Log::error('payroll Configuration Listing error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    //shifts
    public function storeShift(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'shift_start' => 'required|string|max:255',
            'shift_end' => 'required|string|max:255',
            'break_start' => 'required|string|max:255',
            'break_end' => 'required|string|max:255',
        ]);

        try {
            // Save location
            Shift::create([
                'created_by' => auth()->user()->id,
                'title' => $request->title,
                'shift_start' => $request->shift_start,
                'shift_end' => $request->shift_end,
                'break_start' => $request->break_start,
                'break_end' => $request->break_end,
                'company_id' => InitS::getCompanyId(),
            ]);

            return redirect()->route('setting.payroll.configuration')->with('success', 'Shift record added successfully.');
        } catch (\Exception $e) {
            Log::error('Error Store Shift: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function editShift($id)
    {
        $locations = Shift::findOrFail($id);
        return view('admin.settings.payroll_configuration', compact('locations'));
    }
    public function updateShift(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'shift_start' => 'required|string|max:255',
            'shift_end' => 'required|string|max:255',
            'break_start' => 'required|string|max:255',
            'break_end' => 'required|string|max:255',
        ]);

        try {
            $location = Shift::findOrFail($id);
            $location->update([
                'title' => $request->title,
                'shift_start' => $request->shift_start,
                'shift_end' => $request->shift_end,
                'break_start' => $request->break_start,
                'break_end' => $request->break_end,
            ]);

            return redirect()->route('setting.payroll.configuration')->with('success', 'Shift updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error Update Shift: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
    public function deleteDelete($id)
    {
        try {
            $location = Shift::findOrFail($id);
            $location->delete();

            return redirect()->route('setting.payroll.configuration')->with('success', 'Shift deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error Delete Shift: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    //Paytypes
    public function storePaytype(Request $request)
    {
        $request->validate([
            'pay_types' => 'required|array',
        ]);

        try {
            $company = Company::findOrFail(InitS::getCompanyId());
            if($company->payTypes()->exists()) {
                $company->payTypes()->delete();
            }
            foreach ($request->pay_types as $pay) {
                $company->payTypes()->create([
                    'created_by' => auth()->user()->id,
                    'pay_type' => $pay
                ]);
            }

            return redirect()->route('setting.payroll.configuration')->with('success', 'PayType added successfully.');
        } catch (\Exception $e) {
            Log::error('Error Store Paytype: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function deletePaytype($id)
    {
        try {
            $location = PayType::findOrFail($id);
            $location->delete();

            return redirect()->route('setting.payroll.configuration')->with('success', 'PayType deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error delete Paytype: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
