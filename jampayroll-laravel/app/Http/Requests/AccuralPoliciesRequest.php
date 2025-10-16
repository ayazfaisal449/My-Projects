<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccuralPoliciesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sick_leave' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'job_type' => 'required|string|max:255',
            'years_of_experience' => 'required|string|max:255',
            'leave_type' => 'required|string|max:255',
            'leave_type_vocation' => 'required|string|max:255',
            'approve_vocation_leave' => 'required|string|max:255',
            'calculate_accurals' => 'required|string|max:255',
            'number_of_days' => 'required|string|max:255',

            'purpouse' => 'required|string|max:255',
            'accrual_rate' => 'required|string|max:255',
            'exceptions' => 'required|string|max:255',
            'length_of_probation' => 'required|string|max:255',
            'accrual_during_probation' => 'required|string|max:255',
            'exception_probation' => 'required|string|max:255',

            'hours_days' => 'required|string|max:255',
            'employee_accrue_time' => 'required|string|max:255',
            'time_accrue' => 'required|string|max:255',
            'balances_of_years' => 'required|string|max:255',
            'rolled_over_year' => 'required|string|max:255',
            'maximum_number_of_days' => 'required|string|max:255',
            'hours_days_percent' => 'required|string|max:255',
            'rolled_time_expire' => 'required|string|max:255',
            'accural_years_expire' => 'required|string|max:255',
            'employee_accrue' => 'required|string|max:255',
            'max_accured' => 'required|string|max:255',
        ];
    }
}
