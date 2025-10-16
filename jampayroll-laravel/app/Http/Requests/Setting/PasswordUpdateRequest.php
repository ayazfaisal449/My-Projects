<?php

namespace App\Http\Requests\Setting;

use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Http\FormRequest;

class PasswordUpdateRequest extends FormRequest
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
            'current_password' => ['required', function(string $attribute, mixed $value, $fail) {
                if(!Hash::check($value, auth()->user()->password)) {
                    $fail('The current password is incorrect.');
                }
            }],
            'new_password' => [
                'required',
                // 'regex:/^(?=.*[A-Za-z])(?=.*\d{2,})(?=.*[\W_])[A-Za-z\d\W_]{6,}$/'
            ],
            'new_password_confirmation' => 'required|same:new_password',
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'The password field is required.',
            // 'new_password.regex' => 'The password must contain at least one special character, at least two numbers, and be at least 6 characters long.',
            'new_password_confirmation.same' => 'The confirmation password does not match the new password.',
        ];
    }
}
