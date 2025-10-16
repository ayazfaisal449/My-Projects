<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Models\Tax;
use App\Helpers\InitS;
use App\Models\Deducation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SalaryStepConfiguration extends Controller
{
    public function salaryStepConfiguration()
    {
        try {
            $company_id = InitS::getCompanyId();
            $deductions = Deducation::where('company_id', $company_id)->orderBy('id','desc')->get();
            $taxes = Tax::where('company_id', $company_id)->orderBy('id','desc')->get();

            return view("admin.settings.salary_setup", compact('deductions','taxes'));
        } catch (\Exception $e) {
            Log::error('salary Step Configuration error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function storeDeduction(Request $request)
    {
        $request->validate([
            'deduction_type' => 'required|string|in:Pre-Tax,Post-Tax',
            'deduction_name' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'amount_currency' => 'required|string',
            'threshold' => 'required|numeric',
            'threshold_currency' => 'required|string',
            'frequency' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        try {
            Deducation::create([
                'created_by' => auth()->user()->id,
                'deduction_type' => $request->deduction_type,
                'deducation_name' => $request->deduction_name,
                'amount' => $request->amount,
                'amount_currency' => $request->amount_currency,
                'threshold' => $request->threshold,
                'threshold_currency' => $request->threshold_currency,
                'frequency' => $request->frequency,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'company_id' => InitS::getCompanyId(),
            ]);
            return redirect()->back()->with('success', 'Deduction added successfully.');
        } catch (\Exception $e) {
            Log::error(' storeDeduction error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function editPayroll($id)
    {
        $deduction = Deducation::findOrFail($id);
        return view('admin.settings.payroll_configuration', compact('deduction'));
    }

    public function updateDeduction(Request $request, $id)
    {
        $request->validate([
            'deduction_type' => 'required|string|in:Pre-Tax,Post-Tax',
            'deduction_name' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'amount_currency' => 'required|string',
            'threshold' => 'required|numeric',
            'threshold_currency' => 'required|string',
            'frequency' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        try {
            $deduction = Deducation::findOrFail($id);
            $deduction->update([
                'deduction_type' => $request->deduction_type,
                'deduction_name' => $request->deduction_name,
                'amount' => $request->amount,
                'amount_currency' => $request->amount_currency,
                'threshold' => $request->threshold,
                'threshold_currency' => $request->threshold_currency,
                'frequency' => $request->frequency,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);

            return redirect()->back()->with('success', 'Deduction updated successfully.');
        } catch (\Exception $e) {
            Log::error(' updateDeduction error: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function deleteDeduction($id)
    {
        try {
            $location = Deducation::findOrFail($id);
            $location->delete();

            return redirect()->back()->with('success', 'Deduction deleted successfully.');
        } catch (\Exception $e) {
            Log::error(' deleteDeduction error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    //Tax
    public function storeTax(Request $request)
    {
        $request->validate([
            'tax_name' => 'required|string|max:255',
            'tax_amount' => 'required|numeric',
            'amount_currency' => 'required|string',
            'tax_threshold' => 'required|numeric',
            'threshold_currency' => 'required|string',
        ]);

        try {
            // Save location
            Tax::create([
                'created_by' => auth()->user()->id,
                'tax_name' => $request->tax_name,
                'tax_amount' => $request->tax_amount,
                'amount_currency' => $request->amount_currency,
                'tax_threshold' => $request->tax_threshold,
                'threshold_currency' => $request->threshold_currency,
                'company_id' => InitS::getCompanyId(),
            ]);

            return redirect()->back()->with('success', 'Tax added successfully.');
        } catch (\Exception $e) {
            Log::error(' storeTax error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function editTax($id)
    {
        $tax = Tax::findOrFail($id);
        return view('admin.settings.payroll_configuration', compact('tax'));
    }

    public function updateTax(Request $request, $id)
    {
        $request->validate([
            'tax_name' => 'required|string|max:255',
            'tax_amount' => 'required|numeric',
            'amount_currency' => 'required|string',
            'tax_threshold' => 'required|numeric',
            'threshold_currency' => 'required|string',
        ]);

        try {
            $deduction = Tax::findOrFail($id);
            $deduction->update([
                'tax_name' => $request->tax_name,
                'tax_amount' => $request->tax_amount,
                'amount_currency' => $request->amount_currency,
                'tax_threshold' => $request->tax_threshold,
                'threshold_currency' => $request->threshold_currency,
            ]);

            return redirect()->back()->with('success', 'Tax updated successfully.');
        } catch (\Exception $e) {
            Log::error(' updateTax error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function deleteTax($id)
    {
        try {
            $tax = Tax::findOrFail($id);
            $tax->delete();

            return redirect()->back()->with('success', 'Tax deleted successfully.');
        } catch (\Exception $e) {
            Log::error(' deleteTax error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

}
