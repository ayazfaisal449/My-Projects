<?php

namespace App\Http\Controllers\Admin\PayrollManagement;

use Carbon\Carbon;
use App\Models\Tax;
use App\Models\User;
use App\Helpers\InitS;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Deducation;
use App\Models\PayrollItem;
use App\Models\PaySchedule;
use App\Models\TimeTracking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PayrollProcessorController extends Controller
{
    public function index()
    {
        try {
            $companyId   = InitS::getCompanyId();
            $paySchedules = PaySchedule::where('company_id', $companyId)->get();
            return view('admin.payrolls.schedule-lists',compact('paySchedules'));
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function generatePayroll($id) 
    {
        try {
            $companyId   = InitS::getCompanyId();
            $paySchedule = PaySchedule::find($id);
            $periods     = [];
    
            if ($paySchedule) {
                $currentFrom = Carbon::parse($paySchedule->pay_start_date);
                $currentTo   = Carbon::parse($paySchedule->pay_end_date);
                $today       = Carbon::today();
                $freq        = strtolower($paySchedule->payroll_frequency);
    
                for ($i = 0; $i < 10; $i++) {
                    // Determine status
                    if ($today->lt($currentFrom)) {
                        $status = 'Upcoming';
                    } elseif ($today->between($currentFrom, $currentTo)) {
                        $status = 'Current';
                    } else {
                        $status = 'Past';
                    }
    
                    // Store the period
                    $periods[] = [
                        'from'       => $currentFrom->format('d-M-Y'),
                        'to'         => $currentTo->format('d-M-Y'),
                        'check_date' => $currentTo->copy()->addDay()->format('d-M-Y'),
                        'status'     => $status,
                    ];
    
                    // Move to next period
                    $currentFrom = $currentTo->copy()->addDay();
    
                    switch ($freq) {
                        case 'weekly':
                            $currentTo = $currentFrom->copy()->addDays(6); // 7-day cycle
                            break;
    
                        case 'bi-weekly':
                            $currentTo = $currentFrom->copy()->addDays(13); // 14-day cycle
                            break;
    
                        case 'semi-monthly':
                            if ($currentFrom->day <= 15) {
                                $currentTo = $currentFrom->copy()->day(15);
                            } else {
                                $currentTo = $currentFrom->copy()->endOfMonth();
                            }
                            break;
    
                        case 'monthly':
                            $currentTo = $currentFrom->copy()->addMonth()->subDay(); // E.g., 06-Jul to 05-Aug
                            break;
    
                        case 'quarterly':
                            $currentTo = $currentFrom->copy()->addMonthsNoOverflow(3)->subDay();
                            break;
    
                        case 'semi-annually':
                            $currentTo = $currentFrom->copy()->addMonthsNoOverflow(6)->subDay();
                            break;
    
                        case 'annually':
                            $currentTo = $currentFrom->copy()->addYearNoOverflow()->subDay();
                            break;
    
                        default:
                            // fallback to weekly
                            $currentTo = $currentFrom->copy()->addDays(6);
                            break;
                    }
                } 
            }
    
            return view('admin.payrolls.schedule', compact('paySchedule', 'periods'));
        } catch (\Exception $e) {
            report($e);
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }
    

    public function offCycle() 
    {
        $user = User::find(InitS::getUserId());
        $employees = $user->employees()->where('verify', '1')->get();
        return view('admin.payrolls.generate-offcycle',compact('employees'));
    }

    public function generateOffCycle(Request $request) 
    {
        $request->validate([
            'employees'     => 'required|array',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date',
            'paycheck_date' => 'required|date',
        ]);

        $adjustments = [];
        $companyId  = InitS::getCompanyId();
        $startDate  = Carbon::parse($request->start_date)->startOfDay();
        $endDate    = Carbon::parse($request->end_date)->endOfDay();
        $checkDate  = Carbon::parse($request->paycheck_date);

        $payroll = Payroll::where(
            [
                'company_id' => $companyId,
                'start_date' => Carbon::parse($request->start_date),
                'end_date' => Carbon::parse($request->end_date),
            ]
        )->exists();
        
        if ($payroll) {
            return back()->with('error', 'The payroll has already been generated for this date range.');
        }

        $payroll = Payroll::firstOrCreate(
            [
                'company_id' => $companyId,
                'start_date' => Carbon::parse($request->start_date),
                'end_date' => Carbon::parse($request->end_date),
            ],
            [
                'user_id' => auth()->id(),
                'check_date' => $checkDate,
                'status' => 'draft',
                'type' => 'offcycle'
            ]
        );
        $employees = Employee::with('compensations.payTypes')->whereIn('id',$request->input('employees'))->get();

        $deductions = Deducation::where('company_id', $companyId)
            ->where('status', 1)
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->get();

        $taxes = Tax::where('company_id', $companyId)
            ->where('status', 1)
            ->get();

        $rows = [];
        $payrollCost = 0;

        foreach ($employees as $emp)
        {
            $regularComp = $emp->compensations()
                ->whereHas('payTypes', fn($q) => $q->where('pay_type', 'Regular'))
                ->first();

            $additionalCompensations  = $emp->compensations()
                ->whereHas('payTypes', fn($q) => $q->where('pay_type','!=' ,'Regular'))
                ->get();

            if (!$regularComp) continue;

            $additionalAmount = 0;
            $baseSalary = (float)$regularComp->amount;
            $rateType = $regularComp->pay_rate;

            $hourlyRate = match ($rateType) {
                'hour' => $baseSalary,
                'year' => $baseSalary / 2080,
                default => $baseSalary / 160,
            };

            foreach ($additionalCompensations as $comp) {
                $amount = (float) $comp->amount;
                $rateType = $comp->pay_rate;

                    $convertedAmount = match ($rateType) {
                        'hour' => $amount,
                        'year' => $amount / 2080,
                        default => $amount / 160,
                    };

                    $additionalAmount += $convertedAmount;
            }

            $attns = TimeTracking::where('employee_id', $emp->id)
                ->whereBetween('clock_in', [$startDate, $endDate])
                ->whereNotNull('clock_in')
                ->whereNotNull('clock_out')
                ->get();

            $totalMinutes = 0;
            $overtimeMinutes = 0;
            $stdPerDayMin = (optional($emp->companyDetails)->per_day ?? 8) * 60;

            foreach ($attns as $att) {
                $min = Carbon::parse($att->clock_in)->diffInMinutes(Carbon::parse($att->clock_out));
                $totalMinutes += $min;
                $overtimeMinutes += max(0, $min - $stdPerDayMin);
            }

            $totalHours = round($totalMinutes / 60, 2);
            $overtimeHours = round($overtimeMinutes / 60, 2);
            $overtimePay = $overtimeHours * $hourlyRate * 1.5;

            // $grossSalary = $rateType === 'hour'
            //     ? ($totalHours * $hourlyRate) + $overtimePay
            //     : $baseSalary + $overtimePay;

            $grossSalary = $rateType === 'hour'
                ? ($totalHours * $hourlyRate) + $overtimePay + $additionalAmount
                : $baseSalary + $overtimePay + $additionalAmount;

            $preTaxDeductions = $deductions->where('deduction_type', 'Pre-Tax');
            $totalPreTaxDeduction = 0;
            foreach ($preTaxDeductions as $deduction) {
                $threshold = $deduction->threshold_currency === '%'
                    ? ($grossSalary * (float)$deduction->threshold) / 100
                    : (float)$deduction->threshold;

                if ($grossSalary >= $threshold) {
                    $amount = $deduction->amount_currency === '%'
                        ? ($grossSalary * (float)$deduction->amount) / 100
                        : (float)$deduction->amount;
                    $totalPreTaxDeduction += $amount;

                    $adjustments[$emp->id]['pre_tax_deductions'][] = [
                        'id'          => $deduction->id,
                        'employee_id' => $emp->id,
                        'amount'      => $amount,
                    ];
                }
            }

            $taxableSalary = max(0, $grossSalary - $totalPreTaxDeduction);
            $totalTaxes = 0;
            foreach ($taxes as $tax) {
                $threshold = $tax->threshold_currency === '%'
                    ? ($taxableSalary * (float)$tax->tax_threshold) / 100
                    : (float)$tax->tax_threshold;

                if ($taxableSalary >= $threshold) {
                    $amount = $tax->amount_currency === '%'
                        ? ($taxableSalary * (float)$tax->tax_amount) / 100
                        : (float)$tax->tax_amount;
                    $totalTaxes += $amount;

                    $adjustments[$emp->id]['tax'][] = [
                        'id'          => $tax->id,
                        'employee_id' => $emp->id,
                        'amount'      => $amount,
                    ];
                }
            }

            $postTaxDeductions = $deductions->where('deduction_type', 'Post-Tax');
            $totalPostTaxDeduction = 0;
            foreach ($postTaxDeductions as $deduction) {
                $threshold = $deduction->threshold_currency === '%'
                    ? ($grossSalary * (float)$deduction->threshold) / 100
                    : (float)$deduction->threshold;

                if ($grossSalary >= $threshold) {
                    $amount = $deduction->amount_currency === '%'
                        ? ($grossSalary * (float)$deduction->amount) / 100
                        : (float)$deduction->amount;
                    $totalPostTaxDeduction += $amount;

                    $adjustments[$emp->id]['post_tax_deduction'][] = [
                        'id'          => $deduction->id,
                        'employee_id' => $emp->id,
                        'amount'      => $amount,
                    ];
                }
            }

            $netSalary = max(0, $grossSalary - $totalPreTaxDeduction - $totalTaxes - $totalPostTaxDeduction);
            $payrollCost += $grossSalary;

            $payrollItem = $payroll->payrollItems()->create(
                [
                    'employee_id' => $emp->id,
                    'base_salary' => $baseSalary,
                    'total_hours' => $totalHours,
                    'overtime_hours' => $overtimeHours,
                    'gross_salary' => $grossSalary,
                    'deductions' => $totalPreTaxDeduction + $totalPostTaxDeduction,
                    'tax' => $totalTaxes,
                    'net_salary' => $netSalary,
                ]
            );

            foreach ($adjustments as $adjustment) 
            {
                if (isset($adjustment['tax'])) {
                    foreach ($adjustment['tax'] as $taxData) {
                        if ($taxData['employee_id'] == $emp->id) {
                            $taxModel = Tax::find($taxData['id']);
                            $taxModel->adjustments()->updateOrCreate(
                                [
                                    'payroll_item_id' => $payrollItem->id
                                ],
                                [
                                    'type' => 'tax',
                                    'amount' => $taxData['amount']
                                ]
                            );
                        }
                    }
                }

                if (isset($adjustment['pre_tax_deductions'])) {
                    foreach ($adjustment['pre_tax_deductions'] as $deductionData) {
                        if ($deductionData['employee_id'] == $emp->id) {
                            $preDeductionModel = Deducation::find($deductionData['id']);
                            $preDeductionModel->adjustments()->updateOrCreate(
                                [
                                    'payroll_item_id' => $payrollItem->id
                                ],
                                [
                                    'type' => 'pre_tax_deduction',
                                    'amount' => $deductionData['amount']
                                ]
                            );
                        }
                    }
                }

                if (isset($adjustment['post_tax_deduction'])) {
                    foreach ($adjustment['post_tax_deduction'] as $deductionData) {
                        if ($deductionData['employee_id'] == $emp->id) {
                            $postDeductionModel = Deducation::find($deductionData['id']);
                            $postDeductionModel->adjustments()->updateOrCreate(
                                [
                                    'payroll_item_id' => $payrollItem->id
                                ],
                                [
                                    'type' => 'post_tax_deduction',
                                    'amount' => $deductionData['amount']
                                ]
                            );
                        }
                    }
                }
            }
        }
        // dd($adjustments);
        return to_route('payroll-processor.process',
        ['offcycle'=>'yes','payroll_id'=>encrypt_id($payroll->id),'from' => $request->input('start_date'), 'to' => $request->input('end_date'), 'check_date' => $request->input('paycheck_date')]);
    }

    public function payrollProcess(Request $request)
    {
        if (!$request->filled(['from', 'to', 'check_date'])) {
            return back()->with('error', 'Please select a period.');
        }

        try {

            $adjustments = [];
            $companyId = InitS::getCompanyId();
            $startDate = Carbon::parse($request->from)->startOfDay();
            $endDate = Carbon::parse($request->to)->endOfDay();
            $checkDate = Carbon::parse($request->check_date);

            if ($request->has('offcycle') && $request->get('offcycle') == 'yes') {
                $payroll_id = decrypt_id($request->get('payroll_id'));
                $payroll = Payroll::find($payroll_id);
            } else {
                $payroll = Payroll::firstOrCreate(
                    [
                        'company_id' => $companyId,
                        'start_date' => Carbon::parse($request->from),
                        'end_date' => Carbon::parse($request->to),
                    ],
                    [
                        'user_id' => auth()->id(),
                        'check_date' => $checkDate,
                        'status' => 'draft',
                    ]
                );
            }

            $user = User::find(InitS::getUserId()); 

            $employees = $user->employees()->where('verify', '1')->get();

            if ($request->has('offcycle') && $request->get('offcycle') == 'yes') 
            {
                $payrollItemsIds = $payroll->payrollItems->pluck('employee_id')->toArray();
                $employees = Employee::whereIn('id',$payrollItemsIds)->get();
            }

            $deductions = Deducation::where('company_id', $companyId)
                ->where('status', 1)
                ->whereDate('start_date', '<=', $endDate)
                ->whereDate('end_date', '>=', $startDate)
                ->get();

            $taxes = Tax::where('company_id', $companyId)
                ->where('status', 1)
                ->get();

            $rows = [];
            $payrollCost = 0;

            foreach ($employees as $user) 
            {
                if ($request->has('offcycle') && $request->get('offcycle') == 'yes') {
                    $emp = $user->load([
                        'compensations.payTypes',
                    ]);
                } else {
                    $emp = $user->employeeDetails->load([
                        'companyDetails',
                        'compensations.payTypes',
                    ]);
                }

                // Check if payroll item already exists
                $existingItem = $payroll->payrollItems()->where('employee_id', $emp->id)->first();

                if ($existingItem) {
                    $rows[] = [
                        'id' => $existingItem->id,
                        'name' => $existingItem->employee->first_name.' '.$existingItem->employee->last_name ?? '',
                        'employee_id' => $existingItem->employee_id,
                        'base_salary' => $existingItem->base_salary,
                        'total_hours' => $existingItem->total_hours,
                        'overtime_hours' => $existingItem->overtime_hours,
                        'gross_salary' => $existingItem->gross_salary,
                        'deductions' => $existingItem->deductions,
                        'taxes' => $existingItem->tax,
                        'net_salary' => $existingItem->net_salary,
                        'start_date' => $request->from,
                        'end_date' => $request->to,
                        'check_date' => $request->check_date,
                    ];
                    $payrollCost += $existingItem->gross_salary;
                    continue;
                }

                $regularComp = $emp->compensations()
                    ->whereHas('payTypes', fn($q) => $q->where('pay_type', 'Regular'))
                    ->first();

                $additionalCompensations  = $emp->compensations()
                    ->whereHas('payTypes', fn($q) => $q->where('pay_type','!=' ,'Regular'))
                    ->get();

                if (!$regularComp) continue;

                $additionalAmount = 0;
                $baseSalary = (float)$regularComp->amount;
                $rateType = $regularComp->pay_rate;

                $hourlyRate = match ($rateType) {
                    'hour'  => $baseSalary,
                    'year'  => $baseSalary / 2080,
                    default => $baseSalary / 160,
                };

                foreach ($additionalCompensations as $comp) {
                    $amount = (float) $comp->amount;
                    $rateType = $comp->pay_rate;

                        $convertedAmount = match ($rateType) {
                            'hour'  => $amount,
                            'year'  => $amount / 2080,
                            default => $amount / 160,
                        };

                        $additionalAmount += $convertedAmount;
                }

                $attns = TimeTracking::where('employee_id', $emp->id)
                    ->whereBetween('clock_in', [$startDate, $endDate])
                    ->whereNotNull('clock_in')
                    ->whereNotNull('clock_out')
                    ->get();

                $totalMinutes = 0;
                $overtimeMinutes = 0;
                $stdPerDayMin = (optional($emp->companyDetails)->per_day ?? 8) * 60;

                foreach ($attns as $att) {
                    $min = Carbon::parse($att->clock_in)->diffInMinutes(Carbon::parse($att->clock_out));
                    $totalMinutes += $min;
                    $overtimeMinutes += max(0, $min - $stdPerDayMin);
                }

                $totalHours = round($totalMinutes / 60, 2);
                $overtimeHours = round($overtimeMinutes / 60, 2);
                $overtimePay = $overtimeHours * $hourlyRate * 1.5;

                // $grossSalary = $rateType === 'hour'
                //     ? ($totalHours * $hourlyRate) + $overtimePay
                //     : $baseSalary + $overtimePay;

                $grossSalary = $rateType === 'hour'
                    ? ($totalHours * $hourlyRate) + $overtimePay + $additionalAmount
                    : $baseSalary + $overtimePay + $additionalAmount;

                $preTaxDeductions = $deductions->where('deduction_type', 'Pre-Tax');
                $totalPreTaxDeduction = 0;
                foreach ($preTaxDeductions as $deduction) 
                {
                    $threshold = $deduction->threshold_currency === '%'
                        ? ($grossSalary * (float)$deduction->threshold) / 100
                        : (float)$deduction->threshold;

                    if ($grossSalary >= $threshold) 
                    {
                        $amount = $deduction->amount_currency === '%'
                            ? ($grossSalary * (float)$deduction->amount) / 100
                            : (float)$deduction->amount;
                        $totalPreTaxDeduction += $amount;

                        $adjustments[$emp->id]['pre_tax_deductions'][] = [
                            'id'          => $deduction->id,
                            'employee_id' => $emp->id,
                            'amount'      => $amount,
                        ];
                    }
                }

                $taxableSalary = max(0, $grossSalary - $totalPreTaxDeduction);
                $totalTaxes = 0;
                foreach ($taxes as $tax) {
                    $threshold = $tax->threshold_currency === '%'
                        ? ($taxableSalary * (float)$tax->tax_threshold) / 100
                        : (float)$tax->tax_threshold;

                    if ($taxableSalary >= $threshold) {
                        $amount = $tax->amount_currency === '%'
                            ? ($taxableSalary * (float)$tax->tax_amount) / 100
                            : (float)$tax->tax_amount;
                        $totalTaxes += $amount;

                        $adjustments[$emp->id]['tax'][] = [
                            'id'          => $tax->id,
                            'employee_id' => $emp->id,
                            'amount'      => $amount,
                        ];
                    }
                }

                $postTaxDeductions = $deductions->where('deduction_type', 'Post-Tax');
                $totalPostTaxDeduction = 0;
                foreach ($postTaxDeductions as $deduction) {
                    $threshold = $deduction->threshold_currency === '%'
                        ? ($grossSalary * (float)$deduction->threshold) / 100
                        : (float)$deduction->threshold;

                    if ($grossSalary >= $threshold) {
                        $amount = $deduction->amount_currency === '%'
                            ? ($grossSalary * (float)$deduction->amount) / 100
                            : (float)$deduction->amount;
                        $totalPostTaxDeduction += $amount;

                        $adjustments[$emp->id]['post_tax_deduction'][] = [
                            'id'          => $deduction->id,
                            'employee_id' => $emp->id,
                            'amount'      => $amount,
                        ];
                    }
                }

                $netSalary = max(0, $grossSalary - $totalPreTaxDeduction - $totalTaxes - $totalPostTaxDeduction);
                $payrollCost += $grossSalary;

                $rows[] = [
                    'name' => trim("{$emp->first_name} {$emp->last_name}"),
                    'base_salary' => $baseSalary,
                    'total_hours' => $totalHours,
                    'overtime_hours' => $overtimeHours,
                    'gross_salary' => $grossSalary,
                    'deductions' => $totalPreTaxDeduction + $totalPostTaxDeduction,
                    'taxes' => $totalTaxes,
                    'net_salary' => $netSalary,
                    'employee_id' => $emp->id,
                    'start_date' => $request->from,
                    'end_date' => $request->to,
                    'check_date' => $request->check_date
                ];
            }

            return view('admin.payrolls.process', compact('payroll', 'rows', 'payrollCost','adjustments'));

        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    // Payroll End:

    public function storePayroll(Request $request)
    {
        try {
            
            $payroll = Payroll::findOrFail($request->input('payroll_id'));
            $adjustments = json_decode($request->input('adjustments'),true);
    
            foreach ($request->input('payroll_rows') as $row) 
            {
                $payrollItem = $payroll->payrollItems()->updateOrCreate(
                    [
                        'employee_id' => $row['employee_id'],
                    ],
                    [
                        'base_salary'     => $row['base_salary'],
                        'total_hours'     => $row['total_hours'],
                        'overtime_hours'  => $row['overtime_hours'],
                        'gross_salary'    => $row['gross_salary'],
                        'deductions'      => $row['deductions'],
                        'tax'             => $row['taxes'],
                        'net_salary'      => $row['net_salary'],
                    ]
                );

                foreach ($adjustments as $adjustment) 
                {
                    if (isset($adjustment['tax'])) {
                        foreach ($adjustment['tax'] as $taxData) {
                            if ($taxData['employee_id'] == $row['employee_id']) {
                                $taxModel = Tax::find($taxData['id']);
                                $taxModel->adjustments()->updateOrCreate(
                                    [
                                        'payroll_item_id' => $payrollItem->id
                                    ],
                                    [
                                        'type' => 'tax',
                                        'amount' => $taxData['amount']
                                    ]
                                );
                            }
                        }
                    }

                    if (isset($adjustment['pre_tax_deductions'])) {
                        foreach ($adjustment['pre_tax_deductions'] as $deductionData) {
                            if ($deductionData['employee_id'] == $row['employee_id']) {
                                $preDeductionModel = Deducation::find($deductionData['id']);
                                $preDeductionModel->adjustments()->updateOrCreate(
                                    [
                                        'payroll_item_id' => $payrollItem->id
                                    ],
                                    [
                                        'type' => 'pre_tax_deduction',
                                        'amount' => $deductionData['amount']
                                    ]
                                );
                            }
                        }
                    }

                    if (isset($adjustment['post_tax_deduction'])) {
                        foreach ($adjustment['post_tax_deduction'] as $deductionData) {
                            if ($deductionData['employee_id'] == $row['employee_id']) {
                                $postDeductionModel = Deducation::find($deductionData['id']);
                                $postDeductionModel->adjustments()->updateOrCreate(
                                    [
                                        'payroll_item_id' => $payrollItem->id
                                    ],
                                    [
                                        'type' => 'post_tax_deduction',
                                        'amount' => $deductionData['amount']
                                    ]
                                );
                            }
                        }
                    }
                }
            }

            return to_route('payroll-processor.close-process',['payroll'=>encrypt_id($payroll->id) ?? '']);
        } catch (\Exception $e) {
           return redirect()->back()->with('error', 'Something went wrong !!');
        }
    }


    public function closeProcess(Request $request) 
    {
        try {
            if ($request->has('payroll')) {
                $payroll_id = decrypt_id($request->get('payroll'));
                $payroll = Payroll::find($payroll_id);

                $rows = [];
                $payrollCost = 0;

                $totals = [
                    'base_salary' => 0,
                    'total_hours' => 0,
                    'overtime_hours' => 0,
                    'gross_salary' => 0,
                    'deductions' => 0,
                    'taxes' => 0,
                    'net_salary' => 0,
                ];

                if ($payroll->payrollItems()->exists()) {
                    foreach ($payroll->payrollItems as $item) {
                        $rows[] = [
                            'name' => $item->employee->first_name.' '.$item->employee->last_name ?? '',
                            'employee_id' => $item->employee_id,
                            'base_salary' => $item->base_salary,
                            'total_hours' => $item->total_hours,
                            'overtime_hours' => $item->overtime_hours,
                            'gross_salary' => $item->gross_salary,
                            'deductions' => $item->deductions,
                            'taxes' => $item->tax,
                            'net_salary' => $item->net_salary,
                        ];
                        

                        $totals['base_salary'] += $item->base_salary;
                        $totals['total_hours'] += $item->total_hours;
                        $totals['overtime_hours'] += $item->overtime_hours;
                        $totals['gross_salary'] += $item->gross_salary;
                        $totals['deductions'] += $item->deductions;
                        $totals['taxes'] += $item->tax;
                        $totals['net_salary'] += $item->net_salary;

                        $payrollCost += $item->gross_salary;
                    }
                }
            }

            foreach ($totals as $key => $value) {
                $totals[$key] = number_format($value, 2);
            }

            $payrollCost = number_format($payrollCost, 2);
            return view('admin.payrolls.close_process',compact('rows','payroll','payrollCost','totals'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong !!');
        }
    }

    public function closePayroll(Request $request) 
    {
        try {
            $payroll = Payroll::find($request->input('payroll_id'));
            $payroll->update([
                'status' => 'close'
            ]);
            return to_route('payroll-processor.closed',['payroll'=> encrypt_id($payroll->id)]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong !!');
        }
    }

    public function payrollClosed(Request $request) 
    {
        try {
            if ($request->has('payroll')) 
            {
                $payroll_id = decrypt_id($request->get('payroll'));
                $payroll = Payroll::find($payroll_id);

                $rows = [];
                $payrollCost = 0;

                if ($payroll->payrollItems()->exists()) {
                    foreach ($payroll->payrollItems as $item) {
                        $rows[] = [
                            'payroll_id' => $item->id,
                            'name' => $item->employee->first_name.' '.$item->employee->last_name ?? '',
                            'employee_id' => $item->employee_id,
                            'base_salary' => $item->base_salary,
                            'total_hours' => $item->total_hours,
                            'overtime_hours' => $item->overtime_hours,
                            'gross_salary' => $item->gross_salary,
                            'deductions' => $item->deductions,
                            'taxes' => $item->tax,
                            'net_salary' => $item->net_salary,
                        ];

                        $payrollCost += $item->gross_salary;
                    }
                }
                return view('admin.payrolls.process_closed', compact('payroll','rows','payrollCost'));
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong !!');
        }
    }

    public function payrollEmployee(Request $request) 
    {
        if ($request->has('payroll')) 
        {
            $id = decrypt_id($request->get('payroll'));
            $payrollItem = PayrollItem::find($id);
            $payrollItem->load('employee','payroll');
            $companyId = InitS::getCompanyId();
            $taxesApplied = $payrollItem->taxesApplied()->with('adjustable')->get();
            $deductionsApplied = $payrollItem->deductionsApplied()->with('adjustable')->get();

            $startDate = Carbon::parse($payrollItem->payroll->start_date)->startOfDay();
            $endDate = Carbon::parse($payrollItem->payroll->end_date)->endOfDay();

            $deductions = Deducation::where('company_id', $companyId)
                ->where('status', 1)
                ->whereDate('start_date', '<=', $endDate)
                ->whereDate('end_date', '>=', $startDate)
                ->get();

            $taxes = Tax::where('company_id', $companyId)
                ->where('status', 1)
                ->get();

            $employee = $payrollItem->employee->load('companyDetails.department');
        }
        return view('admin.payrolls.employee',compact('payrollItem','employee','deductions','taxes','taxesApplied','deductionsApplied'));
    }

    public function recalculate(Request $request)
    {
        if (!$request->filled(['from', 'to', 'check_date'])) {
            return back()->with('error', 'Please select a period.');
        }

        $companyId = InitS::getCompanyId();
        $startDate = Carbon::parse($request->from)->startOfDay();
        $endDate = Carbon::parse($request->to)->endOfDay();
        $checkDate = Carbon::parse($request->check_date);

        $deductions = Deducation::where('company_id', $companyId)
            ->where('status', 1)
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->get();

        $taxes = Tax::where('company_id', $companyId)
            ->where('status', 1)
            ->get();

        $payrollCost = 0; 

        $emp = Employee::find($request->input('employee_id'))->load([
            'companyDetails',
            'compensations.payTypes',
        ]);

        $regularComp = $emp->compensations()
            ->whereHas('payTypes', fn($q) => $q->where('pay_type', 'regular'))
            ->first();

        if (!$regularComp) {
            return response()->json('No regular compensation found.');
        }

        $additionalAmount = 0;
        $baseSalary = (float)$regularComp->amount;
        $rateType = $regularComp->pay_rate;

        $additionalCompensations  = $emp->compensations()
            ->whereHas('payTypes', fn($q) => $q->where('pay_type', '!=', 'Regular'))
            ->get();

        // Calculate hourly rate based on pay type
        $hourlyRate = match ($rateType) {
            'hour' => $baseSalary,
            'year' => $baseSalary / 2080,
            default => $baseSalary / 160,
        };

        foreach ($additionalCompensations as $comp) {
            $amount = (float) $comp->amount;
            $compRateType = $comp->pay_rate;

            $convertedAmount = match ($compRateType) {
                'hour' => $amount,
                'year' => $amount / 2080,
                default => $amount / 160,
            };

            $additionalAmount += $convertedAmount;
        }

        // Get time tracking data
        $attns = TimeTracking::where('employee_id', $emp->id)
            ->whereBetween('clock_in', [$startDate, $endDate])
            ->whereNotNull('clock_in')
            ->whereNotNull('clock_out')
            ->get();

        // Standard minutes per day
        $stdPerDayMin = (optional($emp->companyDetails)->per_day ?? 8) * 60;
        $stdPerDayHours = $stdPerDayMin / 60;

        // Calculate total and overtime from clock in/out
        $totalMinutes = 0;
        $overtimeMinutes = 0;

        foreach ($attns as $att) {
            $min = Carbon::parse($att->clock_in)->diffInMinutes(Carbon::parse($att->clock_out));
            $totalMinutes += $min;
            $overtimeMinutes += max(0, $min - $stdPerDayMin);
        }

        // Handle custom total hours (if provided)
        $customTotalHours = $request->input('custom_total_hours');

        if (!is_null($customTotalHours) && is_numeric($customTotalHours) && $customTotalHours >= 0) {
            $totalHours = (float)$customTotalHours;

            // Count unique working days
            $workingDays = $attns->groupBy(fn($att) => Carbon::parse($att->clock_in)->toDateString())->count();

            // If no attendance but custom total hours are given, fallback to at least 1 working day
            if ($workingDays === 0 && $customTotalHours) {
                $workingDays = 1;
            }


            $expectedRegularHours = $workingDays * $stdPerDayHours;
            $overtimeHours = max(0, $totalHours - $expectedRegularHours);
        } else {
            $totalHours = round($totalMinutes / 60, 2);
            $overtimeHours = round($overtimeMinutes / 60, 2);
        }

        // Calculate overtime pay
        $overtimePay = $overtimeHours * $hourlyRate * 1.5;

        // Calculate gross salary
        // $grossSalary = $rateType === 'hour'
        //     ? ($totalHours * $hourlyRate) + $overtimePay
        //     : $baseSalary + $overtimePay;

        $grossSalary = $rateType === 'hour'
            ? ($totalHours * $hourlyRate) + $overtimePay + $additionalAmount
            : $baseSalary + $overtimePay + $additionalAmount;


        // Pre-Tax Deductions
        $preTaxDeductions = $deductions->where('deduction_type', 'Pre-Tax');
        $totalPreTaxDeduction = 0;

        foreach ($preTaxDeductions as $deduction) {
            $calculatedThreshold = $deduction->threshold_currency === '%'
                ? ($grossSalary * (float)$deduction->threshold) / 100
                : (float)$deduction->threshold;

            if ($grossSalary >= $calculatedThreshold) {
                $amount = $deduction->amount_currency === '%'
                    ? ($grossSalary * (float)$deduction->amount) / 100
                    : (float)$deduction->amount;
                $totalPreTaxDeduction += $amount;
            }
        }

        // Calculate taxable salary and taxes
        $taxableSalary = max(0, $grossSalary - $totalPreTaxDeduction);
        $totalTaxes = 0;

        foreach ($taxes as $tax) {
            $threshold = $tax['threshold_currency'] === '%'
                ? ($taxableSalary * (float)$tax['tax_threshold']) / 100
                : (float)$tax['tax_threshold'];

            if ($taxableSalary >= $threshold) {
                $amount = $tax->amount_currency === '%'
                    ? ($taxableSalary * (float)$tax->tax_amount) / 100
                    : (float)$tax->tax_amount;
                $totalTaxes += $amount;
            }
        }

        // Post-Tax Deductions
        $postTaxDeductions = $deductions->where('deduction_type', 'Post-Tax');
        $totalPostTaxDeduction = 0;

        foreach ($postTaxDeductions as $deduction) {
            $calculatedThreshold = $deduction->threshold_currency === '%'
                ? ($grossSalary * (float)$deduction->threshold) / 100
                : (float)$deduction->threshold;

            if ($grossSalary >= $calculatedThreshold) {
                $amount = $deduction->amount_currency === '%'
                    ? ($grossSalary * (float)$deduction->amount) / 100
                    : (float)$deduction->amount;
                $totalPostTaxDeduction += $amount;
            }
        }

        // Net salary
        $netSalary = max(0, $grossSalary - $totalPreTaxDeduction - $totalTaxes - $totalPostTaxDeduction);
        $payrollCost += $grossSalary;

        return response()->json([
            'success' => true,
            'total_hours' => round($totalHours, 2),
            'overtime_hours' => round($overtimeHours, 2),
            'gross_salary' => round($grossSalary, 2),
            'deductions' => round($totalPreTaxDeduction + $totalPostTaxDeduction, 2),
            'taxes' => round($totalTaxes, 2),
            'net_salary' => round($netSalary, 2),
        ]);
    }

    public function applyAdjustments($id) 
    {
        try {
            $payroll = Payroll::find($id);
            $payroll->delete();
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong !!');
        }
    }
 }