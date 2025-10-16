<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Models\Shift;
use App\Helpers\InitS;
use App\Models\PaySchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PayRollController extends Controller
{
    public function payrollConfiguration()
    {
        try {

            $company_id = InitS::getCompanyId();

            $payrolls = PaySchedule::get();
            $shifts = Shift::get();

            return view("admin.settings.payroll_configuration", compact('payrolls','shifts'));
        }
        catch (\Exception $e) {
            Log::error('Listing Payroll error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function storePayroll(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payroll_frequency' => 'required|string|max:255',
            // 'company_id' => 'required|exists:companies,id',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            // Save location
            PaySchedule::create([
                'payroll_frequency' => $request->payroll_frequency,
                'company_id' => InitS::getCompanyId(),
            ]);

            return redirect()->route('settings.payroll.configuration')->with('success', 'Payroll added successfully.');
        } catch (\Exception $e) {
            Log::error('storePayroll error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function editPayroll($id)
    {
        $locations = PaySchedule::findOrFail($id);
        return view('admin.settings.payroll_configuration', compact('locations'));
    }

    public function updatePayroll(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'payroll_frequency' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $location = PaySchedule::findOrFail($id);
            $location->update([
                'payroll_frequency' => $request->payroll_frequency,

            ]);

            return redirect()->route('settings.payroll.configuration')->with('success', 'Payroll updated successfully.');
        } catch (\Exception $e) {
            Log::error('update Payroll error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function delete($id)
    {
        try {
            $location = PaySchedule::findOrFail($id);
            $location->delete();

            return redirect()->route('settings.payroll.configuration')->with('success', 'Payroll deleted successfully.');
        } catch (\Exception $e) {
            Log::error('delete Payroll error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    //shifts

    public function storeShift(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'shift_start' => 'required|string|max:255',
            'shift_end' => 'required|string|max:255',
            'break_start' => 'required|string|max:255',
            'break_end' => 'required|string|max:255',
            // 'company_id' => 'required|exists:companies,id',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            // Save location
            Shift::create([
                'title' => $request->title,
                'shift_start' => $request->shift_start,
                'shift_end' => $request->shift_end,
                'break_start' => $request->break_start,
                'break_end' => $request->break_end,
                // 'company_id' => $request->company_id,
            ]);

            return redirect()->route('settings.shift.configuration')->with('success', 'Shift added successfully.');
        } catch (\Exception $e) {
            Log::error('Store Shift error: ' . $e->getMessage());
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
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'shift_start' => 'required|string|max:255',
            'shift_end' => 'required|string|max:255',
            'break_start' => 'required|string|max:255',
            'break_end' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $location = Shift::findOrFail($id);
            $location->update([
                'title' => $request->title,
                'shift_start' => $request->shift_start,
                'shift_end' => $request->shift_end,
                'break_start' => $request->break_start,
                'break_end' => $request->break_end,
            ]);

            return redirect()->route('settings.shift.configuration')->with('success', 'Shift updated successfully.');
        } catch (\Exception $e) {
            Log::error('update Shift error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function deleteDelete($id)
    {
        try {
            $location = Shift::findOrFail($id);
            $location->delete();

            return redirect()->route('settings.shift.configuration')->with('success', 'Shift deleted successfully.');
        } catch (\Exception $e) {
            Log::error(' delete payroll error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
