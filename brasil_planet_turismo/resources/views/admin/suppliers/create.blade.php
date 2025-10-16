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
        <h6 class="mt-0">Suppliers</h6>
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

        /* Service Agenda Dropdown Styling */
        .dropdown-menu .agenda-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-menu .form-check:hover {
            background-color: #f8f9fa;
        }


        .dropdown-menu .form-check-input:checked {
            background-color: #2e5492;
            border-color: #2e5492;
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

        /* Save button styling */
        .save-supplier-info {
            transition: all 0.3s ease;
        }

        .save-supplier-info:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .dropdown-menu .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(46, 84, 146, 0.25);
        }

        .dropdown-toggle::after {
            margin-left: auto;
        }

        .multilingual-tabs .nav-tabs {
            border-bottom: 2px solid #e9ecef;
            margin-bottom: 0;
        }

        .multilingual-tabs .nav-tabs .nav-link {
            border: 1px solid transparent;
            border-top-left-radius: 0.375rem;
            border-top-right-radius: 0.375rem;
            color: #6c757d;
            font-size: 1.2rem;
            padding: 0.5rem 0.75rem;
            margin-right: 0.25rem;
            background-color: #f8f9fa;
            border-color: #dee2e6;
            min-width: 50px;
            text-align: center;
        }

        .multilingual-tabs .nav-tabs .nav-link:hover {
            border-color: #e9ecef #e9ecef #dee2e6;
            background-color: #e9ecef;
        }

        .multilingual-tabs .nav-tabs .nav-link.active {
            color: #495057;
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
            border-bottom: 2px solid #2e5492;
        }

        .multilingual-tabs .tab-content {
            border: 1px solid #dee2e6;
            border-top: none;
            padding: 1.5rem;
            background-color: #fff;
            border-radius: 0 0 0.375rem 0.375rem;
        }

        .multilingual-tabs .tab-pane {
            min-height: 200px;
        }

        /* Responsive tabs */
        @media (max-width: 768px) {
            .multilingual-tabs .nav-tabs {
                flex-wrap: wrap;
            }

            .multilingual-tabs .nav-tabs .nav-link {
                font-size: 1rem;
                padding: 0.375rem 0.5rem;
                margin-bottom: 0.25rem;
                min-width: 40px;
            }
        }

        .dropdown-text-agenda {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Fix checkbox alignment */
        .dropdown-menu .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 0;
        }

        .dropdown-menu .form-check-input {
            margin-top: 0;
            margin-right: 0.5rem;
            flex-shrink: 0;
        }

        .dropdown-menu .form-check-label {
            margin-bottom: 0;
            flex: 1;
        }

        /* Internal ID field styling */
        #internal_id[readonly] {
            background-color: #f8f9fa;
            border-color: #e9ecef;
            color: #6c757d;
            cursor: not-allowed;
        }

        #internal_id[data-preview="true"] {
            background-color: #e3f2fd;
            border-color: #2196f3;
            color: #1976d2;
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


        .max-capacity-wrapper {
            transition: opacity 0.3s ease, max-height 0.3s ease;
            overflow: hidden;
        }

        .max-capacity-wrapper.hidden {
            opacity: 0;
            max-height: 0;
            margin: 0;
            padding: 0;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div id="supplier-tab-wrapper" role="tablist"
            style="background-color: white; padding: 16px; border-radius: 8px; display: inline;">
            <button data-tab="add-supplier"
                class="btn btn-sm mb-0 text-capitalize tab-link-update {{ request('tab') == 'add-supplier' || !request('tab') ? 'active' : '' }}"
                id="supplier-tab" data-bs-toggle="tab" data-bs-target="#supplier" type="button" role="tab"
                aria-selected="{{ request('tab') == 'add-supplier' || !request('tab') ? 'true' : 'false' }}">
                Add Supplier
            </button>
            <button data-tab="add-service"
                class="btn btn-sm mb-0 text-capitalize tab-link-update {{ request('tab') == 'add-service' ? 'active' : '' }}"
                id="service-tab" data-bs-toggle="tab" data-bs-target="#service" type="button" role="tab"
                aria-selected="{{ request('tab') == 'add-service' ? 'true' : 'false' }}">
                Add Service
            </button>
        </div>


        <div class="tab-content" id="suppliersContent">
            <!-- Add Supplier Tab Content -->
            <div class="tab-pane fade {{ request('tab') == 'add-supplier' || !request('tab') ? 'show active' : '' }}"
                id="supplier" role="tabpanel" aria-labelledby="supplier-tab">

                <!-- Child tabs for Add Supplier -->
                <div id="add-supplier-child-tabs" role="tablist"
                    style="background-color: #f8f9fa; padding: 12px; border-radius: 8px; display: inline-block; margin-top: 10px;">
                    <button data-tab="add-supplier" data-child-tab="general"
                        class="btn btn-sm mb-0 text-capitalize tab-link-update active" id="general-tab" type="button">
                        General
                    </button>
                    <button data-tab="add-supplier" data-child-tab="services"
                        class="btn btn-sm mb-0 text-capitalize tab-link-update" id="services-tab" type="button">
                        Services
                    </button>
                </div>

                <!-- Child tab content for Add Supplier -->
                <form id="addSupplier-form">
                    @csrf
                    <div class="tab-content" id="addSupplierContent">
                        <!-- General Child Tab -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5 class="mb-0 text-center">Add New Supplier</h5>
                                </div>
                                <div class="card-body pt-0">
                                    <div style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px; ">
                                        <h6>Add Supplier</h6>
                                        <h6 class="mb-2">Supplier Status</h6>
                                        <div class="d-flex gap-5 align-items-center flex-wrap">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="status" id="active"
                                                    value="Active" checked />
                                                <label class="form-check-label" for="active"> Active </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="status"
                                                    id="Deactivated" value="In-active" />
                                                <label class="form-check-label" for="Deactivated">
                                                    Deactivated
                                                </label>
                                            </div>
                                        </div>
                                        <div class="container-fluid p-0">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label>Enter Supplier Type</label>
                                                    <input type="text" name="supplier_type" class="form-control"
                                                        placeholder="Enter Supplier Type" />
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
                                                                    value="{{ Crypt::encrypt($payment->id) }}" />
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
                                                            value="advance" />
                                                        <label class="form-check-label" for="supplier_advance">
                                                            Advance
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="supplier_payment_type" id="supplier_invoice"
                                                            value="invoice" />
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
                                                        placeholder="Name" />
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label>Email</label>
                                                    <input type="text" name="email" class="form-control"
                                                        placeholder="Email" />
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label>Contact Emails <small class="text-muted">(Optional - Comma
                                                            separated for
                                                            multiple emails)</small></label>
                                                    <textarea name="contact_emails" class="form-control" placeholder="contact1@example.com, contact2@example.com"
                                                        rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-12 col-md-6">
                                                    <label>Contact no</label>
                                                    <input type="text" name="contact_no" class="form-control"
                                                        placeholder="Contact no" />
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label>Password</label>
                                                    <input type="password" name="password" class="form-control"
                                                        placeholder="Password" />
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <label>Description</label>
                                                    <input type="text" name="description" class="form-control"
                                                        placeholder="Description" />
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12">
                                                    <label>Address</label>
                                                    <input type="text" name="address" class="form-control"
                                                        placeholder="Address" />
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-12 col-md-4">
                                                    <label>Country <span class="text-danger">*</span></label>
                                                    <select id="country" name="country_id" class="form-select"
                                                        required>
                                                        <option value="">Select Country</option>
                                                        @foreach ($countries as $country)
                                                            <option value="{{ Crypt::encrypt($country->id) }}">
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
                                                        placeholder="Zip Code" />
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <h6 class="mb-2">Allow Access</h6>
                                                    <div class="d-flex gap-5 align-items-center flex-wrap">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="allow_access" id="allow_access_yes"
                                                                value="Yes" />
                                                            <label class="form-check-label" for="allow_access_yes">
                                                                Yes
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="allow_access" id="allow_access_no" value="No"
                                                                checked />
                                                            <label class="form-check-label" for="allow_access_no"> No
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            <h6 class="mt-4">Add Employee Details</h6>
                                            <div id="dynamic-employee-rows">
                                                <div class="row dynamic-employee-row">
                                                    <div class="col-12 col-md-4">
                                                        <label>Name</label>
                                                        <input type="text" name="employee_name[]" class="form-control"
                                                            placeholder="Employee Name" />
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label>Email</label>
                                                        <input type="email" name="employee_email[]"
                                                            class="form-control" placeholder="Employee Email" />
                                                    </div>
                                                    <div class="col-12 col-md-3">
                                                        <label>Password</label>
                                                        <input type="password" name="employee_password[]"
                                                            class="form-control" placeholder="Password" />
                                                    </div>
                                                    <div class="col-12 col-md-1">
                                                        <div class="d-flex align-items-center gap-3"
                                                            style="margin-top: 38px;">
                                                            <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}"
                                                                alt="" class="cursor-pointer employee-add-icon" />
                                                            <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                                                alt=""
                                                                class="d-none cursor-pointer employee-remove-icon" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Services Child Tab -->
                        <div class="tab-pane fade" id="services" role="tabpanel" aria-labelledby="services-tab">
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5 class="mb-0 text-center">Assign Services to Supplier</h5>
                                </div>
                                <div class="card-body pt-0">
                                    <div style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px;">
                                        <h6 class="mb-3">Service Assignment</h6>
                                        <div class="dynamic-services-details">
                                            <div class="row dynamic-service-row mt-3">
                                                <div class="col-3 col-md-3">
                                                    <label>Service</label>
                                                    <div class="service-search-container">
                                                        <select name="service[]" class="form-select service-select">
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
                                                <div class="col-3 col-md-3">
                                                    <label>Start Time</label>
                                                    <input type="date" name="start_time[]" class="form-control" />
                                                </div>
                                                <div class="col-3 col-md-3">
                                                    <label>End Time</label>
                                                    <input type="date" name="end_time[]" class="form-control" />
                                                </div>
                                                <div class="col-2 col-md-2">
                                                    <label>Price</label>
                                                    <input type="number" name="price[]" class="form-control"
                                                        placeholder="Price" />
                                                </div>
                                                <div class="col-1 col-md-1">
                                                    <div class="d-flex align-items-center gap-3"
                                                        style="margin-top: 38px !important;">
                                                        <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}"
                                                            alt="" class="cursor-pointer service-added-icon" />
                                                        <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                                            alt=""
                                                            class="d-none cursor-pointer service-remove-icon" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Save Button for both General and Services tabs -->
                        <div class="d-flex justify-content-end mt-3">
                            <button class="btn save-supplier-info" type="button"
                                style="background-color: #004d73; color: white"
                                data-action-url="{{ route('admin.suppliers.store') }}">
                                <span>Save</span>
                                <div id="saveSupplier-loader" class="spinner-border text-green-700 d-none overflow-hidden"
                                    role="status"
                                    style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </button>
                        </div>
                </form>
            </div>

            <!-- Add Service Tab Content -->
        </div>
        <div class="tab-pane fade {{ request('tab') == 'add-service' ? 'show active' : '' }}" id="service"
            role="tabpanel" aria-labelledby="service-tab">
            <form id="addService-form" enctype="multipart/form-data">
                @csrf
                <div id="service-step-1">
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0 text-center">Add New Service</h5>
                        </div>
                        <div class="card-body pt-0">

                            <div style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px; ">
                                <div class="row">
                                    <div class="col-12 col-md-8">
                                        <label>Service Name</label>
                                        <input type="text" name="service_name" class="form-control"
                                            placeholder="Service Name" />
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>Internal ID <span style="color: #f94343">*</span></label>
                                        <input type="text" name="internal_id" id="internal_id" class="form-control"
                                            placeholder="Enter unique internal ID" required />
                                        <small class="text-muted">Must be unique across all services</small>
                                    </div>
                                </div>
                                <h6 class="mt-3">Add Service</h6>
                                <div id="service-form-container">
                                    <div class="service-form mt-3">
                                        <h6 class="mb-2">Service Status</h6>
                                        <div class="d-flex gap-5 align-items-center flex-wrap">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" data-group="status"
                                                    name="services[0][status]" id="status_active_0" value="Active" />
                                                <label class="form-check-label" for="status_active_0"> Active </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" data-group="status"
                                                    name="services[0][status]" id="status_deactivated_0"
                                                    value="Deactivated" checked />
                                                <label class="form-check-label" for="status_deactivated_0">
                                                    Deactivated </label>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12 col-md-4">
                                                <label class="form-label">Service Agenda</label>
                                                <div class="dropdown">
                                                    <button class="btn btn-outline-secondary dropdown-toggle w-100"
                                                        style="height: 38px; border: 1px solid #d2d6da; text-align: left;"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="dropdown-text-agenda">Select Service Agenda</span>
                                                    </button>
                                                    <span class="error-message text-danger"
                                                        id="error-service-agenda"></span>
                                                    <ul class="dropdown-menu w-100"
                                                        style="max-height: 300px; overflow-y: auto; border: 1px solid #d2d6da; border-radius: 0.375rem; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);">
                                                        <li class="px-2 py-2"
                                                            style="display: block !important; visibility: visible !important;">
                                                            <input type="text" class="form-control" id="agendaSearch"
                                                                placeholder="🔍 Search agendas..."
                                                                style="font-size: 14px; border: 1px solid #007bff; border-radius: 0.375rem; background-color: #f8f9fa; display: block !important; visibility: visible !important; width: 100% !important; height: 38px !important;">
                                                        </li>
                                                        <li>
                                                            <hr class="dropdown-divider my-2">
                                                        </li>
                                                        <li class="px-3 py-1">
                                                            <div class="form-check px-3 py-1">
                                                                <input class="form-check-input select-all-agenda"
                                                                    type="checkbox" id="selectAllAgenda">
                                                                <label class="form-check-label select-label-agenda fw-bold"
                                                                    for="selectAllAgenda" style="color: #2e5492;">
                                                                    Select All
                                                                </label>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <hr class="dropdown-divider my-1">
                                                        </li>
                                                        @if (count($service_agenda) > 0)
                                                            @foreach ($service_agenda as $agenda)
                                                                <li class="agenda-item px-3 py-1">
                                                                    <div class="form-check px-3 py-1">
                                                                        <input class="form-check-input checkbox-agenda"
                                                                            type="checkbox"
                                                                            name="services[0][service_agenda_id][]"
                                                                            value="{{ Crypt::encrypt($agenda->id ?? '') }}"
                                                                            id="agenda_{{ $agenda->id }}">
                                                                        <label class="form-check-label"
                                                                            for="agenda_{{ $agenda->id }}"
                                                                            style="font-size: 14px;">
                                                                            {{ $agenda->name ?? '' }}
                                                                        </label>
                                                                    </div>
                                                                </li>
                                                            @endforeach
                                                        @else
                                                            <li class="px-3 py-2 text-muted">
                                                                <small>No agendas available</small>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                                <!-- Hidden input to ensure array is always submitted -->
                                                <input type="hidden" name="services[0][service_agenda_id][]"
                                                    value="">
                                                <small class="text-muted">Select one or more agendas (optional)</small>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label class="form-label">Vehicle Type</label>
                                                <select class="form-select" name="services[0][vehicle_type_id]"
                                                    id="vehicle-type-select">
                                                    <option value="">Select Vehicle Type</option>
                                                    @foreach ($car_types as $vehicle)
                                                        <option value="{{ Crypt::encrypt($vehicle->id) }}"
                                                            data-capacity="{{ $vehicle->persons_allowed ?? 0 }}">
                                                            {{ $vehicle->title ?? $vehicle->name }}
                                                            ({{ $vehicle->persons_allowed ?? 0 }} passengers)
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-4 max-capacity-wrapper" data-service-index="0">
                                                <label class="form-label">Maximum Capacity</label>
                                                <input type="number" name="services[0][max_capacity]"
                                                    class="form-control" placeholder="Max passengers" readonly
                                                    id="max-capacity-display" min="1" step="1"
                                                    value="0" />
                                                <small class="text-muted">Auto-filled from selected vehicle</small>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <label class="form-label">Multilingual Descriptions <span
                                                        style="color: #f94343">*</span></label>
                                                <div class="multilingual-tabs">
                                                    <!-- Language Tabs -->
                                                    <ul class="nav nav-tabs" id="service-0-desc-tabs" role="tablist">
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link active" id="service-0-desc-pt-br-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-0-desc-pt-br" type="button"
                                                                role="tab" title="Portuguese">
                                                                <x-flag-country-br class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="service-0-desc-en-us-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-0-desc-en-us" type="button"
                                                                role="tab" title="English">
                                                                <x-flag-country-us class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="service-0-desc-it-it-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-0-desc-it-it" type="button"
                                                                role="tab" title="Italian">
                                                                <x-flag-country-it class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="service-0-desc-fr-fr-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-0-desc-fr-fr" type="button"
                                                                role="tab" title="French">
                                                                <x-flag-country-fr class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="service-0-desc-es-es-tab"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#service-0-desc-es-es" type="button"
                                                                role="tab" title="Spanish">
                                                                <x-flag-country-es class="me-1"
                                                                    style="width: 20px; height: 15px;" />
                                                            </button>
                                                        </li>

                                                    </ul>

                                                    <!-- Tab Content -->
                                                    <div class="tab-content" id="service-0-desc-tab-content">
                                                        <div class="tab-pane fade show active" id="service-0-desc-pt-br"
                                                            role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description
                                                                        (Portuguese) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][pt-BR][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in Portuguese" rows="3"></textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (Portuguese) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][pt-BR][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in Portuguese" rows="3"></textarea>
                                                                    <small class="text-muted">For travel
                                                                        itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="service-0-desc-en-us"
                                                            role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description
                                                                        (English) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][en-US][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in English" rows="3"></textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (English) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][en-US][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in English" rows="3"></textarea>
                                                                    <small class="text-muted">For travel
                                                                        itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="service-0-desc-it-it"
                                                            role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description
                                                                        (Italian) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][it-IT][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in Italian" rows="3"></textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (Italian) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][it-IT][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in Italian" rows="3"></textarea>
                                                                    <small class="text-muted">For travel
                                                                        itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="service-0-desc-fr-fr"
                                                            role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description
                                                                        (French) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][fr-FR][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in French" rows="3"></textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (French) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][fr-FR][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in French" rows="3"></textarea>
                                                                    <small class="text-muted">For travel
                                                                        itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="service-0-desc-es-es"
                                                            role="tabpanel">
                                                            <div class="row mt-3">
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Short Description
                                                                        (Spanish) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][es-ES][short_description]" class="form-control"
                                                                        placeholder="Brief description for vouchers in Spanish" rows="3"></textarea>
                                                                    <small class="text-muted">For vouchers and customer
                                                                        display</small>
                                                                </div>
                                                                <div class="col-12 col-md-6">
                                                                    <label class="form-label">Detailed Description
                                                                        (Spanish) <span
                                                                            style="color: #f94343">*</span></label>
                                                                    <textarea name="services[0][descriptions][es-ES][detailed_description]" class="form-control"
                                                                        placeholder="Detailed description in Spanish" rows="3"></textarea>
                                                                    <small class="text-muted">For travel
                                                                        itinerary</small>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="row mt-3">
                                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                        <h6 class="mb-2">Service By</h6>
                                        <div class="d-flex gap-5 align-items-center flex-wrap">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" id="service_by_per_person"
                                                    name="service_by" value="Per Person" />
                                                <label class="form-check-label" for="service_by_per_person">Per
                                                    Person</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" id="service_by_service"
                                                    name="service_by" value="Service" checked />
                                                <label class="form-check-label" for="service_by_service">Service</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!-- Flight No Input Field -->
                                <div class="row mt-3" id="flightNoField" style="display: none;">
                                    <div class="col-12">
                                        <label>Flight No</label>
                                        <input type="text" name="flight_no" placeholder="Flight No"
                                            class="form-control" />
                                    </div>
                                </div>

                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <button class="btn save-service-info" type="button"
                                    style="background-color: #004d73; color: white"
                                    data-action-url="{{ route('admin.services.store') }}">
                                    <span>ADD</span>
                                    <div id="saveService-loader"
                                        class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                        style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- TODO: MODAL  -->
        <div class="modal fade" id="priceModal" tabindex="-1" aria-labelledby="addContentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body p-0" style="background-color: #2E5492;">
                        <div class="d-flex flex-column justify-content-center align-items-center py-5">
                            <img src="{{ asset('portal/assets/images/bell.png') }}" alt="">
                            <h4 style="color: white;">"Outdated Prices"</h4>
                        </div>
                        <a href="javascript:void(0)"
                            style="color: #0000EE; display: block; background-color: white; text-align: center; padding: 16px;">
                            Continue
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Service Agenda Search and Selection Functionality
        $(document).ready(function() {
            initializeAgendaDropdown();
        });

        function initializeAgendaDropdown() {
            // Search functionality for service agendas
            $(document).on('input', '#agendaSearch', function() {
                const searchTerm = $(this).val().toLowerCase().trim();
                console.log('🔍 Searching agendas for:', searchTerm);

                let visibleCount = 0;

                // Hide/show agenda items based on search
                $('.agenda-item').each(function() {
                    const $item = $(this);
                    const agendaText = $item.find('label').text().toLowerCase().trim();

                    if (searchTerm === '' || agendaText.includes(searchTerm)) {
                        $item.show();
                        visibleCount++;
                    } else {
                        $item.hide();
                    }
                });

                // Update select all functionality based on visible items
                updateSelectAllAgenda();
            });

            // Handle individual agenda checkbox changes
            $(document).on('change', '.checkbox-agenda', function() {
                updateAgendaCount();
                updateSelectAllAgenda();
            });

            // Handle select all agenda checkbox
            $(document).on('change', '.select-all-agenda', function() {
                const isChecked = $(this).is(':checked');
                const searchTerm = $('#agendaSearch').val().trim();

                if (searchTerm) {
                    // In search mode: only affect visible items
                    $('.agenda-item:visible .checkbox-agenda').prop('checked', isChecked);
                } else {
                    // Normal mode: affect all items
                    $('.checkbox-agenda').prop('checked', isChecked);
                }

                updateAgendaCount();
            });
        }

        function updateAgendaCount() {
            const checkedCount = $('.checkbox-agenda:checked').length;
            const totalCount = $('.checkbox-agenda').length;

            if (checkedCount === 0) {
                $('.dropdown-text-agenda').text('Select Service Agenda');
            } else if (checkedCount === 1) {
                const selectedText = $('.checkbox-agenda:checked').closest('.agenda-item').find('label').text().trim();
                $('.dropdown-text-agenda').text(selectedText);
            } else {
                $('.dropdown-text-agenda').text(`${checkedCount} Agendas Selected`);
            }
        }

        function updateSelectAllAgenda() {
            const searchTerm = $('#agendaSearch').val().trim();
            let visibleTotal, visibleChecked;

            if (searchTerm) {
                // In search mode: only consider visible items
                visibleTotal = $('.agenda-item:visible .checkbox-agenda').length;
                visibleChecked = $('.agenda-item:visible .checkbox-agenda:checked').length;
            } else {
                // Normal mode: consider all items
                visibleTotal = $('.checkbox-agenda').length;
                visibleChecked = $('.checkbox-agenda:checked').length;
            }

            if (visibleTotal > 0) {
                $('.select-all-agenda').prop('checked', visibleChecked === visibleTotal);
                $('.select-label-agenda').text(visibleChecked === visibleTotal ? ' Deselect All' : ' Select All');
            }
        }

        // Re-initialize agenda dropdown when new service forms are added
        function initializeAgendaDropdownForNewForm() {
            // The event handlers are already set up with $(document).on()
            // So they will work for dynamically added forms
            updateAgendaCount();
        }
    </script>

    <script>
        $('#addSupplier-form').validate({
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
                    minlength: 6
                },
                'employee_name[]': {
                    maxlength: 255
                },
                'employee_email[]': {
                    email: true
                },
                'employee_password[]': {
                    minlength: 6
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
                    required: "Password is required",
                    minlength: "Password must be at least 6 characters long"
                },
                'employee_name[]': {
                    required: "Employee name is required",
                    maxlength: "Employee name must not exceed 255 characters"
                },
                'employee_email[]': {
                    required: "Employee email is required",
                    email: "Please enter a valid email address"
                },
                'employee_password[]': {
                    required: "Employee password is required",
                    minlength: "Employee password must be at least 6 characters long"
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

        $(document).on('click', '.save-supplier-info', function(e) {
            if ($('#addSupplier-form').valid()) {
                let actionType = 'post';
                let loaderId = 'saveSupplier-loader';
                let actionURL = $(this).attr('data-action-url');
                let processData = $('#addSupplier-form').serialize();

                saveInfo(actionURL, actionType, processData, loaderId);
            }
        });
    </script>

    <script>
        $('#addService-form').validate({
            rules: {
                'service_name': {
                    required: true
                },
                'internal_id': {
                    required: true
                },
                'service_by': {
                    required: true
                },
                'services.0.vehicle_type_id': {
                    required: true
                },
                'services.0.descriptions': {
                    required: true
                },
                'services.0.descriptions.pt-BR.short_description': {
                    required: true
                },
                'services.0.descriptions.pt-BR.detailed_description': {
                    required: true
                },
                'services.0.descriptions.en-US.short_description': {
                    required: true
                },
                'services.0.descriptions.en-US.detailed_description': {
                    required: true
                },
                'services.0.descriptions.it-IT.short_description': {
                    required: true
                },
                'services.0.descriptions.it-IT.detailed_description': {
                    required: true
                },
                'services.0.descriptions.fr-FR.short_description': {
                    required: true
                },
                'services.0.descriptions.fr-FR.detailed_description': {
                    required: true
                },
                'services.0.descriptions.es-ES.short_description': {
                    required: true
                },
                'services.0.descriptions.es-ES.detailed_description': {
                    required: true
                },
                'flight_no': {
                    required: function() {
                        return $('#selectedServiceType').val() === 'Flight';
                    }
                },
            },
            messages: {
                'service_name': {
                    required: "Service name is required."
                },
                'service_by': {
                    required: "Service provider is required."
                },
                'services.0.vehicle_type_id': {
                    required: "Please select a vehicle type."
                },
                'services.0.descriptions': {
                    required: "Multilingual descriptions are required."
                },
                'services.0.descriptions.pt-BR.short_description': {
                    required: "Short description is required for Portuguese."
                },
                'services.0.descriptions.pt-BR.detailed_description': {
                    required: "Detailed description is required for Portuguese."
                },
                'services.0.descriptions.en-US.short_description': {
                    required: "Short description is required for English."
                },
                'services.0.descriptions.en-US.detailed_description': {
                    required: "Detailed description is required for English."
                },
                'services.0.descriptions.it-IT.short_description': {
                    required: "Short description is required for Italian."
                },
                'services.0.descriptions.it-IT.detailed_description': {
                    required: "Detailed description is required for Italian."
                },
                'services.0.descriptions.fr-FR.short_description': {
                    required: "Short description is required for French."
                },
                'services.0.descriptions.fr-FR.detailed_description': {
                    required: "Detailed description is required for French."
                },
                'services.0.descriptions.es-ES.short_description': {
                    required: "Short description is required for Spanish."
                },
                'services.0.descriptions.es-ES.detailed_description': {
                    required: "Detailed description is required for Spanish."
                },
                'flight_no': {
                    required: "Flight number is required."
                },
            },
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else if (element.is('input[type="radio"]')) {
                    error.insertAfter(element.closest('.form-check'));
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
                $(element).next('.invalid-feedback').remove();
            },
            ignore: [],
        });
    </script>

    <script>
        $(document).ready(function() {
            const formContainer = $('#service-form-container');
            let formCounter = 1;
            let periodCounter = 1;

            initializeServiceForms();
            initializeValidation();
            setupEventHandlers();

            function initializeServiceForms() {
                // No longer needed since we removed the add/subtract buttons
            }


            function initializeValidation() {
                const validator = $('#addService-form').validate({
                    rules: {
                        'service_name': {
                            required: true
                        },
                        'belonging_state_id': {
                            required: true
                        },
                        'city_id': {
                            required: true
                        },
                        'service_by': {
                            required: true
                        },
                        'type': {
                            required: true
                        },
                        'car_type_id': {
                            required: function() {
                                return $('#selectedServiceType').val() === 'Car';
                            }
                        },
                        'flight_no': {
                            required: function() {
                                return $('#selectedServiceType').val() === 'Flight';
                            }
                        },
                    },
                    messages: {
                        'service_name': {
                            required: "Service name is required."
                        },
                        'belonging_state_id': {
                            required: "State is required."
                        },
                        'city_id': {
                            required: "City is required."
                        },
                        'service_by': {
                            required: "Service provider is required."
                        },
                        'type': {
                            required: "Vehicle type is required."
                        },
                        'car_type_id': {
                            required: "Please select a car type."
                        },
                        'flight_no': {
                            required: "Flight number is required."
                        },
                    },
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        if (element.parent('.input-group').length) {
                            error.insertAfter(element.parent());
                        } else if (element.is('input[type="radio"]')) {
                            error.insertAfter(element.closest('.form-check'));
                        } else {
                            error.insertAfter(element);
                        }
                    },
                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                        $(element).next('.invalid-feedback').remove();
                    },
                    ignore: [],
                });

                addValidationRules();
            }

            function addValidationRules() {
                formContainer.find(':input').each(function() {
                    $(this).rules('remove');
                });

                formContainer.find('.service-form').each(function(index) {
                    const $form = $(this);

                    $form.find('input[name="title[]"]').rules('add', {
                        required: true,
                        messages: {
                            required: "Title is required."
                        }
                    });

                    $form.find('select[name="service_agenda_id[]"]').rules('add', {
                        required: true,
                        messages: {
                            required: "Service agenda is required."
                        }
                    });

                    /*$form.find('textarea[name="summary_description[]"]').rules('add', {
                        required: true,
                        messages: {
                            required: "Summary description is required."
                        }
                    });*/

                    $form.find('textarea[name="detailed_description[]"]').rules('add', {
                        required: true,
                        messages: {
                            required: "Detailed description is required."
                        }
                    });

                    $form.find('input[name="vehicle_icon[]"]').rules('add', {
                        required: true,
                        messages: {
                            required: "Vehicle icon is required."
                        }
                    });
                });
            }

            function setupEventHandlers() {
                // Handle vehicle type selection and capacity display
                $(document).on('change', 'select[name="services[0][vehicle_type_id]"]', handleVehicleTypeChange);
                $(document).on('change', 'input[name="service_by"]', function() {
                    toggleMaxCapacityVisibility();

                    // Optional: Clear vehicle type and capacity when switching to Per Person
                    if ($(this).val() === 'Per Person') {
                        $('select[name*="[vehicle_type_id]"]').val('').trigger('change');
                        $('.max-capacity-wrapper input[name*="[max_capacity]"]').val('');
                    }
                });

                // Handle internal ID validation for uniqueness
                $(document).on('blur', 'input[name="internal_id"]', validateInternalId);

                $('.save-service-info').on('click', handleSaveServiceInfo);

                $('#period-dynamic-rows').on('click', '.period-add-icon', handleAddPeriod);
                $('#period-dynamic-rows').on('click', '.period-subtract-icon', handleRemovePeriod);
            }


            function validateInternalId() {
                const internalId = $(this).val().trim();
                const internalIdField = $(this);

                if (internalId) {
                    // Check uniqueness via AJAX
                    $.ajax({
                        url: '{{ route('check.internal.id') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            internal_id: internalId
                        },
                        success: function(response) {
                            if (response.exists) {
                                internalIdField.addClass('is-invalid');
                                internalIdField.next('.invalid-feedback').remove();
                                internalIdField.after(
                                    '<div class="invalid-feedback">This Internal ID already exists. Please choose a different one.</div>'
                                );
                            } else {
                                internalIdField.removeClass('is-invalid');
                                internalIdField.next('.invalid-feedback').remove();
                            }
                        },
                        error: function() {
                            console.log('Error checking internal ID uniqueness');
                        }
                    });
                } else {
                    internalIdField.removeClass('is-invalid');
                    internalIdField.next('.invalid-feedback').remove();
                }
            }

            function handleVehicleTypeChange() {
                const selectedOption = $(this).find('option:selected');
                const capacity = parseInt(selectedOption.data('capacity')) || 0;
                const maxCapacityInput = $(this).closest('.row').find('input[name="services[0][max_capacity]"]');

                console.log('Vehicle selected:', selectedOption.text(), 'Capacity:', capacity);
                console.log('Capacity input found:', maxCapacityInput.length);

                // Ensure capacity is always a valid number
                maxCapacityInput.val(Math.max(1, capacity));

                // Show/hide flight number field based on vehicle type
                const vehicleName = selectedOption.text().toLowerCase();
                const flightField = $('#flightNoField');

                if (vehicleName.includes('flight') || vehicleName.includes('plane')) {
                    flightField.show();
                } else {
                    flightField.hide();
                }
            }

            function handleVehicleTypeSelection() {
                const type = $(this).data("type");
                $('#selectedServiceType').val(type);

                $("#flightNoField").hide();
                $("#carTypeField").hide();

                $("input[name='flight_no']").val('');
                $("select[name='car_type_id']").val('').trigger('change');

                if (type === "Car") {
                    $("#carTypeField").show();
                } else if (type === "Flight") {
                    $("#flightNoField").show();
                }

                $(".vehicle-option").removeClass("selected").each(function() {
                    const img = $(this).find("img");
                    img.attr("src", img.attr("src").replace("-white.svg", ".svg"));
                });

                $(this).addClass("selected");
                const selectedImg = $(this).find("img");
                selectedImg.attr("src", selectedImg.attr("src").replace(".svg", "-white.svg"));
            }

            function handleSaveServiceInfo(e) {
                e.preventDefault();

                if (!validateAllForms()) {
                    return false;
                }

                const formData = prepareFormData();
                let actionType = 'post';
                let loaderId = 'saveService-loader';
                let actionURL = $(this).attr('data-action-url');

                saveInfoWithFile(actionURL, actionType, formData, loaderId);
            }

            function validateAllForms() {
                let isValid = true;

                // Validate main form
                if (!$('#addService-form').valid()) {
                    isValid = false;
                }

                formContainer.find('.service-form').each(function() {
                    const $form = $(this);
                    $form.find(':input').each(function() {
                        if (!$(this).valid()) {
                            isValid = false;
                            const error = $('#addService-form').validate().errorList.find(err => err
                                .element === this);
                            if (error) {
                                $(this).addClass('is-invalid');
                                if (!$(this).next('.invalid-feedback').length) {
                                    $(this).after(
                                        `<div class="invalid-feedback">${error.message}</div>`);
                                }
                            }
                        }
                    });
                });

                return isValid;
            }

            function prepareFormData() {
                const formElement = document.getElementById('addService-form');
                const formData = new FormData(formElement);

                // Clean up any old field names that might cause conflicts
                ['status', 'service_agenda_id', 'vehicle_type_id', 'descriptions', 'max_capacity'].forEach(
                    field => {
                        formData.delete(field + '[]');
                        formData.delete('services[0][' + field + ']');
                    });

                $('.service-form').each(function(index) {
                    const service = {
                        status: $(this).find('input[name="services[0][status]"]:checked').val(),
                        service_agenda_id: $(this).find(
                            'input[name="services[0][service_agenda_id][]"]:checked').map(
                            function() {
                                return $(this).val();
                            }).get(),
                        vehicle_type_id: $(this).find('select[name="services[0][vehicle_type_id]"]')
                            .val(),
                        descriptions: {
                            'pt-BR': {
                                short_description: $(this).find(
                                    'textarea[name="services[0][descriptions][pt-BR][short_description]"]'
                                ).val(),
                                detailed_description: $(this).find(
                                    'textarea[name="services[0][descriptions][pt-BR][detailed_description]"]'
                                ).val()
                            },
                            'en-US': {
                                short_description: $(this).find(
                                    'textarea[name="services[0][descriptions][en-US][short_description]"]'
                                ).val(),
                                detailed_description: $(this).find(
                                    'textarea[name="services[0][descriptions][en-US][detailed_description]"]'
                                ).val()
                            },
                            'it-IT': {
                                short_description: $(this).find(
                                    'textarea[name="services[0][descriptions][it-IT][short_description]"]'
                                ).val(),
                                detailed_description: $(this).find(
                                    'textarea[name="services[0][descriptions][it-IT][detailed_description]"]'
                                ).val()
                            },
                            'fr-FR': {
                                short_description: $(this).find(
                                    'textarea[name="services[0][descriptions][fr-FR][short_description]"]'
                                ).val(),
                                detailed_description: $(this).find(
                                    'textarea[name="services[0][descriptions][fr-FR][detailed_description]"]'
                                ).val()
                            },
                            'es-ES': {
                                short_description: $(this).find(
                                    'textarea[name="services[0][descriptions][es-ES][short_description]"]'
                                ).val(),
                                detailed_description: $(this).find(
                                    'textarea[name="services[0][descriptions][es-ES][detailed_description]"]'
                                ).val()
                            },

                        },
                        max_capacity: $(this).find('input[name="services[0][max_capacity]"]').val()
                    };

                    for (const [key, value] of Object.entries(service)) {
                        if (Array.isArray(value)) {
                            value.forEach(item => {
                                formData.append(`services[${index}][${key}][]`, item);
                            });
                        } else if (key === 'descriptions' && typeof value === 'object') {
                            // Handle multilingual descriptions object
                            for (const [langCode, langData] of Object.entries(value)) {
                                for (const [descType, descValue] of Object.entries(langData)) {
                                    formData.append(`services[${index}][${key}][${langCode}][${descType}]`,
                                        descValue);
                                }
                            }
                        } else {
                            formData.append(`services[${index}][${key}]`, value);
                        }
                    }
                });

                const servicePeriods = [];

                $('.period-section').each(function(periodIndex) {
                    const periodId = $(this).attr('id').replace('_section', '');
                    const periodRow = $(`[data-period-id="${periodId}"]`);

                    const periodData = {
                        name: periodRow.find('input[type="text"]').eq(0).val().trim(),
                        from_date: periodRow.find('input[type="date"]').eq(0).val(),
                        to_date: periodRow.find('input[type="date"]').eq(1).val(),
                        services: []
                    };

                    $(this).find('tbody tr').each(function() {
                        const serviceIndex = $(this).data('service-index');
                        const price = $(this).find('input[name^="pricing"]').eq(0).val();
                        const extra = $(this).find('input[name^="pricing"]').eq(1).val();
                        const agendaId = $(this).find('td[data-agenda-id]').data('agenda-id');

                        periodData.services.push({
                            service_index: serviceIndex,
                            price: price,
                            extra: extra
                        });
                    });

                    servicePeriods.push(periodData);
                });

                formData.append('service_periods', JSON.stringify(servicePeriods));

                return formData;
            }

            function goToStep2(e) {
                if (e) e.preventDefault();

                if (validateStep1()) {
                    document.getElementById('service-step-1').classList.add('d-none');
                    document.getElementById('service-step-2').classList.remove('d-none');
                }
            }

            function validateStep1() {
                let isValid = true;

                if (!$('#addService-form').valid()) {
                    isValid = false;
                }

                formContainer.find('.service-form').each(function() {
                    const $form = $(this);
                    $form.find(':input').each(function() {
                        if (!$(this).valid()) {
                            isValid = false;
                            const error = $('#addService-form').validate().errorList.find(err => err
                                .element === this);
                            if (error) {
                                $(this).addClass('is-invalid');
                                if (!$(this).next('.invalid-feedback').length) {
                                    $(this).after(
                                        `<div class="invalid-feedback">${error.message}</div>`);
                                }
                            }
                        }
                    });
                });

                if (!isValid) {
                    $('html, body').animate({
                        scrollTop: $('.is-invalid').first().offset().top - 100
                    }, 500);
                }

                return isValid;
            }

            function goToStep1() {
                document.getElementById('service-step-2').classList.add('d-none');
                document.getElementById('service-step-1').classList.remove('d-none');
            }

            function generateUniqueId(prefix) {
                return `${prefix}_${Math.random().toString(36).substring(2, 9)}`;
            }

            function handleAddPeriod() {
                const serviceForms = $('#service-form-container .service-form');
                if (serviceForms.length === 0) {
                    alert("Please add at least one service before adding a period.");
                    return;
                }

                const periodRow = $(this).closest('.dynamic-row');
                const uniqueTableId = generateUniqueId('period_table');

                const periodName = periodRow.find('input[type="text"]').eq(0).val().trim();
                const fromDate = periodRow.find('input[type="date"]').eq(0).val();
                const toDate = periodRow.find('input[type="date"]').eq(1).val();

                if (!periodName) {
                    alert("Please enter a period name before adding.");
                    return;
                }

                if (!fromDate || !toDate) {
                    alert("Please select both from and to dates.");
                    return;
                }

                periodRow.attr('data-period-id', uniqueTableId);

                const newRow = periodRow.clone();
                newRow.find('input').val('');
                newRow.removeAttr('data-period-id');
                $('#period-dynamic-rows').append(newRow);

                let servicesHTML = '';
                serviceForms.each(function(index) {
                    const serviceTitle = $(this).find('input[name="title[]"]').val();
                    const agendaText = $(this).find('select[name="service_agenda_id[]"] option:selected')
                        .text();
                    const agendaId = $(this).find('select[name="service_agenda_id[]"]').val();

                    if (serviceTitle && agendaId) {
                        servicesHTML += `
                <tr data-service-index="${index}">
                    <td>${serviceTitle}</td>
                    <td data-agenda-id="${agendaId}">${agendaText}</td>
                    <td><input type="text" name="pricing[${periodCounter}][${index}][price]" class="form-control" placeholder="Price" required></td>
                    <td><input type="text" name="pricing[${periodCounter}][${index}][extra]" class="form-control" placeholder="Extra"></td>
                    <td><div style="background-color: #F2F2F2; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">%</div></td>
                </tr>
                `;
                    }
                });

                const tableHTML = `<div id="${uniqueTableId}_section" class="period-section mb-4">
                                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
                                    <h6 class="mb-0">${periodName} (${fromDate || 'N/A'} to ${toDate || 'N/A'})</h6>
                                    <p class="mb-0">Last Updated: ${new Date().toLocaleDateString()}</p>
                                </div>
                                <div class="table-responsive custom-table-header">
                                    <table class="table table-flush">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="w-25">Service</th>
                                                <th class="w-25">Service Agenda</th>
                                                <th class="w-25">Set Price</th>
                                                <th class="w-15">Extra</th>
                                                <th class="w-10">%</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${servicesHTML}
                                        </tbody>
                                    </table>
                                </div>
                            </div>`;

                $('#periods-wrapper').append(tableHTML);
                periodCounter++;
            }

            function handleRemovePeriod() {
                const row = $(this).closest('.dynamic-row');
                const periodId = row.attr('data-period-id');

                if (periodId) {
                    $(`#${periodId}_section`).remove();
                }

                if ($('#period-dynamic-rows .dynamic-row').length > 1) {
                    row.remove();
                } else {
                    row.find('input').val('');
                    row.removeAttr('data-period-id');
                }
            }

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
                    $('#city_id').empty().append('<option value="">Select a city</option>').prop('disabled',
                        true);
                }
            });

            // Helper functions
            function loadStatesByCountry(countryId) {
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
                                stateSelect.append(
                                    `<option value="${state.id}">${state.name}</option>`);
                            });
                        }
                    },
                    error: function() {
                        console.error('Failed to load states');
                    }
                });
            }

            function loadCitiesByCountry(countryId) {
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
                                citySelect.append(
                                    `<option value="${city.id}">${city.name}</option>`);
                            });
                            citySelect.prop('disabled', false);
                        }
                    },
                    error: function() {
                        console.error('Failed to load cities');
                    }
                });
            }

            function loadCitiesByState(stateId) {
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
                                citySelect.append(
                                    `<option value="${city.id}">${city.name}</option>`);
                            });
                            citySelect.prop('disabled', false);
                        }
                    },
                    error: function() {
                        console.error('Failed to load cities');
                    }
                });
            }

            $('#belonging-state-id').on('change', function() {
                let url = @json(route('get.data'));
                getCitiesByState(url, $(this).val(), 'service-city-id');
            });
        });
    </script>

    <script>
        function toggleMaxCapacityVisibility() {
            const serviceByValue = $('input[name="service_by"]:checked').val();
            const isPerPerson = serviceByValue === 'Per Person';
            const isService = serviceByValue === 'Service';

            $('.max-capacity-wrapper').toggleClass('hidden', isPerPerson);

            // Also clear the value when hiding for Per Person
            if (isPerPerson) {
                $('.max-capacity-wrapper input[name*="[max_capacity]"]').val('');
            }

            if (isService) {
                const selectedOption = $('select[name*="[vehicle_type_id]"] option:selected');
                const capacity = parseInt(selectedOption.data('capacity')) || 0;
                $('.max-capacity-wrapper input[name*="[max_capacity]"]').val(capacity);
            }
        }
        $(document).ready(function() {
            toggleMaxCapacityVisibility();
            $(document).on('change', 'input[name="service_by"]', function() {
                toggleMaxCapacityVisibility();

                // Re-validate vehicle type selection if needed
                if (!$(this).val() || $(this).val() === 'Per Person') {
                    // Clear vehicle type selection when switching to Per Person
                    $('select[name*="[vehicle_type_id]"]').val('').trigger('change');
                }
            });
            // Service form functionality removed - single service only

            // Click handler for adding new employee row
            $(document).on('click', '.employee-add-icon', function() {
                const lastRow = $('.dynamic-employee-row').last();
                const newRow = lastRow.clone();

                // Clear inputs
                newRow.find('input').val('');
                newRow.find('.employee-add-icon').addClass('d-none');
                newRow.find('.employee-remove-icon').removeClass('d-none');

                $('#dynamic-employee-rows').append(newRow);
            });

            $(document).on('click', '.employee-remove-icon', function() {
                const totalRows = $('.dynamic-employee-row').length;
                if (totalRows > 1) {
                    $(this).closest('.dynamic-employee-row').remove();
                }
            });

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
            
            // Initialize on page load
            initializeServiceButtons();

            // Service add/remove functionality
            $(document).on('click', '.service-added-icon', function() {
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
                }, 100);
            });

            $(document).on('click', '.service-remove-icon', function() {
                const totalRows = $('.dynamic-services-details .dynamic-service-row').length;
                if (totalRows > 1) {
                    $(this).closest('.dynamic-service-row').remove();
                    
                    // Reinitialize button states after removal
                    initializeServiceButtons();
                }
            });

            // Child tab functionality (without URL changes)
            $('[data-child-tab]').on('click', function(e) {
                e.preventDefault();
                const childTab = $(this).data('child-tab');

                // Remove active class from all child tabs
                $('[data-child-tab]').removeClass('active');
                // Add active class to clicked tab
                $(this).addClass('active');

                // Hide all child tab content with fade effect
                $('#addSupplierContent .tab-pane').removeClass('show active fade');

                // Show selected child tab content with fade effect
                $('#' + childTab).addClass('show active fade');

                // Force reflow to ensure proper display
                $('#' + childTab)[0].offsetHeight;
            });

            // Parent tab functionality - let Bootstrap handle it, just manage child tabs
            $('.tab-link-update').on('click', function() {
                const tab = $(this).data('tab');

                if (tab === 'add-supplier') {
                    $('#add-supplier-child-tabs').show();
                } else {
                    $('#add-supplier-child-tabs').hide();
                }
            });

            // Initialize child tab visibility
            if ($('#supplier-tab').hasClass('active')) {
                $('#add-supplier-child-tabs').show();
            } else {
                $('#add-supplier-child-tabs').hide();
            }





        });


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
