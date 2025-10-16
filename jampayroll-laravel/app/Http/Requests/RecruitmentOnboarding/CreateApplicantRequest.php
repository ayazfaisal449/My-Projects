<?php

namespace App\Http\Requests\RecruitmentOnboarding;

use Illuminate\Foundation\Http\FormRequest;

class CreateApplicantRequest extends FormRequest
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
            'name' => 'required|string|min:3|max:100',
            'current_status'=> 'nullable|string',
            'experience' => 'required|numeric',
            'job_title' => 'required|string|min:3|max:100',
            'resume' => 'required|file|mimes:pdf|max:2048',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'schedule_interview' => 'nullable',
            'email' => 'required|email'
        ];
    }
}
