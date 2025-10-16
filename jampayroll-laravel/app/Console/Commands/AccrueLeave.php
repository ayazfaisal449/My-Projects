<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Employee;
use Illuminate\Console\Command;
use App\Models\EmployeeLeaveBalance;

class AccrueLeave extends Command
{
    protected $signature = 'accrue:leave';
    protected $description = 'Automatically accrue leave based on policies';

    public function handle()
    {
        // $today = Carbon::today();
        $today = Carbon::parse('2025-01-01');
        $currentDay = $today->day;

        $employees = Employee::with('policy.leaveTypes.leaveType', 'companyDetails')->get();
        
        foreach ($employees as $employee) {
            foreach ($employee->policy->leaveTypes ?? [] as $policyType) 
            {
                if (!$policyType->is_enabled || !$policyType->auto_accrual_enabled) {
                    continue;
                }

                $leaveTypeId = $policyType->leave_type_id;
                $balance = EmployeeLeaveBalance::firstOrCreate([
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveTypeId,
                    'year' => $today->year,
                ], [
                    'yearly_total' => $policyType->annual_accrual_amount,
                    'has_accrued_after_probation' => false,
                ]);

                // Handle all accrual conditions with if-else
                if ($policyType->accrual_start_condition === 'start_of_month') {
                    if ($currentDay != 1) {
                        continue;
                    }
                } elseif ($policyType->accrual_start_condition === 'end_of_month') {
                    if (!$today->isLastOfMonth()) {
                        continue;
                    }
                } elseif ($policyType->accrual_start_condition === 'mid_month_twice') {
                    if ($currentDay != 1 && $currentDay != 15) {
                        continue;
                    }
                } elseif ($policyType->accrual_start_condition === 'every_x_months') {
                    $xMonths = (int)($policyType->accrual_condition_val ?? 1);
                    if (empty($balance->last_accrual_date)) {
                        $balance->last_accrual_date = $today;
                        $balance->save();
                    } else {
                        $nextAccrualDate = Carbon::parse($balance->last_accrual_date)->addMonths($xMonths);
                        if (!$today->isSameDay($nextAccrualDate)) {
                            continue;
                        }
                    }
                } elseif ($policyType->accrual_start_condition === 'every_x_weeks') {
                    $xWeeks = (int)($policyType->accrual_condition_val ?? 1);
                    if (empty($balance->last_accrual_date)) {
                        $balance->last_accrual_date = $today;
                        $balance->save();
                    } else {
                        $nextAccrualDate = Carbon::parse($balance->last_accrual_date)->addWeeks($xWeeks);
                        if (!$today->isSameDay($nextAccrualDate)) {
                            continue;
                        }
                    }
                } elseif ($policyType->accrual_start_condition === 'every_x_days') {
                    $xDays = (int)($policyType->accrual_condition_val ?? 1);
                    if (empty($balance->last_accrual_date)) {
                        $balance->last_accrual_date = $today;
                        $balance->save();
                    } else {
                        $nextAccrualDate = Carbon::parse($balance->last_accrual_date)->addDays($xDays);
                        if (!$today->isSameDay($nextAccrualDate)) {
                            continue;
                        }
                    }
                } elseif ($policyType->accrual_start_condition === 'start_of_year') {
                    if (!$today->isStartOfYear()) {
                        continue;
                    }
                } elseif ($policyType->accrual_start_condition === 'after_probation') 
                {
                    // Skip if probation not completed
                    if ($this->shouldSkipProbationAccrual($employee)) {
                        continue;
                    }

                    // Skip if already accrued after probation
                    if ($balance->has_accrued_after_probation) {
                        continue;
                    }
                }
                
                $amount = $this->getAccrualAmount($policyType, $employee);
                if (!$amount) continue;

                if ($policyType->has_accrual_cap) {
                    $cap = $policyType->accrual_cap_amount;
                    if ($balance->accrued + $amount > $cap) {
                        $amount = max(0, $cap - $balance->accrued);
                    }
                }

                $balance->accrued += $amount;
                $balance->last_accrual_date = $today;

                // ✅ Mark as accrued after probation
                if ($policyType->accrual_start_condition === 'after_probation') {
                    $balance->has_accrued_after_probation = true;
                }

                $balance->save();
            }
        }
    }

    protected function shouldSkipProbationAccrual($employee): bool
    {
        $hiredDate = $employee->companyDetails->hire_date ?? null;
        if (!$hiredDate) {
            return true; // Skip if no hire date
        }

        $probationEnd = $this->calculateProbationEndDate($hiredDate);
        return now()->lessThan($probationEnd);
    }

    protected function calculateProbationEndDate($startDate, $workingDays = 110): Carbon
    {
        $date = Carbon::parse($startDate);
        $count = 0;

        while ($count < $workingDays) {
            $date->addDay();
            if (!$date->isWeekend()) {
                $count++;
            }
        }

        return $date;
    }

    protected function handleProbation($employee, $annualAmount): float
    {
        if ($this->shouldSkipProbationAccrual($employee)) {
            return 0;
        }

        $hiredDate = $employee->companyDetails->hire_date;
        $probationEnd = $this->calculateProbationEndDate($hiredDate);

        // If probation ended in a previous year, use full annual amount
        if ($probationEnd->year < now()->year) {
            return $annualAmount;
        }

        // Calculate months remaining in the year after probation
        $monthsRemaining = $probationEnd->diffInMonths(now()->endOfYear()) + 1;
        return ($annualAmount / 12) * min($monthsRemaining, 12);
    }

    protected function getAccrualAmount($policyType, $employee = null): float
    {
        $amount = $policyType->annual_accrual_amount;
        $unit = $policyType->annual_accrual_unit;
        $condition = $policyType->accrual_start_condition;
        $val = (int)($policyType->accrual_condition_val ?? 1);

        if ($unit === 'hours') {
            $amount = $amount / 8;
        }

        if ($condition === 'after_probation') {
            return $this->handleProbation($employee, $amount);
        }

        return match ($condition) {
            'start_of_month', 'end_of_month' => $amount / 12,
            'mid_month_twice' => $amount / 24,
            'every_x_months' => $amount / (12 / $val),
            'every_x_weeks' => $amount / (52 / $val),
            'every_x_days' => $amount / (365 / $val),
            'start_of_year' => now()->isStartOfYear() ? $amount : 0,
            default => 0,
        };
    }
}