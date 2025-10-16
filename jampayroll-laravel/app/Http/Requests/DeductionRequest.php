<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeductionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'deductions' => 'required|array|min:1',
            'deductions.*.deducation_name' => 'required|string|max:255',
            'deductions.*.amount' => 'required|numeric|min:0',
            'deductions.*.amount_currency' => 'required|string|max:255',
            'deductions.*.threshold' => 'required|numeric|min:0',
            'deductions.*.threshold_currency' => 'required|string|max:255',
            'deductions.*.frequency' => 'required|string|max:255',
            'deductions.*.start_date' => 'required|date',
            'deductions.*.end_date' => 'nullable|date|after_or_equal:deductions.*.start_date',
        ];
    }
}
