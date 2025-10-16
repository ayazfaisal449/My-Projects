<?php
namespace App\Http\Controllers\Doctor\Billing;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\BillingInvoice;
use App\Models\BillingInvoiceItem;
use App\Models\BillingInvoicePayment;
use App\Models\Cms1500Claim;
use App\Models\CmsUb04Claim;
use App\Models\Patient;
use App\Models\PatientInsurance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillingController extends Controller
{
    public function index()
    {

        if (auth()->user()->doctor) {
            $user = auth()->user();
        } elseif (in_array(auth()->user()->type, ['Doctor Nurse', 'Doctor User'])) {
            $user = auth()->user()->addedBy;
        }

        $userId = $user->id;

// Get all billing invoices for the user
        $billingInvoices = BillingInvoice::where('user_id', $userId)
            ->where(function ($query) {
                $query->whereNull('claim_type')
                    ->orWhereNotIn('claim_type', ['cms1500', 'ub04']);
            })
            ->orderBy('created_at', 'desc')
            ->get();

// Get all CMS 1500 claims for the user
        $cms1500Claims = Cms1500Claim::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

// Get all CMS UB04 claims for the user
        $cmsUb04Claims = CmsUb04Claim::with('lineItems')->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

// If you want to combine them into a single collection with type identification:
        $allClaims = collect()
            ->merge($billingInvoices->map(function ($item) {
                $item['claim_type'] = 'invoice';
                return $item;
            }))
            ->merge($cms1500Claims->map(function ($item) {
                $item['claim_type'] = 'cms1500';
                return $item;
            }))
            ->merge($cmsUb04Claims->map(function ($item) {
                $item['claim_type'] = 'ub04';
                return $item;
            }))
            ->sortByDesc('created_at');
        return view('doctor.billing.index', compact('allClaims'));
    }

    public function ManualClaim1500()
    {

        if (auth()->user()->doctor) {
            $doctor = auth()->user()->doctor;
        } elseif (in_array(auth()->user()->type, ['Doctor Nurse', 'Doctor User'])) {
            $doctor = auth()->user()->addedBy->doctor;
        } else {
            $doctor = null;
        }

        $patientsUser      = collect();
        $patientsInsurance = collect(); // Separate collection for insurance data

        if ($doctor) {
            // Load created patients with their user and insurance
            $createdPatients = $doctor->patients()
                ->with(['patient.user', 'patient.insurance'])
                ->get();

            $appointmentPatientIds = Appointment::where('doctor_id', $doctor->id)
                ->where('status', '!=', 'Pending')
                ->pluck('patient_id')
                ->unique();

            // Load appointment patients with user and insurance
            $patients = Patient::whereIn('id', $appointmentPatientIds)
                ->with(['user', 'insurance'])
                ->get();

            $appointmentPatients = collect();

            foreach ($patients as $patient) {
                if ($patient->user) {
                    $appointmentPatients->push($patient->user);
                    // Store insurance separately (keyed by patient/user ID)
                    if ($patient->insurance) {
                        $patientsInsurance->put($patient->user->id, $patient->insurance);
                    }
                }
            }

            // Merge all patients (created + appointment)
            $patientsUser = $createdPatients
                ->merge($appointmentPatients)
                ->unique('id')
                ->values();
            $insuranceProviders = $patientsUser->pluck('patient.insurance')
                ->filter()
                ->unique('id')
                ->pluck('provider', 'id')
                ->toArray();

        }

        return view('doctor.billing.claims.manual1500', [
            'patients'           => $patientsUser,
            'insuranceProviders' => $insuranceProviders,
        ]);
    }

    public function ManualClaimUb04()
    {

        if (auth()->user()->doctor) {
            $doctor = auth()->user()->doctor;
        } elseif (in_array(auth()->user()->type, ['Doctor Nurse', 'Doctor User'])) {
            $doctor = auth()->user()->addedBy->doctor;
        } else {
            $doctor = null;
        }

        $patientsUser      = collect();
        $patientsInsurance = collect(); // Separate collection for insurance data

        if ($doctor) {
            // Load created patients with their user and insurance
            $createdPatients = $doctor->patients()
                ->with(['patient.user', 'patient.insurance'])
                ->get();

            $appointmentPatientIds = Appointment::where('doctor_id', $doctor->id)
                ->where('status', '!=', 'Pending')
                ->pluck('patient_id')
                ->unique();

            // Load appointment patients with user and insurance
            $patients = Patient::whereIn('id', $appointmentPatientIds)
                ->with(['user', 'insurance'])
                ->get();

            $appointmentPatients = collect();

            foreach ($patients as $patient) {
                if ($patient->user) {
                    $appointmentPatients->push($patient->user);
                    // Store insurance separately (keyed by patient/user ID)
                    if ($patient->insurance) {
                        $patientsInsurance->put($patient->user->id, $patient->insurance);
                    }
                }
            }

            // Merge all patients (created + appointment)
            $patientsUser = $createdPatients
                ->merge($appointmentPatients)
                ->unique('id')
                ->values();
        }

        $insuranceProviders = $patientsUser->pluck('patient.insurance')
            ->filter()
            ->unique('id')
            ->pluck('provider', 'id')
            ->toArray();
        // dd($patientsUser);

        return view('doctor.billing.claims.manualUB04', [
            'patients'           => $patientsUser,
            'insuranceProviders' => $insuranceProviders,
        ]);
    }

    public function BillingInvoice()
    {
        if (auth()->user()->doctor) {
            $doctor = auth()->user()->doctor;
        } elseif (in_array(auth()->user()->type, ['Doctor Nurse', 'Doctor User'])) {
            $doctor = auth()->user()->addedBy->doctor;
        } else {
            $doctor = null;
        }

        $patientsUser      = collect();
        $patientsInsurance = collect(); // Separate collection for insurance data

        if ($doctor) {
            // Load created patients with their user and insurance
            $createdPatients = $doctor->patients()
                ->with(['patient.user', 'patient.insurance'])
                ->get();

            $appointmentPatientIds = Appointment::where('doctor_id', $doctor->id)
                ->where('status', '!=', 'Pending')
                ->pluck('patient_id')
                ->unique();

            // Load appointment patients with user and insurance
            $patients = Patient::whereIn('id', $appointmentPatientIds)
                ->with(['user', 'insurance'])
                ->get();

            $appointmentPatients = collect();

            foreach ($patients as $patient) {
                if ($patient->user) {
                    $appointmentPatients->push($patient->user);
                    // Store insurance separately (keyed by patient/user ID)
                    if ($patient->insurance) {
                        $patientsInsurance->put($patient->user->id, $patient->insurance);
                    }
                }
            }

            // Merge all patients (created + appointment)
            $patients = $createdPatients
                ->merge($appointmentPatients)
                ->unique('id')
                ->values()
                ->map(function ($item) {
                    return $item->load('patient');
                });
        }

        return view('doctor.billing.invoice.create', compact('patients'));
    }

    public function storeBillingInvoice(Request $request)
    {
        if (auth()->user()->doctor) {
            $user = auth()->user();
        } elseif (in_array(auth()->user()->type, ['Doctor Nurse', 'Doctor User'])) {
            $user = auth()->user()->addedBy;
        }
        DB::beginTransaction();
        try {
            // Validate required fields
            $request->validate([
                'patient_id'     => 'required',
                'invoice_number' => 'required',
                'services'       => 'required',
            ]);

            // Decode the services JSON
            $services = json_decode($request->input('services'), true);

            if (json_last_error() !== JSON_ERROR_NONE || ! is_array($services)) {
                throw new \Exception('Invalid services data format');
            }

            // Save invoice
            $invoice = BillingInvoice::create([
                'patient_id'       => $request->patient_id,
                'invoice_number'   => $request->invoice_number,
                'company_name'     => $request->company_name,
                'company_address'  => $request->address,
                'company_address1' => $request->address1,
                'company_tel'      => $request->tel,
                'company_email'    => $request->email,
                'client_tel'       => $request->client_tel,
                'client_address'   => $request->client_address,
                'client_email'     => $request->client_email,
                'date_of_issue'    => $request->date_of_issue,
                'due_date'         => $request->due_date,
                'subtotal'         => $request->subtotal,
                'discount'         => $request->discount,
                'tax'              => $request->tax,
                'total_due'        => $request->total_due,
                'user_id'          => $user->id,
            ]);
            // Save services
            foreach ($services as $service) {
                BillingInvoiceItem::create([
                    'invoice_id'          => $invoice->id,
                    'service_description' => $service['service_description'] ?? null,
                    'date_of_service'     => $service['date_of_service'] ?? null,
                    'quantity'            => $service['quantity'] ?? 0,
                    'unit_price'          => $service['unit_price'] ?? 0,
                    'total'               => $service['total'] ?? 0,
                ]);
            }

            // Save payment info
            BillingInvoicePayment::create([
                'invoice_id'     => $invoice->id,
                'bank_name'      => $request->bank_name,
                'account_number' => $request->account_number,
                'routing_number' => $request->routing_number,
            ]);

            DB::commit();

            return response()->json([
                'status'     => 'success',
                'message'    => 'Invoice saved successfully!',
                'invoice_id' => $invoice->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to save invoice: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function printInvoice1(Request $request)
    {
        $patient = Patient::with('user')->find($request->patient_id);
        // Collect all form data
        $invoiceData = [
            'company_name'   => $request->company_name,
            'address'        => $request->address,
            'address1'       => $request->address1,
            'tel'            => $request->tel,
            'email'          => $request->email,
            'invoice_number' => $request->invoice_number,
            'date_of_issue'  => \Carbon\Carbon::parse($request->date_of_issue)->format('M d, Y'),
            'due_date'       => \Carbon\Carbon::parse($request->due_date)->format('M d, Y'),
            'client_name'    => $patient->user->first_name . ' ' . $patient->user->last_name,
            'client_address' => $request->client_address,
            'client_tel'     => $request->client_tel,
            'client_email'   => $request->client_email,
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'routing_number' => $request->routing_number,
            'services'       => [],
            'subtotal'       => 0,
            'discount'       => $request->discount,
            'tax'            => $request->tax,
            'total_due'      => $request->total_due,
        ];

        // Process services
        if ($request->service_description) {
            foreach ($request->service_description as $index => $description) {
                $quantity  = $request->quantity[$index] ?? 0;
                $unitPrice = $request->unit_price[$index] ?? 0;
                $total     = $quantity * $unitPrice;

                $invoiceData['services'][] = [
                    'description' => $description,
                    'date'        => \Carbon\Carbon::parse($request->date_of_service[$index])->format('M d, Y'),
                    'quantity'    => $quantity,
                    'unit_price'  => $unitPrice,
                    'total'       => $total,
                ];

                $invoiceData['subtotal'] += $total;
            }
        }

        return view('doctor.printables.print-invoice', compact('invoiceData'));
    }

    public function printInvoice(Request $request)
    {
        $dateOfIssue = \Carbon\Carbon::parse($request->date_of_issue)->format('F j, Y');
        $dueDate     = \Carbon\Carbon::parse($request->due_date)->format('F j, Y');

        $services = [];
        $subtotal = 0;

        $descriptions = $request->service_description;
        $dates        = $request->date_of_service;
        $quantities   = $request->quantity;
        $unit_prices  = $request->unit_price;

        for ($i = 0; $i < count($descriptions); $i++) {
            $qty   = (float) $quantities[$i];
            $price = (float) $unit_prices[$i];
            $total = $qty * $price;
            $subtotal += $total;

            $services[] = [
                'description' => $descriptions[$i],
                'date'        => \Carbon\Carbon::parse($dates[$i])->format('m/d/Y'),
                'quantity'    => $qty,
                'unit_price'  => number_format($price, 2),
                'total'       => number_format($total, 2),
            ];
        }

        $discount = (float) ($request->discount ?? 0);
        $tax      = (float) ($request->tax ?? 0);
        $totalDue = $subtotal - $discount + $tax;

        $patient    = Patient::with('user')->find($request->patient_id);
        $clientName = $patient ? $patient->f_name . ' ' . $patient->l_name : 'N/A';

        return view('doctor.printables.print-invoice', [
            'company_name'    => $request->company_name,
            'invoice_number'  => $request->invoice_number,
            'date_of_issue'   => $dateOfIssue,
            'due_date'        => $dueDate,
            'company_address' => $request->address,
            'company_phone'   => $request->tel,
            'company_email'   => $request->email,
            'client_name'     => $clientName,
            'client_address'  => $request->client_address,
            'client_phone'    => $request->client_tel,
            'client_email'    => $request->client_email,
            'bank_name'       => $request->bank_name,
            'account_number'  => $request->account_number,
            'routing_number'  => $request->routing_number,
            'services'        => $services,
            'subtotal'        => number_format($subtotal, 2),
            'discount'        => number_format($discount, 2),
            'tax'             => number_format($tax, 2),
            'total_due'       => number_format($totalDue, 2),
        ]);
    }

    public function getPatientData($id)
    {
        $patient = Patient::with('user')->findOrFail($id);

        return response()->json($patient);
    }

    public function getInsuranceProviderData($id)
    {
        $provider = PatientInsurance::findOrFail($id);

        return response()->json($provider);
    }

    public function storeClaim1500(Request $request)
    {
        if (auth()->user()->doctor) {
            $user = auth()->user();
        } elseif (in_array(auth()->user()->type, ['Doctor Nurse', 'Doctor User'])) {
            $user = auth()->user()->addedBy;
        }

        $validated = $request->validate([
            // Basic info
            'patient_id'                        => 'required|exists:patients,id',
            'patient_insurance_id'              => 'required|exists:patient_insurances,id',
            'payor'                             => 'nullable|string|max:100',

            // Section 1 - Insurance Type
            'insurance_type'                    => 'nullable|in:medicare,tricare_campus,champva,group_health_plan,feca_blk_lung,blue_shield,bcbs,other',
            'insured_id_number'                 => 'nullable|string|max:100',

            // Patient info (Section 2-7)
            'patient_first_name'                => 'nullable|string|max:100',
            'patient_middle_name'               => 'nullable|string|max:100',
            'patient_last_name'                 => 'nullable|string|max:100',
            'patient_birth_date'                => 'nullable|date',
            'patient_gender'                    => 'nullable|in:male,female,other',

            'patient_address'                   => 'nullable|string',
            'patient_city'                      => 'nullable|string|max:100',
            'patient_state'                     => 'nullable|string|max:100',
            'patient_zip'                       => 'nullable|string|max:20',
            'patient_phone'                     => 'nullable|string|max:20',

            // Insured info (Section 4-11)
            'insured_last_name'                 => 'nullable|string|max:100',
            'insured_first_name'                => 'nullable|string|max:100',
            'insured_middle_initial'            => 'nullable|string|max:100',
            'insured_address'                   => 'nullable|string',
            'insured_city'                      => 'nullable|string|max:100',
            'insured_state'                     => 'nullable|string|max:100',
            'insured_zip'                       => 'nullable|string|max:20',
            'insured_phone'                     => 'nullable|string|max:20',
            'insured_dob'                       => 'nullable|date',
            'insured_sex'                       => 'nullable|in:male,female,other',
            'patient_relationship'              => 'nullable|in:self,spouse,child,other',
            'insured_policy_group'              => 'nullable|string|max:100',

            // Other insurance (Section 9)
            'other_insured_last_name'           => 'nullable|string|max:150',
            'other_insured_first_name'          => 'nullable|string|max:150',
            'other_insured_middle_initial'      => 'nullable|string|max:150',
            'other_insured_policy_number'       => 'nullable|string|max:100',
            'nucc_reserved_b'                   => 'nullable|string|max:100',
            'nucc_reserved_c'                   => 'nullable|string|max:100',
            'insurance_plan_name'               => 'nullable|string|max:150',

            // Condition related (Section 10)
            'condition_related_to_1'            => 'nullable|string|max:50',
            'condition_related_to_2'            => 'nullable|string|max:50',
            'condition_related_to_3'            => 'nullable|string|max:50',
            'related_to_employment'             => 'nullable|in:1,0',
            'auto_accident'                     => 'nullable|in:1,0',
            'accident_state'                    => 'nullable|string|max:20',
            'other_accident'                    => 'nullable|in:1,0',
            'claim_codes'                       => 'nullable|string',

            // Dates and signatures (Section 12-13)
            'patient_signature_authorized'      => 'nullable|in:1,0',
            'patient_signature_date'            => 'nullable|date',
            'insured_signature_authorized'      => 'nullable|in:1,0',

            // Physician info (Section 14-17)
            'referring_physician_name'          => 'nullable|string|max:150',
            'referring_physician_info'          => 'nullable|string|max:150',
            'physician_id_a'                    => 'nullable|string|max:100',
            'physician_id_b'                    => 'nullable|string|max:100',
            'hospitalization_date_from'         => 'nullable|date',
            'hospitalization_date_to'           => 'nullable|date',
            'remarks'                           => 'nullable|string',
            'physician_additional_info'         => 'nullable|string|max:100',
            'hospitalization_additional_info'   => 'nullable|string|max:100',

            // Diagnosis (Section 20)
            'diagnosis_code_a'                  => 'nullable|string',
            'diagnosis_code_b'                  => 'nullable|string',
            'diagnosis_code_c'                  => 'nullable|string',
            'diagnosis_code_d'                  => 'nullable|string',
            'diagnosis_code_e'                  => 'nullable|string',
            'diagnosis_code_f'                  => 'nullable|string',
            'diagnosis_code_g'                  => 'nullable|string',
            'diagnosis_code_h'                  => 'nullable|string',
            'diagnosis_code_i'                  => 'nullable|string',
            'diagnosis_code_j'                  => 'nullable|string',
            'diagnosis_code_k'                  => 'nullable|string',
            'diagnosis_code_l'                  => 'nullable|string',
            'icd_10_cm'                         => 'nullable|boolean',

            // Procedures (Section 22)
            'service_date_from'                 => 'nullable|date',
            'service_date_to'                   => 'nullable|date',
            'service_date_comment'              => 'nullable|string|max:100',
            'place_of_service_code'             => 'nullable|string|max:20',
            'cpt_code'                          => 'nullable|string|max:20',
            'procedure_modifier_1'              => 'nullable|string|max:10',
            'procedure_modifier_2'              => 'nullable|string|max:10',
            'procedure_modifier_3'              => 'nullable|string|max:10',
            'diagnosis_pointer_e'               => 'nullable|string|max:10',
            'diagnosis_pointer_f'               => 'nullable|string|max:10',
            'service_units'                     => 'nullable|string|max:10',
            'rendering_provider_id'             => 'nullable|string|max:100',
            'id_qualifier'                      => 'nullable|string|max:20',
            'emg_code'                          => 'nullable|string|max:20',
            'emg_code_k'                        => 'nullable|string|max:20',
            'emg_code_l'                        => 'nullable|string|max:20',

            // Billing info (Section 23-28)
            'federal_tax_id'                    => 'nullable|string|max:50',
            'tax_id_type'                       => 'nullable|in:ssn,ein',
            'patient_account_number'            => 'nullable|string|max:100',
            'accept_assignment'                 => 'nullable|in:1,0',
            'total_charges'                     => 'nullable|numeric|min:0',
            'amount_paid'                       => 'nullable|numeric|min:0',
            'nucc_reserved'                     => 'nullable|string|max:100',
            'outside_lab'                       => 'nullable|in:1,0',
            'lab_charges'                       => 'nullable|string',
            'resubmission_code'                 => 'nullable|string|max:50',
            'original_ref_number'               => 'nullable|string|max:100',
            'local_use_reserved'                => 'nullable|string|max:100',
            'specialty_option'                  => 'nullable|string|max:100',
            'prior_authorization_number'        => 'nullable|string|max:100',

            // Provider info (Section 29-31)
            'physician_last_name'               => 'nullable|string|max:100',
            'physician_first_name'              => 'nullable|string|max:100',
            'physician_middle_initial'          => 'nullable|string|max:5',
            'physician_title'                   => 'nullable|string|max:50',
            'physician_signature_date'          => 'nullable|date',

            'facility_name'                     => 'nullable|string|max:150',
            'facility_street'                   => 'nullable|string|max:150',
            'facility_city'                     => 'nullable|string|max:100',
            'facility_state'                    => 'nullable|string|max:100',
            'facility_zip'                      => 'nullable|string|max:20',
            'facility_npi'                      => 'nullable|string|max:50',
            'facility_legacy_id'                => 'nullable|string|max:50',
            'facility_legacy_qualifier'         => 'nullable|string|max:50',

            'billing_provider_name'             => 'nullable|string|max:150',
            'billing_provider_street'           => 'nullable|string|max:150',
            'billing_provider_city'             => 'nullable|string|max:100',
            'billing_provider_state'            => 'nullable|string|max:100',
            'billing_provider_zip'              => 'nullable|string|max:20',
            'billing_provider_phone'            => 'nullable|string|max:20',
            'billing_provider_npi'              => 'nullable|string|max:50',
            'billing_provider_legacy_id'        => 'nullable|string|max:50',
            'billing_provider_legacy_qualifier' => 'nullable|string|max:50',

            // Other fields
            'insurance_plan_name_2'             => 'nullable|string|max:150',
            'another_health_plan'               => 'nullable|in:1,0',
            'other_claim_id'                    => 'nullable|string|max:100',
        ]);

        try {
            DB::beginTransaction();

            // Generate claim number (e.g., CMS-20231115-ABC123)
            $validated['claim_number'] = 'CMS-' . date('Ymd') . '-' . strtoupper(uniqid());

            // Set status to "submitted" (no draft option)
            $validated['status']  = 'submitted';
            $validated['user_id'] = $user->id;

            // Save to database
            $claim = Cms1500Claim::create($validated);

            // Calculate totals - using amount_paid if available, otherwise just total_charges
            $total_charges = floatval($validated['total_charges'] ?? 0);
            $amount_paid   = floatval($validated['amount_paid'] ?? 0);
            $total_due     = $total_charges - $amount_paid;
            DB::commit();

            return response()->json([
                'message' => 'Claim submitted successfully!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Claim submission failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeUb04Claim(Request $request)
    {
        if (auth()->user()->doctor) {
            $user = auth()->user();
        } elseif (in_array(auth()->user()->type, ['Doctor Nurse', 'Doctor User'])) {
            $user = auth()->user()->addedBy;
        }
        $validated = $request->validate([
                                                                               // ========== PROVIDER INFORMATION (FL 1-5) ==========
            'billing_provider_name'              => 'nullable|string|max:100', // FL 1
            'billing_provider_address1'          => 'nullable|string|max:100', // FL 1a
            'billing_provider_address2'          => 'nullable|string|max:100', // FL 1a
            'billing_provider_city'              => 'nullable|string|max:100', // FL 1b
            'billing_provider_state'             => 'nullable|string|max:200', // FL 1c
            'billing_provider_zip'               => 'nullable|string|max:100', // FL 1d
            'billing_provider_phone'             => 'nullable|string|max:150', // FL 1e
            'billing_provider_npi'               => 'nullable|string|max:150', // FL 1f

            // Pay-to Provider (FL 2)
            'pay_to_provider_same_as_billing'    => 'nullable|boolean',
            'pay_to_provider_name'               => 'nullable|string|max:100',
            'pay_to_provider_address'            => 'nullable|string|max:100',
            'pay_to_provider_city'               => 'nullable|string|max:100',
            'pay_to_provider_state'              => 'nullable|string|max:200',
            'pay_to_provider_zip'                => 'nullable|string|max:100',

                                                                                                          // ========== PATIENT INFORMATION (FL 6-13) ==========
            'patient_control_number'             => 'nullable|string|max:100',                            // FL 3a
            'medical_record_number'              => 'nullable|string|max:100',                            // FL 3b
            'type_of_bill'                       => 'nullable|string|max:4',                              // FL 4
            'federal_tax_number'                 => 'nullable|string|max:200',                            // FL 5
            'statement_period_from'              => 'nullable|date',                                      // FL 6a
            'statement_period_through'           => 'nullable|date|after_or_equal:statement_period_from', // FL 6b

                                                                               // Patient Demographics
            'patient_last_name'                  => 'nullable|string|max:100', // FL 8a
            'patient_first_name'                 => 'nullable|string|max:100',
            'patient_middle_initial'             => 'nullable|string|max:100',
            'patient_id_display'                 => 'nullable|string|max:100', // FL 8b
            'patient_address'                    => 'nullable|string|max:100', // FL 9a
            'patient_street'                     => 'nullable|string|max:100', // FL 9b
            'patient_city'                       => 'nullable|string|max:100', // FL 9c
            'patient_state'                      => 'nullable|string|max:200', // FL 9d
            'patient_zip'                        => 'nullable|string|max:100', // FL 9e
            'patient_dob'                        => 'nullable|date',           // FL 10
            'patient_sex'                        => 'nullable|string|max:100', // FL 11

                                                                               // ========== ADMISSION INFORMATION (FL 13-15) ==========
            'admission_date'                     => 'nullable|date',           // FL 12
            'admission_hour'                     => 'nullable|string|max:100', // FL 13 (HR)
            'admission_type'                     => 'nullable|string|max:100', // FL 14 (TYPE)
            'admission_source'                   => 'nullable|string|max:100', // FL 15 (SRC)
            'discharge_hour'                     => 'nullable|string|max:100', // FL 18
            'patient_status'                     => 'nullable|string|max:100', // FL 19
            'condition_codes'                    => 'nullable|json',           // FL 16-27
            'accident_state'                     => 'nullable|string|max:100', // FL 29

                                                                     // ========== OCCURRENCE CODES (FL 31-37) ==========
            'occurrence_codes'                   => 'nullable|json', // FL 31-37

                                                                               // ========== ADDRESS (FL 38) ==========
            'other_provider_name'                => 'nullable|string|max:100', // FL 38
            'other_provider_address'             => 'nullable|string|max:100',
            'other_provider_city'                => 'nullable|string|max:100',
            'other_provider_state'               => 'nullable|string|max:200',
            'other_provider_zip'                 => 'nullable|string|max:100',

                                                                     // ========== VALUE CODES (FL 39-41) ==========
            'value_codes'                        => 'nullable|json', // FL 39-41

                                                                              // ========== LINE ITEMS (FL 42-49) ==========
            'revenue_codes'                      => 'nullable|json',          // FL 42
            'service_dates'                      => 'nullable|json',          // FL 45
            'service_units'                      => 'nullable|json',          // FL 46
            'total_charges'                      => 'nullable|numeric|min:0', // FL 47
            'total_non_covered'                  => 'nullable|numeric|min:0', // FL 48

                                                                               // ========== PAYER INFORMATION (FL 50-55) ==========
            'primary_payer_name'                 => 'nullable|string|max:100', // FL 50
            'primary_payer_id'                   => 'nullable|string|max:100', // FL 51
            'secondary_payer_name'               => 'nullable|string|max:100', // FL 50
            'secondary_payer_id'                 => 'nullable|string|max:100', // FL 51
            'tertiary_payer_name'                => 'nullable|string|max:100', // FL 50
            'tertiary_payer_id'                  => 'nullable|string|max:100', // FL 51
            'release_of_info'                    => 'nullable|string|max:200', // FL 52
            'assignment_of_benefits'             => 'nullable|string|max:200', // FL 53

            // Prior Payments (FL 54)
            'prior_payments_primary'             => 'nullable|numeric|min:0',
            'prior_payments_secondary'           => 'nullable|numeric|min:0',
            'prior_payments_tertiary'            => 'nullable|numeric|min:0',

            // Estimated Amount Due (FL 55)
            'est_amount_due_primary'             => 'nullable|numeric|min:0',
            'est_amount_due_secondary'           => 'nullable|numeric|min:0',
            'est_amount_due_tertiary'            => 'nullable|numeric|min:0',

                                                                               // ========== PROVIDER INFO (FL 56-62) ==========
            'billing_provider_qualifier'         => 'nullable|string|max:200', // FL 56
            'other_provider_qualifier_primary'   => 'nullable|string|max:200', // FL 57
            'other_provider_qualifier_secondary' => 'nullable|string|max:200',
            'other_provider_qualifier_tertiary'  => 'nullable|string|max:200',

            // Insured's Name (FL 58)
            'insured_name_primary'               => 'nullable|string|max:100',
            'insured_name_secondary'             => 'nullable|string|max:100',
            'insured_name_tertiary'              => 'nullable|string|max:100',

            // Provider Accepts Assignment (FL 59)
            'provider_accepts_assignment'        => 'nullable|string|max:100',

            // Patient Relationship (FL 60)
            'patient_relationship'               => 'nullable|string|max:200',

            // Insured Group Name (FL 61)
            'insured_group_name'                 => 'nullable|string|max:100',

            // Insurance Group Number (FL 62)
            'insurance_group_number'             => 'nullable|string|max:100',

                                                                               // ========== AUTHORIZATION/EMPLOYER INFO (FL 63-65) ==========
            'treatment_auth_code_primary'        => 'nullable|string|max:200', // FL 63
            'treatment_auth_code_secondary'      => 'nullable|string|max:200',
            'treatment_auth_code_tertiary'       => 'nullable|string|max:200',
            'document_control_number'            => 'nullable|string|max:100', // FL 64
            'employer_related_info'              => 'nullable|string|max:100', // FL 65

                                                                               // ========== DIAGNOSIS CODES (FL 66-70) ==========
            'principal_diagnosis_code'           => 'nullable|string|max:100', // FL 66
            'admitting_diagnosis_code'           => 'nullable|string|max:100', // FL 67
            'patient_reason_diagnosis_code'      => 'nullable|string|max:100', // FL 70
            'other_diagnosis_codes'              => 'nullable|json',           // FL 69
            'external_cause_of_injury'           => 'nullable|string|max:100', // FL 72
            'pps_code'                           => 'nullable|string|max:100', // FL 71

            // ========== PROCEDURE CODES (FL 74-75) ==========
            'procedure_codes'                    => 'nullable|json',

                                                                               // ========== PHYSICIAN INFO (FL 76-79) ==========
            'attending_provider_npi'             => 'nullable|string|max:150', // FL 76
            'attending_provider_qualifier'       => 'nullable|string|max:200',
            'attending_provider_last_name'       => 'nullable|string|max:100',
            'attending_provider_first_name'      => 'nullable|string|max:100',

            'operating_provider_npi'             => 'nullable|string|max:150', // FL 77
            'operating_provider_qualifier'       => 'nullable|string|max:200',
            'operating_provider_last_name'       => 'nullable|string|max:100',
            'operating_provider_first_name'      => 'nullable|string|max:100',

            'other_provider_npi'                 => 'nullable|string|max:150', // FL 78
            'other_provider_qualifier'           => 'nullable|string|max:200',
            'other_provider_id'                  => 'nullable|string|max:200',
            'other_provider_last_name'           => 'nullable|string|max:100',
            'other_provider_first_name'          => 'nullable|string|max:100',

            'other_provider2_npi'                => 'nullable|string|max:150', // FL 79
            'other_provider2_qualifier'          => 'nullable|string|max:200',
            'other_provider2_id'                 => 'nullable|string|max:200',
            'other_provider2_last_name'          => 'nullable|string|max:100',
            'other_provider2_first_name'         => 'nullable|string|max:100',

            // ========== REMARKS (FL 80) ==========
            'remarks'                            => 'nullable|string',

            // ========== CODE CODE FIELD (FL 81) ==========
            'cc_codes'                           => 'nullable|json',

            // ========== RELATIONSHIPS ==========
            'patient_id'                         => 'required|exists:patients,id',
            'patient_insurance_id'               => 'required|exists:patient_insurances,id',

        ]);

        try {
            DB::beginTransaction();

            // Process all fields
            $claimData = [
                // Provider Information
                'billing_provider_address1'          => $request->billing_provider_address1,
                'billing_provider_address2'          => $request->billing_provider_address2,
                'billing_provider_city'              => $request->billing_provider_city,
                'billing_provider_state'             => $request->billing_provider_state,
                'billing_provider_zip'               => $request->billing_provider_zip,
                'billing_provider_npi'               => $request->billing_provider_npi,

                'pay_to_provider_address'            => $request->pay_to_provider_address,
                'pay_to_provider_city'               => $request->pay_to_provider_city,
                'pay_to_provider_state'              => $request->pay_to_provider_state,
                'pay_to_provider_zip'                => $request->pay_to_provider_zip,

                // Patient Information
                'patient_control_number'             => $request->patient_control_number,
                'medical_record_number'              => $request->medical_record_number,
                'type_of_bill'                       => $request->type_of_bill,
                'federal_tax_number'                 => $request->fed_tax_number,
                'statement_period_from'              => $request->statement_from_date,
                'statement_period_through'           => $request->statement_through_date,
                'patient_last_name'                  => explode(' ', $request->patient_name)[1] ?? null,
                'patient_first_name'                 => explode(' ', $request->patient_name)[0] ?? null,
                'patient_id_display'                 => $request->patient_id_display,
                'patient_address'                    => $request->patient_address,
                'patient_street'                     => $request->patient_street,
                'patient_city'                       => $request->patient_city,
                'patient_state'                      => $request->patient_state,
                'patient_zip'                        => $request->patient_zip,
                'patient_dob'                        => $request->patient_dob,
                'patient_sex'                        => $request->patient_gender,

                // Admission Information
                'admission_date'                     => $request->admission_date,
                'admission_hour'                     => $request->hr,
                'admission_type'                     => $request->type,
                'admission_source'                   => $request->src,
                'condition_codes'                    => json_encode([
                    '16' => $request->condition_code_16,
                    '17' => $request->condition_code_17,
                    '18' => $request->condition_code_18,
                    '19' => $request->condition_code_19,
                    '20' => $request->condition_code_20,
                    '21' => $request->condition_code_21,
                    '22' => $request->condition_code_22,
                    '23' => $request->condition_code_23,
                    '24' => $request->condition_code_24,
                    '25' => $request->condition_code_25,
                    '26' => $request->condition_code_26,
                    '27' => $request->condition_code_27,
                ]),
                'accident_state'                     => $request->acdt_state,

                // Occurrence Codes
                'occurrence_codes'                   => json_encode([
                    '31' => [
                        'code' => $request->occurrence_code_31,
                        'date' => $request->occurrence_date_31,
                    ],
                    '32' => [
                        'code' => $request->occurrence_code_32,
                        'date' => $request->occurrence_date_32,
                    ],
                    '34' => [
                        'code' => $request->occurrence_code_34,
                        'date' => $request->occurrence_date_34,
                    ],
                    '35' => [
                        'code'    => $request->occurrence_code_35,
                        'from'    => $request->occurrence_from_35,
                        'through' => $request->occurrence_through_35,
                    ],
                    '37' => [
                        'code'    => $request->occurrence_code_37,
                        'from'    => $request->occurrence_from_37,
                        'through' => $request->occurrence_through_37,
                    ],
                ]),

                // Other Provider
                'other_provider_name'                => $request->address_name_38,
                'other_provider_address'             => $request->address_street_38,
                'other_provider_city'                => $request->address_city_38,
                'other_provider_state'               => $request->address_state_38,
                'other_provider_zip'                 => $request->address_zip_38,

                // Value Codes
                'value_codes'                        => json_encode([
                    '39' => [
                        'a' => ['code' => $request->value_code_a_39, 'amount' => $request->value_amount_a_39],
                        'b' => ['code' => $request->value_code_b_39, 'amount' => $request->value_amount_b_39],
                        'c' => ['code' => $request->value_code_c_39, 'amount' => $request->value_amount_c_39],
                        'd' => ['code' => $request->value_code_d_39, 'amount' => $request->value_amount_d_39],
                    ],
                    '40' => [
                        'a' => ['code' => $request->value_code_a_40, 'amount' => $request->value_amount_a_40],
                        'b' => ['code' => $request->value_code_b_40, 'amount' => $request->value_amount_b_40],
                        'c' => ['code' => $request->value_code_c_40, 'amount' => $request->value_amount_c_40],
                        'd' => ['code' => $request->value_code_d_40, 'amount' => $request->value_amount_d_40],
                    ],
                    '41' => [
                        'a' => ['code' => $request->value_code_a_41, 'amount' => $request->value_amount_a_41],
                        'b' => ['code' => $request->value_code_b_41, 'amount' => $request->value_amount_b_41],
                        'c' => ['code' => $request->value_code_c_41, 'amount' => $request->value_amount_c_41],
                        'd' => ['code' => $request->value_code_d_41, 'amount' => $request->value_amount_d_41],
                    ],
                ]),

                // // Line Items
                // 'revenue_codes'                      => json_encode(array_map(function ($item) {
                //     return [
                //         'rev_code'    => $item['rev_code'],
                //         'description' => $item['description'],
                //         'hcpcs_code'  => $item['hcpcs_code'],
                //     ];
                // }, json_decode($request->line_items, true))),
                // 'service_dates'                      => json_encode(array_map(function ($item) {
                //     return $item['service_date'];
                // }, json_decode($request->line_items, true))),
                // 'service_units'                      => json_encode(array_map(function ($item) {
                //     return $item['service_units'];
                // }, json_decode($request->line_items, true))),
                'total_charges'                      => $request->total_charges,
                'total_non_covered'                  => $request->total_non_covered,

                // Payer Information
                'primary_payer_name'                 => $request->payer_name,
                'secondary_payer_name'               => $request->secondary_payer_name,
                'tertiary_payer_name'                => $request->tertiary_payer_name,
                'release_of_info'                    => $request->release_of_info,
                'assignment_of_benefits'             => $request->assignment_of_benefits,
                'prior_payments_primary'             => $request->prior_payments_primary,
                'prior_payments_secondary'           => $request->prior_payments_secondary,
                'prior_payments_tertiary'            => $request->prior_payments_tertiary,
                'est_amount_due_primary'             => $request->est_amount_due_primary,
                'est_amount_due_secondary'           => $request->est_amount_due_secondary,
                'est_amount_due_tertiary'            => $request->est_amount_due_tertiary,

                // Provider Info
                'other_provider_qualifier_primary'   => $request->other_provider_id_primary,
                'other_provider_qualifier_secondary' => $request->other_provider_id_secondary,
                'other_provider_qualifier_tertiary'  => $request->other_provider_id_tertiary,
                'insured_name_primary'               => $request->insured_name_primary,
                'insured_name_secondary'             => $request->insured_name_secondary,
                'insured_name_tertiary'              => $request->insured_name_tertiary,
                'provider_accepts_assignment'        => $request->provider_accepts_assignment,
                'patient_relationship'               => $request->patient_relationship,
                'insured_group_name'                 => $request->insured_group_name,
                'insurance_group_number'             => $request->insurance_group_number,

                // Authorization/Employer Info
                'treatment_auth_code_primary'        => $request->treatment_auth_code_primary,
                'treatment_auth_code_secondary'      => $request->treatment_auth_code_secondary,
                'treatment_auth_code_tertiary'       => $request->treatment_auth_code_tertiary,
                'document_control_number'            => $request->document_control_number,
                'employer_related_info'              => $request->employer_related_info,

                // Diagnosis Codes
                'principal_diagnosis_code'           => $request->diagnosis_code_1,
                'admitting_diagnosis_code'           => $request->admit_diagnosis_code,
                'patient_reason_diagnosis_code'      => $request->patient_reason_diagnosis,
                'external_cause_of_injury'           => $request->external_cause_of_injury,
                'pps_code'                           => $request->pps_code,

                // Procedure Codes
                'procedure_codes'                    => json_encode([
                    'principal' => [
                        'code' => $request->principal_procedure_code,
                        'date' => $request->principal_procedure_date,
                    ],
                    'other'     => [
                        'a' => ['code' => $request->other_procedure_code_a, 'date' => $request->other_procedure_date_a],
                        'b' => ['code' => $request->other_procedure_code_b, 'date' => $request->other_procedure_date_b],
                        'c' => ['code' => $request->other_procedure_code_c, 'date' => $request->other_procedure_date_c],
                        'd' => ['code' => $request->other_procedure_code_d, 'date' => $request->other_procedure_date_d],
                        'e' => ['code' => $request->other_procedure_code_e, 'date' => $request->other_procedure_date_e],
                    ],
                ]),

                // Physician Info
                'attending_provider_npi'             => $request->attending_npi,
                'attending_provider_qualifier'       => $request->attending_qualifier,
                'attending_provider_last_name'       => $request->attending_last_name,
                'attending_provider_first_name'      => $request->attending_first_name,
                'operating_provider_npi'             => $request->operating_npi,
                'operating_provider_qualifier'       => $request->operating_qualifier,
                'operating_provider_last_name'       => $request->operating_last_name,
                'operating_provider_first_name'      => $request->operating_first_name,
                'other_provider_npi'                 => $request->other_physician_npi,
                'other_provider_qualifier'           => $request->other_physician_qualifier,
                'other_provider_last_name'           => $request->other_physician_last_name,
                'other_provider_first_name'          => $request->other_physician_first_name,
                'other_provider2_npi'                => $request->other_physician2_npi,
                'other_provider2_qualifier'          => $request->other_physician2_qualifier,
                'other_provider2_last_name'          => $request->other_physician2_last_name,
                'other_provider2_first_name'         => $request->other_physician2_first_name,

                // Remarks and Codes
                'remarks'                            => $request->remarks,
                'cc_codes'                           => json_encode([
                    'a' => $request->cc_code_a,
                    'b' => $request->cc_code_b,
                    'c' => $request->cc_code_c,
                    'd' => $request->cc_code_d,
                ]),

                // Relationships
                'patient_id'                         => $request->patient_id,
                'patient_insurance_id'               => $request->patient_insurance_id,
                'user_id'                            => $user->id,
            ];
            // dd($claimData);/
            // Calculate totals
            $claimData['user_id'] = $user->id;
            $claim                = CmsUb04Claim::create($claimData);
            $lineItems            = json_decode($request->line_items, true);
            foreach ($lineItems as $item) {
                $claim->lineItems()->create([
                    'rev_code'            => $item['rev_code'] ?? null,
                    'description'         => $item['description'] ?? null,
                    'hcpcs_code'          => $item['hcpcs_code'] ?? null,
                    'service_date'        => $item['service_date'] ?? null,
                    'service_units'       => $item['service_units'] ?? null,
                    'total_charges'       => $item['total_charges'] ?? 0,
                    'non_covered_charges' => $item['non_covered_charges'] ?? 0,
                    'line_number'         => $item['line_number'] ?? null, // If you have this field
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Claim submitted successfully!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Claim submission failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function showInvoice($id)
    {
        $id      = decrypt_id($id);
        $invoice = BillingInvoice::with([
            'patient.user',
            'items',
            'payment',
        ])->findOrFail($id);
        // dd($invoice);

        return view('doctor.billing.invoice.show', compact('invoice'));
    }

    public function showClaim1500($id)
    {
        $id    = decrypt_id($id);
        $claim = Cms1500Claim::with([
            'patient.user',
            'patient.insurance',

        ])->findOrFail($id);

        return view('doctor.billing.claims.show1500', [
            'claim' => $claim,

        ]);
    }

    public function showClaimUb04($id)
    {
        $id    = decrypt_id($id);
        $claim = CmsUb04Claim::with([
            'patient.user',
            'patient.insurance',
        ])->findOrFail($id);

        // Get related invoice if exists

        return view('doctor.billing.claims.showUB04', [
            'claim' => $claim,

        ]);
    }

    public function downloadClaim($type, $id)
    {
        $id = decrypt_id($id);

        switch ($type) {
            case 'invoice':
                $claim    = BillingInvoice::with(['patient.user', 'items', 'payment'])->findOrFail($id);
                $view     = 'doctor.billing.invoice.show';
                $filename = 'invoice_' . $claim->invoice_number . '.pdf';
                break;

            case 'cms1500':
                $claim    = Cms1500Claim::with(['patient.user', 'patient.insurance'])->findOrFail($id);
                $view     = 'doctor.billing.claims.pdf.cms1500';
                $filename = 'cms1500_claim_' . $claim->id . '.pdf';
                break;

            case 'ub04':
                $claim    = CmsUb04Claim::with(['patient.user', 'patient.insurance', 'lineItems'])->findOrFail($id);
                $view     = 'doctor.billing.claims.pdf.cmsUB04';
                $filename = 'ub04_claim_' . $claim->id . '.pdf';
                break;

            default:
                abort(404);
        }

        $pdf = PDF::loadView($view, ['claim' => $claim]);
        return $pdf->download($filename);
    }
}
