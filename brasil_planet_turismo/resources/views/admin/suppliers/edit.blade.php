@extends('layout.portal.master')
@section('title')
    Suppliers
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Suppliers
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/supplier-grey-icon.png') }}" alt="Suppliers Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark"
                    href="{{ route('admin.suppliers.index') }}">Suppliers</a></li>
        </ol>
        <h6 class="mt-0">Edit Supplier</h6>
    </nav>
@endsection
@section('style')
    <style>
        .tab-link-update {
            background-color: white;
            color: #67748e;
            box-shadow: none;
        }

        .tab-link-update.active {
            background-color: #2e5492 !important;
            color: white !important;
        }

        /* Tab content styling */
        .tab-content {
            min-height: 400px;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        .tab-pane.fade {
            opacity: 0;
            transition: opacity 0.15s linear;
        }

        .tab-pane.fade.active {
            opacity: 1;
        }

        /* Card styling for better visual separation */
        .card {
            border: 1px solid #e3e6f0;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }

        /* Form styling */
        .form-control:focus {
            border-color: #2e5492;
            box-shadow: 0 0 0 0.2rem rgba(46, 84, 146, 0.25);
        }

        .form-select:focus {
            border-color: #2e5492;
            box-shadow: 0 0 0 0.2rem rgba(46, 84, 146, 0.25);
        }

        /* Update button styling */
        .update-supplier-info {
            transition: all 0.3s ease;
        }

        .update-supplier-info:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }



        /* Service Search Dropdown Styling */
        select.service-select {
            display: none !important;
        }

        .service-search-container {
            position: relative;
        }

        .dropdown-select {
            background-color: #fff;
            border-radius: 0.375rem;
            border: 1px solid #d2d6da;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            cursor: pointer;
            font-size: 14px;
            font-weight: normal;
            height: 38px;
            line-height: 20px;
            padding-left: 12px;
            padding-right: 30px;
            position: relative;
            text-align: left !important;
            transition: all 0.2s ease-in-out;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            white-space: nowrap;
            width: 100%;
        }

        .dropdown-select:focus {
            border-color: #2e5492;
            box-shadow: 0 0 0 0.2rem rgba(46, 84, 146, 0.25);
        }

        .dropdown-select:hover {
            background-color: #f8f9fa;
        }

        .dropdown-select:active,
        .dropdown-select.open {
            background-color: #fff !important;
            border-color: #2e5492;
            box-shadow: 0 0 0 0.2rem rgba(46, 84, 146, 0.25);
        }

        /*
                                                                                                                                    .dropdown-select:after {
                                                                                                                                        border-left: 4px solid transparent;
                                                                                                                                        border-right: 4px solid transparent;
                                                                                                                                        border-top: 4px solid #67748e;
                                                                                                                                        content: '';
                                                                                                                                        display: block;
                                                                                                                                        margin-top: -2px;
                                                                                                                                        pointer-events: none;
                                                                                                                                        position: absolute;
                                                                                                                                        right: 10px;
                                                                                                                                        top: 50%;
                                                                                                                                        transition: all 0.125s ease-in-out;
                                                                                                                                    } */

        .dropdown-select.open:after {
            transform: rotate(-180deg);
        }

        .dropdown-select.open .list {
            transform: scale(1);
            opacity: 1;
            pointer-events: auto;
        }

        .dropdown-select .list {
            background-color: #fff;
            border-radius: 0.375rem;
            border: 1px solid #d2d6da;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-top: 4px;
            padding: 3px 0;
            opacity: 0;
            overflow: hidden;
            pointer-events: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 1000;
            max-height: 200px;
            overflow-y: auto;
            transition: all 0.15s cubic-bezier(0.25, 0, 0.25, 1.75), opacity 0.1s linear;
            transform: scale(0.75);
            transform-origin: 50% 0;
        }

        .dropdown-select .dd-search {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0.5rem;
        }

        .dropdown-select .dd-searchbox {
            width: 90%;
            padding: 0.5rem;
            border: 1px solid #d2d6da;
            border-radius: 0.375rem;
            outline: none;
            font-size: 14px;
            background-color: #f8f9fa;
        }

        .dropdown-select .dd-searchbox:focus {
            border-color: #2e5492;
            box-shadow: 0 0 0 0.2rem rgba(46, 84, 146, 0.25);
        }

        .dropdown-select .list ul {
            padding: 0;
            margin: 0;
        }

        .dropdown-select .option {
            cursor: pointer;
            font-weight: 400;
            line-height: 36px;
            padding: 0 12px;
            text-align: left;
            transition: all 0.2s;
            list-style: none;
        }

        .dropdown-select .option:hover,
        .dropdown-select .option:focus {
            background-color: #f8f9fa !important;
        }

        .dropdown-select .option.selected {
            font-weight: 600;
            color: #2e5492;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div id="supplier-tab-wrapper" role="tablist"
            style="background-color: white; padding: 16px; border-radius: 8px; display: inline;">
            <button data-tab="edit-supplier"
                class="btn btn-sm mb-0 text-capitalize tab-link-update {{ request('tab') == 'edit-supplier' || !request('tab') ? 'active' : '' }}"
                id="supplier-tab" data-bs-toggle="tab" data-bs-target="#supplier" type="button" role="tab"
                aria-selected="{{ request('tab') == 'edit-supplier' || !request('tab') ? 'true' : 'false' }}">
                Edit Supplier
            </button>
        </div>


        <div class="tab-content" id="suppliersContent">
            <!-- Edit Supplier Tab Content -->
            <div class="tab-pane fade {{ request('tab') == 'edit-supplier' || !request('tab') ? 'show active' : '' }}"
                id="supplier" role="tabpanel" aria-labelledby="supplier-tab">

                <!-- Child tabs for Edit Supplier -->
                <div id="edit-supplier-child-tabs" role="tablist"
                    style="background-color: #f8f9fa; padding: 12px; border-radius: 8px; display: inline-block; margin-top: 10px;">
                    <button data-child-tab="general" data-tab="edit-supplier"
                        class="btn btn-sm mb-0 text-capitalize tab-link-update active" id="general-tab" type="button">
                        General
                    </button>
                    <button data-child-tab="services" data-tab="edit-supplier"
                        class="btn btn-sm mb-0 text-capitalize tab-link-update" id="services-tab" type="button">
                        Services
                    </button>
                </div>

                <!-- Child tab content for Edit Supplier -->
                <form id="editSupplier-form">
                    @csrf
                    <div class="tab-content" id="editSupplierContent">
                        <!-- General Child Tab -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5 class="mb-0 text-center">Edit Supplier</h5>
                                </div>
                                <div class="card-body pt-0">
                                    <div style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px; ">
                                        <h6>Edit Supplier</h6>
                                        <h6 class="mb-2">Supplier Status</h6>
                                        <div class="d-flex gap-5 align-items-center flex-wrap">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="status" id="active"
                                                    value="Active" {{ $user->status == 'Active' ? 'checked' : '' }} />
                                                <label class="form-check-label" for="active">Active</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="status" id="inactive"
                                                    value="In-active" {{ $user->status == 'In-active' ? 'checked' : '' }} />
                                                <label class="form-check-label" for="inactive">Deactivated</label>
                                            </div>
                                        </div>
                                        <div class="container-fluid p-0">
                                            <div class="row">
                                                <div class="col-6">
                                                    <label>Enter Supplier Type</label>
                                                    <input type="text" name="supplier_type" class="form-control"
                                                        placeholder="Enter Supplier Type"
                                                        value="{{ $user->supplier->supplier_type ?? '' }}" />
                                                </div>

                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <h6 class="mb-2">Choose Payment Method</h6>
                                                    <div class="d-flex gap-5 align-items-center flex-wrap">
                                                        @foreach ($payment_methods as $payment)
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="payment_method_id"
                                                                    id="payment_method_{{ $payment->name }}"
                                                                    value="{{ Crypt::encrypt($payment->id) }}"
                                                                    {{ $user->supplier->payment_method_id == $payment->id ? 'checked' : '' }} />
                                                                <label class="form-check-label"
                                                                    for="payment_method_{{ $payment->name }}"> Payment in
                                                                    {{ $payment->name }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label class="form-label mb-2">Payment Type <span
                                                            class="text-danger">*</span></label>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="supplier_payment_type" id="supplier_advance"
                                                            value="advance"
                                                            {{ $user->supplier->supplier_pay_in_advance ? 'checked' : '' }} />
                                                        <label class="form-check-label" for="supplier_advance">
                                                            Advance
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="supplier_payment_type" id="supplier_invoice"
                                                            value="invoice"
                                                            {{ !$user->supplier->supplier_pay_in_advance ? 'checked' : '' }} />
                                                        <label class="form-check-label" for="supplier_invoice">
                                                            Invoice
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <h6 class="mb-2">Supplier Details</h6>
                                            <div class="row mt-3">
                                                <div class="col-12 col-md-6">
                                                    <label>Name</label>
                                                    <input type="text" name="name" class="form-control"
                                                        placeholder="Name" value="{{ $user->name ?? '' }}" />
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label>Email</label>
                                                    <input type="text" name="email" class="form-control"
                                                        placeholder="Email" value="{{ $user->email ?? '' }}" />
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label>Contact Emails <small class="text-muted">(Optional - Comma
                                                            separated for multiple emails)</small></label>
                                                    <textarea name="contact_emails" class="form-control" placeholder="contact1@example.com, contact2@example.com"
                                                        rows="2">{{ $user->contact_emails ?? '' }}</textarea>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-12 col-md-6">
                                                    <label>Contact no</label>
                                                    <input type="text" name="contact_no" class="form-control"
                                                        placeholder="Contact no" value="{{ $user->contact_no ?? '' }}" />
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label>Description</label>
                                                    <input type="text" name="description" class="form-control"
                                                        placeholder="Description"
                                                        value="{{ $user->supplier->description ?? '' }}" />
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12">
                                                    <label>Address</label>
                                                    <input type="text" name="address" class="form-control"
                                                        placeholder="Address"
                                                        value="{{ $user->supplier->address ?? '' }}" />
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-12 col-md-4">
                                                    <label>Country <span class="text-danger">*</span></label>
                                                    <select id="country" name="country_id" class="form-select"
                                                        required>
                                                        <option value="">Select Country</option>
                                                        @foreach ($countries as $country)
                                                            <option value="{{ Crypt::encrypt($country->id) }}"
                                                                {{ $user->supplier->country_id == $country->id ? 'selected' : '' }}>
                                                                {{ $country->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-4" id="state-field" style="display: none;">
                                                    <label>State <span class="text-danger">*</span></label>
                                                    <select id="state" name="state_id" class="form-select">
                                                        <option value="">Select State</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label>City <span class="text-danger">*</span></label>
                                                    <select id="city_id" name="city_id" class="form-control" disabled>
                                                        <option value="">Select a city</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-12 col-md-4">
                                                    <label>Zip Code <span class="text-danger">*</span></label>
                                                    <input type="text" name="zip_code" class="form-control"
                                                        placeholder="Zip Code"
                                                        value="{{ $user->supplier->zip_code ?? '' }}" />
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <h6 class="mb-2">Allow Access</h6>
                                                    <div class="d-flex gap-5 align-items-center flex-wrap">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="allow_access" id="allow_access_yes" value="Yes"
                                                                {{ $user->supplier->allow_access == 'Yes' ? 'checked' : '' }} />
                                                            <label class="form-check-label" for="allow_access_yes">
                                                                Yes
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="allow_access" id="allow_access_no" value="No"
                                                                {{ $user->supplier->allow_access == 'No' ? 'checked' : '' }} />
                                                            <label class="form-check-label" for="allow_access_no"> No
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <h6 class="mt-4">Employee Details</h6>
                                            <div id="dynamic-employee-rows">
                                                @if ($user->staffMembers && count($user->staffMembers) > 0)
                                                    @foreach ($user->staffMembers as $index => $employee)
                                                        <div class="row dynamic-employee-row">
                                                            <div class="col-12 col-md-6">
                                                                <label>Name</label>
                                                                <input type="text" name="employee_name[]"
                                                                    class="form-control" placeholder="Employee Name"
                                                                    value="{{ $employee->name }}" />
                                                            </div>
                                                            <div class="col-12 col-md-5">
                                                                <label>Email</label>
                                                                <input type="email" name="employee_email[]"
                                                                    class="form-control" placeholder="Employee Email"
                                                                    value="{{ $employee->email }}" />
                                                            </div>
                                                            <div class="col-12 col-md-1">
                                                                <div class="d-flex align-items-center gap-3"
                                                                    style="margin-top: 38px;">
                                                                    @if ($index === 0)
                                                                        <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}"
                                                                            alt=""
                                                                            class="cursor-pointer employee-add-icon" />
                                                                    @endif
                                                                    <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                                                        alt=""
                                                                        class="cursor-pointer employee-remove-icon {{ count($user->staffMembers) <= 1 ? 'd-none' : '' }}" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="row dynamic-employee-row">
                                                        <div class="col-12 col-md-6">
                                                            <label>Name</label>
                                                            <input type="text" name="employee_name[]"
                                                                class="form-control" placeholder="Employee Name" />
                                                        </div>
                                                        <div class="col-12 col-md-5">
                                                            <label>Email</label>
                                                            <input type="email" name="employee_email[]"
                                                                class="form-control" placeholder="Employee Email" />
                                                        </div>
                                                        <div class="col-12 col-md-1">
                                                            <div class="d-flex align-items-center gap-3"
                                                                style="margin-top: 38px;">
                                                                <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}"
                                                                    alt=""
                                                                    class="cursor-pointer employee-add-icon" />
                                                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                                                    alt=""
                                                                    class="cursor-pointer employee-remove-icon d-none" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>


                                            @if (!isset($user))
                                                <h6 class="mt-4">Add Employees Details</h6>
                                                <div id="dynamic-rows">
                                                    <div class="row dynamic-row">
                                                        <div class="col-12 col-md-6">
                                                            <label>Name</label>
                                                            <input type="text" class="form-control"
                                                                placeholder="Name" />
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label>Password</label>
                                                            <input type="password" name="password" class="form-control"
                                                                placeholder="Password" />
                                                        </div>
                                                        {{-- <div class="col-12 col-md-1 d-flex align-items-center" style="margin-top: 24px">
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}" alt="" class="cursor-pointer add-icon" />
                                                    <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" alt="" class="cursor-pointer subtract-icon" />
                                                </div>
                                            </div> --}}
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>


                                </div>

                            </div>
                        </div>
                        <div class="tab-pane fade" id="services" role="tabpanel" aria-labelledby="services-tab">
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5 class="mb-0 text-center">Manage Supplier Services</h5>
                                </div>
                                <div class="card-body pt-0">
                                    <div style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px;">
                                        <h6 class="mb-3">Service Assignment</h6>
                                        <div class="dynamic-services-details">
                                            @if (count($user->supplier?->serviceInfo ?? []) > 0)
                                                @foreach ($user->supplier?->serviceInfo ?? [] as $service_info)
                                                    @php
                                                        $service_id = $service_info->service_id ?? '';
                                                        $start_time = $service_info->start_time ?? '';
                                                        $end_time = $service_info->end_time ?? '';
                                                        $price = $service_info->price ?? '';
                                                    @endphp
                                                    <div class="row dynamic-service-row mt-3">
                                                        <div class="col-5 col-md-5">
                                                            <label>Service</label>
                                                            <div class="service-search-container">
                                                                <select name="service[]"
                                                                    class="form-select service-select">
                                                                    <option value="">Select Service</option>
                                                                    @foreach ($services as $service)
                                                                        <option value="{{ Crypt::encrypt($service->id) }}"
                                                                            {{ $service->id === $service_id ? 'selected' : '' }}
                                                                            data-service-name="{{ $service->service_name }}"
                                                                            data-internal-id="{{ $service->internal_id ?? 'N/A' }}"
                                                                            data-display-text="{{ $service->service_name }}@if ($service->internal_id) (ID: {{ $service->internal_id }}) @endif">
                                                                            {{ $service->service_name }}
                                                                            @if ($service->internal_id)
                                                                                (ID: {{ $service->internal_id }})
                                                                            @endif
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-2 col-md-2">
                                                            <label>Start Time</label>
                                                            <input type="date" name="start_time[]"
                                                                value="{{ $start_time }}" class="form-control" />
                                                        </div>
                                                        <div class="col-2 col-md-2">
                                                            <label>End Time</label>
                                                            <input type="date" name="end_time[]"
                                                                value="{{ $end_time }}" class="form-control" />
                                                        </div>
                                                        <div class="col-2 col-md-2">
                                                            <label>Price</label>
                                                            <input type="number" name="price[]"
                                                                value="{{ $price }}" class="form-control"
                                                                placeholder="Price" />
                                                        </div>
                                                        <div class="col-1 col-md-1">
                                                            <div class="d-flex align-items-center gap-3"
                                                                style=" margin-top: 38px !important;">
                                                                <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}"
                                                                    alt=""
                                                                    class="cursor-pointer service-added-icon" />
                                                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                                                    alt=""
                                                                    class="d-none cursor-pointer service-remove-icon" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div
                                                    class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                                    <h6 class="mt-4">Add Services Details</h6>
                                                </div>
                                                <div class="dynamic-services-details">
                                                    <div class="row dynamic-service-row mt-3">
                                                        <div class="col-5 col-md-5">
                                                            <label>Service</label>
                                                            <div class="service-search-container">
                                                                <select name="service[]"
                                                                    class="form-select service-select">
                                                                    <option value="">Select Service</option>
                                                                    @foreach ($services as $service)
                                                                        <option value="{{ Crypt::encrypt($service->id) }}"
                                                                            data-service-name="{{ $service->service_name }}"
                                                                            data-internal-id="{{ $service->internal_id ?? 'N/A' }}"
                                                                            data-display-text="{{ $service->service_name }}@if ($service->internal_id) (ID: {{ $service->internal_id }}) @endif">
                                                                            {{ $service->service_name }}
                                                                            @if ($service->internal_id)
                                                                                (ID: {{ $service->internal_id }})
                                                                            @endif
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-2 col-md-2">
                                                            <label>Start Time</label>
                                                            <input type="date" name="start_time[]"
                                                                class="form-control" />
                                                        </div>
                                                        <div class="col-2 col-md-2">
                                                            <label>End Time</label>
                                                            <input type="date" name="end_time[]"
                                                                class="form-control" />
                                                        </div>
                                                        <div class="col-2 col-md-2">
                                                            <label>Price</label>
                                                            <input type="number" name="price[]" class="form-control"
                                                                placeholder="Price" />
                                                        </div>
                                                        <div class="col-1 col-md-1">
                                                            <div class="d-flex align-items-center gap-3"
                                                                style=" margin-top: 38px !important;">
                                                                <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}"
                                                                    alt=""
                                                                    class="cursor-pointer service-added-icon" />
                                                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                                                    alt=""
                                                                    class="d-none cursor-pointer service-remove-icon" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <button class="btn update-supplier-info" type="button"
                                style="background-color: #004d73; color: white"
                                data-action-url="{{ route('admin.suppliers.update', Crypt::encrypt($user->id)) }}">
                                <span>Update</span>
                                <div id="udpateSupplier-loader"
                                    class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                    style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </button>
                        </div>
                </form>
            </div>
        </div>
    @endsection

    @section('script')
        <script>
            // Initialize location fields based on existing data
            const selectedCountryId = $('#country').val();
            const selectedStateRawId = '{{ $user->supplier && $user->supplier->state_id ? $user->supplier->state_id : '' }}';
            const selectedCityRawId = '{{ $user->supplier && $user->supplier->city_id ? $user->supplier->city_id : '' }}';
            const selectedStateId =
                '{{ $user->supplier && $user->supplier->state_id ? Crypt::encrypt($user->supplier->state_id) : '' }}';
            const selectedCityId =
                '{{ $user->supplier && $user->supplier->city_id ? Crypt::encrypt($user->supplier->city_id) : '' }}';

            // Wait for DOM to be ready, then initialize
            $(document).ready(function() {
                // Small delay to ensure all elements are rendered
                setTimeout(function() {
                    if (selectedCountryId) {
                        // Get the selected country name
                        const selectedCountryName = $('#country option:selected').text().trim();
                        console.log('Initial country name:', selectedCountryName);
                        console.log('Selected country ID:', selectedCountryId);
                        console.log('Selected state ID:', selectedStateId);
                        console.log('Selected city ID:', selectedCityId);

                        // Check if it's Brazil
                        if (selectedCountryName === 'Brazil') {
                            console.log('Initializing Brazil - showing state field');
                            // Show state field for Brazil
                            $('#state-field').show();
                            $('#state').prop('required', true);

                            // Load states and set selected state
                            loadStatesByCountry(selectedCountryId, selectedStateId, selectedStateRawId);
                        } else {
                            console.log('Initializing non-Brazil - hiding state field');
                            // Hide state field for other countries
                            $('#state-field').hide();
                            $('#state').prop('required', false);

                            // Load cities directly
                            loadCitiesByCountry(selectedCountryId, selectedCityId, selectedCityRawId);
                        }
                    }
                }, 100); // 100ms delay
            });

            // Dynamic location logic
            $('#country').on('change', function() {
                const countryId = $(this).val();
                const stateField = $('#state-field');
                const stateSelect = $('#state');
                const citySelect = $('#city_id');

                // Reset state and city
                stateSelect.empty().append('<option value="">Select State</option>');
                citySelect.empty().append('<option value="">Select a city</option>').prop('disabled', true);

                if (countryId) {
                    // Get the selected country name
                    const selectedCountryName = $('#country option:selected').text().trim();
                    console.log('Selected country name:', selectedCountryName);

                    if (selectedCountryName === 'Brazil') {
                        console.log('Showing state field for Brazil');
                        // Show state field for Brazil
                        stateField.show();
                        stateSelect.prop('required', true);

                        // Load states for Brazil
                        loadStatesByCountry(countryId);
                    } else {
                        console.log('Hiding state field for non-Brazil country');
                        // Hide state field for other countries
                        stateField.hide();
                        stateSelect.prop('required', false);

                        // Load cities directly for non-Brazil countries
                        loadCitiesByCountry(countryId);
                    }
                } else {
                    stateField.hide();
                    stateSelect.prop('required', false);
                }
            });

            $('#state').on('change', function() {
                const stateId = $(this).val();
                if (stateId) {
                    loadCitiesByState(stateId);
                } else {
                    $('#city_id').empty().append('<option value="">Select a city</option>').prop('disabled', true);
                }
            });

            // Helper functions
            function loadStatesByCountry(countryId, selectedStateId = null, selectedStateRawId = null) {
                $.ajax({
                    url: @json(route('get.data')),
                    method: 'GET',
                    data: {
                        country_id: countryId,
                        get_states: true
                    },
                    success: function(response) {
                        const stateSelect = $('#state');
                        stateSelect.empty().append('<option value="">Select State</option>');

                        if (response.states && response.states.length > 0) {
                            response.states.forEach(function(state) {
                                console.log('Comparing raw IDs:', state.raw_id == selectedStateRawId,
                                    " state.raw_id:", state.raw_id, "selectedStateRawId:",
                                    selectedStateRawId);
                                const isSelected = selectedStateId && state.raw_id == selectedStateRawId;
                                stateSelect.append(
                                    `<option value="${state.id}" ${isSelected ? 'selected' : ''}>${state.name}</option>`
                                );
                            });

                            // If we have a selected state, load its cities
                            if (selectedStateId) {
                                loadCitiesByState(selectedStateId, selectedCityId, selectedCityRawId);
                            }
                        }
                    },
                    error: function() {
                        console.error('Failed to load states');
                    }
                });
            }

            function loadCitiesByCountry(countryId, selectedCityId = null, selectedCityRawId = null) {
                $.ajax({
                    url: @json(route('get.data')),
                    method: 'GET',
                    data: {
                        country_id: countryId
                    },
                    success: function(response) {
                        const citySelect = $('#city_id');
                        citySelect.empty().append('<option value="">Select a city</option>');

                        if (response.cities && response.cities.length > 0) {
                            response.cities.forEach(function(city) {
                                console.log('Comparing raw IDs:', city.raw_id == selectedCityRawId,
                                    " city.raw_id:", city.raw_id, "selectedCityRawId:",
                                    selectedCityRawId);
                                const isSelected = selectedCityId && city.raw_id == selectedCityRawId;
                                citySelect.append(
                                    `<option value="${city.id}" ${isSelected ? 'selected' : ''}>${city.name}</option>`
                                );
                            });
                            citySelect.prop('disabled', false);
                        }
                    },
                    error: function() {
                        console.error('Failed to load cities');
                    }
                });
            }

            function loadCitiesByState(stateId, selectedCityId = null, selectedCityRawId = null) {

                $.ajax({
                    url: @json(route('get.data')),
                    method: 'GET',
                    data: {
                        state_id: stateId
                    },
                    success: function(response) {
                        const citySelect = $('#city_id');
                        citySelect.empty().append('<option value="">Select a city</option>');

                        if (response.cities && response.cities.length > 0) {
                            response.cities.forEach(function(city) {
                                const isSelected = selectedCityId && city.raw_id == selectedCityRawId;
                                citySelect.append(
                                    `<option value="${city.id}" ${isSelected ? 'selected' : ''}>${city.name}</option>`
                                );
                            });
                            citySelect.prop('disabled', false);
                        }
                    },
                    error: function() {
                        console.error('Failed to load cities');
                    }
                });
            }

            $('#editSupplier-form').validate({
                rules: {
                    status: {
                        required: true
                    },
                    supplier_type: {
                        required: true
                    },
                    payment_method_id: {
                        required: true
                    },
                    name: {
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    contact_no: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15
                    },
                    /*description: {
                        required: true,
                    },*/
                    state_id: {
                        required: true
                    },
                    city_id: {
                        required: true
                    },
                    zip_code: {
                        required: true
                    },
                    address: {
                        required: true
                    },
                    allow_access: {
                        required: true
                    },
                    password: {
                        required: false,
                        minlength: 6
                    },
                    'employee_name[]': {
                        required: false,
                        maxlength: 255
                    },
                    'employee_email[]': {
                        required: false,
                        email: true
                    },
                },
                messages: {
                    status: {
                        required: "Supplier status is required"
                    },
                    supplier_type: {
                        required: "Supplier type is required"
                    },
                    payment_method_id: {
                        required: "Please select a payment method"
                    },
                    name: {
                        required: "Name is required"
                    },
                    email: {
                        required: "Email is required",
                        email: "Please enter a valid email address"
                    },
                    contact_no: {
                        required: "Contact number is required",
                        digits: "Only numeric values are allowed",
                        minlength: "Contact number must be at least 10 digits",
                        maxlength: "Contact number must not exceed 15 digits"
                    },
                    /*description: {
                        required: "Description is required",
                    },*/
                    country_id: {
                        required: "Country is required"
                    },
                    state_id: {
                        required: "State is required"
                    },
                    city_id: {
                        required: "City is required"
                    },
                    zip_code: {
                        required: "Zip code is required"
                    },
                    address: {
                        required: "Address is required"
                    },
                    allow_access: {
                        required: "Please specify if access is allowed"
                    },
                    password: {
                        required: "Password is optional",
                        minlength: "Password must be at least 6 characters long"
                    },
                    'employee_name[]': {
                        required: "Employee name is optional",
                        maxlength: "Employee name must not exceed 255 characters"
                    },
                    'employee_email[]': {
                        required: "Employee email is optional",
                        email: "Please enter a valid email address"
                    },
                },
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.parent('.input-group').length) {
                        error.insertAfter(element.parent());
                    } else {
                        error.insertAfter(element);
                    }
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });

            $(document).on('click', '.update-supplier-info', function(e) {
                if ($('#editSupplier-form').valid()) {
                    let actionType = 'put';
                    let loaderId = 'udpateSupplier-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let processData = $('#editSupplier-form').serialize();

                    saveInfo(actionURL, actionType, processData, loaderId);
                }
            });
        </script>

        <script>
            $(document).ready(function() {
                // Function to update employee button visibility
                function updateEmployeeButtonVisibility() {
                    const totalRows = $('.dynamic-employee-row').length;

                    // Show/hide subtract buttons based on total rows
                    $('.employee-remove-icon').each(function() {
                        if (totalRows <= 1) {
                            $(this).addClass('d-none');
                        } else {
                            $(this).removeClass('d-none');
                        }
                    });

                    // Show add button only on the first row
                    $('.employee-add-icon').addClass('d-none');
                    $('.dynamic-employee-row').first().find('.employee-add-icon').removeClass('d-none');
                }

                // Initialize employee button visibility
                updateEmployeeButtonVisibility();

                // Initialize service button states
                function initializeServiceButtons() {
                    const serviceRows = $('.dynamic-services-details .dynamic-service-row');
                    serviceRows.each(function(index) {
                        const isFirst = index === 0;
                        const isLast = index === serviceRows.length - 1;
                        
                        // Show add button only on the last row
                        if (isLast) {
                            $(this).find('.service-added-icon').removeClass('d-none');
                        } else {
                            $(this).find('.service-added-icon').addClass('d-none');
                        }
                        
                        // Show remove button on all rows except the first
                        if (isFirst) {
                            $(this).find('.service-remove-icon').addClass('d-none');
                        } else {
                            $(this).find('.service-remove-icon').removeClass('d-none');
                        }
                    });
                }
                
                // Flag to prevent duplicate event binding
                let serviceEventBound = false;
                
                // Initialize on page load
                initializeServiceButtons();
                

                // Global flag to prevent duplicate execution
                window.serviceAddInProgress = false;
                
                // Click handler for adding new service row - with comprehensive duplicate prevention
                if (!serviceEventBound) {
                    // Remove ALL existing event handlers first
                    $(document).off('click', '.service-added-icon');
                    $(document).off('click.serviceAdd', '.service-added-icon');
                    
                    
                    $(document).on('click.serviceAdd', '.service-added-icon', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        // Global check to prevent duplicate execution
                        if (window.serviceAddInProgress) {
                            return false;
                        }
                        
                        // Prevent multiple rapid clicks
                        if ($(this).hasClass('processing')) {
                            return false;
                        }
                        
                        // Set global flag
                        window.serviceAddInProgress = true;
                        $(this).addClass('processing');
                        
                        // Add a small delay to prevent double execution
                        setTimeout(() => {
                            const lastRow = $('.dynamic-services-details .dynamic-service-row').last();
                            const newRow = lastRow.clone();

                            // Clear all inputs and selects
                            newRow.find('input[type="text"], input[type="date"], input[type="number"]').val('');
                            newRow.find('select').prop('selectedIndex', 0);
                            
                            // Reset any custom dropdowns
                            newRow.find('.dropdown-select').remove();
                            
                            // Force clear all option selections
                            newRow.find('option').prop('selected', false);
                            newRow.find('select option:first').prop('selected', true);

                            // Get the HTML content and manually clear the values in the HTML string
                            let rowHTML = newRow[0].outerHTML;
                            
                            // Manually clear values in the HTML string
                            rowHTML = rowHTML.replace(/value="[^"]*"/g, 'value=""');
                            rowHTML = rowHTML.replace(/selected="selected"/g, '');
                            rowHTML = rowHTML.replace(/selected/g, '');
                            
                            const container = document.querySelector('.dynamic-services-details');
                            container.insertAdjacentHTML('beforeend', rowHTML);
                            
                            // Reinitialize button states and dropdowns
                            initializeServiceButtons();
                            setTimeout(function() {
                                create_custom_dropdowns();
                                $('.service-added-icon').removeClass('processing');
                                // Clear global flag
                                window.serviceAddInProgress = false;
                            }, 100);
                        }, 100);
                    });
                    serviceEventBound = true;
                }

                $(document).on('click', '.service-remove-icon', function() {
                    const totalRows = $('.dynamic-services-details .dynamic-service-row').length;
                    if (totalRows > 1) {
                        $(this).closest('.dynamic-service-row').remove();
                        
                        // Reinitialize button states after removal
                        initializeServiceButtons();
                    }
                });

                // Click handler for adding new employee row
                $(document).on('click', '.employee-add-icon', function() {
                    const lastRow = $('.dynamic-employee-row').last();
                    const newRow = lastRow.clone();

                    // Clear inputs
                    newRow.find('input').val('');
                    newRow.find('.employee-add-icon').addClass('d-none');
                    newRow.find('.employee-remove-icon').removeClass('d-none');

                    $('#dynamic-employee-rows').append(newRow);

                    // Update button visibility
                    updateEmployeeButtonVisibility();
                });

                $(document).on('click', '.employee-remove-icon', function() {
                    const totalRows = $('.dynamic-employee-row').length;
                    if (totalRows > 1) {
                        $(this).closest('.dynamic-employee-row').remove();
                        // Update button visibility after removal
                        updateEmployeeButtonVisibility();
                    }
                });


                // Child tab functionality for edit page (without URL changes)
                $('[data-child-tab]').on('click', function(e) {
                    e.preventDefault();
                    const childTab = $(this).data('child-tab');

                    // Remove active class from all child tabs
                    $('[data-child-tab]').removeClass('active');
                    // Add active class to clicked tab
                    $(this).addClass('active');

                    // Hide all child tab content with fade effect
                    $('#editSupplierContent .tab-pane').removeClass('show active fade');

                    // Show selected child tab content with fade effect
                    $('#' + childTab).addClass('show active fade');

                    // Force reflow to ensure proper display
                    $('#' + childTab)[0].offsetHeight;
                });

                // Parent tab functionality for edit page - let Bootstrap handle it, just manage child tabs
                $('.tab-link-update').on('click', function() {
                    const tab = $(this).data('tab');

                    if (tab === 'edit-supplier') {
                        $('#edit-supplier-child-tabs').show();
                    } else {
                        $('#edit-supplier-child-tabs').hide();
                    }
                });

                // Initialize child tab visibility for edit page
                if ($('#supplier-tab').hasClass('active')) {
                    $('#edit-supplier-child-tabs').show();
                } else {
                    $('#edit-supplier-child-tabs').hide();
                }

                // Handle form validation errors - switch to appropriate tab
                function checkForErrorsAndSwitchTab() {
                    // Check for errors in General tab fields
                    const generalFields = ['status', 'supplier_type', 'payment_method_id', 'name', 'email',
                        'contact_no', 'state_id', 'city_id', 'zip_code', 'address', 'allow_access'
                    ];
                    let hasGeneralErrors = false;

                    generalFields.forEach(function(field) {
                        if ($('#general input[name="' + field + '"], #general select[name="' + field + '"]')
                            .hasClass('is-invalid')) {
                            hasGeneralErrors = true;
                        }
                    });

                    // Check for errors in Services tab fields
                    const serviceFields = ['service[]', 'start_time[]', 'end_time[]', 'price[]'];
                    let hasServiceErrors = false;

                    serviceFields.forEach(function(field) {
                        if ($('#services input[name="' + field + '"], #services select[name="' + field + '"]')
                            .hasClass('is-invalid')) {
                            hasServiceErrors = true;
                        }
                    });

                    // Switch to appropriate tab based on errors
                    if (hasServiceErrors && !hasGeneralErrors) {
                        // Switch to Services tab
                        $('[data-child-tab="services"]').click();
                    } else if (hasGeneralErrors && !hasServiceErrors) {
                        // Switch to General tab
                        $('[data-child-tab="general"]').click();
                    }
                }

                // Check for errors after form validation
                $(document).on('click', '.update-supplier-info', function(e) {
                    // Small delay to allow validation to complete
                    setTimeout(function() {
                        checkForErrorsAndSwitchTab();
                    }, 100);
                });
            });
        </script>

        <script>
            // new changes for searchable dropdown
            $(document).ready(function() {
                create_custom_dropdowns();
            });

            // Create custom dropdowns for service fields
            function create_custom_dropdowns() {
                $('.service-select').each(function(i, select) {
                    if (!$(this).next().hasClass('dropdown-select')) {
                        $(this).after(
                            '<div class="dropdown-select wide form-select" tabindex="0"><span class="current"></span><div class="list"><ul></ul></div></div>'
                        );
                        var dropdown = $(this).next();
                        var options = $(select).find('option');
                        var selected = $(this).find('option:selected');
                        dropdown.find('.current').html(selected.data('display-text') || selected.text());

                        // Sort options alphabetically, excluding the placeholder
                        var sortedOptions = options.slice(1).toArray().sort(function(a, b) {
                            return $(a).text().localeCompare($(b).text());
                        });

                        // Add placeholder option first
                        if (options.eq(0).val() === '') {
                            dropdown.find('ul').append('<li class="option ' + (options.eq(0).is(':selected') ?
                                'selected' : '') + '" data-value="" data-display-text="">Select Service</li>');
                        }

                        // Add sorted options
                        sortedOptions.forEach(function(o) {
                            var display = $(o).data('display-text') || $(o).text();
                            dropdown.find('ul').append('<li class="option ' + ($(o).is(':selected') ?
                                    'selected' : '') + '" data-value="' + $(o).val() +
                                '" data-display-text="' + display + '">' + display + '</li>');
                        });

                        // Add search box
                        dropdown.find('ul').before(
                            '<div class="dd-search"><input class="dd-searchbox" autocomplete="off" type="text" placeholder="Search services..."></div>'
                        );
                    }
                });
            }

            // Filter function for search
            function filter(dropdown, input) {
                var valThis = input.val().toLowerCase().trim();
                dropdown.find('ul > li').each(function() {
                    var text = $(this).text().toLowerCase();
                    $(this).toggle(text.indexOf(valThis) > -1);
                });
            }

            // Event listeners

            // Open/close dropdown
            $(document).on('click', '.dropdown-select', function(event) {
                if ($(event.target).hasClass('dd-searchbox')) {
                    return;
                }
                $('.dropdown-select').not($(this)).removeClass('open');
                $(this).toggleClass('open');
                if ($(this).hasClass('open')) {
                    $(this).find('.option').attr('tabindex', 0);
                    $(this).find('.selected').focus();
                    $(this).find('.dd-searchbox').focus();
                } else {
                    $(this).find('.option').removeAttr('tabindex');
                    $(this).focus();
                }
            });

            // Close when clicking outside
            $(document).on('click', function(event) {
                if ($(event.target).closest('.dropdown-select').length === 0) {
                    $('.dropdown-select').removeClass('open');
                    $('.dropdown-select .option').removeAttr('tabindex');
                }
            });

            // Search input
            $(document).on('input', '.dd-searchbox', function() {
                var dropdown = $(this).closest('.dropdown-select');
                filter(dropdown, $(this));
            });

            // Option click
            $(document).on('click', '.dropdown-select .option', function(event) {
                var dropdown = $(this).closest('.dropdown-select');
                dropdown.find('.list .selected').removeClass('selected');
                $(this).addClass('selected');
                var text = $(this).data('display-text') || $(this).text();
                dropdown.find('.current').text(text);
                dropdown.prev('.service-select').val($(this).data('value')).trigger('change');
                dropdown.removeClass('open');
            });

            // Keyboard events
            $(document).on('keydown', '.dropdown-select', function(event) {
                var dropdown = $(this);
                var focused_option = $(dropdown.find('.list .option:focus')[0] || dropdown.find(
                    '.list .option.selected')[0]);

                if (event.keyCode == 13) { // Enter
                    if (dropdown.hasClass('open')) {
                        focused_option.trigger('click');
                    } else {
                        dropdown.trigger('click');
                    }
                    return false;
                } else if (event.keyCode == 40) { // Down
                    if (!dropdown.hasClass('open')) {
                        dropdown.trigger('click');
                    } else {
                        focused_option.nextAll(':visible').first().focus();
                    }
                    return false;
                } else if (event.keyCode == 38) { // Up
                    if (!dropdown.hasClass('open')) {
                        dropdown.trigger('click');
                    } else {
                        focused_option.prevAll(':visible').first().focus();
                    }
                    return false;
                } else if (event.keyCode == 27) { // Esc
                    if (dropdown.hasClass('open')) {
                        dropdown.trigger('click');
                    }
                    return false;
                }
            });

            // Note: Service add functionality is handled above in the main event handler
        </script>
    @endsection
