<?php

namespace App\Http\Requests\Api\LeaveManagement;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class LeaveRequest extends FormRequest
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
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => ['required', 'date', 'after:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'reason' => ['required', 'string', 'min:5', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'leave_type_id.required' => 'Please select leave type.',
            'leave_type_id.exists' => 'Selected leave type is invalid.',
            'start_date.required' => 'Please select from date.',
            'start_date.after' => 'Start date must be in the future.',
            'end_date.required' => 'Please select to date.',
            'end_date.after' => 'End date must be after start date.',
            'reason.required' => 'Please enter reason.',
            'reason.min' => 'Reason must be at least 5 characters.',
            'reason.max' => 'Reason must be less than 200 characters.',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => $validator->errors(),
            'data' => [],
        ]));
    }
}
