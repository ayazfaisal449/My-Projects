<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PayTypeRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Change to false if authorization is needed
    }

    public function rules()
    {
        return [
            'pay_types' => 'required|array',
        ];
    }
}
