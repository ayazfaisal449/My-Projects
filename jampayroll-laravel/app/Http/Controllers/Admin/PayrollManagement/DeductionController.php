<?php

namespace App\Http\Controllers\Admin\PayrollManagement;

use App\Helpers\InitS;
use App\Models\Deducation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DeductionController extends Controller
{
    public function index() 
    {
        try {
            $company_id = InitS::getCompanyId();
            $deductions = Deducation::where('company_id', $company_id)->orderBy('id','desc')->get();

            return view('admin.payrolls.deductions', compact('deductions'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
