<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Employee;
use Illuminate\Console\Command;

class RolloverLeave extends Command
{
    protected $signature = 'leave:rollover';
    protected $description = 'Process rollover of unused leave at year-end';

    public function handle()
    {
        $employees = Employee::with('policy.leaveTypes')->get();
        $currentYear = now()->year;

        foreach ($employees as $employee) {
            foreach ($employee->policy->leaveTypes ?? [] as $policyType) {
                if (!$policyType->is_rollover_allowed) continue;
                
                $balance = $employee->leaveBalances()
                    ->where('leave_type_id', $policyType->leave_type_id)
                    ->where('year', $currentYear - 1)
                    ->first();

                if (!$balance) continue;

                // 1. FIRST handle expiry on previous balance
                if ($policyType->rollover_expiry_enabled) {
                    if (
                        ($policyType->rollover_expiry === 'specefic_date' && 
                        Carbon::parse($policyType->rollover_expiry_date)->isPast()) ||
                        ($policyType->rollover_expiry === 'when_year_end' && 
                        now()->month === 1 && now()->day <= 15)
                    ) {
                        $balance->lost += $balance->rollover;
                        $balance->rollover = 0;
                        $balance->save();
                    }
                }

                // 2. Handle negative balances (borrowed leave)
                $borrowedAmount = 0;
                if ($policyType->carry_negative_as_borrowed) {
                    $negativeBalance = $balance->accrued - $balance->used;
                    if ($negativeBalance < 0) {
                        $borrowedAmount = abs($negativeBalance);
                        $balance->borrowed_last_year = $borrowedAmount;
                        $balance->save();
                    }
                }

                // 3. Calculate and transfer rollover (excluding borrowed amount)
                $unusedLeave = max(0, $balance->accrued - $balance->used - $balance->reserved);
                $rollAmount = $this->calculateRolloverAmount(
                    $unusedLeave,
                    $policyType->rollover_amount,
                    $policyType->rollover_unit
                );

                // 4. Create/update current year's balance with deduction
                $currentBalance = $employee->leaveBalances()
                    ->firstOrCreate([
                        'leave_type_id' => $policyType->leave_type_id,
                        'year' => $currentYear
                    ], ['yearly_total' => $policyType->annual_accrual_amount]);

                // Deduct borrowed amount from accrued value
                $currentBalance->accrued = max(0, $currentBalance->yearly_total - $borrowedAmount);
                // $currentBalance->accrued = $currentBalance->accrued + $rollAmount;
                $currentBalance->rollover = $rollAmount;
                $currentBalance->save();
            }
        }

        $this->info("Leave rollover processed.");
    }

    protected function calculateRolloverAmount($unusedLeave, $amount, $unit): float
    {
        return match ($unit) {
            'percent' => $unusedLeave * ($amount / 100),
            'hours'   => min($amount, $unusedLeave),
            default   => min($amount, $unusedLeave),
        };
    }
}