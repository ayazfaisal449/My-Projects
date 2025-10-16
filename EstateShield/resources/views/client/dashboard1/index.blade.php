@extends('client.layouts.master')
@section('style')
    <style>
        .card {
            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);
        }

        .main {
            max-width: 200px;
            width: 200px;
        }

        .has-search .form-control {
            padding-left: 2.375rem;
        }

        .has-search .form-control-feedback {
            position: absolute;
            z-index: 2;
            display: block;
            /* width: 2.375rem; */
            padding-left: 15px;
            height: 2.375rem;
            line-height: 2.375rem;
            text-align: center;
            pointer-events: none;
            color: #aaa;

        }

        .search:focus {
            display: block;
            border-bottom: 1px solid #aaa;
            border-radius: 2px;
        }
        .table thead {
            background-color: #01de98 !important;
            color: white !important;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row mt-3">
            <div class="card">
                <div class="card-body">
                    <div class="row m-3">
                        <div class="row ">
                            <div class="col-md-2 col-sm-12">
                            <span class=" pt-3 ">Total Estate Value </span>
                            <h5 style="color:#00DD97" id="sub_asset_total">$0.00</h5>
                            </div>
                            {{-- <div class="col-md-2 col-sm-12">
                                <span class=" pt-3 ">Total Liabilities Value </span>
                                <h5 style="color:#00DD97" >${{number_format(totalLiabilities(Auth::id()))  }}</h5>
                            </div> --}}
                            <div class="col-md-2 col-sm-12">
                                <span class=" pt-3 ">Net Estate Value </span>
                                <h5 style="color:#00DD97" id="net_asset_total">$0.00</h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-sm-12">

                                <div class="row">
                                    <div class="col-5 text-start">
                                        <div class="chart">
                                            <canvas id="pie-chart1" class="chart-canvas" height="160"></canvas>
                                        </div>
                                    </div>
                                    <div class="col-7 my-auto">
                                        <span class="badge badge-md badge-dot me-4 d-block text-start">
                                            <i style="background-color:#d7df23"></i>
                                            <span class="text-dark text-xs">Probate Assets</span>
                                        </span>
                                        <span class="badge badge-md badge-dot me-4 d-block text-start">
                                            <i style="background-color:#00acc1"></i>
                                            <span class="text-dark text-xs">Non-Probate Assets</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mt-5">
                                <div class="row">
                                    <div class="col-5 text-start">
                                        <div class="chart">
                                            <canvas id="pie-chart" class="chart-canvas" height="160"></canvas>
                                        </div>
                                    </div>
                                    <div class="col-7 my-auto">
                                        <span class="badge badge-md badge-dot me-4 d-block text-start">
                                            <i style="background-color:#00659B"></i>
                                            <span class="text-dark text-xs">Real Estate</span>
                                        </span>
                                        <span class="badge badge-md badge-dot me-4 d-block text-start">
                                            <i style="background-color:#14A0C0"></i>
                                            <span class="text-dark text-xs">Financial Accounts</span>
                                        </span>
                                        <span class="badge badge-md badge-dot me-4 d-block text-start">
                                            <i style="background-color:#01DE98"></i>
                                            <span class="text-dark text-xs">Life Insurance</span>
                                        </span>
                                        <span class="badge badge-md badge-dot me-4 d-block text-start">
                                            <i style="background-color:#4EE9F5"></i>
                                            <span class="text-dark text-xs">Business Interest</span>
                                        </span>
                                        <span class="badge badge-md badge-dot me-4 d-block text-start">
                                            <i style="background-color:#FFB456"></i>
                                            <span class="text-dark text-xs">Other</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="d-flex justify-content-between m-3 ">
                        <div>Assets</div>
                        <div>
                            <button class="btn btn-3d btn-primary  btn-sm ms-auto mb-0 " type="button" title="Send"
                                data-bs-toggle="modal" data-bs-target="#AddAssetModal">Add Asset</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead style="background-color: #F4F6F8;border-radius: 10px !important;">
                                <tr>
                                    <th class="text-xs font-weight-bolder  " style="text-transform: none;">
                                        <div>
                                            <div class="d-flex mb-0  ">
                                                <div class="form-check my-auto">
                                                    <input class="form-check-input customCheckhead" type="checkbox">
                                                </div>
                                                Asset
                                            </div>
                                        </div>
                                    </th>

                                    <th class="px-2  text-xs font-weight-bolder " style="text-transform: none;">Type </th>
                                    <th class="text-xs px-2  font-weight-bolder " style="text-transform: none;"> Is probate
                                    </th>
                                    <th class="text-xs px-2  font-weight-bolder " style="text-transform: none;">Asset Value
                                    </th>

                                    <th class="text-center text-xs font-weight-bolder " style="text-transform: none;">Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($trustRealEstate as $realestate)
                                    <tr>
                                        <td>
                                            <div>
                                                <div class="d-flex px-3 mb-0  ">
                                                    <div class="form-check my-auto pe-2">
                                                        <input class="form-check-input" type="checkbox" id="customCheck1">
                                                    </div>
                                                    <span class="material-symbols-outlined  text-info ml-2">
                                                        <img class="avatar avatar-lg avatar-xs rounded-circle"
                                                            alt="Image placeholder"
                                                            src="{{ asset('backend/assets/img/default_icon.png') }}">
                                                    </span>
                                                    <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                        {{ $realestate->asset_realestate_address ?? 'NA' }}<br />{{ $realestate->realestate_asset_type == 1 ? 'Trust Asset' : 'Non-Trust Asset' }}
                                                    </p>

                                                </div>
                                            </div>
                                        </td>
                                        <td class=" text-dark">
                                            <button class="badge border-none badge-info  px-4 py-2" style="border:none">Real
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
                                                <a href="javascript:;" class="text-secondary" id="dropdownMarketingCard"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="material-icons text-xl">more_vert</i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                    aria-labelledby="dropdownMarketingCard">
                                                    <li class="d-flex">
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto"
                                                                    onclick="editAsset({{ $realestate->id }}, 1)">
                                                                    Edit
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto"
                                                                    onclick="viewAsset({{ $realestate->id }}, 1)">
                                                                    View
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto">
                                                                    <form class="d-inline-block"
                                                                        action="{{ route('delete.trust.assets', [$realestate->id, 1]) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit"
                                                                            class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                                                            id="delete">
                                                                            Delete
                                                                        </button>
                                                                    </form>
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
                                                    <div class="form-check my-auto pe-2">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="customCheck1">
                                                    </div>
                                                    <span class="material-symbols-outlined  text-info ml-2">
                                                        <img class="avatar avatar-lg avatar-xs rounded-circle"
                                                            alt="Image placeholder"
                                                            src="{{ asset('backend/assets/img/default_icon.png') }}">
                                                    </span>
                                                    <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                        {{ $businessIntrest->asset_business_name ?? 'NA' }}<br />{{ $businessIntrest->business_asset_type == 1 ? 'Trust Asset' : 'Non-Trust Asset' }}
                                                    </p>

                                                </div>
                                            </div>
                                        </td>
                                        <td class=" text-dark">
                                            <button class="badge border-none badge-success  px-2 py-2"
                                                style="border:none">Business Interest</button>
                                        </td>
                                        <td class="text-xs text-dark">
                                            {{ $businessIntrest->assets_business_probate == 1 ? 'Yes' : 'No' }}</td>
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
                                                <a href="javascript:;" class="text-secondary" id="dropdownMarketingCard"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="material-icons text-xl">more_vert</i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                    aria-labelledby="dropdownMarketingCard">
                                                    <li class="d-flex">
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto"
                                                                    onclick="editAsset({{ $businessIntrest->id }}, 2)">
                                                                    Edit
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto"
                                                                    onclick="viewAsset({{ $businessIntrest->id }}, 2)">
                                                                    View
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto">
                                                                    <form class="d-inline-block"
                                                                        action="{{ route('delete.trust.assets', [$businessIntrest->id, 2]) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit"
                                                                            class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                                                            id="delete">
                                                                            Delete
                                                                        </button>
                                                                    </form>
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
                                                    <div class="form-check my-auto pe-2">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="customCheck1">
                                                    </div>
                                                    <span class="material-symbols-outlined  text-info ml-2">
                                                        <img class="avatar avatar-lg avatar-xs rounded-circle"
                                                            alt="Image placeholder"
                                                            src="{{ asset('backend/assets/img/default_icon.png') }}">
                                                    </span>
                                                    <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                        {{ $lifeInsurance->insurance_company_name ?? 'NA' }}<br />{{ $lifeInsurance->lifeinsurance_asset_type == 1 ? 'Trust Asset' : 'Non-Trust Asset' }}
                                                    </p>

                                                </div>
                                            </div>
                                        </td>
                                        <td class=" text-dark">
                                            <button class="badge border-none badge-info  px-4 py-2"
                                                style="border:none">Life Insurance</button>
                                        </td>
                                        <td class="text-xs text-dark">
                                            {{ $lifeInsurance->life_insurance_probate == 1 ? 'Yes' : 'No' }}</td>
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
                                                <a href="javascript:;" class="text-secondary" id="dropdownMarketingCard"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="material-icons text-xl">more_vert</i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                    aria-labelledby="dropdownMarketingCard">
                                                    <li class="d-flex">
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto"
                                                                    onclick="editAsset({{ $lifeInsurance->id }}, 3)">
                                                                    Edit
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto"
                                                                    onclick="viewAsset({{ $lifeInsurance->id }}, 3)">
                                                                    View
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto">
                                                                    <form class="d-inline-block"
                                                                        action="{{ route('delete.trust.assets', [$lifeInsurance->id, 3]) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit"
                                                                            class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                                                            id="delete">
                                                                            Delete
                                                                        </button>
                                                                    </form>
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
                                                    <div class="form-check my-auto pe-2">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="customCheck1">
                                                    </div>
                                                    <span class="material-symbols-outlined  text-info ml-2">
                                                        <img class="avatar avatar-lg avatar-xs rounded-circle"
                                                            alt="Image placeholder"
                                                            src="{{ asset('backend/assets/img/default_icon.png') }}">
                                                    </span>
                                                    <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                        {{ $financialAssets->financial_institute_name ?? 'NA' }}<br />{{ $financialAssets->financial_asset_type == 1 ? 'Trust Asset' : 'Non-Trust Asset' }}
                                                    </p>

                                                </div>
                                            </div>
                                        </td>
                                        <td class=" text-dark">
                                            <button class="badge border-none badge-success  px-3 py-2"
                                                style="border:none">Financial Assets</button>
                                        </td>
                                        <td class="text-xs text-dark">
                                            {{ $financialAssets->assets_finance_probate == 1 ? 'Yes' : 'No' }}</td>
                                        <td class="text-xs text-dark">
                                            @if(isset($financialAssets->asset_finance_estimated) && is_numeric($financialAssets->asset_finance_estimated))
                                            ${{ number_format($financialAssets->asset_finance_estimated) ?? '0' }}
                                            <br />{{ $financialAssets->created_at->format('d-m-y') }}
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td class="align-middle text-center">

                                            <p class="text-xs font-weight-normal mb-0">
                                            <div class="dropstart">
                                                <a href="javascript:;" class="text-secondary" id="dropdownMarketingCard"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="material-icons text-xl">more_vert</i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                    aria-labelledby="dropdownMarketingCard">
                                                    <li class="d-flex">
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto"
                                                                    onclick="editAsset({{ $financialAssets->id }}, 4)">
                                                                    Edit
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto"
                                                                    onclick="viewAsset({{ $financialAssets->id }}, 4)">
                                                                    View
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex align-items-center py-1">
                                                            <div class="ms-2">
                                                                <h6 class="text-xs font-weight-normal my-auto">
                                                                    <form class="d-inline-block"
                                                                        action="{{ route('delete.trust.assets', [$financialAssets->id, 4]) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit"
                                                                            class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                                                            id="delete">
                                                                            Delete
                                                                        </button>
                                                                    </form>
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
                                 <!--Liabilities-->
                                 @if (!empty($liabilities))
                                 @foreach ($liabilities as $liability)
                                     <tr>
                                         <td>
                                             <div>
                                                 <div class="d-flex px-3 mb-0  ">
                                                     <div
                                                         class="form-check my-auto pe-2">
                                                         <input
                                                             class="form-check-input"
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
                                                         {{ $liability->name ?? 'NA' }}<br />{{ $liability->address??'' }}
                                                     </p>

                                                 </div>
                                             </div>
                                         </td>
                                         <td class=" text-dark">
                                             <button
                                                 class="badge border-none badge-danger  px-2 py-2"
                                                 style="border:none;min-width:143px;">{{ $liability->type??'' }}</button>
                                         </td>
                                         <td class="text-xs text-dark">
                                            no
                                         </td>
                                         <td class="text-xs text-dark">
                                            @if(isset($liability->outstanding_balance) && is_numeric($liability->outstanding_balance))
                                             ${{ number_format($liability->outstanding_balance) ?? '0' }}
                                             @else
                                                0
                                            @endif
                                             <br />{{ $liability->created_at->format('d-m-y') }}
                                         </td>

                                         <td class="align-middle text-center">

                                             <p
                                                 class="text-xs font-weight-normal mb-0">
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
                                                                     onclick="editAsset({{ $liability->id }}, 5)">
                                                                     Edit
                                                                 </h6>
                                                             </div>
                                                         </div>
                                                     </li>
                                                     <li>
                                                         <div
                                                             class="d-flex align-items-center py-1">
                                                             <div class="ms-2">
                                                                 <h6 class="text-xs font-weight-normal my-auto"
                                                                     onclick="viewAsset({{ $liability->id }}, 5)">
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
                                                                     <form
                                                                         class="d-inline-block"
                                                                         action="{{ route('delete.trust.assets', [$liability->id, 5]) }}"
                                                                         method="POST">
                                                                         @csrf
                                                                         @method('DELETE')
                                                                         <button
                                                                             type="submit"
                                                                             class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                                                             id="delete">
                                                                             Delete
                                                                         </button>
                                                                     </form>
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
                             @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ------------------------------------------------------------------Asset Modal 1--------------------------------------------------------------------- -->
    <div class="modal fade" id="AddAssetModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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
                    <form action="{{ route('add.trust.assets') }}" method="POST">
                        @csrf
                        <input type="hidden" class="form-control realestateAddress" name="user_id"
                            value ="{{ Auth::id() }}">
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Ownership Asset Type<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">

                                <select class="form-control" name="ownershep_type" required
                                    onchange="OwnershipAssetType(this)">
                                    <option value="" disabled selected>Ownership Asset Type</option>
                                    <option value="1">Real Estate Assets</option>
                                    <option value="2">Business Assets</option>
                                    <option value="3">Life Insurance Assets</option>
                                    <option value="4">Financial Assets</option>
                                    <option value="5">Liabilities</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 reaEstatessAssets d-none">
                            <input type="hidden" class="form-control" name="asset_unique_id"
                            value="{{ \Illuminate\Support\Str::random(4) . rand(100000, 999999) }}" readonly>
                            <div class="row mb-2">
                                <h6 class="my-0 text-xs">Physical Address<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control realestateAddress"
                                        name="asset_realestate_address" placeholder="Street Address, City, State, Zip Code" required>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <h6 class="my-0 text-xs">How is property owned<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline mb-3">

                                    <select id="" class="form-control realestateDisable"
                                        name="realestate_property_owned" onchange="propertyOwnership(this)">
                                        <option value="#" selected disabled>How is property owned</option>
                                        <option value="1">Community Property with Survivorship Rights </option>
                                        <option value="3">Individual/Sole ownership </option>
                                        <option value="4"> Joint Ownership </option>
                                        <option value="6">Tenancy In Common</option>
                                        <option value="7">Tenants by Entirety </option>
                                        <option value="8">Trust</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <h6 class="my-0 text-xs">Property ID Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control realestateDisable"
                                        name="realestate_id_number" placeholder="Enter Property Tax ID Number">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <h6 class="my-0 text-xs">Who/What Entity Owns It<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control realestateDisable relative_settlor_select "
                                        name="realestate_entity_owned" required >
                                        <option value="#" selected disabled>Select Owner </option>
                                        <option value="1">
                                            {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                        </option>

                                        @if (isset($basicInfo->creators[1]))
                                            <option value="2">
                                                {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}
                                            </option>
                                            <option value="both">
                                                Both
                                            </option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <h6 class="my-0 text-xs">Estimate Value</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control estimateValue realestateDisable"
                                        name="realestate_estimated" placeholder="Enter numerical values only">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <p class="pt-4"><span>Asset Type?</span>
                                    <label class="propertyAssetTrust d-none">
                                        <input type="radio" name="realestate_asset_type" value="1"
                                            class="ms-5 me-2 trustProperty d-none " id="trustPropertyAsset" />Trust
                                    </label>
                                    <label class="propertyAssetNonTrust d-none">
                                        <input type="radio" name="realestate_asset_type" value="2"
                                            class="ms-2 me-3 d-none " id="NontrustPropertyAsset" />Non-Trust
                                    </label>
                                </p>
                            </div>
                            <p class="pt-4"><span>Subject to probate?</span>
                                <label class="account_typeYes d-none">
                                    <input type="radio" name="realestate_probate" value="1" id="account_typeYes"
                                        class="ms-5 me-2 d-none  probateType" />Yes
                                </label>
                                <label class="account_typeNo d-none">
                                    <input type="radio" name="realestate_probate" value="0" id="account_typeNo"
                                        class="ms-2 me-3 d-none  probateType" />No
                                </label>
                            </p>
                        </div>

                        <!--Business Assets-->
                        <div class="col-12 businessAssets  d-none">
                            <input type="hidden" class="form-control" name="business_unique_id"
                            value="{{ \Illuminate\Support\Str::random(4) . rand(100000, 999999) }}" readonly>
                            <div class="row">
                                <h6 class="my-0 text-xs">Name of Business<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control businessName" name="asset_business_name"  placeholder="e.g. ABC Sales, LLC"
                                        required>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">How Is Your Interest In The Business Owned</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <select id="" class="form-control businessNameValidation"
                                        name="asset_business_owned" onchange="businessOwned(this)">
                                        <option value="#" selected disabled>How Is Your Interest In The Business Owned
                                        </option>
                                        <option value="1">By a Corporation </option>
                                        <option value="2">By an Individual or Sole Proprietor</option>
                                        <option value="3">By a Limited Liability Company</option>
                                        <option value="4"> Joint Ownership or Partnership</option>
                                        <option value="5">By a Trust</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Who/What Entity Owns It</h6>
                                {{-- <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control businessNameValidation"
                                        name="business_entity_owns" placeholder="e.g. John Doe, John Doe & Jane Doe, Doe Trust, Doe Parent Company">
                                </div> --}}
                                <div class="input-group input-group-outline mb-3">
                                <select class="form-control realestateDisable relative_settlor_select "
                                        name="business_entity_owns" required >
                                        <option value="#" selected disabled>Select Owner </option>
                                        <option value="1">
                                            {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                        </option>

                                        @if (isset($basicInfo->creators[1]))
                                            <option value="2">
                                                {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}
                                            </option>
                                            <option value="both">
                                                Both
                                            </option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">% Ownership</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="number" min="0" class="form-control businessNameValidation"
                                        name="asset_business_ownership" placeholder="Enter the % of the business John Doe Owns">
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Estimated Value</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" min="0"
                                        class="form-control businessNameValidation probateCalculate estimateValue"
                                        name="asset_business_estimated" placeholder="Enter numerical values only">
                                </div>
                            </div>
                            <div class="row">
                                <p class="pt-4"><span>Asset Type?</span>
                                    <label class="BusinessTrustAsset d-none">
                                        <input type="radio" name="business_asset_type" value="1"
                                            class="ms-5 me-2 d-none   trustBusiness" id="trustBusinessAsset" />Trust
                                    </label>
                                    <label class="BusinessNonTrustAsset d-none">
                                        <input type="radio" name="business_asset_type" value="2"
                                            class="ms-2 me-3 d-none  " id="NontrustBusinessAsset" />Non-Trust
                                    </label>
                                </p>
                            </div>
                            <div class="row">
                                <p class="pt-4"><span>Subject to probate?</span>
                                    <label class="d-none account_typeYes">
                                        <input type="radio" name="assets_business_probate" value="1"
                                            id="account_typeYes" class="ms-5 me-2 d-none  probateType" />Yes
                                    </label>
                                    <label class="d-none account_typeNo">
                                        <input type="radio" name="assets_business_probate" value="0"
                                            id="account_typeNo" class="ms-2 me-3 d-none  probateType" />No
                                    </label>
                                </p>
                            </div>

                        </div>
                        <!--Life Insurance Assets-->
                        <div class=" lifeInsuranceAssets d-none">
                            <input type="hidden" class="form-control" name="insurance_unique_id"
                        value="{{ \Illuminate\Support\Str::random(4) . rand(100000, 999999) }}" readonly>
                            <div class="row">
                                <h6 class="my-0 text-xs">Insurance Company<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control insuranceCompanyName"
                                        name="insurance_company_name" placeholder="e.g. ABC Insurance Co." required>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Type of Beneficiary</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label"> </label>
                                    <select class="form-control insuranceCompanyDisable" name="insurance_beneficiary_type"
                                        onchange="beneficiaryType(this)">
                                        <option value="#" selected disabled>Type of Beneficiary</option>
                                        <option value="1">Life insurance lists you, your estate, or has no one listed
                                            as
                                            the beneficiary</option>
                                        <option value="2">Life insurance that lists someone else, other than you, as
                                            the
                                            beneficiary</option>
                                        <option value="3">Life insurance that lists a trust/business as the
                                            beneficiary
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <h6 class="my-0 text-xs">Policy Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control insuranceCompanyDisable"
                                        name="insurance_policy_number" placeholder="e.g. 123456-789">
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Death Benefit</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" min="0"
                                        class="form-control insuranceCompanyDisable probateCalculate estimateValue"
                                        name="insurance_death_benefit" placeholder="Enter amount of insurance coverage">
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Who's Life Is Insured</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control insuranceCompanyDisable"
                                        name="who_life_insured" placeholder="Enter First Middle Last name">
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Who/What Entity Owns It</h6>
                                {{-- <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control insuranceCompanyDisable"
                                        name="insurance_entity_owns" placeholder="Enter First Middle Last name">
                                </div> --}}
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control realestateDisable relative_settlor_select "
                                        name="insurance_entity_owns" required >
                                        <option value="#" selected disabled>Select Owner </option>
                                        <option value="1">
                                            {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                        </option>

                                        @if (isset($basicInfo->creators[1]))
                                            <option value="2">
                                                {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}
                                            </option>
                                            <option value="both">
                                                Both
                                            </option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <p class="pt-4"><span>Asset Type?</span>
                                    <label class="insuranceTrustAsset d-none">
                                        <input type="radio" name="lifeinsurance_asset_type" value="1"
                                            class="ms-5 me-2 d-none  " id="trustInsuranceAsset" />Trust
                                    </label>
                                    <label class="insuranceNonTrustAsset d-none">
                                        <input type="radio" name="lifeinsurance_asset_type" value="2"
                                            class="ms-2 me-3 d-none  nonTrustInsurance" id="NontrustInsuranceAsset" />Non-Trust
                                    </label>
                                </p>
                            </div>
                            <div class="row">
                                <p class="pt-4"><span>Subject to probate?</span>
                                    <label class="d-none account_typeYes">
                                        <input type="radio" name="life_insurance_probate" value="1"
                                            id="account_typeYes" class="ms-5 d-none  me-2 probateType" />Yes
                                    </label>
                                    <label class="d-none account_typeNo">
                                        <input type="radio" name="life_insurance_probate" value="0"
                                            id="account_typeNo" class="ms-2 d-none  me-3 probateType" />No
                                    </label>
                                </p>
                            </div>
                        </div>
                        <!--Financial Assets -->
                        <div class="financialAssets d-none">
                            <input type="hidden" class="form-control" name="financial_unique_id"
                            value="{{ \Illuminate\Support\Str::random(4) . rand(100000, 999999) }}" readonly>
                            <div class="row">
                                <h6 class="my-0 text-xs">Name Of Financial Institution<sup class="text-danger ">*</sup>
                                </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control financialInstitute"
                                        name="financial_institute_name" placeholder="e.g. ABC Bank">
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Type of Account</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label"></label>
                                    <select class="form-control financialInstituteDisable" onchange="accoountType(this)"
                                        name="financial_account_type">
                                        <option selected disabled>Type of Account</option>
                                        <option value="2">Account with payable on death or transfer on death
                                            beneficiaries
                                        </option>
                                        <option value="3">Individual</option>
                                        <option value="4">Investment/Retirement Account with beneficiaries</option>
                                        <option value="5">Investment/Retirement Account without beneficiaries</option>
                                        <option value="6">Joint Account</option>
                                        <option value="7">Account owned by a trust or a business that is owned by a
                                            trust</option>
                                        <option value="8">Account owned by a business that is NOT owned by a trust
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Who/What Entity Owns It</h6>

                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">
                                    </label>
                                    <select class="form-control realestateDisable relative_settlor_select "
                                        name="financial_entity_owns" required >
                                        <option value="#" selected disabled>Select Owner </option>
                                        <option value="1">
                                            {{ $basicInfo?->creators[0]?->settlor_name ?? '' }}
                                        </option>

                                        @if (isset($basicInfo->creators[1]))
                                            <option value="2">
                                                {{ $basicInfo?->creators[1]?->settlor_name ?? '' }}
                                            </option>
                                            <option value="both">
                                                Both
                                            </option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Account Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control financialInstituteDisable"
                                        name="financial_account_number" placeholder="e.g. 123456-789" required>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Estimated Value</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" min="0"
                                        class="form-control financialInstituteDisable probateCalculate estimateValue"
                                        name="asset_finance_estimated" placeholder="Enter numerical values only">
                                </div>
                            </div>
                            <div class="row">

                                <p class="pt-4"><span>Asset Type?</span>
                                    <label class="financialTrustAsset d-none">
                                        <input type="radio" name="financial_asset_type" value="1"
                                            class="ms-5 me-2 d-none " id="financialtypeYes" />Trust
                                    </label>
                                    <label class="financialNonTrustAsset d-none">
                                        <input type="radio" name="financial_asset_type" value="2"
                                            class="ms-2 me-3 d-none " id="financialtypeNo" />Non-Trust
                                    </label>
                                </p>
                            </div>
                            <div class="row">
                                <p class="pt-4"><span>Subject to probate?</span>
                                    <label class=" account_typeYes d-none">
                                        <input type="radio" name="assets_finance_probate" value="1"
                                            id="account_typeYes" class="ms-5 d-none  me-2 probateType" />Yes
                                    </label>
                                    <label class="account_typeNo d-none">
                                        <input type="radio" name="assets_finance_probate" value="0"
                                            id="account_typeNo" class="ms-2 d-none  me-3 probateType" />No
                                    </label>
                                </p>
                            </div>

                        </div>
                         <!--Due Liabilities Assets -->
                         <div class="liabilitiesDue d-none">
                            <div class="row">
                                <h6 class="my-0 text-xs">Liability Type<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label"></label>
                                    <select class="form-control"
                                        name="liability_type" required >
                                        <option selected disabled>Select Liability Type</option>
                                        <option value="mortgages">Mortgages </option>
                                        <option value="student_loan">Student Loan</option>
                                        <option value="vehicle_loan">Vehicle Loan</option>
                                        <option value="personal_loan">Personal Loan</option>
                                        <option value="credit_card">Credit Card</option>
                                        <option value="other_liability" >Other Liability</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Lender Name</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control mortgagesLender" name="name" required>
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Lender Address</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control mortgagesLenderDisable"
                                        name="address" >
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Lender Telephone </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control mortgagesLenderDisable"
                                        name="telephone" >
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Account Number</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control  mortgagesLenderDisable"
                                        name="account_number">
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Outstanding balance </h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control estimateLiability liabilityCalculate  mortgagesLenderDisable"
                                        name="outstanding_balance" >
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Minimum Monthly Payment</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control  mortgagesLenderDisable"
                                        name="monthly_payment">
                                </div>
                            </div>
                            <div class="row">
                                <h6 class="my-0 text-xs">Scheduled Pay-off Date (if applicable)</h6>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control  mortgagesLenderDisable"
                                        name="payoff_date">
                                </div>
                            </div>
                          </div>
                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                data-bs-dismiss="modal" aria-label="Close"
                                class="btn btn-sm py-2  btn_base_color text-white">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- ------------------------------------------------------------------ Edit Asset Modal 1--------------------------------------------------------------------- -->
    <div class="modal fade ms-4" id="edit_asset" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div id="getmodalbody" class="modal-dialog modal-dialog-centered" role="document">
        </div>
    </div>

    <!-- ------------------------------------------------------------------ view Asset Modal 1--------------------------------------------------------------------- -->
    <div class="modal fade ms-4" id="view_asset" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div id="viewmodalbody" class="modal-dialog modal-dialog-centered" role="document">
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('js/onboarding-validation.js') }}"></script>
    <script>
        function updateTextView(_obj) {

            var num = getNumber(_obj.val());
            if (num == 0) {
                _obj.val('');
            } else {
                _obj.val(num.toLocaleString());
            }
        }

        function getNumber(_str) {
            var arr = _str.split('');
            var out = new Array();
            for (var cnt = 0; cnt < arr.length; cnt++) {
                if (isNaN(arr[cnt]) == false) {
                    out.push(arr[cnt]);
                }
            }
            return Number(out.join(''));
        }
        $(document).ready(function() {
            $('.estimateValue').on('keyup', function() {
                updateTextView($(this));
            });
        });

        function estimateValuekeyup(obj) {
            updateTextView($(obj));
        }
    </script>

<script>
    function updateTextView2(_obj) {

        var num = getNumber(_obj.val());
        if (num == 0) {
            _obj.val('');
        } else {
            _obj.val(num.toLocaleString());
        }
    }

    function getNumber(_str) {
        var arr = _str.split('');
        var out = new Array();
        for (var cnt = 0; cnt < arr.length; cnt++) {
            if (isNaN(arr[cnt]) == false) {
                out.push(arr[cnt]);
            }
        }
        return Number(out.join(''));
    }
    $(document).ready(function() {
        $('.estimateLiability').on('keyup', function() {
            updateTextView2($(this));
        });
    });

    function estimateLiabilitykeyup(obj) {
        updateTextView2($(obj));
    }
</script>

    <script>
        function editAsset(id, type) {
            const assetId = id; // Rename the constant to avoid a naming conflict
            const assetType = type;
            var url = "{{ route('edit.trust.asset', [':id', ':type']) }}"; // Use an array for route parameters
            url = url.replace(':id', assetId).replace(':type', assetType); // Replace placeholders separately
            $.ajax({
                type: 'get',
                url: url,
                success: function(result) {
                    console.log(result);
                    $('#edit_asset').modal('show');
                    $("#getmodalbody").html(result);
                },
                error: function(error) {
                    // Handle error
                    console.log(error);
                }
            });
        }
    </script>
    <script>
        function viewAsset(id, type) {
            const assetId = id; // Rename the constant to avoid a naming conflict
            const assetType = type;
            var url = "{{ route('view.trust.asset', [':id', ':type']) }}"; // Use an array for route parameters
            url = url.replace(':id', assetId).replace(':type', assetType); // Replace placeholders separately
            $.ajax({
                type: 'get',
                url: url,
                success: function(result) {
                    console.log(result);
                    $('#view_asset').modal('show');
                    $("#viewmodalbody").html(result);
                },
                error: function(error) {
                    // Handle error
                    console.log(error);
                }
            });
        }
    </script>

<script>
    function OwnershipAssetType(val) {
        // Disable input fields in all divs with the 'd-none' class
        $('.d-none input, .d-none select').prop('disabled', true);

        var data = $(val).val();

        if (data == 1) {
            // Show the selected div
            $('.reaEstatessAssets').removeClass('d-none');
            // Enable input fields within the shown div
            $('.reaEstatessAssets input, .reaEstatessAssets select').prop('disabled', false);

            // Disable input fields in other divs
            $('.businessAssets, .lifeInsuranceAssets, .financialAssets, .liabilitiesDue').addClass('d-none');
            // Disable input fields in all divs with the 'd-none' class
            $('.d-none input, .d-none select').prop('disabled', true);
        }
        if (data == 2) {
            $('.businessAssets').removeClass('d-none');
            $('.businessAssets input, .businessAssets select').prop('disabled', false);
            // Disable input fields in other divs
            $('.reaEstatessAssets, .lifeInsuranceAssets, .financialAssets, .liabilitiesDue').addClass('d-none');
            // Disable input fields in all divs with the 'd-none' class
            $('.d-none input, .d-none select').prop('disabled', true);

        }
        if (data == 3) {
            $('.lifeInsuranceAssets').removeClass('d-none');
            $('.lifeInsuranceAssets input, .lifeInsuranceAssets select').prop('disabled', false);

            // Disable input fields in other divs
            $('.businessAssets, .reaEstatessAssets, .financialAssets, .liabilitiesDue').addClass('d-none');
            // Disable input fields in all divs with the 'd-none' class
            $('.d-none input, .d-none select').prop('disabled', true);
        }
        if (data == 4) {
            $('.financialAssets').removeClass('d-none');
            $('.financialAssets input, .financialAssets select').prop('disabled', false);

            // Disable input fields in other divs
            $('.lifeInsuranceAssets, .businessAssets, .reaEstatessAssets, .liabilitiesDue').addClass('d-none');
            // Disable input fields in all divs with the 'd-none' class
            $('.d-none input, .d-none select').prop('disabled', true);
        }
        if (data == 5) {
            $('.liabilitiesDue').removeClass('d-none');
            $('.liabilitiesDue input, .liabilitiesDue select').prop('disabled', false);

            // Disable input fields in other divs
            $('.lifeInsuranceAssets, .businessAssets, .reaEstatessAssets, .financialAssets').addClass('d-none');
            // Disable input fields in all divs with the 'd-none' class
            $('.d-none input, .d-none select').prop('disabled', true);
        }
        $('.probateType').prop('disabled', false);

    }
</script>

    <script>
        //Real Assets  probate auto select
        function propertyOwnership(val) {

            var data = $(val).val();
            if (data == 6 || data == 3) {

                $(val).parent().parent().parent().find('.account_typeNo').addClass('d-none');
                $(val).parent().parent().parent().find('.account_typeYes').removeClass('d-none');
                $(val).parent().parent().parent().find('#account_typeYes').prop('checked', true);

            } else {
                $(val).parent().parent().parent().find('.account_typeYes').addClass('d-none');
                $(val).parent().parent().parent().find('.account_typeNo').removeClass('d-none');
                $(val).parent().parent().parent().find('#account_typeNo').prop('checked', true);
            }
            //asset type trust asset or non trust asset show hide
            if (data == 8) {
                // Hide 'Trust Asset' option
                $(val).parent().parent().parent().find('.propertyAssetTrust').removeClass('d-none');
                $(val).parent().parent().parent().find('#trustPropertyAsset').prop('checked', true);
                $(val).parent().parent().parent().find('#trustPropertyAsset').prop('disabled', false);
                $(val).parent().parent().parent().find('.propertyAssetNontrust').addClass('d-none');

            } else {
                $(val).parent().parent().parent().find('.propertyAssetNonTrust').removeClass('d-none');
                $(val).parent().parent().parent().find('#NontrustPropertyAsset').prop('checked', true);
                $(val).parent().parent().parent().find('#NontrustPropertyAsset').prop('disabled', false);
                $(val).parent().parent().parent().find('.propertyAssetTrust').addClass('d-none');

            }
            // $('.trustProperty').prop('disabled', false);

        }
        //Business Interests probate auto select
        function businessOwned(val) {

            var data = $(val).val();
            if (data == 2) {

                $(val).parent().parent().parent().find('.account_typeNo').addClass('d-none');
                $(val).parent().parent().parent().find('.account_typeYes').removeClass('d-none');
                $(val).parent().parent().parent().find('#account_typeYes').prop('checked', true);

            } else {
                $(val).parent().parent().parent().find('.account_typeYes').addClass('d-none');
                $(val).parent().parent().parent().find('.account_typeNo').removeClass('d-none');
                $(val).parent().parent().parent().find('#account_typeNo').prop('checked', true);
            }

            if (data == 5) {
                // Show 'Trust Asset' option
                $(val).parent().parent().parent().find('.BusinessTrustAsset').removeClass('d-none');
                $(val).parent().parent().parent().find('#trustBusinessAsset').prop('checked', true);
                $(val).parent().parent().parent().find('#trustBusinessAsset').prop('disabled', false);
                $(val).parent().parent().parent().find('.BusinessNonTrustAsset').addClass('d-none');

            } else {
                $(val).parent().parent().parent().find('.BusinessNonTrustAsset').removeClass('d-none');
                $(val).parent().parent().parent().find('#NontrustBusinessAsset').prop('checked', true);
                $(val).parent().parent().parent().find('#NontrustBusinessAsset').prop('disabled', false);
                $(val).parent().parent().parent().find('.BusinessTrustAsset').addClass('d-none');

            }
            // $('.trustBusiness').prop('disabled', false);

        }
        //Life Insurance probate auto select
        function beneficiaryType(val) {

            var data = $(val).val();
            if (data == 1) {

                $(val).parent().parent().parent().find('.account_typeNo').addClass('d-none');
                $(val).parent().parent().parent().find('.account_typeYes').removeClass('d-none');
                $(val).parent().parent().parent().find('#account_typeYes').prop('checked', true);

            } else {
                $(val).parent().parent().parent().find('.account_typeYes').addClass('d-none');
                $(val).parent().parent().parent().find('.account_typeNo').removeClass('d-none');
                $(val).parent().parent().parent().find('#account_typeNo').prop('checked', true);
            }

            if (data == 3) {
                // Show 'Trust Asset' option
                $(val).parent().parent().parent().find('.insuranceTrustAsset').removeClass('d-none');
                $(val).parent().parent().parent().find('#trustInsuranceAsset').prop('checked', true);
                $(val).parent().parent().parent().find('.insuranceNonTrustAsset').addClass('d-none');
                $(val).parent().parent().parent().find('#trustInsuranceAsset').prop('disabled', false);

            } else {
                $(val).parent().parent().parent().find('.insuranceNonTrustAsset').removeClass('d-none');
                $(val).parent().parent().parent().find('#NontrustInsuranceAsset').prop('checked', true);
                $(val).parent().parent().parent().find('.insuranceTrustAsset').addClass('d-none');
                $(val).parent().parent().parent().find('#NontrustInsuranceAsset').prop('disabled', false);
            }
            // $('.nonTrustInsurance').prop('disabled', false);

        }
        //Financial Assets  probate auto select
        function accoountType(val) {

            var data = $(val).val();
            if (data == 2 || data == 4 || data == 6) {
                $(val).parent().parent().parent().find('.account_typeYes').addClass('d-none');
                $(val).parent().parent().parent().find('.account_typeNo').removeClass('d-none');
                $(val).parent().parent().parent().find('#account_typeNo').prop('checked', true);

            } else {
                $(val).parent().parent().parent().find('.account_typeNo').addClass('d-none');
                $(val).parent().parent().parent().find('.account_typeYes').removeClass('d-none');
                $(val).parent().parent().parent().find('#account_typeYes').prop('checked', true);

            }

            if (data == 2 || data == 4 || data == 6 || data == 8) {
                // Hide 'Trust Asset' option
                $(val).parent().parent().parent().find('.financialTrustAsset').addClass('d-none');
                $(val).parent().parent().parent().find('.financialNonTrustAsset').removeClass('d-none');
                $(val).parent().parent().parent().find('#financialtypeNo').prop('checked', true);
                $(val).parent().parent().parent().find('#financialtypeNo').prop('disabled', false);


            } else {

                $(val).parent().parent().parent().find('.financialTrustAsset').removeClass('d-none');
                $(val).parent().parent().parent().find('.financialNonTrustAsset').addClass('d-none');
                $(val).parent().parent().parent().find('#financialtypeYes').prop('checked', true);
                $(val).parent().parent().parent().find('#financialtypeYes').prop('disabled', false);
            }
        }
    </script>
    <script>
          var totalRealEstatevalue = {{ $trustRealEstate->filter(function($item) {
        return is_numeric($item->realestate_estimated) && $item->realestate_estimated != '';
    })->sum('realestate_estimated') ?? 0 }};

    var totalBusinessValue = {{ $trustBusinessIntrest->filter(function($item) {
        return is_numeric($item->asset_business_estimated) && $item->asset_business_estimated != '';
    })->sum('asset_business_estimated') ?? 0 }};

    var totalLifeInsuranceAssets = {{ $trustLifeInsurance->filter(function($item) {
        return is_numeric($item->insurance_death_benefit) && $item->insurance_death_benefit != '';
    })->sum('insurance_death_benefit') ?? 0 }};

    var totalFinancialAssets = {{ $trustFinancialAssets->filter(function($item) {
        return is_numeric($item->asset_finance_estimated) && $item->asset_finance_estimated != '';
    })->sum('asset_finance_estimated') ?? 0 }};


    var totalProbateassets =
        {{ $trustRealEstate->where('realestate_probate', 1)->filter(function($item) {
            return is_numeric($item->realestate_estimated) && $item->realestate_estimated != '';
        })->sum('realestate_estimated') ?? 0 }} +
        {{ $trustBusinessIntrest->where('assets_business_probate', 1)->filter(function($item) {
            return is_numeric($item->asset_business_estimated) && $item->asset_business_estimated != '';
        })->sum('asset_business_estimated') ?? 0 }} +
        {{ $trustLifeInsurance->where('life_insurance_probate', 1)->filter(function($item) {
            return is_numeric($item->insurance_death_benefit) && $item->insurance_death_benefit != '';
        })->sum('insurance_death_benefit') ?? 0 }} +
        {{ $trustFinancialAssets->where('assets_finance_probate', 1)->filter(function($item) {
            return is_numeric($item->asset_finance_estimated) && $item->asset_finance_estimated != '';
        })->sum('asset_finance_estimated') ?? 0 }};

    var totalNonProbateassets =
        {{ $trustRealEstate->where('realestate_probate', 0)->filter(function($item) {
            return is_numeric($item->realestate_estimated) && $item->realestate_estimated != '';
        })->sum('realestate_estimated') ?? 0 }} +
        {{ $trustBusinessIntrest->where('assets_business_probate', 0)->filter(function($item) {
            return is_numeric($item->asset_business_estimated) && $item->asset_business_estimated != '';
        })->sum('asset_business_estimated') ?? 0 }} +
        {{ $trustLifeInsurance->where('life_insurance_probate', 0)->filter(function($item) {
            return is_numeric($item->insurance_death_benefit) && $item->insurance_death_benefit != '';
        })->sum('insurance_death_benefit') ?? 0 }} +
        {{ $trustFinancialAssets->where('assets_finance_probate', 0)->filter(function($item) {
            return is_numeric($item->asset_finance_estimated) && $item->asset_finance_estimated != '';
        })->sum('asset_finance_estimated') ?? 0 }};

        var alltotal = totalProbateassets + totalNonProbateassets;
        var convertedalltotal = alltotal.toLocaleString();
        $('#sub_asset_total').html('$' + convertedalltotal)
        const netTotal = alltotal - {{ totalLiabilities(Auth::id()) }}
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
    </script>
    <script>
        var count = 0;

        $(document).on('click',
            '#relativeSettlorSelectRealEstate, #relativeSettlorSelectBusiness,#relativeSettlorInsurance,#relativeSettlorFinancial',
            function() {
                if (count == 0) {
                    populateSettlorNames();
                }
                count++;
            });
    </script>
@endsection
