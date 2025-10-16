<?php
namespace App\Http\Requests\Api\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function rules()
    {
        return [
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email'         => 'required|string|email|max:255|unique:users',
            'phone'         => 'required|string|max:20|unique:users',
            'password'      => 'required|string|min:8|confirmed',
            'username'      => 'nullable|string|max:255|unique:users',

            // Business information (optional)
            'business_name' => 'nullable|string|max:255',
            'business_type' => 'nullable|string|max:255',
            'address'       => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:255',
            'state'         => 'nullable|string|max:255',
            'zip_code'      => 'nullable|string|max:20',
            'country'       => 'nullable|string|max:255',
        ];
    }
}
