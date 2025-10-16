<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Set to false if authorization is required
    }

    public function rules()
    {
        return [
            'departments' => 'required|array|min:1',
            'departments.*.department_name' => 'required|string|max:255',
        ];
    }
}
