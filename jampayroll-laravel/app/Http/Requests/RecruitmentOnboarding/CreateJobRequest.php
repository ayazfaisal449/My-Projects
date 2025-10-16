<?php

namespace App\Http\Requests\RecruitmentOnboarding;

use Illuminate\Support\Str;
use Illuminate\Foundation\Http\FormRequest;

class CreateJobRequest extends FormRequest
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
            'job_title' => ['required', 'string', 'min:3','max:100'],
            'employment_type' => ['required', 'string'],
            'department' => ['required', 'string', 'min:3', 'max:50'],
            'role' => ['required', 'string', 'min:3', 'max:50'],
            'expected_closing_date' => ['required', 'date', 'after_or_equal:today'],
            'location_id' => ['required'],
            'job_description' => ['required', 'string'],
            'slug' => ['required', 'string', 'min:3', 'max:100'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->input('slug', $this->job_title).'-'.Str::random(10)),
        ]);
    }
}
