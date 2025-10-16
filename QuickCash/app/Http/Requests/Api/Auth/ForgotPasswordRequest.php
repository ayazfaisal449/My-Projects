<?php
namespace App\Http\Requests\Api\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function rules()
    {
        return [
            'email' => 'required|email|exists:users,email',
            // 'code'        => 'required_without:password|string|size:6',
            // 'password'    => 'required_with:reset_token|string|min:8|confirmed',
            // 'reset_token' => 'required_with:password|string',
        ];
    }
}
