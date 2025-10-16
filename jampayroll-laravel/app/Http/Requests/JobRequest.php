<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Change to false if authorization is needed
    }

    public function rules()
    {
        return [
            'jobs' => 'required|array|min:1',
            'jobs.*.job_title' => 'required|string|max:255',
        ];
    }
}
