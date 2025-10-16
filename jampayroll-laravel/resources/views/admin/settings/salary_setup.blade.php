@extends('admin.layouts.app') @section('page_heading', 'Settings') @section('content')
<main class="main-content mt-0 px-2">
    @php
        $currencies = ['$', '%'];
        $ferquencies = ['monthly'=>'Monthly', 'per_period'=>'Per Pay Period'];
        $deductionTypes = ['Pre-Tax', 'Post-Tax'];
    @endphp
    <div class="container-fluid py-1">
        <div class="row mb-5">
            <div class="col-lg-3">
                @include('admin.settings.tabs')
            </div>
            <div class="col-lg-9 mt-lg-0 mt-4">
                <div class="card card-body px-0" id="basic-info">
                    <div class="card-header">
                        <x-validation-error />
                        <div class="row">
                            <div class="col-6">
                                <h5 class="">Salary Setup</h5>
                            </div>
                            <div class="col-6 text-end"></div>
                            <div class="col-6 align-items-center">
                                <div class="col-lg-12 col-sm-8">
                                    <div class="nav-wrapper position-relative end-0">
                                        <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link mb-0 px-0 py-1 active" data-bs-toggle="tab" href="#payroll_frequency" role="tab" aria-selected="true">
                                                    Deductions
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#shifts" role="tab" aria-selected="false">
                                                    Taxes
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0 px-0">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="payroll_frequency" role="tabpanel" aria-labelledby="home-tab">
                                <div class="text-end my-2">
                                    <button data-bs-toggle="modal" data-bs-target="#payroll-modal" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0 mx-3" type="submit">Add Deductions</button>
                                </div>
                                <div class="table table-responsive">
                                    <table class="table align-items-center mb-0">
                                        <thead class="bg-lightgreen">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 w-30">
                                                    Deduction Name
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Amount/Month
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Threshold
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Tax Type
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Status
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($deductions as $deduction)
                                            <tr>
                                            <td class="px-4 py-1">
                                                {{ $deduction->deducation_name }}
                                            </td>
                                            <td class="px-4 py-1">
                                                    @if ($deduction->amount_currency == '%')
                                                        {{ $deduction->amount }} %
                                                    @else
                                                        {{ $deduction->amount_currency }} {{ $deduction->amount }}
                                                    @endif
                                            </td>
                                            <td class="px-4 py-1">
                                                @if ($deduction->threshold_currency == '%')
                                                        {{ $deduction->threshold }} %
                                                    @else 
                                                        {{ $deduction->threshold_currency }} {{ $deduction->threshold }}
                                                @endif 
                                            </td>
                                            <td class="px-4 py-1">
                                                    @if ($deduction->frequency == 'per_period')
                                                        {{ __('Per Period') }}
                                                    @else
                                                        {{ ucfirst($deduction->frequency ?? '') }}
                                                    @endif
                                            </td>
                                            <td class="d-flex align-items-center">
                                                <span id="status_deduction_{{ $deduction->id ?? '' }}" class="status-label badge {{ $deduction->status ? 'badge-success' : 'badge-danger' }}">
                                                {{ $deduction->status ? 'Active' : 'Inactive' }}
                                                </span>
                                                <div class="mx-2 form-check form-switch my-auto is-filled">
                                                    <input class="form-check-input deduction-status" type="checkbox" data-id="{{ $deduction->id }}" {{ $deduction->status ? 'checked' : '' }}>
                                                </div>
                                            </td>
                                            <td class="px-2 py-1">
                                                <a href="" data-bs-toggle="modal" data-bs-target="#payroll-modal-{{ $deduction->id }}" class="btn btn-sm rounded-circle shadow text-success p-2 py-1">
                                                <i class="fa fa-edit fa-sm"></i>
                                                </a>
                                                <a href="javascript:void(0)" class="btn btn-sm rounded-circle shadow text-danger p-2 py-1 delete-deduction" data-id="{{ $deduction->id }}">
                                                <i class="fa fa-trash fa-sm"></i>
                                                </a>
                                                <!-- Edit Deduction Modal-->
                                                <div class="modal fade" id="payroll-modal-{{ $deduction->id }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                                                    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                                        <div class="modal-content" style="background: white;">
                                                        <div class="modal-header">
                                                            <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Deduction</h6>
                                                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                            </button>
                                                        </div>
                                                        <form id="deductionEditForm_{{ $deduction->id ?? '' }}" action="{{ route('setting.deduction.update', $deduction->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-body">
                                                                <div class="py-1 d-flex row-bg-green border-radius-lg">
                                                                    @for ($ded=0; $ded < count($deductionTypes); $ded++)
                                                                        <div class="form-check mt-2 ps-2 text-dark">
                                                                            <input class="form-check-input" @checked($deductionTypes[$ded] == $deduction->deduction_type) value="{{ $deductionTypes[$ded] ?? '' }}" type="radio" name="deduction_type" />
                                                                            <label class="custom-control-label">{{ $deductionTypes[$ded] ?? '' }}</label>
                                                                        </div>
                                                                    @endfor
                                                                </div>
                                                                <div class="py-1">
                                                                    <label class="form-label text-bold mb-0">Add Deduction</label>
                                                                    <div class="input-group input-group-outline my-1">
                                                                    <input type="text" class="form-control w-100 rounded" name="deduction_name" value="{{ old('deducation_name', $deduction->deducation_name ?? '') }}" placeholder="Deduction Name" required />
                                                                    </div>
                                                                    <label class="form-label text-bold mb-0 mt-1">Amount</label>
                                                                    <div class="row">
                                                                    <div class="col-8">
                                                                        <div class="input-group input-group-outline">
                                                                            <input type="number" class="form-control w-100 rounded" name="amount" value="{{ old('amount', $deduction->amount ?? '') }}" placeholder="Amount" required />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-4">
                                                                        <select name="amount_currency" class="form-select px-2 border rounded w-100" required>
                                                                        @foreach ($currencies as $currency)
                                                                        <option @selected($currency == $deduction->amount_currency) value="{{ $currency }}">
                                                                        {{ $currency }}
                                                                        </option>
                                                                        @endforeach
                                                                        </select>
                                                                    </div>
                                                                    </div>
                                                                    <label class="form-label text-bold mb-0 mt-1">Threshold</label>
                                                                    <div class="row">
                                                                    <div class="col-8">
                                                                        <div class="input-group input-group-outline">
                                                                            <input type="number" class="form-control w-100 rounded" name="threshold" value="{{ old('threshold', $deduction->threshold ?? '') }}" placeholder="0" required />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-4">
                                                                        <select name="threshold_currency" class="form-select px-2 border rounded w-100" required>
                                                                        @foreach ($currencies as $currency)
                                                                            <option @selected($currency == $deduction->threshold_currency) value="{{ $currency }}">
                                                                                {{ $currency }}
                                                                            </option>
                                                                        @endforeach
                                                                        </select>
                                                                    </div>
                                                                    </div>
                                                                    <label class="form-label text-bold mb-0 mt-1">Frequency</label>
                                                                    <div class="row">
                                                                    <div class="col-12">
                                                                        <div class="input-group input-group-outline">
                                                                            <select name="frequency" class="form-select border px-2 w-100 rounded" required>
                                                                                <option value="">Select Frequency</option>
                                                                                @foreach ($ferquencies as $key => $ferquency)
                                                                                <option @selected($key == $deduction->frequency) value="{{ $key }}">{{ $ferquency }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6 my-1 mt-3">
                                                                        <div class="input-group input-group-outline">
                                                                            <input type="date" class="form-control w-100 rounded" name="start_date" value="{{ old('start_date', $deduction->start_date ?? '') }}" placeholder="0" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6 my-1 mt-3">
                                                                        <div class="input-group input-group-outline">
                                                                            <input type="date" class="form-control w-100 rounded" name="end_date" value="{{ old('end_date', $deduction->end_date ?? '') }}" placeholder="0" />
                                                                        </div>
                                                                    </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="py-1 my-3 px-2 text-end">
                                                                <button class="btn btn-sm btn-success border-radius-md green-gradient px-5 btn_edit_deduction" id="{{ $deduction->id ?? '' }}" type="submit">Update</button>
                                                            </div>
                                                        </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="10" class="text-center">
                                                    {{ __('No Deductions Found !!') }}
                                                </td>
                                            </tr>
                                            @endforelse 
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade show Shifts" id="shifts" role="tabpanel" aria-labelledby="home-tab">
                                <div class="text-end my-2">
                                    <button data-bs-toggle="modal" data-bs-target="#add-tax" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0 mx-3" type="submit">Add Taxes</button>
                                </div>
                                <div class="table table-responsive">
                                    <table class="table align-items-center mb-0">
                                        <thead class="bg-lightgreen">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Tax Name
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Amount/Month
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Percentage/Month
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Status
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($taxes as $tax)
                                              <tr>
                                                <td class="px-4 py-1">
                                                    {{ $tax->tax_name ?? '' }}
                                                </td>
                                                <td class="px-4 py-1">
                                                    @if ($tax->amount_currency == '%')
                                                        {{ $tax->tax_amount }} %
                                                    @else
                                                        {{ $tax->amount_currency }} {{ $tax->tax_amount }}
                                                    @endif
                                                </td>
                                                <td class="px-4 py-1">
                                                    @if ($tax->threshold_currency == '%')
                                                            {{ $tax->tax_threshold }} %
                                                        @else 
                                                            {{ $tax->threshold_currency }} {{ $tax->tax_threshold }}
                                                    @endif 
                                                </td> 
                                                <td class="d-flex align-items-center">
                                                    <span id="status_tax_{{ $tax->id ?? '' }}" class="status-label badge {{ $tax->status ? 'badge-success' : 'badge-danger' }}">
                                                        {{ $tax->status ? 'Active' : 'Inactive' }}
                                                    </span>
                                                    <div class="mx-2 form-check form-switch my-auto is-filled"><input class="form-check-input tax-status" type="checkbox" data-id="{{ $tax->id }}" {{ $tax->status ? 'checked' : '' }}></div>
                                                </td>

                                                <td class="px-2 py-1">
                                                    <a href="" data-bs-toggle="modal" data-bs-target="#add-tax-{{ $tax->id }}" class="btn btn-sm rounded-circle shadow text-success p-2 py-1">
                                                        <i class="fa fa-edit fa-sm"></i>
                                                    </a>
                                                    <a href="javascript:void(0)" class="btn btn-sm rounded-circle shadow text-danger p-2 py-1 delete-tax" data-id="{{ $tax->id }}">
                                                        <i class="fa fa-trash fa-sm"></i>
                                                    </a>

                                                    <!-- Modal -->
                                                    <div class="modal fade" id="add-tax-{{ $tax->id }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                                                        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                                            <div class="modal-content" style="background: white;">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Taxes</h6>
                                                                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">×</span>
                                                                    </button>
                                                                </div>
                                                                <form id="taxEditForm_{{ $tax->id ?? '' }}" action="{{ route('setting.tax.update', $tax->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="modal-body">
                                                                        <div class="py-1">
                                                                            <label class="form-label text-bold mb-0">Add Tax </label>
                                                                            <div class="input-group input-group-outline my-1">
                                                                                <input type="text" class="form-control w-100 rounded" name="tax_name" value="{{ old('tax_name', $tax->tax_name ?? '') }}" placeholder="Tax Name" required />
                                                                            </div>
                                                                            <label class="form-label text-bold mb-0 mt-3">Amount</label>
                                                                            <div class="row my-2">
                                                                                <div class="col-8">
                                                                                    <div class="input-group input-group-outline my-1">
                                                                                        <input type="text" class="form-control w-100 rounded" name="tax_amount" value="{{ old('tax_amount', $tax->tax_amount ?? '') }}" placeholder="Tax Amount" required />
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-4">
                                                                                    <select class="form-select px-2 my-1 w-100 rounded border" name="amount_currency" value="{{ old('amount_currency', $tax->amount_currency ?? '') }}" required>
                                                                                        @foreach ($currencies as $currency)
                                                                                            <option @selected($currency == $tax->amount_currency) value="{{ $currency }}">
                                                                                                {{ $currency }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <label class="form-label text-bold mb-0 mt-3">Threshold</label>
                                                                            <div class="row my-2">
                                                                                <div class="col-8">
                                                                                    <div class="input-group input-group-outline my-1">
                                                                                        <input type="number" class="form-control w-100 rounded" name="tax_threshold" value="{{ old('tax_threshold', $tax->tax_threshold ?? '') }}" placeholder="0" required />
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-4">
                                                                                    <select class="form-select px-2 my-1 w-100 rounded border" name="threshold_currency" value="{{ old('threshold_currency', $tax->threshold_currency ?? '') }}" required>
                                                                                        @foreach ($currencies as $currency)
                                                                                            <option @selected($currency == $tax->threshold_currency) value="{{ $currency }}">
                                                                                                {{ $currency }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="py-1 my-3 px-2 text-end">
                                                                        <button class="btn btn-sm btn-success border-radius-md green-gradient px-5 btnEditTax" id="{{ $tax->id ?? '' }}" type="submit">
                                                                            Update
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="10" class="text-center">
                                                    {{ __('No Tax Found !!') }}
                                                </td>
                                            </tr>
                                            @endforelse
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

    <!-- Add Deduction Modal-->
    <div class="modal fade" id="payroll-modal" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Deduction</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="addDeductionForm" action="{{ route('setting.deduction.store') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        
                        <div class="py-1 d-flex row-bg-green border-radius-lg">
                            @for ($ded=0; $ded < count($deductionTypes); $ded++)
                                <div class="form-check mt-2 ps-2 text-dark">
                                    <input class="form-check-input" @checked($ded == 0) value="{{ $deductionTypes[$ded] ?? '' }}" type="radio" name="deduction_type" />
                                    <label class="custom-control-label">{{ $deductionTypes[$ded] ?? '' }}</label>
                                </div>
                            @endfor
                        </div>
                        <div class="py-1">
                            <label class="form-label text-bold mb-0">Deduction Name</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" class="form-control w-100 rounded" name="deduction_name" placeholder="e.g., Health Insurance, Retirement Plan, Loan Repayment" required />
                            </div>
                            <label class="form-label text-bold mb-0 mt-1">Amount</label>
                            <div class="row">
                                <div class="col-8">
                                    <div class="input-group input-group-outline">
                                        <input type="number" class="form-control w-100 rounded" name="amount" placeholder="Amount" required />
                                    </div>
                                </div>
                                <div class="col-4">
                                    <select name="amount_currency" class="form-select px-2 border rounded w-100" required>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}">
                                                {{ $currency }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <label class="form-label text-bold mb-0 mt-1">Threshold</label>
                            <div class="row">
                                <div class="col-8">
                                    <div class="input-group input-group-outline">
                                        <input type="number" class="form-control w-100 rounded" name="threshold" placeholder="0" required />
                                    </div>
                                </div>
                                <div class="col-4">
                                    <select name="threshold_currency" class="form-select px-2 border rounded w-100" required>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}">
                                                {{ $currency }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <label class="form-label text-bold mb-0 mt-1">Frequency</label>
                            <div class="row">
                                <div class="col-12">
                                    <div class="input-group input-group-outline">
                                        <select name="frequency" class="form-select border px-2 w-100 rounded" required>
                                            <option value="">Select Frequency</option>
                                            @foreach ($ferquencies as $key => $ferquency)
                                                <option value="{{ $key }}">{{ $ferquency }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6 my-1 mt-3">
                                    <div class="input-group input-group-outline">
                                        <input type="date" class="form-control w-100 rounded" name="start_date" required />
                                    </div>
                                </div>
                                <div class="col-6 my-1 mt-3">
                                    <div class="input-group input-group-outline">
                                        <input type="date" class="form-control w-100 rounded" name="end_date" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="py-1 my-3 px-2 text-end">
                        <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Tax Modal-->
    <div class="modal fade" id="add-tax" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Taxes</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="createTaxForm" action="{{ route('setting.tax.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="py-1">
                            <label class="form-label text-bold mb-0">Tax Name </label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" class="form-control w-100 rounded" name="tax_name" placeholder="Tax Name" required />
                            </div>
                            <label class="form-label text-bold mb-0 mt-3">Amount</label>
                            <div class="row my-2">
                                <div class="col-8">
                                    <div class="input-group input-group-outline my-1">
                                        <input type="number" class="form-control w-100 rounded" name="tax_amount" placeholder="Tax Amount" required />
                                    </div>
                                </div>
                                <div class="col-4">
                                    <select class="form-select border px-2 w-100 rounded" name="amount_currency" required>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}">
                                                {{ $currency }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <label class="form-label text-bold mb-0 mt-3">Threshold</label>
                            <div class="row my-2">
                                <div class="col-8">
                                    <div class="input-group input-group-outline my-1">
                                        <input type="number" class="form-control w-100 rounded" name="tax_threshold" placeholder="0" required />
                                    </div>
                                </div>
                                <div class="col-4">
                                    <select class="form-select border px-2 w-100 rounded" name="threshold_currency" required>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}">
                                                {{ $currency }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="py-1 my-3 px-2 text-end">
                        <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection @section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        @if(session('success'))
            Swal.fire({
                title: "Success!",
                text: @json(session('success')),
                icon: "success",
                confirmButtonText: "OK"
            });
        @endif
        @if(session('error'))
            Swal.fire({
                title: "Error!",
                text: @json(session('error')),
                icon: "error",
                confirmButtonText: "OK"
            });
        @endif

        // #############
        $(".deduction-status").change(function () {
            var id = $(this).data("id");
            var isChecked = $(this).prop("checked");

            $.ajax({
                url: "{{ route('setting.deduction.status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },
                success: function (response) {
                    if (response.success) {
                        let statusLabel = $('#status_deduction_' + id);

                        // Update badge text and color
                        if (isChecked) {
                            statusLabel.text("Active").removeClass("badge-danger").addClass("badge-success");
                        } else {
                            statusLabel.text("Inactive").removeClass("badge-success").addClass("badge-danger");
                        }
                    } else {
                        alert("Failed to update status!");
                    }
                },
                error: function () {
                    alert("Error updating status!");
                }
            });
        });

        jQuery.validator.addMethod("afterDate", function (value, element, params) {
            const startVal = $(params).val();
            return value > startVal;
        }, "End date must be after start date");

        let rules = {
            deduction_name: {required: true,minlength: 3,maxlength: 100},
            amount:{required: true,number: true},
            amount_currency:{required: true},
            threshold:{required: true,number: true},
            threshold_currency:{required: true},
            frequency:{required: true},
            start_date:{required: true},
            end_date:{
                required: true,
                // afterDate: '[name="start_date"]'
            }
            };
        let messages = {
            deduction_name: {required: "Please enter a deduction name.",minlength: "Deduction name must be at least 3 characters long.",maxlength: "Deduction name cannot exceed 100 characters."},
            amount:{required: "Please enter an amount.",number: "Please enter a valid number."},
            amount_currency:{required: "Please select an amount currency."},
            threshold:{required: "Please enter a threshold.",number: "Please enter a valid number."},
            threshold_currency:{required: "Please select a threshold currency."},
            frequency:{required: "Please select a frequency."},
            start_date:{required: "Please select a start date."},
            end_date:{required: "Please select an end date."}
        };
        $('#addDeductionForm').validate({
            rules: rules,
            messages: messages,
        });

        $('.btn_edit_deduction').click(function (e) {
            let deduction_id = $(this).attr('id');
            $('#deductionEditForm_'+deduction_id).validate({rules: rules,messages: messages});
        });

        // #############
        $(".tax-status").change(function () {
            var id = $(this).data("id");
            var isChecked = $(this).prop("checked");

            $.ajax({
                url: "{{ route('setting.tax.status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },
                success: function (response) {
                    if (response.success) {
                        let statusLabel = $("#status_tax_" + id);

                        // Update badge text and color
                        if (isChecked) {
                            statusLabel.text("Active").removeClass("badge-danger").addClass("badge-success");
                        } else {
                            statusLabel.text("Inactive").removeClass("badge-success").addClass("badge-danger");
                        }
                    } else {
                        alert("Failed to update status!");
                    }
                },
                error: function () {
                    alert("Error updating status!");
                }
            });
        });

        let rulesForTax = {
            tax_name: {required: true,minlength: 3,maxlength: 100},
            tax_amount:{required: true,number: true},
            amount_currency:{required: true},
            tax_threshold:{required: true,number: true},
            threshold_currency:{required: true},
        };
        let messagesForTax = {
            tax_name: {required: "Please enter a tax name.",minlength: "Tax name must be at least 3 characters long.",maxlength: "Tax name cannot exceed 100 characters."},
            tax_amount:{required: "Please enter an amount.",number: "Please enter a valid number."},
            amount_currency:{required: "Please select an amount currency."},
            tax_threshold:{required: "Please enter a threshold.",number: "Please enter a valid number."},
            threshold_currency:{required: "Please select a threshold currency."},
        };
        $('#createTaxForm').validate({rules: rulesForTax,messages: messagesForTax});
        
        $('.btnEditTax').click(function (e) {
            let tax_id = $(this).attr('id');
            $('#taxEditForm_'+tax_id).validate({rules: rulesForTax,messages: messagesForTax});
        });

        // #############
        $(document).on("click", ".delete-tax", function () {
            let taxId = $(this).data("id");

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    let deleteForm = $("<form>", {
                        method: "POST",
                        action: `/settings/tax/${taxId}`
                    });

                    deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                    deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                    $("body").append(deleteForm);
                    deleteForm.submit();
                }
            });
        });

        // #############
        $(document).on("click", ".delete-deduction", function () {
            let deductionId = $(this).data("id");

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    let deleteForm = $("<form>", {
                        method: "POST",
                        action: `/settings/deduction/${deductionId}`
                    });

                    deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                    deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                    $("body").append(deleteForm);
                    deleteForm.submit();
                }
            });
        });
    });
</script>
@endsection @push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
        /* Adjust the size as needed */
    }

    .nav-pills .nav-link {
        color: #333;
        /* Default color for non-active tabs */
        background-color: transparent;
        /* Ensure no background color */
        border-bottom: 2px solid transparent;
        /* Invisible underline for non-active tabs */
    }

    .nav-pills .nav-link.active {
        color: #09c063;
        /* Active tab color */
        background-color: transparent;
        box-shadow: none;
        /* Remove background color */
        border-bottom: 3px solid #09c063;
        border-radius: 0%;
        /* Green underline for active tab */
    }

    .form-switch .form-check-input:checked {
        border-color: #09c063;
        background-color: #09c063;
    }

    .bg-greengradient {
        background: #8ac267;
    }
    .custom-width {
        width: 10%; /* Adjust as needed */
        padding: 0 10px;
    }
</style>
@endpush
