@extends('layouts.portal.master')
@section('title')
    Billing
@endsection
@section('type')
    Hospital
@endsection
@section('style')
    <style>
        .fc-event {
            border-radius: 30px !important;
            /* Rounded corners */
            padding: 5px 10px;
            /* Add some padding */
            font-size: 14px;
            /* Adjust font size */
            color: white;
            /* Text color */
            border: none;
            /* Remove borders */
        }

        .active {
            background-color: black;
            color: white;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 1,
                'wght' 700,
                'GRAD' 0,
                'opsz' 24
        }


        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 170px;
            /* Default height */
        }

        /* Background image */
        .banner-background {
            object-fit: cover;
            height: 100%;
        }

        /* Text and content styling */
        .banner-content {
            background: transparent;

            height: 100%;
            padding: 30px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
                /* Adjust height for smaller screens */
            }

            .banner-content h4 {
                font-size: 18px;
                /* Adjust font size for smaller screens */
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Billing gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">
                Billing
            </li>
        </ol>
        <h6>/ Billing</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="card ">
            <div class="card-header pb-0 mx-2 mb-0">
                <div class="row align-items-center">
                    <!-- Left Section -->
                    <div class="col-md-6">
                        <h5 class="mb-0">Billing</h5>
                    </div>

                    <!-- Right Section -->
                    <div class="col-md-6">
                        <div class="d-flex gap-2 flex-wrap justify-content-end ">
                            <!-- Dropdown -->
                            <div class="flex-grow-1 flex-md-shrink-0">
                                <select class="form-control" name="choices-sizes" id="choices-sizes">
                                    <option value="Choice 1" selected="">Billing Type</option>
                                    <option value="Choice 2">Manual
                                        Claim 1500</option>
                                    <option value="Choice 3">
                                        Manual Claim UB04</option>
                                    <option value="Choice 4">
                                        Billing Invoice</option>

                                </select>
                            </div>

                            <!-- Button -->

                            <div class="flex-shrink-0">
                                <a href="{{ route('hospital.billing.manual_claim_1500.view') }}"
                                    class="btn bg-dark  text-white">
                                    CMS 1500</a>
                            </div>
                            <div class="flex-shrink-0">
                                <a href="{{ route('hospital.billing.manual_claim_ub04.view') }}" class="btn text-white "
                                    style="background-color: #22C7B8;">
                                    UB - 04</a>
                            </div>
                            <div class="flex-shrink-0">
                                <a href="{{ route('hospital.billing.invoice.view') }}" class="btn btn-info  ">PATIENT
                                    INVOICE</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive p-2">

                <table class="table table-flush" id="products-list">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-dark opacity-9">PATIENT NAME</th>
                            <th class="text-dark opacity-9">DOB</th>
                            <th class="text-dark opacity-9">SERVICE LINES</th>
                            <th class="text-dark opacity-9">BILLED</th>
                            {{-- <th class="text-dark opacity-9">AUTHORIZED CODES</th> --}}
                            <th class="text-dark opacity-9">BILLING TYPE</th>
                            <th class="text-dark opacity-9">STATUS</th>
                            <th class="text-dark opacity-9">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($allClaims as $claim)
                            <tr>
                                <td>
                                    <div class="d-flex py-1">
                                        <div>
                                            @php
                                                $profilePicture = $claim->patient?->user?->profile_picture;
                                                $imagePath = $profilePicture
                                                    ? asset('portal/assets/images/upload/' . $profilePicture)
                                                    : asset('portal/assets/images/user.png');

                                                // Check if the file exists (only for local storage)
                                                if (
                                                    $profilePicture &&
                                                    !filter_var($profilePicture, FILTER_VALIDATE_URL)
                                                ) {
                                                    $filePath = public_path(
                                                        'portal/assets/images/upload/' . $profilePicture,
                                                    );
                                                    if (!file_exists($filePath)) {
                                                        $imagePath = asset('portal/assets/images/user.png');
                                                    }
                                                }
                                            @endphp
                                            <img src="{{ $imagePath }}" class="avatar border-radius-lg me-3 avatar-sm"
                                                alt="profile image">
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0">
                                                @if ($claim['claim_type'] == 'invoice')
                                                    {{ $claim->patient?->user?->first_name ?? 'N/A' }}
                                                    {{ $claim->patient?->user?->last_name ?? 'N/A' }}
                                                @elseif($claim['claim_type'] == 'cms1500')
                                                    {{ $claim->patient?->user?->first_name ?? 'N/A' }}
                                                    {{ $claim->patient?->user?->last_name ?? 'N/A' }}
                                                @else
                                                    {{ $claim->patient?->user?->first_name ?? 'N/A' }}
                                                    {{ $claim->patient?->user?->last_name ?? 'N/A' }}
                                                @endif
                                            </h6>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-sm">
                                    <h6>
                                        @if ($claim['claim_type'] == 'invoice')
                                            {{ $claim->patient->dob ?? 'N/A' }}
                                        @elseif($claim['claim_type'] == 'cms1500')
                                            {{ $claim->patient_birth_date }}
                                        @else
                                            {{ $claim->patient_dob }}
                                        @endif
                                    </h6>
                                </td>
                                <td class="text-sm">
                                    <h6>
                                        @if ($claim['claim_type'] == 'invoice')
                                            {{ $claim->items->count() ?? 0 }}
                                        @elseif($claim['claim_type'] == 'cms1500')
                                            {{ $claim->cpt_code ? count(explode(',', $claim->cpt_code)) : 0 }}
                                        @else
                                            {{ $claim->lineItems->count() ?? 0 }}
                                        @endif
                                    </h6>
                                </td>
                                <td class="text-sm">
                                    <h6>
                                        @if ($claim['claim_type'] == 'invoice')
                                            ${{ number_format($claim->total_due, 2) }}
                                        @elseif($claim['claim_type'] == 'cms1500')
                                            ${{ number_format($claim->total_charges, 2) }}
                                        @else
                                            ${{ number_format($claim->total_charges, 2) }}
                                        @endif
                                    </h6>
                                </td>
                                {{-- <td class="text-sm">
                                    @if ($claim['claim_type'] == 'cms1500')
                                        {{ $claim->cpt_code }}
                                    @elseif($claim['claim_type'] == 'ub04')
                                        {{ $claim->procedure_codes ? substr(json_decode($claim->procedure_codes)[0], 0, 4) : 'N/A' }}
                                    @else
                                        N/A
                                    @endif
                                </td> --}}
                                <td class="text-sm">
                                    <h6>
                                        @if ($claim['claim_type'] == 'invoice')
                                            Billing Invoice
                                        @elseif($claim['claim_type'] == 'cms1500')
                                            Manual Claim 1500
                                        @else
                                            Manual Claim UB04
                                        @endif
                                    </h6>
                                </td>
                                <td>
                                    <span
                                        class="badge badge-{{ $claim->status == 'paid' ? 'success' : 'danger' }} badge-lg w-100">
                                        {{ strtoupper($claim->status ?? 'unpaid') }}
                                    </span>
                                </td>
                                <td class="text-sm">
                                    {{-- @php
                                        $downloadUrl = route('hospital.billing.download', [
                                            'type' => $claim['claim_type'],
                                            'claim' => encrypt_id($claim->id),
                                        ]);
                                    @endphp

                                    <a href="{{ $downloadUrl }}">
                                        <img src="{{ asset('portal/assets/img/download-svgrepo-com.png') }}"
                                            alt="Download" />
                                    </a> --}}

                                    @php
                                        $viewUrl = '';
                                        if ($claim['claim_type'] == 'invoice') {
                                            $viewUrl = route('hospital.billing.invoice.show', [
                                                'claim' => encrypt_id($claim->id),
                                            ]);
                                        } elseif ($claim['claim_type'] == 'cms1500') {
                                            $viewUrl = route('hospital.billing.manual_claim_1500.show', [
                                                'claim' => encrypt_id($claim->id),
                                            ]);
                                        } else {
                                            $viewUrl = route('hospital.billing.manual_claim_ub04.show', [
                                                'claim' => encrypt_id($claim->id),
                                            ]);
                                        }
                                    @endphp
                                    <a href="{{ $viewUrl }}">
                                        <img src="{{ asset('portal/assets/img/view.png') }}" />
                                    </a>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


        </div>
        <div class="modal fade" id="addimport" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Add New EOB</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Patient Name<sup
                                        class="text-danger text-sm">*</sup></label>
                                <select class="form-control" name="choices-sizes" id="choices-sizes"
                                    style="z-index: 100; position:absolute;">
                                    <option value="Choice 1" selected="">Patient ABC</option>
                                    <option value="Choice 2">Patient XYZ</option>

                                </select>
                            </div>
                            <div class="col-md-12 ">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Attachment<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="file" class="form-control" placeholder="Enter Services">
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="modal-footer">

                        <button type="button" class="btn btn-info  ml-auto" data-bs-dismiss="modal">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
