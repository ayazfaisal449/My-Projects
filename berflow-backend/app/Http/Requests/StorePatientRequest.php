<?php
namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StorePatientRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // Basic Information
            'first_name'                    => 'required|string|max:255',
            'middle_name'                   => 'nullable|string|max:255',
            'last_name'                     => 'required|string|max:255',
            'nick_name'                     => 'nullable|string|max:255',
            'email'                         => 'required|email|max:255|unique:users,email',
            'dob'                           => 'required|date',
            'phone'                         => 'required|string|max:20',
            'emergency_contact'             => 'required|string|max:255',
            'gender'                        => 'required|in:Male,Female',
            'marital_status'                => 'nullable|in:Yes,No',
            'city'                          => 'nullable|string|max:255',

            // Address Details
            'street_address'                => 'nullable|string|max:255',
            'state'                         => 'nullable|string|max:255',
            'zip_code'                      => 'nullable|string|max:20',

            // Insurance
            'provider'                      => 'nullable|string|max:255',
            'number'                        => 'nullable|string|max:255',
            'coverage_type'                 => 'nullable|string|max:255',
            'send_bill_to_insurance'        => 'nullable|in:Yes,No',
            'attachments'                   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',

            // Vaccines
            'vaccines'                      => 'nullable|array',
            'vaccines.*.type'               => 'nullable:vaccines|string|max:255',
            'vaccines.*.date'               => 'nullable:vaccines|date',
            'vaccines.*.doctor'             => 'nullable|exists:doctors,id',
            'vaccines.*.hospital'           => 'nullable|exists:hospitals,id',

            // Allergies
            'allergies'                     => 'nullable|array',
            'allergies.*.name'              => 'nullable:allergies|string|max:255',
            'allergies.*.date'              => 'nullable:allergies|date',
            'allergies.*.doctor'            => 'nullable|exists:doctors,id',
            'allergies.*.hospital'          => 'nullable|exists:hospitals,id',
            'allergies.*.details'           => 'nullable|string|max:1000',
            'allergies.*.sensitivity'       => 'nullable|string|max:1000',

            // Past Surgeries
            'surgeries'                     => 'nullable|array',
            'surgeries.*.name'              => 'nullable:surgeries|string|max:255',
            'surgeries.*.date'              => 'nullable:surgeries|date',
            'surgeries.*.doctor'            => 'nullable|exists:doctors,id',
            'surgeries.*.hospital'          => 'nullable|exists:hospitals,id',
            'surgeries.*.details'           => 'nullable|string|max:1000',
            'surgeries.*.attachments'       => 'nullable|array',
            'surgeries.*.attachments.*'     => 'file|mimes:jpg,jpeg,png,pdf|max:2048',

            // Doctor's Notes
            'doctor_notes'                  => 'nullable|array',
            'doctor_notes.*.date'           => 'nullable:doctor_notes|date',
            'doctor_notes.*.doctor'         => 'nullable:doctor_notes|exists:doctors,id',
            'doctor_notes.*.hospital'       => 'nullable|exists:hospitals,id',
            'doctor_notes.*.notes'          => 'nullable:doctor_notes|string|max:1000',

            // Appointment Notes
            'appointment_notes'             => 'nullable|array',
            'appointment_notes.*.date'      => 'nullable:appointment_notes|date',
            'appointment_notes.*.doctor'    => 'nullable:appointment_notes|exists:doctors,id',
            'appointment_notes.*.hospital'  => 'nullable|exists:hospitals,id',
            'appointment_notes.*.symptom'   => 'nullable:appointment_notes|string|max:255',
            'appointment_notes.*.notes'     => 'nullable:appointment_notes|string|max:1000',

            // Treatments
            'treatments'                    => 'nullable|array',
            'treatments.*.test_date'        => 'nullable:treatments|date',
            'treatments.*.inr'              => 'nullable:treatments|numeric',
            'treatments.*.dose'             => 'nullable:treatments|numeric',
            'treatments.*.suggested_dose'   => 'nullable:treatments|numeric',
            'treatments.*.omits'            => 'nullable:treatments|integer',
            'treatments.*.review'           => 'nullable:treatments|integer',
            'treatments.*.suggested_review' => 'nullable:treatments|integer',
            'treatments.*.attachments'      => 'nullable|array',
            'treatments.*.attachments.*'    => 'file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'first_name.required' => 'Patient first name is required.',
            // 'insurances.*.number.required_with' => 'Insurance number is required when insurance is provided.',
            // Custom messages...
        ];
    }

    // Prepare data for processing
    public function prepareForValidation()
    {
        $this->merge([
            'dob' => $this->dob ? Carbon::parse($this->dob)->format('Y-m-d') : null,
        ]);
    }
}
