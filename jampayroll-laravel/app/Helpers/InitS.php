<?php

namespace App\Helpers;

use App\Models\User;
use App\Enums\RoleEnum;
use Illuminate\Support\Facades\Auth;

class InitS
{
    // Company id is actually the user_id who create the company
    public static function getCompanyId()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->hasRole(RoleEnum::ADMIN->value)) {
                return Auth::user()->company != null ? Auth::user()->company->id : 0;
            } elseif($user->hasRole(RoleEnum::EMPLOYEE->value)){
                return Auth::user()->company_id;
            } else {
                $userId = Auth::user()->company_id;
                $user = User::find($userId);
                return $user->company != null ? $user->company->id : 0;
            }
        }
    }

    public static function getUserId() {
        $user = Auth::user();
        if ($user->hasRole(RoleEnum::ADMIN->value)) {
            return $user->id;
        }
        return $user->company_id;
    }

    public static function redirectTo() {
        $user = Auth::user();
        $role = $user->roles->first();
        if($role->hasAnyPermission(['dashboard_full'])) {
            return '/dashboard';
        }elseif ($role->hasAnyPermission(['payroll_full','report_full'])) {
            return '/payroll/dashboard';
        } elseif ($role->hasAnyPermission(['employee_full','timeoff_full','performance_full'])) {
            return '/employee-management/employee';
        } elseif ($role->hasAnyPermission(['recruitment_full'])) {
            return '/hiring/dashboard';
        }else {
            return '/settings/details';
        }
    }
}

