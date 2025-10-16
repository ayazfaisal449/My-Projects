<?php
namespace App\Http\Controllers\Api\v1;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Hospital;
use App\Models\Appointment;
use App\Models\VaccineType;
use App\Models\PatientAllergy;
use App\Models\PatientSurgery;
use App\Models\PatientVaccine;
use App\Models\PatientDoctorNote;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\StorePatientRequest;

class PatientsController extends Controller
{

    public function view($id)
    {
        $patient = Patient::with([
            'user',
            'insurance',
            'allAllergies',
            'surgeries',
            'appointments.diagnosis',
            'appointments.notes',
            'appointments.prescriptions'])->find($id);

        if(!$patient){

            return response()->json([
                'status' => '404',
                'error' => 'Patient Not Found'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'patient' => $this->formatPatientData($patient),
                'medical_history' => [
                    'vaccinations' => $this->formatVaccinations($patient),
                    'allergies' => $this->formatAllergies($patient),
                    'surgeries' => $this->formatSurgeries($patient),
                    'prescriptions' => $this->formatPrescriptions($patient),
                    'diagnoses' => $this->formatDiagnoses($patient)
                ],
                'clinical_encounters' => [
                    'doctor_notes' => $this->formatDoctorNotes($patient),
                ],
            ],
            'meta' => [
                'version' => '1.0',
                'patient_id' => $patient->id
            ]
        ]);
    }

// Helper methods to format each data section:

    private function formatPatientData($patient)
    {
        return [
            // 'id' => $patient->id,
            // 'user_id' => $patient->user?->id,
            'demographics' => [
                // 'name' => $patient->user?->first_name .' '. $patient->user?->last_name,
                'gender' => $patient->gender,
                'date_of_birth' => $patient->date_of_birth?->format('Y-m-d'),
                'blood_type' => $patient->blood_type,
                'height' => $patient->height,
                'weight' => $patient->weight
            ],
            // 'contact_information' => [
            //     'email' => $patient->user?->email,
            //     'phone' => $patient->contact,
            //     'address' => [
            //         'street' => $patient->street_address,
            //         'city' => $patient->city,
            //         'state' => $patient->state,
            //         'postal_code' => $patient->zip_code,
            //     ]
            // ],
            // 'insurance' => [
            //     'provider' => $patient->insurance?->provider,
            //     'coverage_type' => $patient->insurance?->coverage_type
            // ]
        ];
    }

    private function formatVaccinations($patient)
    {
        return $patient->vaccines->map(function ($vaccine) {
            return [
                // 'id' => $vaccine->id,
                'vaccine_type' => $vaccine->vaccine_type,
                'administration_date' => $vaccine->date_administered,
                'valid_until' => $vaccine->valid_until,
                'data' => $vaccine->data,
                'administered_by' => [
                    'doctor' => $vaccine->doctor?->user?->first_name .' '. $vaccine->doctor?->user?->last_name,
                    'hospital' => $vaccine->hospital?->user?->first_name .' '. $vaccine->hospital?->user?->last_name,
                ],
            ];
        });
    }


    private function formatAllergies($patient)
    {
        return $patient->allAllergies->map(function ($allergy) {

            return [
                // 'id' => $allergy->id,
                'allergy_name' => $allergy->allergy_name,
                'date' => $allergy->date,
                'sensitivity' => $allergy->sensitivity,
                'details' => $allergy->details,

                'recorded_by' => [
                    'doctor' => $allergy->doctor?->user?->first_name .' '. $allergy->doctor?->user?->last_name,
                    'hospital' => $allergy->hospital?->user?->first_name .' '. $allergy->hospital?->user?->last_name,
                ],
            ];

        });
    }

    private function formatSurgeries($patient)
    {
        return $patient->surgeries->map(function ($surgery) {

            return [
                // 'id' => $surgery->id,
                'surgery_name' => $surgery->surgery_name,
                'surgery_date' => $surgery->date,
                'details' => $surgery->details,
                'surgeon' => [
                    'doctor' => $surgery->doctor?->user?->first_name .' '. $surgery->doctor?->user?->last_name,
                ],
                'hospital' => [
                    'name' => $surgery->hospital?->user?->first_name .' '. $surgery->hospital?->user?->last_name,
                ],
            ];
        });
    }

    private function formatDiagnoses($patient)
    {
        return $patient->appointments
            ->map(function ($appointment) {
                $diagnosis = $appointment->diagnosis;

                if (!$diagnosis) {
                    return null;
                }

                return [
                    // 'id' => $diagnosis->id,
                    'diagnosis' => $diagnosis->diagnosis,
                    'doctor' => $appointment->doctor?->user?->first_name .' '. $appointment->doctor?->user?->last_name,
                    'hospital' => $appointment->hospital?->user?->first_name .' '. $appointment->hospital?->user?->last_name,
                ];
            })
            ->filter()
            ->values();
    }
    private function formatPrescriptions($patient)
    {
        return $patient->appointments
            ->flatMap(function ($appointment) {
                if ($appointment->prescriptions->isEmpty()) {
                    return [];
                }

                return $appointment->prescriptions->map(function ($prescription) use ($appointment) {
                    return [
                        // 'id' => $prescription->id,
                        'medicine_name' => $prescription->medicine_name,
                        'medicine_type' => $prescription->medicine_type,
                        'dosage' => $prescription->dosage,
                        'length_treatment' => $prescription->length_treatment,
                        'warning' => $prescription->warning,
                        'description' => $prescription->description,
                        'doctor' => $appointment->doctor?->user?->first_name .' '. $appointment->doctor?->user?->last_name,
                        'hospital' => $appointment->hospital?->user?->first_name .' '. $appointment->hospital?->user?->last_name,
                        'appointment_date' => $appointment->appointment_date?->toDateString(),
                    ];
                });
            })
            ->values();
    }

    private function formatDoctorNotes($patient)
    {
        return $patient->appointments
            ->map(function ($appointment) {
                $notes = $appointment->notes;

                if (!$notes) {
                    return null;
                }

                return [
                    // 'id' => $notes->id,
                    'notes' => $notes->notes,
                    'doctor' => $appointment->doctor?->user?->first_name .' '. $appointment->doctor?->user?->last_name,
                    'hospital' => $appointment->hospital?->user?->first_name .' '. $appointment->hospital?->user?->last_name,
                ];
            })
            ->filter()
            ->values();
    }

}
