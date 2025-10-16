<?php

namespace App\Http\Requests\Api\Setting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BankInfoRequest extends FormRequest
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
            'account_holder_name' => ['required', 'string', 'min:3', 'max:100'],
            'account_number'      => ['required', 'digits_between:8,20'],
            'bank_name'           => ['required', 'string', 'min:3', 'max:100'],
            'branch'              => ['required', 'string', 'min:2', 'max:100'],
            'bank_code'           => ['required', 'alpha_num', 'min:3', 'max:10'],
            'account_type'        => ['required'],
            'cheque'              => ['nullable','in:yes,no'],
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
