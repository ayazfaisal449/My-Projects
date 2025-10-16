@extends('advisor.layouts.master')
@section('style')
    <style>
        .card {

            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);

        }

        .bg-secondary {
            background-color: #d0e2eb !important
        }

        .multisteps-form__progress-btn {
            color: black;
        }

        .multisteps-form__progress-btn.js-active span {
            color: #0b699e;
        }

        .multisteps-form__progress-btn.js-active:before {
            background-color: #0b699e;
        }

        .multisteps-form__progress-btn.js-active {
            color: #0b699e;
        }

        input[type=number]::-webkit-inner-spin-button {
            opacity: 1
        }

        .table thead th {

            text-align: right;
            padding-right: 11px;
        }

        .table thead {
            background-color: #01de98 !important;
            color: white !important;
        }

        .table thead input {
            color: white !important;
        }

        .table thead input::placeholder {
            color: white !important;
            /* font-size: x-small !important; */
        }

        .table {
            border: 1px solid #e0dbdb;
        }

        .table td,
        .table th {
            white-space: unset;
        }

        .assettable .table thead th {
            padding: 0.75rem .5rem !important;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
@endsection
@section('content')
    <div class="container-fluid py-2" style="overflow: hidden;">
        <div class="">
            <div class="">
                <div class="col-lg-5 mb-0">
                    <p class="mb-0 px-1 font-weight-bold">{{ $client->first_name ?? '' }} {{ $client->last_name ?? '' }}</p>
                    <div class="d-flex">
                        <ul class="d-flex justify-content-between px-3">
                            <li class="mx-1 text-xs">Clients</li>
                            <li class=" mx-4 text-xs">List</li>
                            <li class=" mx-2 text-xs">{{ $client->first_name ?? '' }} {{ $client->last_name ?? '' }}</li>
                            <li class=" mx-2 text-xs tabs_text">Asset Overview</li>
                        </ul>

                    </div>
                </div>


                <div class="col-lg-12">
                    <div class="card">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="row  ">
                                        <div class="col-lg-12">
                                            <div>
                                                <!-- Nav tabs -->
                                                <ul class="nav nav-tabs bg-light">
                                                    <li class="nav-item">
                                                        <a class="nav-link active assetoverview" data-text="Asset Overview"
                                                            data-bs-toggle="tab" href="#assetovervie" onclick="location.reload();">Asset Overview</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link basicinformation-tab "
                                                            data-text="Basic information" data-bs-toggle="tab"
                                                            href="#basicinformation">Basic
                                                            information</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link trustassets-tab" data-text="Estate Assests"
                                                            data-bs-toggle="tab" href="#estateassets" id="">Estate
                                                            Assets</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link liabilities-tab-body" data-text="Liabilities"
                                                            data-bs-toggle="tab" href="#liabilities-tab"
                                                            id="">Liabilities </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link whogetswhat-tab whoGetWhatStep"
                                                            data-text="Who Gets What" data-bs-toggle="tab"
                                                            href="#whogetswhat">Who Gets What</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link yourteam-tab" data-text="Estate Team"
                                                            data-bs-toggle="tab" href="#estateteam">Build your Team</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link advance-directives-tab"
                                                            data-text="Advanced Directives" data-bs-toggle="tab"
                                                            href="#advanceddirectives">Advanced
                                                            Directives</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link spacial-consideration-tab "
                                                            data-text="Special Circumstaces" data-bs-toggle="tab"
                                                            href="#specialcircumstaces">Special
                                                            Considerations</a>
                                                    </li>
                                                    {{-- <li class="nav-item">
                                                        <a class="nav-link notes-tab" data-text="Notes" data-bs-toggle="tab"
                                                            href="#notes">Notes</a>
                                                    </li> --}}
                                                </ul>
                                                <!-- Tab panes -->
                                                <div class="tab-content">
                                                    <!-- asset overvie-->
                                                    <div class="tab-pane container active" id="assetovervie">
                                                        <div class="row m-3">
                                                            <div class="d-flex justify-content-between  ">
                                                                <div>
                                                                    <p class="mb-0 font-weight-bold">General Information -
                                                                        {{ $clientCase->case_number ?? '' }}</p>
                                                                </div>
                                                                <div>
                                                                    <a href="{{ route('advisor.ckanban.case', [$clientCase->id, 1]) }}"
                                                                        class="btn  ms-auto mb-0 text-light btn btn-sm btn-3d btn-info"
                                                                        type="button">Case Info</a>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-6 col-sm-12">
                                                                    <div class="row">
                                                                        <div class="col-4 text-start">
                                                                            <p class=" font-weight-bold text-xs">Case Name:
                                                                            </p>
                                                                            <p class=" font-weight-bold text-xs">Add On:</p>
                                                                            <p class=" font-weight-bold text-xs">Financial
                                                                                Advisor:</p>
                                                                            <p class=" font-weight-bold text-xs">Case
                                                                                Template:</p>
                                                                        </div>
                                                                        <div class="col-8 ">
                                                                            <p class="text-xs ">
                                                                                {{ $clientCase->case_name ?? '' }}</p>
                                                                            <p class="text-xs ">
                                                                                {{ $clientCase->created_at->format('d-m-Y') }}
                                                                            </p>
                                                                            <p class="text-xs ">
                                                                                {{ $clientCase->advisor->full_name }}</p>
                                                                            <p class="text-xs ">Sample Template</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6 col-sm-12">
                                                                    <div class="row">
                                                                        <div class="col-4 text-start">
                                                                            <p class=" font-weight-bold text-xs">Case Type:
                                                                            </p>
                                                                            <p class=" font-weight-bold text-xs">Case
                                                                                Manager:</p>
                                                                            <p class=" font-weight-bold text-xs">Attorney:
                                                                            </p>
                                                                            <p class=" font-weight-bold text-xs">Days To
                                                                                Close:</p>
                                                                        </div>
                                                                        <div class="col-8 ">
                                                                            <p class="text-xs ">
                                                                                {{ $clientCase->caseType->name ?? '' }}</p>
                                                                            <p class="text-xs ">
                                                                                {{ $clientCase->manager->full_name }}</p>
                                                                            <p class="text-xs ">
                                                                                {{ $clientCase->attorney->full_name }} </p>
                                                                            @php

                                                                                $currentDate = \Carbon\Carbon::now();
                                                                                $closeDate = \Carbon\Carbon::parse(
                                                                                    $clientCase->close_date,
                                                                                );

                                                                                // Calculate the difference in days
                                                                                $remainingDays = $currentDate->diffInDays(
                                                                                    $closeDate,
                                                                                );
                                                                            @endphp
                                                                            <p class="text-xs ">{{ $remainingDays }}</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row m-3">
                                                            <div class="row ">
                                                                <div class="col-md-2 col-sm-12">
                                                                    <span class=" pt-3 ">Total Estate Value </span>
                                                                    <h5 style="color:#00DD97" id="sub_asset_total">$0.00
                                                                    </h5>
                                                                </div>
                                                                {{-- <div class="col-md-2 col-sm-12">
                                                                <span class=" pt-3 ">Total Liabilities Value </span>
                                                                <h5 style="color:#00DD97" >${{number_format(totalLiabilities($client->id))  }}</h5>
                                                            </div> --}}
                                                                <div class="col-md-2 col-sm-12">
                                                                    <span class=" pt-3 ">Net Estate Value </span>
                                                                    <h5 style="color:#00DD97" id="net_asset_total">$0.00
                                                                    </h5>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-6 col-sm-12">

                                                                    <div class="row">
                                                                        <div class="col-5 text-start">
                                                                            <div class="chart">
                                                                                <canvas id="pie-chart1"
                                                                                    class="chart-canvas"
                                                                                    height="100"></canvas>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-7 my-auto">
                                                                            <span
                                                                                class="badge badge-md badge-dot me-4 d-block text-start">
                                                                                <i style="background-color:#d7df23"></i>
                                                                                <span class="text-dark text-xs">Probate
                                                                                    Assets</span>
                                                                            </span>
                                                                            <span
                                                                                class="badge badge-md badge-dot me-4 d-block text-start">
                                                                                <i style="background-color:#00acc1"></i>
                                                                                <span class="text-dark text-xs">Non-Probate
                                                                                    Assets</span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6 col-sm-12">
                                                                    <div class="row">
                                                                        <div class="col-5 text-start">
                                                                            <div class="chart">
                                                                                <canvas id="pie-chart"
                                                                                    class="chart-canvas"
                                                                                    height="160"></canvas>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-7 my-auto">
                                                                            <span
                                                                                class="badge badge-md badge-dot me-4 d-block text-start">
                                                                                <i style="background-color:#00659B"></i>
                                                                                <span class="text-dark text-xs">Real
                                                                                    Estate</span>
                                                                            </span>
                                                                            <span
                                                                                class="badge badge-md badge-dot me-4 d-block text-start">
                                                                                <i style="background-color:#14A0C0"></i>
                                                                                <span class="text-dark text-xs">Financial
                                                                                    Accounts</span>
                                                                            </span>
                                                                            <span
                                                                                class="badge badge-md badge-dot me-4 d-block text-start">
                                                                                <i style="background-color:#01DE98"></i>
                                                                                <span class="text-dark text-xs">Life
                                                                                    Insurance</span>
                                                                            </span>
                                                                            <span
                                                                                class="badge badge-md badge-dot me-4 d-block text-start">
                                                                                <i style="background-color:#4EE9F5"></i>
                                                                                <span class="text-dark text-xs">Business
                                                                                    Interest</span>
                                                                            </span>
                                                                            <span
                                                                                class="badge badge-md badge-dot me-4 d-block text-start">
                                                                                <i style="background-color:#FFB456"></i>
                                                                                <span
                                                                                    class="text-dark text-xs">Other</span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        {{-- <div class="d-flex justify-content-between m-3 ">
                                                                <div>Assets</div>
                                                                <div>
                                                                    <button class="btn  ms-auto mb-0 text-light" type="button" title="Send"  data-bs-toggle="modal"  data-bs-target="#exampleModal"  style="background-color: #26B86E;text-transform: none;">Add Asset</button>
                                                                </div>
                                                            </div> --}}
                                                        <div class="table-responsive assettable">
                                                            <table class="table align-items-center mb-0">
                                                                <thead
                                                                    style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                                    <tr>
                                                                        <th class="text-xs font-weight-bolder  "
                                                                            style="text-transform: none;">
                                                                            <div>
                                                                                <div class="d-flex mb-0  ">
                                                                                    <div class="form-check my-auto">
                                                                                        <input
                                                                                            class="form-check-input customCheckhead"
                                                                                            type="checkbox">
                                                                                    </div>
                                                                                    Asset
                                                                                </div>
                                                                            </div>
                                                                        </th>

                                                                        <th class="px-2  text-xs font-weight-bolder text-start "
                                                                            style="text-transform: none;">Type </th>
                                                                        <th class="text-xs px-2  font-weight-bolder text-start"
                                                                            style="text-transform: none;"> Is probate</th>
                                                                        <th class="text-xs px-2  font-weight-bolder text-start"
                                                                            style="text-transform: none;">Asset Value</th>

                                                                        <th class="text-center text-xs font-weight-bolder "
                                                                            style="text-transform: none;">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($trustRealEstate as $realestate)
                                                                        <tr>
                                                                            <td>
                                                                                <div>
                                                                                    <div class="d-flex px-3 mb-0  ">
                                                                                        <div
                                                                                            class="form-check my-auto pe-2">
                                                                                            <input class="form-check-input"
                                                                                                type="checkbox"
                                                                                                id="customCheck1">
                                                                                        </div>
                                                                                        <span
                                                                                            class="material-symbols-outlined  text-info ml-2">
                                                                                            <img class="avatar avatar-lg avatar-xs rounded-circle"
                                                                                                alt="Image placeholder"
                                                                                                src="{{ asset('backend/assets/img/default_icon.png') }}">
                                                                                        </span>
                                                                                        <p
                                                                                            class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                            {{ $realestate->asset_realestate_address ?? 'NA' }}<br />{{ $realestate->realestate_asset_type == 1 ? 'Trust Asset' : 'Non-Trust Asset' }}
                                                                                        </p>

                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td class=" text-dark">
                                                                                <button
                                                                                    class="badge border-none badge-info  px-4 py-2"
                                                                                    style="border:none">Real
                                                                                    Estate</button>
                                                                            </td>
                                                                            <td class="text-xs text-dark">
                                                                                {{ $realestate->realestate_probate == 1 ? 'Yes' : 'No' }}
                                                                            </td>
                                                                            <td class="text-xs text-dark">
                                                                                @if(isset($realestate->realestate_estimated) && is_numeric($realestate->realestate_estimated))
                                                                                ${{ number_format($realestate->realestate_estimated) ?? '0' }}
                                                                                @else
                                                                                0
                                                                                 @endif
                                                                                <br />{{ $realestate->created_at->format('d-m-y') }}
                                                                            </td>

                                                                            <td class="align-middle text-center">

                                                                                <p class="text-xs font-weight-normal mb-0">
                                                                                <div class="dropstart">
                                                                                    <a href="javascript:;"
                                                                                        class="text-secondary"
                                                                                        id="dropdownMarketingCard"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-expanded="false">
                                                                                        <i
                                                                                            class="material-icons text-xl">more_vert</i>
                                                                                    </a>
                                                                                    <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                                        aria-labelledby="dropdownMarketingCard">
                                                                                        <li class="d-flex">
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6 class="text-xs font-weight-normal my-auto"
                                                                                                        data-bs-toggle="modal"
                                                                                                        data-bs-target="#exampleModal">
                                                                                                        Edit
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li>
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6
                                                                                                        class="text-xs font-weight-normal my-auto">
                                                                                                        View
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li>
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6
                                                                                                        class="text-xs font-weight-normal my-auto">
                                                                                                        Delete
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                                </p>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                    @foreach ($trustBusinessIntrest as $businessIntrest)
                                                                        <tr>
                                                                            <td>
                                                                                <div>
                                                                                    <div class="d-flex px-3 mb-0  ">
                                                                                        <div
                                                                                            class="form-check my-auto pe-2">
                                                                                            <input class="form-check-input"
                                                                                                type="checkbox"
                                                                                                id="customCheck1">
                                                                                        </div>
                                                                                        <span
                                                                                            class="material-symbols-outlined  text-info ml-2">
                                                                                            <img class="avatar avatar-lg avatar-xs rounded-circle"
                                                                                                alt="Image placeholder"
                                                                                                src="{{ asset('backend/assets/img/default_icon.png') }}">
                                                                                        </span>
                                                                                        <p
                                                                                            class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                            {{ $businessIntrest->asset_business_name ?? 'NA' }}<br />{{ $businessIntrest->business_asset_type == 1 ? 'Trust Asset' : 'Non-Trust Asset' }}
                                                                                        </p>

                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td class=" text-dark">
                                                                                <button
                                                                                    class="badge border-none badge-success  px-2 py-2"
                                                                                    style="border:none">Business
                                                                                    Interest</button>
                                                                            </td>
                                                                            <td class="text-xs text-dark">
                                                                                {{ $businessIntrest->assets_business_probate == 1 ? 'Yes' : 'No' }}
                                                                            </td>
                                                                            <td class="text-xs text-dark">
                                                                                @if(isset($businessIntrest->asset_business_estimated) && is_numeric($businessIntrest->asset_business_estimated))
                                                                                ${{ number_format($businessIntrest->asset_business_estimated) ?? '0' }}
                                                                                @else
                                                                                0
                                                                                 @endif
                                                                                <br />{{ $businessIntrest->created_at->format('d-m-y') }}
                                                                            </td>

                                                                            <td class="align-middle text-center">

                                                                                <p class="text-xs font-weight-normal mb-0">
                                                                                <div class="dropstart">
                                                                                    <a href="javascript:;"
                                                                                        class="text-secondary"
                                                                                        id="dropdownMarketingCard"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-expanded="false">
                                                                                        <i
                                                                                            class="material-icons text-xl">more_vert</i>
                                                                                    </a>
                                                                                    <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                                        aria-labelledby="dropdownMarketingCard">
                                                                                        <li class="d-flex">
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6 class="text-xs font-weight-normal my-auto"
                                                                                                        data-bs-toggle="modal"
                                                                                                        data-bs-target="#exampleModal">
                                                                                                        Edit
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li>
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6
                                                                                                        class="text-xs font-weight-normal my-auto">
                                                                                                        View
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li>
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6
                                                                                                        class="text-xs font-weight-normal my-auto">
                                                                                                        Delete
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                                </p>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                    @foreach ($trustLifeInsurance as $lifeInsurance)
                                                                        <tr>
                                                                            <td>
                                                                                <div>
                                                                                    <div class="d-flex px-3 mb-0  ">
                                                                                        <div
                                                                                            class="form-check my-auto pe-2">
                                                                                            <input class="form-check-input"
                                                                                                type="checkbox"
                                                                                                id="customCheck1">
                                                                                        </div>
                                                                                        <span
                                                                                            class="material-symbols-outlined  text-info ml-2">
                                                                                            <img class="avatar avatar-lg avatar-xs rounded-circle"
                                                                                                alt="Image placeholder"
                                                                                                src="{{ asset('backend/assets/img/default_icon.png') }}">
                                                                                        </span>
                                                                                        <p
                                                                                            class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                            {{ $lifeInsurance->insurance_company_name ?? 'NA' }}<br />{{ $lifeInsurance->lifeinsurance_asset_type == 1 ? 'Trust Asset' : 'Non-Trust Asset' }}
                                                                                        </p>

                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td class=" text-dark">
                                                                                <button
                                                                                    class="badge border-none badge-info  px-4 py-2"
                                                                                    style="border:none">Life
                                                                                    Insurance</button>
                                                                            </td>
                                                                            <td class="text-xs text-dark">
                                                                                {{ $lifeInsurance->life_insurance_probate == 1 ? 'Yes' : 'No' }}
                                                                            </td>
                                                                            <td class="text-xs text-dark">
                                                                                @if(isset($lifeInsurance->insurance_death_benefit) && is_numeric($lifeInsurance->insurance_death_benefit))
                                                                                ${{ number_format($lifeInsurance->insurance_death_benefit) ?? '0' }}
                                                                                @else
                                                                                0
                                                                                 @endif
                                                                                <br />{{ $lifeInsurance->created_at->format('d-m-y') }}
                                                                            </td>

                                                                            <td class="align-middle text-center">

                                                                                <p class="text-xs font-weight-normal mb-0">
                                                                                <div class="dropstart">
                                                                                    <a href="javascript:;"
                                                                                        class="text-secondary"
                                                                                        id="dropdownMarketingCard"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-expanded="false">
                                                                                        <i
                                                                                            class="material-icons text-xl">more_vert</i>
                                                                                    </a>
                                                                                    <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                                        aria-labelledby="dropdownMarketingCard">
                                                                                        <li class="d-flex">
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6 class="text-xs font-weight-normal my-auto"
                                                                                                        data-bs-toggle="modal"
                                                                                                        data-bs-target="#exampleModal">
                                                                                                        Edit
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li>
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6
                                                                                                        class="text-xs font-weight-normal my-auto">
                                                                                                        View
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li>
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6
                                                                                                        class="text-xs font-weight-normal my-auto">
                                                                                                        Delete
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                                </p>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                    @foreach ($trustFinancialAssets as $financialAssets)
                                                                        <tr>
                                                                            <td>
                                                                                <div>
                                                                                    <div class="d-flex px-3 mb-0  ">
                                                                                        <div
                                                                                            class="form-check my-auto pe-2">
                                                                                            <input class="form-check-input"
                                                                                                type="checkbox"
                                                                                                id="customCheck1">
                                                                                        </div>
                                                                                        <span
                                                                                            class="material-symbols-outlined  text-info ml-2">
                                                                                            <img class="avatar avatar-lg avatar-xs rounded-circle"
                                                                                                alt="Image placeholder"
                                                                                                src="{{ asset('backend/assets/img/default_icon.png') }}">
                                                                                        </span>
                                                                                        <p
                                                                                            class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                            {{ $financialAssets->financial_institute_name ?? 'NA' }}<br />{{ $financialAssets->financial_asset_type == 1 ? 'Trust Asset' : 'Non-Trust Asset' }}
                                                                                        </p>

                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td class=" text-dark">
                                                                                <button
                                                                                    class="badge border-none badge-success  px-3 py-2"
                                                                                    style="border:none">Financial
                                                                                    Assets</button>
                                                                            </td>
                                                                            <td class="text-xs text-dark">
                                                                                {{ $financialAssets->assets_finance_probate == 1 ? 'Yes' : 'No' }}
                                                                            </td>
                                                                            <td class="text-xs text-dark">
                                                                                @if(isset($financialAssets->asset_finance_estimated) && is_numeric($financialAssets->asset_finance_estimated))
                                                                                ${{ number_format($financialAssets->asset_finance_estimated) ?? '0' }}
                                                                                @else
                                                                                0
                                                                                 @endif
                                                                                <br />{{ $financialAssets->created_at->format('d-m-y') }}
                                                                            </td>

                                                                            <td class="align-middle text-center">

                                                                                <p class="text-xs font-weight-normal mb-0">
                                                                                <div class="dropstart">
                                                                                    <a href="javascript:;"
                                                                                        class="text-secondary"
                                                                                        id="dropdownMarketingCard"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-expanded="false">
                                                                                        <i
                                                                                            class="material-icons text-xl">more_vert</i>
                                                                                    </a>
                                                                                    <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                                        aria-labelledby="dropdownMarketingCard">
                                                                                        <li class="d-flex">
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6 class="text-xs font-weight-normal my-auto"
                                                                                                        data-bs-toggle="modal"
                                                                                                        data-bs-target="#exampleModal">
                                                                                                        Edit
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li>
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6
                                                                                                        class="text-xs font-weight-normal my-auto">
                                                                                                        View
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li>
                                                                                            <div
                                                                                                class="d-flex align-items-center py-1">
                                                                                                <div class="ms-2">
                                                                                                    <h6
                                                                                                        class="text-xs font-weight-normal my-auto">
                                                                                                        Delete
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                                </p>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <!-- basic Information -->
                                                    <div class="tab-pane container " id="basicinformation"
                                                        data-animation="FadeIn" id="basicinfo-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            <h5 class="font-weight-bolder">Basic information</h5>
                                                            @include('admin.client.onboarding_steps.basic_info')

                                                        </div>
                                                    </div>
                                                    <!-- end basic Information -->
                                                    <!-- Estate Assests-->
                                                    <div class="tab-pane container " id="estateassets"
                                                        data-animation="FadeIn" id="trustassets-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            <h5 class="font-weight-bolder">Estate Assets</h5>
                                                            @if ($check > 1)
                                                                @include('admin.client.onboarding_steps.trust_assets')
                                                            @else
                                                                @include('client.onboarding.onboarding_form_steps.trust_assets')
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <!-- Liabilities-->
                                                    <div class="tab-pane container " id="liabilities-tab"
                                                        data-animation="FadeIn" id="liabilities-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            <h5 class="font-weight-bolder">Liabilities</h5>
                                                            @if ($check > 2)
                                                                @include('admin.client.onboarding_steps.liabilities')
                                                            @else
                                                                @include('client.onboarding.onboarding_form_steps.liabilities')
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <!-- Who Gets What -->
                                                    <div class="tab-pane container " id="whogetswhat">
                                                        <div class="row mt-3 mb-3">
                                                            <h5 class="font-weight-bolder">Who Gets What</h5>
                                                            @if ($check > 3)
                                                            @include('client.onboarding.onboarding_form_steps.who_gets_what_edit')
                                                            @else
                                                            @include('client.onboarding.onboarding_form_steps.who_gets_what')
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <!-- Estate Team -->
                                                    <div class="tab-pane container " id="estateteam">
                                                        <div class="row mt-3 mb-3">
                                                            <h5 class="font-weight-bolder">Select Your Team</h5>
                                                            @if ($check > 4)
                                                                @include('admin.client.onboarding_steps.build_team')
                                                            @else
                                                                @include('client.onboarding.onboarding_form_steps.build_your_team')
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <!-- Advanced Directives -->
                                                    <div class="tab-pane container " id="advanceddirectives">
                                                        <div class="row mt-3 mb-3">
                                                            <h5 class="font-weight-bolder">Advance Medical Directives </h5>
                                                            @if ($check > 5)
                                                                @include('admin.client.onboarding_steps.advance_directive')
                                                            @else
                                                                @include('client.onboarding.onboarding_form_steps.advance_medical_directive')
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <!-- Special Circumstaces  -->
                                                    <div class="tab-pane container " id="specialcircumstaces">
                                                        <div class="row mt-3 mb-3">
                                                            <h5 class="font-weight-bolder">Special consideration</h5>
                                                            @if ($check > 6)
                                                                @include('admin.client.onboarding_steps.special_consideration')
                                                            @else
                                                                @include('client.onboarding.onboarding_form_steps.spacial_consideration')
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <!-- Notes  -->
                                                    <div class="tab-pane container " id="notes">
                                                        <div class="row mt-3 mb-3">
                                                            <div class="d-flex   justify-content-between">
                                                                <h6 class="px-4 py-2">Internal Notes </h6>
                                                                <button type="button"
                                                                    class="btn btn-ls mx-3  my-2 mb-0 text-white "
                                                                    data-bs-toggle="modal" data-bs-target="#myModal"
                                                                    style="background-color: #26B86E; text-transform: none;">Add
                                                                    New
                                                                    Note</button>
                                                            </div>
                                                            <div class="table-responsive mt-3">
                                                                <table class="table align-items-center mb-0">
                                                                    <thead style="background-color: #F4F6F8;">
                                                                        <tr>
                                                                            <th class=" text-xs font-weight-bolder ">#</th>
                                                                            <th class=" text-xs font-weight-bolder ">Note
                                                                            </th>
                                                                            <th class=" text-xs font-weight-bolder  ps-2">
                                                                                Date</th>
                                                                            <th class="  text-xs  font-weight-bolder ">
                                                                                Added By</th>
                                                                            <th
                                                                                class="text-center  text-xxs font-weight-bolder ">
                                                                                Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="caseNoteBody">
                                                                        @foreach ($caseNotes as $note)
                                                                            <tr>
                                                                                <td>
                                                                                    <p class="text-sm mt-2">
                                                                                        {{ $loop->iteration }}</p>
                                                                                </td>
                                                                                <td>
                                                                                    <p class="text-sm mt-2">
                                                                                        {{ $note->note ?? '' }}</p>
                                                                                </td>
                                                                                <td>
                                                                                    <p class="text-sm mt-2">
                                                                                        {{ $note->created_at->format('d-m-Y') }}
                                                                                    </p>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <div class="d-flex px-2 py-1">
                                                                                        <div>
                                                                                            @if ($note->user->image)
                                                                                                <img src="{{ asset($note->user->image) }}"
                                                                                                    class="avatar avatar-sm me-3"
                                                                                                    alt="avatar image">
                                                                                            @else
                                                                                                <img src="{{ asset('backend/assets/img/default_icon.png') }}"
                                                                                                    class="avatar avatar-sm me-3"
                                                                                                    alt="avatar image">
                                                                                            @endif

                                                                                        </div>
                                                                                        <div
                                                                                            class="d-flex flex-column justify-content-center">
                                                                                            <h6
                                                                                                class="mb-0 font-weight-normal text-sm">
                                                                                                {{ $note->user->full_name ?? '' }}
                                                                                            </h6>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td class="align-middle text-center">
                                                                                    <p
                                                                                        class="text-sm font-weight-normal mb-0">
                                                                                    <div class="dropstart">
                                                                                        <a href="javascript:;"
                                                                                            class="text-secondary"
                                                                                            id="dropdownMarketingCard"
                                                                                            data-bs-toggle="dropdown"
                                                                                            aria-expanded="false">
                                                                                            <i
                                                                                                class="material-icons text-xl">more_vert</i>
                                                                                        </a>
                                                                                        <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                                            aria-labelledby="dropdownMarketingCard">
                                                                                            <li class="d-flex">
                                                                                                <div
                                                                                                    class="d-flex align-items-center py-1">
                                                                                                    <span
                                                                                                        class="material-symbols-outlined">
                                                                                                        Edit
                                                                                                    </span>
                                                                                                    <div class="ms-2">
                                                                                                        <h6 class="text-sm font-weight-normal my-auto"
                                                                                                            data-bs-toggle="modal"
                                                                                                            data-bs-target="#myModaledit">
                                                                                                            Edit
                                                                                                        </h6>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </li>
                                                                                            <li class="d-flex">
                                                                                                <div
                                                                                                    class="d-flex align-items-center py-1">
                                                                                                    <i
                                                                                                        class="material-icons text-secondary position-relative text-lg">visibility</i>
                                                                                                    <div class="ms-2">
                                                                                                        <h6 class="text-sm font-weight-normal my-auto"
                                                                                                            data-bs-toggle="modal"
                                                                                                            data-bs-target="#myModalview">
                                                                                                            View
                                                                                                        </h6>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </li>
                                                                                            <li>
                                                                                                <div
                                                                                                    class="d-flex align-items-center py-1">
                                                                                                    <span
                                                                                                        class="material-symbols-outlined">
                                                                                                        Delete
                                                                                                    </span>
                                                                                                    <div class="ms-2">
                                                                                                        <h6
                                                                                                            class="text-sm font-weight-normal my-auto">
                                                                                                            Delete
                                                                                                        </h6>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </li>

                                                                                        </ul>
                                                                                    </div>
                                                                                    </p>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach()

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                </div>

            </div>
        </div>

        <!-- modal add assets -->
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Asset</h5>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="POST">
                            @csrf
                            <div class="row mb-2">
                                <h6 class="my-0 text-sm">Add New Asset<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline">
                                    <input type="text" class="form-control" name="fname" required
                                        autocomplete="off">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <h6 class="my-0 text-sm">Type<sup class="text-danger ">*</sup></h6>
                                <div for="field" class="input-group input-group-outline  ">
                                    <select class="form-control" name="websites[]" for="field" id="field"
                                        id="Property">
                                        <option value="Select Client">Select Type</option>
                                        <option value="Select Client">Asset type 1</option>
                                        <option value="Select Client">Asset type 2</option>
                                        <option value="Select Client">Asset type 3</option>
                                        <option value="Select Client">Asset type 4</option>
                                        <option value="Select Client">Asset type 5</option>
                                    </select>

                                </div>
                            </div>
                            <div class="row mb-2">
                                <h6 class="my-0 text-sm">Belongs To<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline">
                                    <input type="text" class="form-control" name="contact" required
                                        autocomplete="off">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <h6 class="my-0 text-sm">Asset value<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline">
                                    <input type="email" class="form-control" name="email" required
                                        autocomplete="off">
                                </div>
                            </div>
                            <div class="modal-footer ">
                                <button class="btn  ms-auto mb-0 text-light btn-lg" type="button" title="Send"
                                    style="background-color: #26B86E;text-transform: none;">Add </button>
                            </div>

                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!--Add note Model -->
    {{-- <div class="modal" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-sl  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="myModalLabel">Add New Internal Notes</h6>
                </div>
                <div class="modal-body">
                    <form role="form" action="{{ route('admin.case.note.store') }}" method="POST">
                        @csrf
                        <div class="row  p-2 ">
                            <input type="hidden" name="case_id" value="{{ $clientCase->id }}" id="">
                            <div class="col-lg-12 col-sm-12  mb-3">
                                <h6>Write a Note<sup class="text-danger">*</sup></h6>
                                <div id="editor" class="input-group input-group-outline mb-1">
                                    <textarea name="note" cols="13" class="form-control" rows="7"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-default text-light" id="signin"
                                data-dismiss="myModal" style="background-color: #26B86E;">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> --}}

    <!--Edit note Model -->
    <div class="modal" id="myModaledit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-sl  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="myModalLabel">Edit Internal Notes</h6>
                </div>
                <div class="modal-body">
                    <form role="form" action='#' method="post">
                        <div class="row  p-2 ">
                            <div class="col-lg-12 col-sm-12  mb-3">
                                <h6>Write a Note<sup class="text-danger">*</sup></h6>
                                <div id="editor" class="input-group input-group-outline mb-1">
                                    <textarea name="" id="" cols="13" class="form-control" rows="7"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default text-light" id="signin"
                                data-dismiss="myModal" style="background-color: #26B86E;">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Tooltips Modal -->
    <!-- ------------------------------------------------------------------Modal 1--------------------------------------------------------------------- -->
    <div class="modal fade" id="tooltipModal" tabindex="-1" role="dialog" style="z-index: 99999"
        aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document" id="tooltipmodalbody">

        </div>
    </div>
@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!----Call whi get what dropdowns------->
    <script>
        $(document).on('click', '.whoGetWhatStep', function() {
            var $this = $(this);
            let trustId = $('#trustId').val();
            console.log(trustId);
            $.ajax({
                type: 'get',
                url: "{{ route('who.get.all.dropdowns') }}",
                data: {
                    trust_id: trustId,
                    type: '1'
                },
                success: function(response) {
                    if (response.success) {
                        $(".who-gets-what").html(response.realestate_assets);
                        $(".who-gets-what-business").html(response.trust_business_name);
                        $(".who-gets-what-lifeincurance").html(response.insurance_company_name);
                        $(".who-gets-what-financial").html(response.financial_institute_name);
                        $(".who-gets-what-auto-mobile").html(response.auto_mobile_list);
                        $(".who-gets-what-house-hold").html(response.house_hold_list);
                    } else {

                        $.each(response.error, function(key, value) {

                            toastr.error(value);
                        });

                    }
                },
                error: function(error) {
                    //   console.log('asd');
                    // console.log(error);
                }
            });


        });
    </script>
    <!--tooltips -->
    <script>
        $(document).ready(function() {
            $('.hoverButton').on('click', function() {
                var id = $(this).data('id');

                var url = "{{ route('common.tooltip.view', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    type: 'get',
                    url: url,
                    success: function(result) {
                        console.log(result);
                        $('#tooltipModal').modal('show');
                        $("#tooltipmodalbody").html(result);
                    },
                    error: function(error) {
                        //   console.log('asd');
                        // console.log(error);
                    }
                });

            });
        });
    </script>
    <script>
        let checkStep = {{ $check }}

        if (checkStep < 7) {
            var trustId = {{ $basicInfo->id }}

            $('.trustInput').val(trustId);
        }
        //check that is sattlor 2 is exist , if not then remove sattlor 2 fieilds from onboarding
        let checksettlor2 = {{ $checksettlor2 }}

        if (checksettlor2 == 1) {
            // Hide the '.healthcareSattlor2' element and disable input fields
            $('.healthcareSattlor2').addClass('d-none');
            $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 :radio, .healthcareSattlor2 :checkbox')
                .prop('disabled', true);
        } else {
            // Show the '.healthcareSattlor2' element and enable input fields
            $('.healthcareSattlor2').removeClass('d-none');
            $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 input[type="radio"], .healthcareSattlor2 input[type="checkbox"]')
                .prop('disabled', false);
        }
    </script>
    <script>
        var totalRealEstatevalue =
        {{ $trustRealEstate->filter(function($item) {
            return is_numeric($item->realestate_estimated) && $item->realestate_estimated !== '';
        })->sum('realestate_estimated') ?? 0 }};

    var totalBusinessValue =
        {{ $trustBusinessIntrest->filter(function($item) {
            return is_numeric($item->asset_business_estimated) && $item->asset_business_estimated !== '';
        })->sum('asset_business_estimated') ?? 0 }};

    var totalLifeInsuranceAssets =
        {{ $trustLifeInsurance->filter(function($item) {
            return is_numeric($item->insurance_death_benefit) && $item->insurance_death_benefit !== '';
        })->sum('insurance_death_benefit') ?? 0 }};

    var totalFinancialAssets =
        {{ $trustFinancialAssets->filter(function($item) {
            return is_numeric($item->asset_finance_estimated) && $item->asset_finance_estimated !== '';
        })->sum('asset_finance_estimated') ?? 0 }};

    var totalProbateassets =
        {{ $trustRealEstate->where('realestate_probate', 1)->filter(function($item) {
            return is_numeric($item->realestate_estimated) && $item->realestate_estimated !== '';
        })->sum('realestate_estimated') ?? 0 }} +
        {{ $trustBusinessIntrest->where('assets_business_probate', 1)->filter(function($item) {
            return is_numeric($item->asset_business_estimated) && $item->asset_business_estimated !== '';
        })->sum('asset_business_estimated') ?? 0 }} +
        {{ $trustLifeInsurance->where('life_insurance_probate', 1)->filter(function($item) {
            return is_numeric($item->insurance_death_benefit) && $item->insurance_death_benefit !== '';
        })->sum('insurance_death_benefit') ?? 0 }} +
        {{ $trustFinancialAssets->where('assets_finance_probate', 1)->filter(function($item) {
            return is_numeric($item->asset_finance_estimated) && $item->asset_finance_estimated !== '';
        })->sum('asset_finance_estimated') ?? 0 }};

    var totalNonProbateassets =
        {{ $trustRealEstate->where('realestate_probate', 0)->filter(function($item) {
            return is_numeric($item->realestate_estimated) && $item->realestate_estimated !== '';
        })->sum('realestate_estimated') ?? 0 }} +
        {{ $trustBusinessIntrest->where('assets_business_probate', 0)->filter(function($item) {
            return is_numeric($item->asset_business_estimated) && $item->asset_business_estimated !== '';
        })->sum('asset_business_estimated') ?? 0 }} +
        {{ $trustLifeInsurance->where('life_insurance_probate', 0)->filter(function($item) {
            return is_numeric($item->insurance_death_benefit) && $item->insurance_death_benefit !== '';
        })->sum('insurance_death_benefit') ?? 0 }} +
        {{ $trustFinancialAssets->where('assets_finance_probate', 0)->filter(function($item) {
            return is_numeric($item->asset_finance_estimated) && $item->asset_finance_estimated !== '';
        })->sum('asset_finance_estimated') ?? 0 }};

        var alltotal = totalProbateassets + totalNonProbateassets;
        var convertedalltotal = alltotal.toLocaleString();
        $('#sub_asset_total').html('$' + convertedalltotal)
        const netTotal = alltotal - {{ totalLiabilities($client->id) }}
        var convertedNetTotal = netTotal.toLocaleString();
        // Check if netTotal is negative
        var formattedNetTotal = netTotal < 0 ? '-$' + convertedNetTotal.replace('-', '') : '$' + convertedNetTotal;

        $('#net_asset_total').html(formattedNetTotal);
        // First Small chart
        var ctx4 = document.getElementById("pie-chart1").getContext("2d");

        new Chart(ctx4, {
            type: "pie",
            data: {
                labels: ['Probate Assets', 'Non-Probate Assets'],
                datasets: [{
                    label: "Projects",
                    weight: 9,
                    cutout: 0,
                    tension: 0.9,
                    pointRadius: 2,
                    borderWidth: 2,
                    backgroundColor: ['#d7df23', '#00acc1'],
                    data: [totalProbateassets, totalNonProbateassets],
                    fill: false
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                        },
                        ticks: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                        },
                        ticks: {
                            display: false,
                        }
                    },
                },
            },
        });

        var ctx4 = document.getElementById("pie-chart").getContext("2d");
        new Chart(ctx4, {
            type: "pie",
            data: {
                labels: ['Real Estate', 'Financial Accounts', 'Life Insurance', 'Business Interest', 'Other'],
                datasets: [{
                    label: "Projects",
                    weight: 9,
                    cutout: 0,
                    tension: 0.9,
                    pointRadius: 2,
                    borderWidth: 2,
                    backgroundColor: ['#00659B', '#14A0C0', '#01DE98', '#4EE9F5', '#FFB456'],
                    data: [totalRealEstatevalue, totalFinancialAssets, totalLifeInsuranceAssets,
                        totalBusinessValue, 90
                    ],
                    fill: false
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                        },
                        ticks: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                        },
                        ticks: {
                            display: false,
                        }
                    },
                },
            },
        });

        $(".nav-tabs .nav-link").on('click', function() {
            let dataText = $(this).attr('data-text');
            $('.tabs_text').text(dataText);
        })
    </script>
    <script>
        var ctx4 = document.getElementById("pie-chart1").getContext("2d");

        new Chart(ctx4, {
            type: "pie",
            data: {
                labels: ['Probate Assets', 'Non-Probate Assets'],
                datasets: [{
                    label: "Projects",
                    weight: 9,
                    cutout: 0,
                    tension: 0.9,
                    pointRadius: 2,
                    borderWidth: 2,
                    backgroundColor: ['#d7df23', '#00acc1'],
                    data: [80, 20],
                    fill: false
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                        },
                        ticks: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                        },
                        ticks: {
                            display: false,
                        }
                    },
                },
            },
        });
    </script>
    <script>
        //****----BasicInfoSubmit----****

        $(document).ready(function() {
            let clickedButtonType = "";

            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#BasicInfoSubmit').submit(function(e) {
                $("html, body").animate({
                    scrollTop: 0
                }, "slow");
                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);
                // Clear any previous error messages
                $('.invalid-feedback').html('').hide();

                // Get the values of trust_name and settlor_name[]
                var trustName = $('#trust_name').val().trim();

                var settlorNames = $("input[name='settlor_name[]']");
                var isValid = true;

                // Validate trust_name
                if (trustName === "") {
                    $('#trust_name_error').html('Please enter the trust name.').show();
                    isValid = false;
                }

                // Validate each settlor_name
                settlorNames.each(function() {
                    if ($(this).val().trim() === "") {
                        $(this).next('.settlor_name_error').html('Please enter settlor name.')
                            .show();
                        isValid = false;
                    }
                });

                // If the form is not valid, stop the submission
                if (!isValid) {
                    return;
                }

                var formData = $('#BasicInfoSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('onboarding.basic.information.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        if (response.success) {
                            if (clickedButtonType == 0) {
                                var route = "{{ route('advisor.dashboard') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {
                                // toastr.success(response.success);
                                $('.basicinformation-tab').removeClass('active');
                                $('#basicinformation').removeClass('active');
                                $('.trustassets-tab').addClass('active');
                                $('#estateassets').addClass('active');
                                $('.trustInput').val(response.basic_info_id);
                                if (response.checksattlor >= 2) {

                                    $('.healthcareSattlor2').removeClass('d-none');

                                    $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 input[type="radio"], .healthcareSattlor2 input[type="checkbox"]')
                                        .prop('disabled', false);

                                } else {

                                    $('.healthcareSattlor2').addClass('d-none');
                                    // Disable input fields in all divs with the 'd-none' class
                                    $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 :radio, .healthcareSattlor2 :checkbox')
                                        .prop('disabled', true);
                                }
                            }
                        } else {
                            toastr.error(response.error);
                        }
                    },
                    error: function(response) {
                        $button.prop('disabled', false);
                        let errors = response.responseJSON.errors;
                        $.each(errors, function(field, messages) {
                            let input = $('[name="' + field + '"]');
                            input.addClass('is-invalid');
                            $.each(messages, function(index, message) {
                                input.after(
                                    '<div class="invalid-feedback">Enter data in required field you can changed later if  needed</div>'
                                );
                            });
                        });
                    }
                });
            });
        });
    </script>

    <script>
        //****----Trust Assets Submit----****

        $(document).ready(function() {
            let clickedButtonType = "";

            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#TrustAssetsSubmit').submit(function(e) {
                $("html, body").animate({
                    scrollTop: 0
                }, "slow");
                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);

                var formData = $('#TrustAssetsSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('onboarding.trust.assets.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        // toastr.success(response.success);
                        if (response.success) {
                            if (clickedButtonType == 0) {
                                var route = "{{ route('advisor.dashboard') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {

                                $('.trustassets-tab').removeClass('active');
                                $('#estateassets').removeClass('active');
                                $('.liabilities-tab-body').addClass('active');
                                $('#liabilities-tab').addClass('active');

                                $(".who-gets-what").html(response.realestate_assets);
                                $(".who-gets-what-business").html(response.trust_business_name);
                                $(".who-gets-what-lifeincurance").html(response
                                    .insurance_company_name);
                                $(".who-gets-what-financial").html(response
                                    .financial_institute_name);
                                $(".who-gets-what-auto-mobile").html(response.auto_mobile_list);
                                $(".who-gets-what-house-hold").html(response.house_hold_list);
                            }
                        } else {
                            toastr.error(response.error);
                        }
                    },
                    error: function(xhr, status, error) {
                        $button.prop('disabled', false);
                        toastr.error(response.error);
                        // Handle the error response
                    }
                });
            });
        });
    </script>
    <script>
        //****----Liabilities Submit----****

        $(document).ready(function() {
            let clickedButtonType = ""; // Variable to store the clicked button's data-type

            // Click event handler for the buttons to store the data-type value
            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#LiabilitiesSubmit').submit(function(e) {


                $("html, body").animate({
                    scrollTop: 0
                }, "slow");
                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);
                var formData = $('#LiabilitiesSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('onboarding.liabilities.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        // toastr.success(response.success);
                        if (response.success) {

                            if (clickedButtonType == 0) {
                                var route = "{{ route('login') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {

                                $('.liabilities-tab-body').removeClass('active');
                                $('#liabilities-tab').removeClass('active');
                                $('.whogetswhat-tab').addClass('active');
                                $('#whogetswhat').addClass('active');


                            }
                        } else {

                            $.each(response.error, function(key, value) {

                                toastr.error(value);
                            });

                        }
                    },
                    error: function(error) {
                        $button.prop('disabled', false);
                        // Hide the loader if there's an error
                        loader.hide();

                        // Display an error message
                        // message.html('<div class="alert alert-danger">Error updating data</div>');
                        $.each(response.error, function(key, value) {

                            toastr.error(value);
                        });
                        // Handle error responses as needed
                    }
                });
            });
        });
    </script>

    <script>
        //****----WhoGetWhatSubmit----****

        $(document).ready(function() {
            let clickedButtonType = "";

            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#WhoGetWhatSubmit').submit(function(e) {

                $("html, body").animate({
                    scrollTop: 0
                }, "slow");

                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);

                var formData = $('#WhoGetWhatSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('whoget.what.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        if (response.success) {
                            if (clickedButtonType == 0) {
                                var route = "{{ route('advisor.dashboard') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {

                                //  toastr.success(response.success);
                                $('.whogetswhat-tab').removeClass('active');
                                $('#whogetswhat').removeClass('active');
                                $('.yourteam-tab').addClass('active');
                                $('#estateteam').addClass('active');
                                if (response.checksattlor >= 2) {

                                    $('.healthcareSattlor2').removeClass('d-none');

                                    $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 input[type="radio"], .healthcareSattlor2 input[type="checkbox"]')
                                        .prop('disabled', false);

                                } else {

                                    $('.healthcareSattlor2').addClass('d-none');
                                    // Disable input fields in all divs with the 'd-none' class
                                    $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 :radio, .healthcareSattlor2 :checkbox')
                                        .prop('disabled', true);
                                }
                            }
                        } else {
                            toastr.error(response.error);
                        }
                    },
                    error: function(xhr, status, error) {
                        $button.prop('disabled', false);
                        toastr.error(response.error);
                        // Handle the error response
                    }
                });
            });
        });
    </script>

    <script>
        //****----TeamBuildSubmit----****

        $(document).ready(function() {
            let clickedButtonType = "";

            $('.save-exist, .save-next , .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#TeamBuildSubmit').submit(function(e) {

                $("html, body").animate({
                    scrollTop: 0
                }, "slow");

                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);

                var formData = $('#TeamBuildSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('teambuild.what.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        if (response.success) {
                            if (clickedButtonType == 0) {
                                var route = "{{ route('advisor.dashboard') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {
                                //  toastr.success(response.success);
                                $('.yourteam-tab').removeClass('active');
                                $('#estateteam').removeClass('active');
                                $('.advance-directives-tab').addClass('active');
                                $('#advanceddirectives').addClass('active')
                            }
                        } else {
                            toastr.error(response.error);
                        }
                    },
                    error: function(xhr, status, error) {
                        $button.prop('disabled', false);
                        toastr.error(response.error);
                        // Handle the error response
                    }
                });
            });
        });
    </script>

    <script>
        //****----AdvanceDirectivesSubmit----****

        $(document).ready(function() {
            let clickedButtonType = "";

            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#AdvanceDirectivesSubmit').submit(function(e) {

                $("html, body").animate({
                    scrollTop: 0
                }, "slow");
                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);

                var formData = $('#AdvanceDirectivesSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('advance.directives.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        if (response.success) {
                            if (clickedButtonType == 0) {
                                var route = "{{ route('advisor.dashboard') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {
                                //  toastr.success(response.success);
                                $('.advance-directives-tab').removeClass('active');
                                $('#advanceddirectives').removeClass('active');
                                $('.spacial-consideration-tab').addClass('active');
                                $('#specialcircumstaces').addClass('active')
                            }
                        } else {
                            toastr.error(response.error);
                        }
                    },
                    error: function(xhr, status, error) {
                        $button.prop('disabled', false);
                        toastr.error(response.error);
                        // Handle the error response
                    }
                });
            });
        });
    </script>
    <script>
        //****----SpacialConsiderationSubmit----****
        var loginRoute = "{{ route('advisor.dashboard') }}";
        $(document).ready(function() {
            $('#SpacialConsiderationSubmit').submit(function(e) {
                $("html, body").animate({
                    scrollTop: 0
                }, "slow");
                e.preventDefault(); // Prevent the default form submission

                var formData = $('#SpacialConsiderationSubmit').serialize(); // Serialize the form data

                var url = "{{ route('spacial.sonsideration.store') }}";

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {

                            window.location.href = loginRoute;
                            // $('.spacial-consideration-tab').removeClass('active');
                            // $('#specialcircumstaces').removeClass('active');
                            // $('.assetoverview').addClass('active');
                            // $('#assetovervie').addClass('active');
                        } else {
                            // toastr.error(response.error);
                        }
                    },
                    error: function(xhr, status, error) {
                        // toastr.error(response.error);
                        // Handle the error response
                    }
                });
            });
        });
    </script>
    <!--Dynamic average Calculation of team build-->
    <script>
        //table 1 function
        function tb1_col1(val) {
            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                //   alert($(this).val());
                if ($(this).val() != "" && $(this).val() != null) {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb1_col1") {
                    //  $('#tb1_col1_avg').text(average.toFixed(4));
                    $('#tb1_col1_avg').val(average.toFixed(2));
                } else if (data == "tb1_col2") {
                    $('#tb1_col2_avg').val(average.toFixed(2));
                } else if (data == "tb1_col3") {
                    $('#tb1_col3_avg').val(average.toFixed(4));
                } else if (data == "tb1_col4") {
                    $('#tb1_col4_avg').val(average.toFixed(4));
                }
            }
            //Calcualte Rank of tb 1
            var averageScores = [
                parseFloat($('#tb1_col1_avg').val()),
                parseFloat($('#tb1_col2_avg').val()),
                parseFloat($('#tb1_col3_avg').val()),
                parseFloat($('#tb1_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb1_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });
        }

        //table 2 function
        function tb2_col(val) {
            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                //   alert($(this).val());
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb2_col1") {
                    $('#tb2_col1_avg').val(average.toFixed(2));
                } else if (data == "tb2_col2") {
                    $('#tb2_col2_avg').val(average.toFixed(2));
                } else if (data == "tb2_col3") {
                    $('#tb2_col3_avg').val(average.toFixed(2));
                } else if (data == "tb2_col4") {
                    $('#tb2_col4_avg').val(average.toFixed(2));
                }
            }

            //Calcualte Rank of tb 2
            var averageScores = [
                parseFloat($('#tb2_col1_avg').val()),
                parseFloat($('#tb2_col2_avg').val()),
                parseFloat($('#tb2_col3_avg').val()),
                parseFloat($('#tb2_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb2_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });
        }
        //table 3 function
        function tb3_col(val) {
            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                //   alert($(this).val());
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb3_col1") {
                    $('#tb3_col1_avg').val(average.toFixed(2));
                } else if (data == "tb3_col2") {
                    $('#tb3_col2_avg').val(average.toFixed(2));
                } else if (data == "tb3_col3") {
                    $('#tb3_col3_avg').val(average.toFixed(2));
                } else if (data == "tb3_col4") {
                    $('#tb3_col4_avg').val(average.toFixed(2));
                }
            }

            //Calcualte Rank of tb 3
            var averageScores = [
                parseFloat($('#tb3_col1_avg').val()),
                parseFloat($('#tb3_col2_avg').val()),
                parseFloat($('#tb3_col3_avg').val()),
                parseFloat($('#tb3_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb3_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });

        }
        //table 4 function
        function tb4_col(val) {

            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb4_col1") {
                    $('#tb4_col1_avg').val(average.toFixed(2));
                } else if (data == "tb4_col2") {
                    $('#tb4_col2_avg').val(average.toFixed(2));
                } else if (data == "tb4_col3") {
                    $('#tb4_col3_avg').val(average.toFixed(2));
                } else if (data == "tb4_col4") {
                    $('#tb4_col4_avg').val(average.toFixed(2));
                }
            }

            //Calcualte Rank of tb 4
            var averageScores = [
                parseFloat($('#tb4_col1_avg').val()),
                parseFloat($('#tb4_col2_avg').val()),
                parseFloat($('#tb4_col3_avg').val()),
                parseFloat($('#tb4_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb4_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });
        }
        //table 5 function
        function tb5_col(val) {

            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb5_col1") {
                    $('#tb5_col1_avg').val(average.toFixed(2));
                } else if (data == "tb5_col2") {
                    $('#tb5_col2_avg').val(average.toFixed(2));
                } else if (data == "tb5_col3") {
                    $('#tb5_col3_avg').val(average.toFixed(2));
                } else if (data == "tb5_col4") {
                    $('#tb5_col4_avg').val(average.toFixed(2));
                }
            }


            //Calcualte Rank of tb 5
            var averageScores = [
                parseFloat($('#tb5_col1_avg').val()),
                parseFloat($('#tb5_col2_avg').val()),
                parseFloat($('#tb5_col3_avg').val()),
                parseFloat($('#tb5_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb5_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });

        }

        //table 6 function
        function tb6_col(val) {

            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb6_col1") {
                    $('#tb6_col1_avg').val(average.toFixed(2));
                } else if (data == "tb6_col2") {
                    $('#tb6_col2_avg').val(average.toFixed(2));
                } else if (data == "tb6_col3") {
                    $('#tb6_col3_avg').val(average.toFixed(2));
                } else if (data == "tb6_col4") {
                    $('#tb6_col4_avg').val(average.toFixed(2));
                }
            }


            //Calcualte Rank of tb 6
            var averageScores = [
                parseFloat($('#tb6_col1_avg').val()),
                parseFloat($('#tb6_col2_avg').val()),
                parseFloat($('#tb6_col3_avg').val()),
                parseFloat($('#tb6_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb6_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });

        }

        //table 7 function
        function tb7_col(val) {

            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb7_col1") {
                    $('#tb7_col1_avg').val(average.toFixed(2));
                } else if (data == "tb7_col2") {
                    $('#tb7_col2_avg').val(average.toFixed(2));
                } else if (data == "tb7_col3") {
                    $('#tb7_col3_avg').val(average.toFixed(2));
                } else if (data == "tb7_col4") {
                    $('#tb7_col4_avg').val(average.toFixed(2));
                }
            }

            //Calcualte Rank of tb 7
            var averageScores = [
                parseFloat($('#tb7_col1_avg').val()),
                parseFloat($('#tb7_col2_avg').val()),
                parseFloat($('#tb7_col3_avg').val()),
                parseFloat($('#tb7_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb7_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });
        }
    </script>
@endsection
