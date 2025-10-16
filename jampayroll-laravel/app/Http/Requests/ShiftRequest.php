<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShiftRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Change to false if authorization is needed
    }

    public function rules()
    {
        return [
            'shifts' => 'required|array|min:1',
            'shifts.*.title' => 'required|string|max:255',
            'shifts.*.shift_start' => 'required|date_format:H:i',
            'shifts.*.shift_end' => 'required|date_format:H:i|after:shifts.*.shift_start',
            'shifts.*.break_start' => 'required|date_format:H:i|after_or_equal:shifts.*.shift_start',
            'shifts.*.break_end' => 'required|date_format:H:i|after:shifts.*.break_start',
        ];
    }

}
