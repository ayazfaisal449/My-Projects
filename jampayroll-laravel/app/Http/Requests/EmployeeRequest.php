<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Set authorization logic if needed
    }

    public function rules()
    {
        return [
            // Employee Table
            'trn' => 'required|string',
            'nis_id' => 'required|string',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'dob' => 'required|date',
            'mobile' => 'required|string',
            'email' => 'required|email|unique:employees|unique:users',
            'gender' => 'required|in:male,female',
            'martial_status' => 'required|in:single,married,divorced',
            'nationality' => 'nullable|string',
            'comment' => 'nullable|string',
            'profile_photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'profile_attachment' => 'nullable|array',

            // Employee Address Table
            'city' => 'required|string',
            'street_address' => 'required|string',
            'post_office' => 'nullable|string',
            'parish_city' => 'nullable|string',

            // Employment Details
            'employee_id' => 'required|string',
            'work_email' => 'required|email|unique:users,email',
            'policy_id' => 'nullable|exists:accural_policies,id',
            'location' => 'required|exists:locations,id',
            'hire_date' => 'required|date',
            'department' => 'required|string',
            'job_title' => 'required|exists:job_carrers,id',
            'report_to' => 'required|in:manager,hr_manager',
            'status' => 'required|in:active,inactive',
            'shift' => 'nullable|exists:shifts,id',
            'per_day' => 'nullable|numeric',
            'per_week' => 'nullable|numeric',

            // Compensation
            'compension' => 'required|array',

            // Deductions
            // 'deduction_name' => 'nullable|string',
            // 'deduction_amount' => 'nullable|in:debit,credit',
            // 'deduction_threshold' => 'nullable|in:debit,credit',
            // 'deduction_type' => 'nullable|in:Pre-Tax,Post-Tax',

            // Taxes
            // 'tax_name' => 'nullable|string',
            // 'tax_amount' => 'nullable|in:debit,credit',
            // 'tax_threshold' => 'nullable|in:debit,credit',
            // 'tax_type' => 'nullable|in:Pre-Tax,Post-Tax',

            // Emergency Contacts
            'emergency_name' => 'nullable|string',
            'emergency_relation' => 'nullable|string',
            'emergency_phone' => 'nullable|string',

            'emergency_name2' => 'nullable|string',
            'emergency_relation2' => 'nullable|string',
            'emergency_phone2' => 'nullable|string',
        ];
    }
}
