<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class CompanyUpdateRequest extends FormRequest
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
            'company_name' => 'required|string|max:255',
            'company_trn' => 'required|string|max:50',
            'company_nis' => 'required|string|max:50',
            'rep_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' .$this->user()->id,
            'company_phone' => 'required|string|max:20',
            'company_address' => 'required|string|max:255',
            'company_city' => 'required|string|max:100',
            'company_post_office' => 'required|string|max:100',
            'company_parish' => 'required|string|max:100',
        ];
    }
}
