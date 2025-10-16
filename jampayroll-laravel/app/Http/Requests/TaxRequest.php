<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaxRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Change to false if you have authorization logic
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'taxes' => 'required|array|min:1',
            'taxes.*.tax_name' => 'required|string|max:255',
            'taxes.*.tax_amount' => 'required|string|max:512',
            'taxes.*.amount_currency' => 'required|string|max:255',
            'taxes.*.tax_threshold' => 'required|string|max:255',
            'taxes.*.threshold_currency' => 'required|string|max:255',
        ];
    }

    /**
     * Customize the error messages.
     */
}
