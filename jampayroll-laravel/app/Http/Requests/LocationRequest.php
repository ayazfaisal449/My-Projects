<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LocationRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Change if authorization logic is needed
    }

    public function rules()
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'locations' => 'required|array|min:1',
            'locations.*.location_name' => 'required|string|max:255',
            'locations.*.location_address' => 'required|string|max:255',
        ];
    }
    
    protected function prepareForValidation()
    {
        try {
            $decryptedCompanyId = decrypt_id($this->input('company_id'));
            $this->merge([
                'company_id' => $decryptedCompanyId,
            ]);
        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'company_id' => ['Invalid company ID.']
            ]);
        }
    }
}
