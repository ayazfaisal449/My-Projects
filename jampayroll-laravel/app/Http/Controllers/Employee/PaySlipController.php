<?php

namespace App\Http\Controllers\Employee;

use Carbon\Carbon;
use App\Models\Tax;
use App\Models\User;
use App\Helpers\InitS;
use App\Models\Deducation;
use App\Models\PayrollItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PaySlipController extends Controller
{
    public function index()
    {
        try {
            $user = Auth::user();
            $employee = $user->employeeDetails;
            $payrollItemps = $employee->payrollItems()->with('payroll')->whereRelation('payroll',function($query){
                $query->where('status','close');
            })->get();
            return view('employee.payslips.index',compact('payrollItemps'));
        } catch (\Exception $e) {
            return back()->with('error', 'Something Went Wrong!');
        }
    }

    public function show($id, $type) 
    {
        $result = $this->render($id, $type);
        if ($type == 'pdf') {
            $pdf = Pdf::loadView('employee.payslips.payslip_pdf', $result);
            return $pdf->download('payslip.pdf',[ 'Content-Type' => 'application/pdf']);
        }
        return view('employee.payslips.view',$result);
    }

    public function render($id,$type = 'show') 
    {
        try {                
            $id = decrypt_id($id);
            $payItem = PayrollItem::find($id);
            $payItem->load('payroll','employee');
            $payroll = $payItem->payroll;
            $employee = $payItem->employee()->with('address')->first();
            $taxesApplied = $payItem->taxesApplied()->with('adjustable')->get();
            $deductionsApplied = $payItem->deductionsApplied()->with('adjustable')->get();

            $company_user_id  = InitS::getCompanyId();
            $user = User::find($company_user_id);
            $companyId=$user->company->id;
            $startDate  = Carbon::parse($payroll->start_date)->startOfDay();
            $endDate    = Carbon::parse($payroll->end_date)->endOfDay();

            $deductions = Deducation::where('company_id', $companyId)
                ->where('status', 1)
                ->whereDate('start_date', '<=', $endDate)
                ->whereDate('end_date', '>=', $startDate)
                ->get();

            $taxes = Tax::where('company_id', $companyId)
                ->where('status', 1)
                ->get();

            return [
                'payItem' => $payItem,
                'payroll' => $payroll,
                'employee' => $employee,
                'taxesApplied' => $taxesApplied,
                'deductionsApplied' => $deductionsApplied,
            ];
        } catch (\Exception $e) {
            return back()->with('error', 'Something Went Wrong!');
        }
    }
}
