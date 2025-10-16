<?php

namespace App\Http\Requests\Employee\Setting;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;

class PersonalRequest extends FormRequest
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
        $employeeId = $this->input('employee_id');
        return [
            'trn' => 'required|string',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'dob' => 'required|date',
            'mobile' => 'required|string',
            'email' => 'required|email|unique:employees,email,' . $employeeId,
            'gender' => 'required|in:male,female',
            'martial_status' => 'required|in:single,married',
            'nationality' => 'nullable|string',
            'comment' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',

            // Employee Address Table
            'city' => 'required|string',
            'street_address' => 'required|string',
            'post_office' => 'nullable|string',
            'parish_city' => 'nullable|string',
        ];
    }
}
