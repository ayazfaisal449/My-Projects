<?php

namespace App\Http\Controllers\Admin\PayrollManagement;

use App\Models\Tax;
use App\Helpers\InitS;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TaxController extends Controller
{
    public function index() 
    {
        try {
            $company_id = InitS::getCompanyId();
            $taxes = Tax::where('company_id', $company_id)->orderBy('id','desc')->get();

            return view('admin.payrolls.taxes', compact('taxes'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
