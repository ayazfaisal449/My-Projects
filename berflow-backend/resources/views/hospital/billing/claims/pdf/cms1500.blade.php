<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>CMS 1500 Claim - {{ $claim->id }}</title>
    <style>
        /* PDF-specific styling optimized for DomPDF */
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10pt;
            line-height: 1.3;
            margin: 0;
            padding: 10px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .section {
            margin-bottom: 15px;
            page-break-inside: avoid;
        }

        .section-title {
            font-weight: bold;
            background-color: #f5f5f5;
            padding: 5px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 5px;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 5px;
        }

        .col {
            flex: 1;
            min-width: 120px;
            padding: 0 5px;
        }

        .col-2 {
            flex: 0 0 50%;
        }

        .col-3 {
            flex: 0 0 33.33%;
        }

        .col-4 {
            flex: 0 0 25%;
        }

        p {
            margin: 3px 0;
        }

        strong {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 5px 0;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 5px;
            text-align: left;
        }

        .signature-line {
            border-top: 1px solid #000;
            width: 200px;
            display: inline-block;
            margin-top: 25px;
        }

        .footer {
            font-size: 8pt;
            color: #666;
            margin-top: 20px;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h3>CMS 1500 CLAIM FORM</h3>
        <p>Claim #{{ $claim->id }} | Created: {{ $claim->created_at->format('m/d/Y') }}</p>
    </div>

    <!-- Section 1: Insurance Type -->
    <div class="section">
        <div class="section-title">1. Insurance Type</div>
        <div class="row">
            <div class="col">
                <p><strong>Type:</strong> {{ $claim->insurance_type ? strtoupper($claim->insurance_type) : 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>1a. Insured's ID Number:</strong> {{ $claim->insured_id_number ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 2: Patient's Name -->
    <div class="section">
        <div class="section-title">2. Patient's Name</div>
        <p>{{ $claim->patient_last_name }}, {{ $claim->patient_first_name }} {{ $claim->patient_middle_name ?? '' }}</p>
    </div>

    <!-- Section 3: Patient's Birth Date & Sex -->
    <div class="section">
        <div class="section-title">3. Patient's Birth Date & Sex</div>
        <div class="row">
            <div class="col">
                <p><strong>Date of Birth:</strong> {{ $claim->patient_birth_date->format('m/d/Y') }}</p>
            </div>
            <div class="col">
                <p><strong>Sex:</strong> {{ strtoupper($claim->patient_gender) }}</p>
            </div>
        </div>
    </div>

    <!-- Section 4: Insured's Name -->
    <div class="section">
        <div class="section-title">4. Insured's Name</div>
        <p>{{ $claim->insured_last_name }}, {{ $claim->insured_first_name }}
            {{ $claim->insured_middle_initial ?? '' }}</p>
    </div>

    <!-- Section 5: Insured's Address -->
    <div class="section">
        <div class="section-title">5. Insured's Address</div>
        <div class="row">
            <div class="col-2">
                <p><strong>Street:</strong> {{ $claim->insured_address ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>City:</strong> {{ $claim->insured_city ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>State:</strong> {{ $claim->insured_state ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>ZIP:</strong> {{ $claim->insured_zip ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <p><strong>Phone:</strong> {{ $claim->insured_phone ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>5a. Policy Group Number:</strong> {{ $claim->insured_policy_group ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 6: Patient Relationship to Insured -->
    <div class="section">
        <div class="section-title">6. Patient Relationship to Insured</div>
        <div class="row">
            <div class="col">
                <p><strong>Relationship:</strong>
                    {{ $claim->patient_relationship ? strtoupper($claim->patient_relationship) : 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 7: Patient's Address -->
    <div class="section">
        <div class="section-title">7. Patient's Address</div>
        <div class="row">
            <div class="col-2">
                <p><strong>Street:</strong> {{ $claim->patient_address ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>City:</strong> {{ $claim->patient_city ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>State:</strong> {{ $claim->patient_state ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>ZIP:</strong> {{ $claim->patient_zip ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <p><strong>Phone:</strong> {{ $claim->patient_phone ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 8: Reserved for NUCC Use -->
    <div class="section">
        <div class="section-title">8. Reserved for NUCC Use</div>
        <div class="row">
            <div class="col">
                <p>{{ $claim->nucc_reserved ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 9: Other Insured's Information -->
    <div class="section">
        <div class="section-title">9. Other Insured's Information</div>
        <div class="row">
            <div class="col-2">
                <p><strong>Name:</strong> {{ $claim->other_insured_last_name ?? 'N/A' }},
                    {{ $claim->other_insured_first_name ?? '' }}</p>
            </div>
            <div class="col">
                <p><strong>Policy Number:</strong> {{ $claim->other_insured_policy_number ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>Date of Birth:</strong>
                    {{ $claim->other_insured_birth_date ? $claim->other_insured_birth_date->format('m/d/Y') : 'N/A' }}
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <p><strong>Employer/School:</strong> {{ $claim->other_insured_employer ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>Insurance Plan Name:</strong> {{ $claim->insurance_plan_name ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 10: Patient's Condition -->
    <div class="section">
        <div class="section-title">10. Patient's Condition</div>
        <div class="row">
            <div class="col">
                <p><strong>Related to Employment:</strong> {{ $claim->related_to_employment ? 'YES' : 'NO' }}</p>
            </div>
            <div class="col">
                <p><strong>Auto Accident:</strong> {{ $claim->auto_accident ? 'YES' : 'NO' }}</p>
                <p><strong>State:</strong> {{ $claim->accident_state ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>Other Accident:</strong> {{ $claim->other_accident ? 'YES' : 'NO' }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <p><strong>Condition Codes:</strong></p>
                <p>{{ $claim->condition_related_to_1 ?? 'N/A' }},
                    {{ $claim->condition_related_to_2 ?? 'N/A' }},
                    {{ $claim->condition_related_to_3 ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 11: Insured's Policy/Group Number -->
    <div class="section">
        <div class="section-title">11. Insured's Policy/Group Number</div>
        <div class="row">
            <div class="col">
                <p><strong>Policy Group Number:</strong> {{ $claim->insured_policy_group ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>Other Claim ID:</strong> {{ $claim->other_claim_id ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>Another Health Plan:</strong> {{ $claim->another_health_plan ? 'YES' : 'NO' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 12-13: Patient's & Insured's Signature -->
    <div class="section">
        <div class="section-title">12-13. Patient's & Insured's Signature</div>
        <div class="row">
            <div class="col-2">
                <p><strong>Patient Authorized Release:</strong>
                    {{ $claim->patient_signature_authorized ? 'YES' : 'NO' }}</p>
                <p><strong>Date:</strong>
                    {{ $claim->patient_signature_date ? $claim->patient_signature_date->format('m/d/Y') : 'N/A' }}</p>
                <div class="signature-line"></div>
                <p>Patient Signature</p>
            </div>
            <div class="col-2">
                <p><strong>Insured Authorized Release:</strong>
                    {{ $claim->insured_signature_authorized ? 'YES' : 'NO' }}</p>
                <div class="signature-line"></div>
                <p>Insured Signature</p>
            </div>
        </div>
    </div>

    <!-- Section 14-17: Physician & Hospital Info -->
    <div class="section">
        <div class="section-title">14-17. Physician & Hospital Info</div>
        <div class="row">
            <div class="col-2">
                <p><strong>Date of Current Illness:</strong>
                    {{ $claim->illness_date ? $claim->illness_date->format('m/d/Y') : 'N/A' }}</p>
                <p><strong>First Consultation Date:</strong>
                    {{ $claim->first_consultation_date ? $claim->first_consultation_date->format('m/d/Y') : 'N/A' }}
                </p>
            </div>
            <div class="col-2">
                <p><strong>Referring Physician:</strong> {{ $claim->referring_physician_name ?? 'N/A' }}</p>
                <p><strong>NPI:</strong> {{ $claim->referring_physician_npi ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <p><strong>Hospitalization Dates:</strong>
                    {{ $claim->hospitalization_date_from ? $claim->hospitalization_date_from->format('m/d/Y') : 'N/A' }}
                    to
                    {{ $claim->hospitalization_date_to ? $claim->hospitalization_date_to->format('m/d/Y') : 'N/A' }}
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <p><strong>17a. Physician ID:</strong> {{ $claim->physician_id_a ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>17b. Physician ID:</strong> {{ $claim->physician_id_b ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 20: Diagnosis Codes -->
    <div class="section">
        <div class="section-title">20. Diagnosis Codes</div>
        <table>
            <tr>
                <th>A</th>
                <th>B</th>
                <th>C</th>
                <th>D</th>
            </tr>
            <tr>
                <td>{{ $claim->diagnosis_code_a ?? 'N/A' }}</td>
                <td>{{ $claim->diagnosis_code_b ?? 'N/A' }}</td>
                <td>{{ $claim->diagnosis_code_c ?? 'N/A' }}</td>
                <td>{{ $claim->diagnosis_code_d ?? 'N/A' }}</td>
            </tr>
        </table>
        <div class="row">
            <div class="col">
                <p><strong>ICD-10-CM:</strong> {{ $claim->icd_10_cm ? 'YES' : 'NO' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 21: Prior Authorization -->
    <div class="section">
        <div class="section-title">21. Prior Authorization</div>
        <div class="row">
            <div class="col">
                <p><strong>Authorization Number:</strong> {{ $claim->prior_authorization_number ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 22: Procedures -->
    <div class="section">
        <div class="section-title">22. Procedures</div>
        <table>
            <thead>
                <tr>
                    <th>Service Dates</th>
                    <th>Place of Service</th>
                    <th>CPT Code</th>
                    <th>Modifiers</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td>{{ $claim->service_date_to }}</td>
                    <td>{{ $claim->place_of_service_code }}</td>
                    <td>{{ $claim->cpt_code }}</td>
                    <td> {{ $claim->procedure_modifier_1 }},
                        {{ $claim->procedure_modifier_2 }}, {{ $claim->procedure_modifier_3 }}</td>


                </tr>

            </tbody>
        </table>
        <div class="row">
            <div class="col">
                <p><strong>Place of Service:</strong> {{ $claim->place_of_service_code ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>EMG:</strong> {{ $claim->emg ? 'YES' : 'NO' }}</p>
            </div>
        </div>
    </div>

    <!-- Section 23-28: Billing Information -->
    <div class="section">
        <div class="section-title">23-28. Billing Information</div>
        <div class="row">
            <div class="col">
                <p><strong>Federal Tax ID:</strong> {{ $claim->federal_tax_id ?? 'N/A' }}</p>
                <p><strong>Type:</strong> {{ $claim->tax_id_type ? strtoupper($claim->tax_id_type) : 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>Patient Account #:</strong> {{ $claim->patient_account_number ?? 'N/A' }}</p>
            </div>
            <div class="col">
                <p><strong>Accept Assignment:</strong> {{ $claim->accept_assignment ? 'YES' : 'NO' }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <p><strong>Total Charges:</strong> ${{ number_format($claim->total_charges, 2) }}</p>
            </div>
            <div class="col">
                <p><strong>Amount Paid:</strong> ${{ number_format($claim->amount_paid, 2) }}</p>
            </div>
            <div class="col">
                <p><strong>Balance Due:</strong> ${{ number_format($claim->total_charges - $claim->amount_paid, 2) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Section 29-31: Provider Information -->
    <div class="section">
        <div class="section-title">29-31. Provider Information</div>
        <div class="row">
            <div class="col">
                <p><strong>Physician:</strong> {{ $claim->physician_last_name }}, {{ $claim->physician_first_name }}
                    {{ $claim->physician_middle_initial }}</p>
                <p><strong>NPI:</strong> {{ $claim->physician_npi }}</p>
                <p><strong>License:</strong> {{ $claim->physician_license }}</p>
                <p><strong>Signature Date:</strong>
                    {{ $claim->physician_signature_date ? $claim->physician_signature_date->format('m/d/Y') : 'N/A' }}
                </p>
                <div class="signature-line"></div>
                <p>Provider Signature</p>
            </div>
            <div class="col">
                <p><strong>Facility:</strong> {{ $claim->facility_name }}</p>
                <p>{{ $claim->facility_street }}, {{ $claim->facility_city }}, {{ $claim->facility_state }}
                    {{ $claim->facility_zip }}</p>
                <p><strong>NPI:</strong> {{ $claim->facility_npi }}</p>
                <p><strong>Tax ID:</strong> {{ $claim->facility_tax_id }}</p>
            </div>
            <div class="col">
                <p><strong>Billing Provider:</strong> {{ $claim->billing_provider_name }}</p>
                <p>{{ $claim->billing_provider_street }}, {{ $claim->billing_provider_city }},
                    {{ $claim->billing_provider_state }} {{ $claim->billing_provider_zip }}</p>
                <p><strong>Phone:</strong> {{ $claim->billing_provider_phone }}</p>
                <p><strong>Fax:</strong> {{ $claim->billing_provider_fax ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Generated on: {{ now()->format('m/d/Y H:i:s') }} | Document ID: {{ Str::uuid() }}</p>
    </div>
</body>

</html>
