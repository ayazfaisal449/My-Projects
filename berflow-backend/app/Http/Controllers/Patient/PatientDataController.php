<?php
namespace App\Http\Controllers\Patient;

use Exception;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Hospital;
use App\Helpers\FileUpload;
use App\Models\Appointment;
use App\Models\VaccineType;
use Illuminate\Http\Request;
use App\Models\PatientAllergy;
use App\Models\PatientSurgery;
use App\Models\PatientVaccine;
use App\Helpers\ResponseMessage;
use App\Models\PatientInsurance;
use App\Models\PatientDoctorNote;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PatientDataController extends Controller
{
    public function view()
    {
        $user = auth()->user()->load('patient.insurance');
        $patientId = $user->patient?->id;
        $vaccineTypes = VaccineType::all();
        $doctors = Doctor::with('user')->get();
        $hospitals = Hospital::with('user')->get();

        $patientVaccines = PatientVaccine::with('doctor.user', 'hospital.user')
            ->where('patient_id', $patientId)
            ->get();

        $patientAllergies = PatientAllergy::with('doctor.user', 'hospital.user')
            ->where('patient_id', $patientId)
            ->get();

        $patientSurgery = PatientSurgery::with('doctor.user', 'hospital.user')
            ->where('patient_id', $patientId)
            ->get();

        $patientDoctorNotes = PatientDoctorNote::with('doctor.user', 'hospital.user')
            ->where('patient_id', $patientId)
            ->get();

        $patientDiagnoses = Patient::with('appointments.diagnosis')
            ->where('id', $patientId)
            ->first();

        $patientVisits = Patient::where('id', $patientId)
            ->whereHas('appointments', function ($query) {
                $query->where('type', 'Physical');
            })
            ->with('appointments.hospital.user', 'appointments.doctor.user', 'allergies')
            ->first();

            // dd($patientVisits->appointments[0]);

        $allAppointments = Appointment::where('patient_id', $patientId)->with('patient')->get();

        return view('patient.patient_data.view', compact(
            'user',
            'vaccineTypes',
            'doctors',
            'hospitals',
            'patientVaccines',
            'patientAllergies',
            'patientSurgery',
            'patientDoctorNotes',
            'allAppointments',
            'patientDiagnoses',
            'patientVisits',
        ));
    }

    public function updateProfileData(Request $request)
        {
            Validator::make($request->all(), [
                'first_name'      => 'required|string|max:255',
                'email'           => 'required|email|max:255',
                'street_address'    => 'nullable|string|max:255',
                'your_location'   => 'nullable|string|max:255',
                'dob'             => 'nullable|date_format:d/m/Y',
                'gender'          => 'nullable|in:Male,Female',
                'profile_picture' => 'nullable|mimes:jpeg,jpg,png|max:2048',
            ]);

            $user = auth()->user();

            $user->first_name        = $request->input('first_name');
            $user->middle_name       = $request->input('middle_name');
            $user->email             = $request->input(key: 'email');
            $user->save();

            $patient                 = $user->patient ?? new Patient();
            $patient->patient_uid    = $request->input('patient_uid');
            $patient->user_id        = $user->id;
            $patient->contact        = $request->input('contact');
            $patient->dob            = \Carbon\Carbon::parse($request->input('dob'))->format('Y-m-d');
            $patient->gender         = $request->input('gender');
            $patient->street_address = $request->input('street_address');
            $patient->city           = $request->input('city');
            $patient->state          = $request->input('state');
            $patient->main_language  = $request->input('main_language');
            $weightHeight            = explode(', ', $request->input('weight_height'), 2);
            $patient->weight         = $weightHeight[0];
            $patient->height         = $weightHeight[1];
            $patient->zip_code       = $request->input('zip_code');
            $patient->blood_group    = $request->input('blood_group');
            $patient->save();

            $patientInsurance                         = $patient->insurance ?? new PatientInsurance();
            $patientInsurance->patient_id             = $patient->id;
            $patientInsurance->number                 = $request->input('number');
            $patientInsurance->provider               = $request->input('provider');
            $patientInsurance->coverage_type          = $request->input('coverage_type');
            $patientInsurance->send_bill_to_insurance = $request->input('send_bill_to_insurance');
            $patientInsurance->save();

            return redirect()->route('patient.patient-data.view');
        }


        public function viewVisitDetail($encryptedId)
            {
                $appointmentId = decrypt_id($encryptedId);

                $appointment = Appointment::with([
                    'patient.user',
                    'vitals',
                    'symptoms',
                    'reasons',
                    'diagnosis',
                    'notes',
                    'prescriptions',
                    'labTests',
                    'pharmacyPrescription.pharmacy.user',
                ])->findOrFail($appointmentId);

                return view('patient.patient_data.view_visit_details', compact('appointment'));
            }

}
