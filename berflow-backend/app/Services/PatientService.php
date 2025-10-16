<?php
namespace App\Services;

use App\Helpers\FileUpload;
use App\Mail\PatientCredentialsMail;
use App\Models\Patient;
use App\Models\PatientAllergy;
use App\Models\PatientAppointmentNote;
use App\Models\PatientDoctorNote;
use App\Models\PatientInsurance;
use App\Models\PatientPastSurgery;
use App\Models\PatientTreatment;
use App\Models\PatientVaccine;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PatientService
{
    public function createPatient(array $data): Patient
    {
        return DB::transaction(function () use ($data) {
            // Create main patient record
            $password    = generateSecurePassword(8);
            $patientData = $this->getPatientData($data);
            $user        = User::create([
                'first_name'  => $patientData['first_name'],
                'middle_name' => $patientData['middle_name'],
                'last_name'   => $patientData['last_name'],
                'nick_name'   => $patientData['nick_name'],
                'added_by'    => auth()->id(),
                'type'        => 'Patient',
                'email'       => $patientData['email'],
                'password'    => Hash::make($password),
            ]);
            // assign role to user
            $user->assignRole('Patient');
            try {
                Mail::to($user->email)->send(new PatientCredentialsMail([
                    'name'     => $user->first_name . ' ' . $user->last_name,
                    'email'    => $user->email,
                    'password' => $password,
                    'loginUrl' => route('login'), // Make sure you have named your login route
                ]));
            } catch (\Exception $emailException) {
                // Log email error but don't fail the whole operation
                Log::error('Failed to send patient credentials email: ' . $emailException->getMessage());
            }
            $patientData['user_id'] = $user->id;
            $patient                = Patient::create($patientData);

            // Handle related data
            $this->handleInsurances($patient, $data['insurances'] ?? []);
            $this->handleVaccines($patient, $data['vaccines'] ?? []);
            $this->handleAllergies($patient, $data['allergies'] ?? []);
            $this->handleSurgeries($patient, $data['surgeries'] ?? []);
            $this->handleDoctorNotes($patient, $data['doctor_notes'] ?? []);
            $this->handleAppointmentNotes($patient, $data['appointment_notes'] ?? []);
            $this->handleTreatments($patient, $data['treatments'] ?? []);

            return $patient;
        });
    }

    private function getPatientData(array $data): array
    {
        return [
            'first_name'        => $data['first_name'],
            'middle_name'       => $data['middle_name'] ?? null,
            'last_name'         => $data['last_name'],
            'nick_name'         => $data['nick_name'] ?? null,
            'dob'               => $data['dob'],
            'contact'           => $data['phone'],
            'emergency_contact' => $data['emergency_contact'],
            'gender'            => $data['gender'],
            'material_status'   => $data['marital_status'] ?? null,
            'email'             => $data['email'] ?? null,
            'street_address'    => $data['street_address'] ?? null,
            'city'              => $data['city'] ?? null,
            'state'             => $data['state'] ?? null,
            'zip_code'          => $data['zip_code'] ?? null,
        ];
    }

    private function handleInsurances(Patient $patient, array $data): void
    {
        $insuranceData = [
            'patient_id'             => $patient->id,
            'number'                 => $data['number'] ?? null,
            'provider'               => $data['provider'] ?? null,
            'coverage_type'          => $data['coverage_type'] ?? null,
            'send_bill_to_insurance' => $data['send_bill_to_insurance'] ?? null,
        ];

        if (isset($data['attachments']) && $data['attachments'] instanceof UploadedFile) {
            $insuranceData['attachments'] = FileUpload::FileUpload(
                $data['attachments'],
                'insurance-images/patient'
            );
        }

        PatientInsurance::create($insuranceData);
    }

    private function handleVaccines(Patient $patient, array $vaccines): void
    {
        foreach ($vaccines as $vaccine) {
            PatientVaccine::create([
                'patient_id'        => $patient->id,
                'name'              => $vaccine['name'] ?? null,
                'vaccine_type'      => $vaccine['type'] ?? null,
                'date_administered' => $vaccine['date'],
                'valid_until'       => $vaccine['valid_until'] ?? null,
                'doctor_id'         => $vaccine['doctor'] ?? null,
                'hospital_id'       => $vaccine['hospital'] ?? null,
                'date'              => $vaccine['date'] ?? null,
            ]);
        }
    }

    private function handleAllergies(Patient $patient, array $allergies): void
    {
        foreach ($allergies as $allergy) {
            PatientAllergy::create([
                'patient_id'   => $patient->id,
                'allergy_name' => $allergy['name'],
                'date'         => $allergy['date'],
                'doctor_id'    => $allergy['doctor'] ?? null,
                'hospital_id'  => $allergy['hospital'] ?? null,
                'details'      => $allergy['details'] ?? null,
                'sensitivity'  => $allergy['sensitivity'] ?? null,
            ]);
        }
    }

    private function handleSurgeries(Patient $patient, array $surgeries): void
    {
        foreach ($surgeries as $surgery) {
            $surgeryData = [
                'patient_id'   => $patient->id,
                'surgery_name' => $surgery['name'],
                'date'         => $surgery['date'],
                'doctor_id'    => $surgery['doctor'] ?? null,
                'hospital_id'  => $surgery['hospital'] ?? null,
                'details'      => $surgery['details'] ?? null,
            ];

            if (isset($surgery['attachments']) && $surgery['attachments'] instanceof UploadedFile) {
                $surgeryData['attachments'] = FileUpload::FileUpload(
                    $surgery['attachments'],
                    'surgury-images/patient'
                );
            }

            PatientPastSurgery::create($surgeryData);
        }
    }

    private function handleDoctorNotes(Patient $patient, array $doctorNotes): void
    {
        foreach ($doctorNotes as $note) {
            PatientDoctorNote::create([
                'patient_id'     => $patient->id,
                'date'           => $note['date'],
                'doctor_id'      => $note['doctor'] ?? null,
                'hospital_id'    => $note['hospital'] ?? null,
                'weight'         => $note['weight'] ?? null,
                'blood_pressure' => $note['blood_pressure'] ?? null,
                'glycemic_data'  => $note['glycemic_data'] ?? null,
                'notes'          => $note['notes'] ?? null,
            ]);
        }
    }

    private function handleAppointmentNotes(Patient $patient, array $appointmentNotes): void
    {
        foreach ($appointmentNotes as $appointment) {
            PatientAppointmentNote::create([
                'patient_id'  => $patient->id,
                'date'        => $appointment['date'],
                'doctor_id'   => $appointment['doctor'] ?? null,
                'hospital_id' => $appointment['hospital'] ?? null,
                'symptom'     => $appointment['symptom'] ?? null,
                'notes'       => $appointment['notes'] ?? null,
            ]);
        }
    }

    private function handleTreatments(Patient $patient, array $treatments): void
    {
        foreach ($treatments as $treatment) {
            $treatmentData = [
                'patient_id'       => $patient->id,
                'test_date'        => $treatment['test_date'],
                'inr'              => $treatment['inr'] ?? null,
                'dose'             => $treatment['dose'] ?? null,
                'suggested_dose'   => $treatment['suggested_dose'] ?? null,
                'omits'            => $treatment['omits'] ?? null,
                'review'           => $treatment['review'] ?? null,
                'suggested_review' => $treatment['suggested_review'] ?? null,
            ];

            if (isset($treatment['attachments']) && $treatment['attachments'] instanceof UploadedFile) {
                $treatmentData['attachments'] = FileUpload::FileUpload(
                    $treatment['attachments'],
                    'treatment-images/patient'
                );
            }

            PatientTreatment::create($treatmentData);
        }
    }
}
