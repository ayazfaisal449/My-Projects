<?php

namespace App\Http\Requests\RecruitmentOnboarding\OnBoardingChecklist;

use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest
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
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
            'description' => ['required', 'string'],
            'assign_to' => ['nullable', 'exists:users,id'],
            'priority' => ['required', 'in:low,moderate,high'],
        ];
    }

    public function messages(): array
    {
        return [
            'due_date.required' => 'Please enter due date',
            'due_date.after_or_equal' => 'Due date cannot be in the past',
            'description.required' => 'Please enter description',
            'assign_to.required' => 'Please select user',
            'assign_to.exists' => 'Selected user is invalid',
            'priority.required' => 'Please select priority',
            'priority.in' => 'Priority must be low, moderate, or high',
        ];
    }
}
