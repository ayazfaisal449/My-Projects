<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PayScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Change to false if you have authorization logic
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'have_paid' => 'required|string',
            'payroll_frequency' => 'required|string',
            'paycheck_date' => 'required|date',
            'pay_start_date' => 'required|date',
            'pay_end_date' => 'required|date',
            'upcoming_payroll' => 'required|string',
        ];
    }

    /**
     * Customize the error messages.
     */
}
