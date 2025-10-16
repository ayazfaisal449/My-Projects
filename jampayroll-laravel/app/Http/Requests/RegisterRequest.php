<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Set to true if all users are allowed to use this request
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'company_trn' => 'required|string|max:255',
            'company_nic' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'company_phone' => 'required|string|max:20',
            'company_address' => 'required|string|max:255',
            'company_city' => 'required|string|max:255',
            'company_post_office' => 'nullable|string|max:255',
            'company_parish' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    /**
     * Customize the validation messages.
     */
}
