<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS 1500 Claim - {{ $claim->claim_number }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.2;
            color: #000;
            background: #fff;
        }

        .container {
            width: 100%;
            max-width: 100%;
        }

        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .header-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .header-item {
            margin-bottom: 8px;
            min-width: 200px;
        }

        .header-label {
            font-weight: bold;
            opacity: 0.9;
        }

        .header-value {
            font-weight: 500;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 15px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 9px;
            display: inline-block;
        }

        .status-submitted {
            background-color: #d4edda;
            color: #155724;
        }

        .status-approved {
            background-color: #cce7ff;
            color: #004085;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .form-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

        .patient-info {
            background-color: #f8f9fa;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            border: 1px solid #dee2e6;
        }

        .patient-row {
            display: flex;
            gap: 20px;
            margin-bottom: 8px;
        }

        .patient-field {
            flex: 1;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 12px;
            gap: 8px;
        }

        .col-1 {
            flex: 0 0 8.33%;
        }

        .col-2 {
            flex: 0 0 16.66%;
        }

        .col-3 {
            flex: 0 0 25%;
        }

        .col-4 {
            flex: 0 0 33.33%;
        }

        .col-6 {
            flex: 0 0 50%;
        }

        .col-8 {
            flex: 0 0 66.66%;
        }

        .col-12 {
            flex: 0 0 100%;
        }

        .section-box {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            background-color: #f8f9fa;
            padding: 10px;
            margin-bottom: 8px;
            min-height: 60px;
        }

        .section-header {
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .section-number {
            width: 20px;
            height: 20px;
            background-color: #1F36C7;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 20px;
            font-size: 10px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .section-content {
            flex: 1;
        }

        .form-label {
            font-weight: bold;
            font-size: 9px;
            margin-bottom: 3px;
            display: block;
            color: #333;
        }

        .form-input {
            border: 1px solid #ced4da;
            padding: 4px 6px;
            font-size: 10px;
            background-color: #fff;
            border-radius: 3px;
            width: 100%;
            min-height: 20px;
        }

        .input-group {
            display: flex;
            gap: 6px;
            align-items: center;
            margin-bottom: 6px;
        }

        .input-small {
            width: 60px;
        }

        .input-medium {
            width: 120px;
        }

        .table-section {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
        }

        .table-section th,
        .table-section td {
            border: 1px solid #dee2e6;
            padding: 6px 4px;
            text-align: center;
            font-size: 8px;
            vertical-align: middle;
        }

        .table-section th {
            background-color: #f1f3f4;
            font-weight: bold;
        }

        .radio-group {
            display: flex;
            gap: 15px;
            align-items: center;
            margin: 4px 0;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 9px;
        }

        .checkbox-marker,
        .radio-marker {
            width: 12px;
            height: 12px;
            border: 1px solid #333;
            display: inline-block;
            text-align: center;
            line-height: 10px;
            font-size: 10px;
            font-weight: bold;
        }

        .checked {
            background-color: #333;
            color: white;
        }

        .diagnosis-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin: 8px 0;
        }

        .diagnosis-item {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .service-section {
            display: flex;
            gap: 8px;
            margin: 8px 0;
        }

        .service-col {
            flex: 1;
            border: 1px solid #dee2e6;
            padding: 8px;
            background-color: #f8f9fa;
            border-radius: 4px;
        }

        .service-header {
            font-weight: bold;
            text-align: center;
            margin-bottom: 8px;
            font-size: 9px;
        }

        .billing-row {
            display: flex;
            gap: 8px;
            margin: 8px 0;
        }

        .billing-col {
            flex: 1;
            min-width: 0;
        }

        .provider-section {
            display: flex;
            gap: 12px;
            margin: 12px 0;
        }

        .provider-col {
            flex: 1;
        }

        .text-center {
            text-align: center;
        }

        .text-small {
            font-size: 8px;
        }

        .mt-1 {
            margin-top: 4px;
        }

        .mt-2 {
            margin-top: 8px;
        }

        .mb-1 {
            margin-bottom: 4px;
        }

        .mb-2 {
            margin-bottom: 8px;
        }

        .signature-text {
            font-size: 8px;
            line-height: 1.1;
            margin: 6px 0;
        }

        .page-break {
            page-break-before: always;
        }

        .no-break {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header Information -->
        <div class="header-section">
            <div class="header-info">
                <div class="header-item">
                    <span class="header-label">Claim Number:</span>
                    <span class="header-value">{{ $claim->claim_number }}</span>
                </div>
                <div class="header-item">
                    <span class="header-label">Status:</span>
                    <span class="status-badge status-{{ strtolower($claim->status) }}">
                        {{ ucfirst($claim->status) }}
                    </span>
                </div>
                <div class="header-item">
                    <span class="header-label">Submitted Date:</span>
                    <span class="header-value">{{ $claim->created_at->format('M d, Y H:i A') }}</span>
                </div>
                <div class="header-item">
                    <span class="header-label">Total Charges:</span>
                    <span class="header-value">${{ $claim->total_charges ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="form-title">CMS 1500 CLAIM FORM</div>

        <!-- Patient and Payor Info -->
        <div class="patient-info">
            <div class="patient-row">
                <div class="patient-field">
                    <label class="form-label">PATIENT NAME</label>
                    <div class="form-input">{{ $claim->patient_first_name }} {{ $claim->patient_middle_name }}
                        {{ $claim->patient_last_name }}</div>
                </div>
                <div class="patient-field">
                    <label class="form-label">PAYOR</label>
                    <div class="form-input">{{ $claim->payor }}</div>
                </div>
            </div>
        </div>

        <!-- Section 1 - Insurance Type -->
        <div class="row no-break">
            <div class="col-8">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">1</div>
                        <div class="section-content">
                            <table class="table-section">
                                <thead>
                                    <tr>
                                        <th>MEDICARE</th>
                                        <th>TRICARE CAMPUS</th>
                                        <th>CHAMPVA</th>
                                        <th>GROUP HEALTH PLAN</th>
                                        <th>FECA BLK LUNG</th>
                                        <th>BLUE SHIELD</th>
                                        <th>BCBS</th>
                                        <th>OTHER</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div
                                                class="radio-marker {{ $claim->insurance_type == 'medicare' ? 'checked' : '' }}">
                                                {{ $claim->insurance_type == 'medicare' ? '✓' : '' }}
                                            </div>
                                            <br><small>(Medicaid #)</small>
                                        </td>
                                        <td>
                                            <div
                                                class="radio-marker {{ $claim->insurance_type == 'tricare_campus' ? 'checked' : '' }}">
                                                {{ $claim->insurance_type == 'tricare_campus' ? '✓' : '' }}
                                            </div>
                                            <br><small>(ID)</small>
                                        </td>
                                        <td>
                                            <div
                                                class="radio-marker {{ $claim->insurance_type == 'champva' ? 'checked' : '' }}">
                                                {{ $claim->insurance_type == 'champva' ? '✓' : '' }}
                                            </div>
                                            <br><small>(ID)</small>
                                        </td>
                                        <td>
                                            <div
                                                class="radio-marker {{ $claim->insurance_type == 'group_health_plan' ? 'checked' : '' }}">
                                                {{ $claim->insurance_type == 'group_health_plan' ? '✓' : '' }}
                                            </div>
                                            <br><small>(ID)</small>
                                        </td>
                                        <td>
                                            <div
                                                class="radio-marker {{ $claim->insurance_type == 'feca_blk_lung' ? 'checked' : '' }}">
                                                {{ $claim->insurance_type == 'feca_blk_lung' ? '✓' : '' }}
                                            </div>
                                            <br><small>(ID)</small>
                                        </td>
                                        <td>
                                            <div
                                                class="radio-marker {{ $claim->insurance_type == 'blue_shield' ? 'checked' : '' }}">
                                                {{ $claim->insurance_type == 'blue_shield' ? '✓' : '' }}
                                            </div>
                                            <br><small>(ID)</small>
                                        </td>
                                        <td>
                                            <div
                                                class="radio-marker {{ $claim->insurance_type == 'bcbs' ? 'checked' : '' }}">
                                                {{ $claim->insurance_type == 'bcbs' ? '✓' : '' }}
                                            </div>
                                            <br><small>(ID)</small>
                                        </td>
                                        <td>
                                            <div
                                                class="radio-marker {{ $claim->insurance_type == 'other' ? 'checked' : '' }}">
                                                {{ $claim->insurance_type == 'other' ? '✓' : '' }}
                                            </div>
                                            <br><small>(Medicare #)</small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">1A</div>
                        <div class="section-content">
                            <label class="form-label">INSURED I.D. NUMBER</label>
                            <div class="form-input">{{ $claim->insured_id_number }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sections 2, 3, 4 -->
        <div class="row no-break">
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">2</div>
                        <div class="section-content">
                            <label class="form-label">PATIENT'S NAME <span class="text-small">(Last, First,
                                    MI)</span></label>
                            <div class="input-group">
                                <div class="form-input">{{ $claim->patient_last_name }}</div>
                                <div class="form-input">{{ $claim->patient_first_name }}</div>
                                <div class="form-input input-small">{{ $claim->patient_middle_name }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">3</div>
                        <div class="section-content">
                            <label class="form-label">PATIENT'S BIRTH DATE</label>
                            <div class="form-input">
                                {{ $claim->patient_birth_date ? \Carbon\Carbon::parse($claim->patient_birth_date)->format('m/d/Y') : '' }}
                            </div>
                            <label class="form-label mt-1">SEX</label>
                            <div class="form-input">{{ ucfirst($claim->patient_gender) }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">4</div>
                        <div class="section-content">
                            <label class="form-label">INSURED'S NAME <span class="text-small">(Last, First,
                                    MI)</span></label>
                            <div class="input-group">
                                <div class="form-input">{{ $claim->insured_last_name }}</div>
                                <div class="form-input">{{ $claim->insured_first_name }}</div>
                                <div class="form-input input-small">{{ $claim->insured_middle_initial }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sections 5, 6, 7 -->
        <div class="row no-break">
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">5</div>
                        <div class="section-content">
                            <label class="form-label">PATIENT'S ADDRESS</label>
                            <div class="form-input mb-1">{{ $claim->patient_address }}</div>
                            <div class="input-group">
                                <div class="form-input">{{ $claim->patient_city }}</div>
                                <div class="form-input input-small">{{ $claim->patient_state }}</div>
                                <div class="form-input input-medium">{{ $claim->patient_zip }}</div>
                            </div>
                            <label class="form-label mt-1">TELEPHONE</label>
                            <div class="form-input">{{ $claim->patient_phone }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">6</div>
                        <div class="section-content">
                            <label class="form-label">PATIENT RELATIONSHIP TO INSURED</label>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->patient_relationship == 'self' ? 'checked' : '' }}">
                                        {{ $claim->patient_relationship == 'self' ? '✓' : '' }}
                                    </div>
                                    Self
                                </div>
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->patient_relationship == 'spouse' ? 'checked' : '' }}">
                                        {{ $claim->patient_relationship == 'spouse' ? '✓' : '' }}
                                    </div>
                                    Spouse
                                </div>
                            </div>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->patient_relationship == 'child' ? 'checked' : '' }}">
                                        {{ $claim->patient_relationship == 'child' ? '✓' : '' }}
                                    </div>
                                    Child
                                </div>
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->patient_relationship == 'other' ? 'checked' : '' }}">
                                        {{ $claim->patient_relationship == 'other' ? '✓' : '' }}
                                    </div>
                                    Other
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section-box mt-1">
                    <div class="section-header">
                        <div class="section-number">8</div>
                        <div class="section-content">
                            <label class="form-label">RESERVED FOR NUCC USE</label>
                            <div class="text-small">(NO DATA ENTRY)</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">7</div>
                        <div class="section-content">
                            <label class="form-label">INSURED'S ADDRESS</label>
                            <div class="form-input mb-1">{{ $claim->insured_address }}</div>
                            <div class="input-group">
                                <div class="form-input">{{ $claim->insured_city }}</div>
                                <div class="form-input input-small">{{ $claim->insured_state }}</div>
                                <div class="form-input input-medium">{{ $claim->insured_zip }}</div>
                            </div>
                            <label class="form-label mt-1">TELEPHONE</label>
                            <div class="form-input">{{ $claim->insured_phone }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sections 9, 10, 11 -->
        <div class="row no-break">
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">9</div>
                        <div class="section-content">
                            <label class="form-label">OTHER INSURED'S NAME <span class="text-small">(Last, First,
                                    MI)</span></label>
                            <div class="input-group">
                                <div class="form-input">{{ $claim->other_insured_last_name }}</div>
                                <div class="form-input">{{ $claim->other_insured_first_name }}</div>
                                <div class="form-input input-small">{{ $claim->other_insured_middle_initial }}</div>
                            </div>
                            <label class="form-label mt-1">A. OTHER INSURED'S POLICY OR GROUP #</label>
                            <div class="form-input">{{ $claim->other_insured_policy_number }}</div>
                            <label class="form-label mt-1">B. RESERVED FOR NUCC USE</label>
                            <div class="form-input">{{ $claim->nucc_reserved_b }}</div>
                            <label class="form-label mt-1">C. RESERVED FOR NUCC USE</label>
                            <div class="form-input">{{ $claim->nucc_reserved_c }}</div>
                            <label class="form-label mt-1">D. INSURANCE PLAN NAME OR PROGRAM NAME</label>
                            <div class="form-input">{{ $claim->insurance_plan_name }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">10</div>
                        <div class="section-content">
                            <label class="form-label">IS PATIENT'S CONDITION RELATED TO:</label>

                            <label class="form-label mt-1">A. EMPLOYMENT?</label>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->related_to_employment == '1' ? 'checked' : '' }}">
                                        {{ $claim->related_to_employment == '1' ? '✓' : '' }}
                                    </div>
                                    Yes
                                </div>
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->related_to_employment == '0' ? 'checked' : '' }}">
                                        {{ $claim->related_to_employment == '0' ? '✓' : '' }}
                                    </div>
                                    No
                                </div>
                            </div>

                            <label class="form-label mt-1">B. AUTO ACCIDENT?</label>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <div class="radio-marker {{ $claim->auto_accident == '1' ? 'checked' : '' }}">
                                        {{ $claim->auto_accident == '1' ? '✓' : '' }}
                                    </div>
                                    Yes
                                </div>
                                <div class="radio-item">
                                    <div class="radio-marker {{ $claim->auto_accident == '0' ? 'checked' : '' }}">
                                        {{ $claim->auto_accident == '0' ? '✓' : '' }}
                                    </div>
                                    No
                                </div>
                            </div>
                            <label class="form-label">State: </label>
                            <div class="form-input input-small">{{ $claim->accident_state }}</div>

                            <label class="form-label mt-1">C. OTHER ACCIDENT?</label>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <div class="radio-marker {{ $claim->other_accident == '1' ? 'checked' : '' }}">
                                        {{ $claim->other_accident == '1' ? '✓' : '' }}
                                    </div>
                                    Yes
                                </div>
                                <div class="radio-item">
                                    <div class="radio-marker {{ $claim->other_accident == '0' ? 'checked' : '' }}">
                                        {{ $claim->other_accident == '0' ? '✓' : '' }}
                                    </div>
                                    No
                                </div>
                            </div>

                            <label class="form-label mt-1">D. CLAIM CODES</label>
                            <div class="form-input">{{ $claim->claim_codes }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">11</div>
                        <div class="section-content">
                            <label class="form-label">INSURED'S POLICY GROUP OR FECA #</label>
                            <div class="form-input">{{ $claim->insured_policy_group }}</div>

                            <label class="form-label mt-1">INSURED'S DATE OF BIRTH</label>
                            <div class="form-input">
                                {{ $claim->insured_dob ? \Carbon\Carbon::parse($claim->insured_dob)->format('m/d/Y') : '' }}
                            </div>

                            <label class="form-label mt-1">SEX</label>
                            <div class="form-input">{{ ucfirst($claim->insured_sex) }}</div>

                            <label class="form-label mt-1">B. OTHER CLAIM ID</label>
                            <div class="form-input">{{ $claim->other_claim_id }}</div>

                            <label class="form-label mt-1">C. INSURANCE PLAN NAME OR PROGRAM NAME</label>
                            <div class="form-input">{{ $claim->insurance_plan_name_2 }}</div>

                            <label class="form-label mt-1">D. IS THERE ANOTHER HEALTH BENEFIT PLAN?</label>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->another_health_plan == '1' ? 'checked' : '' }}">
                                        {{ $claim->another_health_plan == '1' ? '✓' : '' }}
                                    </div>
                                    Yes
                                </div>
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->another_health_plan == '0' ? 'checked' : '' }}">
                                        {{ $claim->another_health_plan == '0' ? '✓' : '' }}
                                    </div>
                                    No
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sections 12, 13 -->
        <div class="row no-break">
            <div class="col-6">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">12</div>
                        <div class="section-content">
                            <label class="form-label">PATIENT'S OR AUTHORIZED PERSON'S SIGNATURE</label>
                            <div class="signature-text">I authorize the release of any medical or other information
                                necessary to process this claim. I also request payment of government benefits either to
                                myself or to the party who accepts assignment below.</div>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->patient_signature_authorized == '1' ? 'checked' : '' }}">
                                        {{ $claim->patient_signature_authorized == '1' ? '✓' : '' }}
                                    </div>
                                    Yes
                                </div>
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->patient_signature_authorized == '0' ? 'checked' : '' }}">
                                        {{ $claim->patient_signature_authorized == '0' ? '✓' : '' }}
                                    </div>
                                    No
                                </div>
                            </div>
                            <label class="form-label">DATE</label>
                            <div class="form-input">
                                {{ $claim->patient_signature_date ? \Carbon\Carbon::parse($claim->patient_signature_date)->format('m/d/Y') : '' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">13</div>
                        <div class="section-content">
                            <label class="form-label">INSURED'S OR AUTHORIZED PERSON'S SIGNATURE</label>
                            <div class="signature-text">I authorize payment of medical benefits to the undersigned
                                physician or supplier for services described below.</div>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->insured_signature_authorized == '1' ? 'checked' : '' }}">
                                        {{ $claim->insured_signature_authorized == '1' ? '✓' : '' }}
                                    </div>
                                    Yes
                                </div>
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->insured_signature_authorized == '0' ? 'checked' : '' }}">
                                        {{ $claim->insured_signature_authorized == '0' ? '✓' : '' }}
                                    </div>
                                    No
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sections 14, 15, 16 -->
        <div class="row no-break">
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">14</div>
                        <div class="section-content">
                            <label class="form-label">DATE OF CURRENT ILLNESS, INJURY, OR PREGNANCY (LMP)</label>
                            <div class="form-input">
                                {{ $claim->illness_date ? \Carbon\Carbon::parse($claim->illness_date)->format('m/d/Y') : '' }}
                            </div>
                            <label class="form-label mt-1">QUALIFIER</label>
                            <div class="form-input">{{ $claim->illness_qualifier }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">15</div>
                        <div class="section-content">
                            <label class="form-label">OTHER DATE</label>
                            <div class="form-input">
                                {{ $claim->other_date ? \Carbon\Carbon::parse($claim->other_date)->format('m/d/Y') : '' }}
                            </div>
                            <label class="form-label mt-1">QUALIFIER</label>
                            <div class="form-input">{{ $claim->other_date_qualifier }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">16</div>
                        <div class="section-content">
                            <label class="form-label">DATES PATIENT UNABLE TO WORK IN CURRENT OCCUPATION</label>
                            <label class="form-label">FROM</label>
                            <div class="form-input">
                                {{ $claim->unable_to_work_from ? \Carbon\Carbon::parse($claim->unable_to_work_from)->format('m/d/Y') : '' }}
                            </div>
                            <label class="form-label mt-1">TO</label>
                            <div class="form-input">
                                {{ $claim->unable_to_work_to ? \Carbon\Carbon::parse($claim->unable_to_work_to)->format('m/d/Y') : '' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sections 17, 18, 19 -->
        <div class="row no-break">
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">17</div>
                        <div class="section-content">
                            <label class="form-label">NAME OF REFERRING PHYSICIAN OR OTHER SOURCE</label>
                            <div class="form-input">{{ $claim->referring_physician_name }}</div>
                            <label class="form-label mt-1">17A NPI</label>
                            <div class="form-input">{{ $claim->referring_physician_npi }}</div>
                            <label class="form-label mt-1">17B LEGACY ID</label>
                            <div class="form-input">{{ $claim->referring_physician_legacy_id }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">18</div>
                        <div class="section-content">
                            <label class="form-label">HOSPITALIZATION DATES RELATED TO CURRENT SERVICES</label>
                            <label class="form-label">FROM</label>
                            <div class="form-input">
                                {{ $claim->hospitalization_date_from ? \Carbon\Carbon::parse($claim->hospitalization_date_from)->format('m/d/Y') : '' }}
                            </div>
                            <label class="form-label mt-1">TO</label>
                            <div class="form-input">
                                {{ $claim->hospitalization_date_to ? \Carbon\Carbon::parse($claim->hospitalization_date_to)->format('m/d/Y') : '' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">19</div>
                        <div class="section-content">
                            <label class="form-label">ADDITIONAL CLAIM INFORMATION</label>
                            <div class="form-input">{{ $claim->additional_claim_info }}</div>
                            <label class="form-label mt-1">RESERVED FOR LOCAL USE</label>
                            <div class="form-input">{{ $claim->local_use_reserved }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sections 20, 21 -->
        <div class="row no-break">
            <div class="col-8">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">20</div>
                        <div class="section-content">
                            <label class="form-label">OUTSIDE LAB?</label>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <div class="radio-marker {{ $claim->outside_lab == '1' ? 'checked' : '' }}">
                                        {{ $claim->outside_lab == '1' ? '✓' : '' }}
                                    </div>
                                    Yes
                                </div>
                                <div class="radio-item">
                                    <div class="radio-marker {{ $claim->outside_lab == '0' ? 'checked' : '' }}">
                                        {{ $claim->outside_lab == '0' ? '✓' : '' }}
                                    </div>
                                    No
                                </div>
                            </div>
                            @if ($claim->outside_lab == '1')
                                <label class="form-label mt-1">$ CHARGES</label>
                                <div class="form-input">${{ $claim->lab_charges ?? 0 }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">21</div>
                        <div class="section-content">
                            <label class="form-label">DIAGNOSIS OR NATURE OF ILLNESS OR INJURY</label>
                            <div class="checkbox-marker {{ $claim->icd_10_cm ? 'checked' : '' }}">
                                {{ $claim->icd_10_cm ? '✓' : '' }}
                            </div>
                            <span class="text-small">ICD-10-CM</span>

                            <div class="diagnosis-grid">
                                @foreach (['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l'] as $letter)
                                    <div class="diagnosis-item">
                                        <span class="form-label">{{ strtoupper($letter) }}.</span>
                                        <div class="form-input">{{ $claim->{'diagnosis_code_' . $letter} }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 22 - Service Information -->
        <div class="row no-break">
            <div class="col-12">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">22</div>
                        <div class="section-content">
                            <label class="form-label">RESUBMISSION CODE</label>
                            <div class="form-input mb-1">{{ $claim->resubmission_code }}</div>
                            @if ($claim->resubmission_code)
                                <label class="form-label">ORIGINAL REF. NO.</label>
                                <div class="form-input">{{ $claim->original_ref_number }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 23 - Prior Authorization -->
        <div class="row no-break">
            <div class="col-12">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">23</div>
                        <div class="section-content">
                            <label class="form-label">PRIOR AUTHORIZATION NUMBER</label>
                            <div class="form-input">{{ $claim->prior_authorization_number }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 24 - Service Lines -->
        <div class="row no-break">
            <div class="col-12">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">24</div>
                        <div class="section-content">
                            <div class="service-section">
                                <div class="service-col">
                                    <div class="service-header">A. DATE(S) OF SERVICE</div>
                                    <label class="form-label">From</label>
                                    <div class="form-input">
                                        {{ $claim->service_date_from ? \Carbon\Carbon::parse($claim->service_date_from)->format('m/d/Y') : '' }}
                                    </div>
                                    <label class="form-label mt-1">To</label>
                                    <div class="form-input">
                                        {{ $claim->service_date_to ? \Carbon\Carbon::parse($claim->service_date_to)->format('m/d/Y') : '' }}
                                    </div>
                                </div>
                                <div class="service-col">
                                    <div class="service-header">B. PLACE OF SERVICE</div>
                                    <div class="form-input">{{ $claim->place_of_service_code }}</div>
                                </div>
                                <div class="service-col">
                                    <div class="service-header">C. EMG</div>
                                    <div class="form-input">{{ $claim->emergency_indicator }}</div>
                                </div>
                                <div class="service-col">
                                    <div class="service-header">D. PROCEDURES, SERVICES, OR SUPPLIES</div>
                                    <label class="form-label">CPT/HCPCS</label>
                                    <div class="form-input">{{ $claim->cpt_code }}</div>
                                    <label class="form-label mt-1">MODIFIER</label>
                                    <div class="input-group">
                                        <div class="form-input input-small">{{ $claim->procedure_modifier_1 }}</div>
                                        <div class="form-input input-small">{{ $claim->procedure_modifier_2 }}</div>
                                        <div class="form-input input-small">{{ $claim->procedure_modifier_3 }}</div>
                                    </div>
                                </div>
                                <div class="service-col">
                                    <div class="service-header">E. DIAGNOSIS POINTER</div>
                                    <div class="form-input">{{ $claim->diagnosis_pointer }}</div>
                                </div>
                                <div class="service-col">
                                    <div class="service-header">F. $ CHARGES</div>
                                    <div class="form-input">${{ number_format($claim->service_charges ?? 0, 2) }}
                                    </div>
                                </div>
                                <div class="service-col">
                                    <div class="service-header">G. DAYS OR UNITS</div>
                                    <div class="form-input">{{ $claim->service_units }}</div>
                                </div>
                                <div class="service-col">
                                    <div class="service-header">H. EPSDT Family Plan</div>
                                    <div class="form-input">{{ $claim->epsdt_family_plan }}</div>
                                </div>
                                <div class="service-col">
                                    <div class="service-header">I. ID. QUAL.</div>
                                    <div class="form-input">{{ $claim->id_qualifier }}</div>
                                </div>
                                <div class="service-col">
                                    <div class="service-header">J. RENDERING PROVIDER ID</div>
                                    <div class="form-input">{{ $claim->rendering_provider_id }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Billing Information Sections 25-28 -->
        <div class="billing-row no-break">
            <div class="billing-col">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">25</div>
                        <div class="section-content">
                            <label class="form-label">FEDERAL TAX I.D. NUMBER</label>
                            <div class="form-input">{{ $claim->federal_tax_id }}</div>
                            <div class="radio-group mt-1">
                                <div class="radio-item">
                                    <div class="radio-marker {{ $claim->tax_id_type == 'ssn' ? 'checked' : '' }}">
                                        {{ $claim->tax_id_type == 'ssn' ? '✓' : '' }}
                                    </div>
                                    SSN
                                </div>
                                <div class="radio-item">
                                    <div class="radio-marker {{ $claim->tax_id_type == 'ein' ? 'checked' : '' }}">
                                        {{ $claim->tax_id_type == 'ein' ? '✓' : '' }}
                                    </div>
                                    EIN
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="billing-col">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">26</div>
                        <div class="section-content">
                            <label class="form-label">PATIENT'S ACCOUNT NO.</label>
                            <div class="form-input">{{ $claim->patient_account_number }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="billing-col">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">27</div>
                        <div class="section-content">
                            <label class="form-label">ACCEPT ASSIGNMENT?</label>
                            <div class="radio-group mt-1">
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->accept_assignment == '1' ? 'checked' : '' }}">
                                        {{ $claim->accept_assignment == '1' ? '✓' : '' }}
                                    </div>
                                    Yes
                                </div>
                                <div class="radio-item">
                                    <div
                                        class="radio-marker {{ $claim->accept_assignment == '0' ? 'checked' : '' }}">
                                        {{ $claim->accept_assignment == '0' ? '✓' : '' }}
                                    </div>
                                    No
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="billing-col">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">28</div>
                        <div class="section-content">
                            <label class="form-label">TOTAL CHARGE</label>
                            <div class="form-input">${{ number_format($claim->total_charges ?? 0, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="billing-col">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">29</div>
                        <div class="section-content">
                            <label class="form-label">AMOUNT PAID</label>
                            <div class="form-input">${{ number_format($claim->amount_paid ?? 0, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="billing-col">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">30</div>
                        <div class="section-content">
                            <label class="form-label">RESERVED FOR NUCC USE</label>
                            <div class="form-input">{{ $claim->nucc_reserved }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Provider Information Sections 31-33 -->
        <div class="provider-section no-break">
            <div class="provider-col">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">31</div>
                        <div class="section-content">
                            <label class="form-label">SIGNATURE OF PHYSICIAN OR SUPPLIER</label>
                            <div class="signature-text">Including Degrees or Credentials</div>
                            <div class="input-group">
                                <div class="form-input">{{ $claim->physician_last_name }}</div>
                                <div class="form-input">{{ $claim->physician_first_name }}</div>
                                <div class="form-input input-small">{{ $claim->physician_middle_initial }}</div>
                            </div>
                            <label class="form-label mt-1">CREDENTIALS</label>
                            <div class="form-input">{{ $claim->physician_credentials }}</div>
                            <label class="form-label mt-1">DATE</label>
                            <div class="form-input">
                                {{ $claim->physician_signature_date ? \Carbon\Carbon::parse($claim->physician_signature_date)->format('m/d/Y') : '' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="provider-col">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">32</div>
                        <div class="section-content">
                            <label class="form-label">SERVICE FACILITY LOCATION INFORMATION</label>
                            <div class="form-input mb-1">{{ $claim->facility_name }}</div>
                            <div class="form-input mb-1">{{ $claim->facility_street }}</div>
                            <div class="input-group">
                                <div class="form-input">{{ $claim->facility_city }}</div>
                                <div class="form-input input-small">{{ $claim->facility_state }}</div>
                                <div class="form-input input-medium">{{ $claim->facility_zip }}</div>
                            </div>
                            <div class="input-group mt-1">
                                <div>
                                    <label class="form-label">32A NPI</label>
                                    <div class="form-input">{{ $claim->facility_npi }}</div>
                                </div>
                                <div>
                                    <label class="form-label">32B OTHER</label>
                                    <div class="form-input">{{ $claim->facility_other_id }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="provider-col">
                <div class="section-box">
                    <div class="section-header">
                        <div class="section-number">33</div>
                        <div class="section-content">
                            <label class="form-label">BILLING PROVIDER INFO & PH #</label>
                            <div class="form-input mb-1">{{ $claim->billing_provider_name }}</div>
                            <div class="form-input mb-1">{{ $claim->billing_provider_street }}</div>
                            <div class="input-group">
                                <div class="form-input">{{ $claim->billing_provider_city }}</div>
                                <div class="form-input input-small">{{ $claim->billing_provider_state }}</div>
                                <div class="form-input input-medium">{{ $claim->billing_provider_zip }}</div>
                            </div>
                            <label class="form-label mt-1">PHONE</label>
                            <div class="form-input">{{ $claim->billing_provider_phone }}</div>
                            <div class="input-group mt-1">
                                <div>
                                    <label class="form-label">33A NPI</label>
                                    <div class="form-input">{{ $claim->billing_provider_npi }}</div>
                                </div>
                                <div>
                                    <label class="form-label">33B OTHER</label>
                                    <div class="form-input">{{ $claim->billing_provider_other_id }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information Section -->
        @if ($claim->remarks || $claim->additional_notes)
            <div class="row no-break">
                <div class="col-12">
                    <div class="section-box">
                        <div class="section-content">
                            <label class="form-label">ADDITIONAL INFORMATION</label>
                            @if ($claim->remarks)
                                <div class="mt-1">
                                    <label class="form-label">Remarks:</label>
                                    <div class="form-input">{{ $claim->remarks }}</div>
                                </div>
                            @endif
                            @if ($claim->additional_notes)
                                <div class="mt-1">
                                    <label class="form-label">Additional Notes:</label>
                                    <div class="form-input">{{ $claim->additional_notes }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Footer -->
        <div class="text-center mt-2">
            <div class="text-small">Generated on {{ now()->format('F d, Y \a\t H:i A') }}</div>
            <div class="text-small">CMS 1500 Claim Form - {{ $claim->claim_number }}</div>
        </div>
    </div>
</body>

</html>
