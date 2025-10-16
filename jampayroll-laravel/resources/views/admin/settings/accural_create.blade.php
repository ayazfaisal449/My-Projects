@extends('admin.layouts.app') 
@section('page_heading', 'Settings') 
@section('content')
<main class="main-content mt-0 px-2">
        <div class="container-fluid py-1">
            <div class="row mb-5">
                <div class="col-lg-12 mt-lg-0 mt-4 mb-2">
                    <div class="card card-body px-0" id="basic-info">
                        <div class="card-header px-3 py-2">
                            <div class="row">
                                <div class="col-6">
                                    <h5 class="">
                                        <a href="{{ route('settings.accrual_policies') }}"> <i class="fa fa-arrow-left"></i></a>
                                        Add New Accrual Policy
                                    </h5>
                                </div>
                            </div>
                        </div>
                        <form id="newAccrualPolicyForm" action="{{ route('settings.accrual_policies.store') }}" method="POST">
                            @csrf
                            <div class="card-body pt-0 px-0 pb-2">
                                <div class="row px-3">
                                    <label class="custom-control-label text-bolder col-12" for="customCheck1">
                                        Policy Name
                                    </label>
                                    <div class="col-12">
                                        <div class="input-group input-group-outline my-1">
                                            <input type="text" class="form-control w-100 " name="name" placeholder="Enter Name" value="{{ $policy->policy_name ?? '' }}" />
                                        </div>
                                    </div>
                                    <label class="custom-control-label text-bolder col-12" for="customCheck1">Description</label>
                                    <div class="col-12">
                                        <div class="input-group input-group-outline my-1">
                                            <textarea class="form-control w-100" name="description" placeholder="Description">{{ $policy->description ?? '' }}</textarea>
                                        </div>
                                    </div>
                                    {{-- <div class="col-4">
                                        <label class="custom-control-label text-bolder col-12" for="customCheck1">
                                            Job Type
                                        </label>
                                        <div class="input-group input-group-outline my-1">
                                            <select class="form-control" name="job_type" required>
                                                <option value="" selected>Job Type</option>
                                                <option value="Eligibilty">Eligibilty</option>
                                                <option value="Full-Time">Full Time</option>
                                                <option value="Part-Time">Part Time</option>
                                                <option value="Eligibilty">Temporary</option>
                                                <option value="Contract">Contract</option>
                                            </select>
                                        </div>
                                    </div> --}}
                                    <div class="col-4">
                                        <label class="custom-control-label text-bolder col-12" for="customCheck1">
                                            Years of Experience
                                        </label>
                                        <div class="input-group input-group-outline my-1">
                                            @php
                                                $experiences = ['less then 1 year', '1-5 years', '5-10 years', 'More than 10 years'];
                                            @endphp
                                            <select class="form-select px-2 border rounded w-100" name="years_of_experience">
                                                <option value="" selected>Year of Experience</option>
                                                @foreach ($experiences as $experience) 
                                                <option @selected(isset($policy) && $policy->year_of_experience == $experience) value="{{ $experience }}">{{ $experience }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <label class="custom-control-label text-bolder col-12" for="customCheck1">
                                            Leave Type
                                        </label>
                                        <div class="input-group input-group-outline my-1">
                                            <select class="form-select px-2 border rounded w-100" multiple id="leave_type" name="leave_type[]">
                                                @foreach ($leaveTypes as $leaveType)
                                                    <option {{ isset($selectedLeaveType) && in_array($leaveType->id,$selectedLeaveType) ? 'selected' : '' }} value="{{ $leaveType->id ?? '' }}">{{ $leaveType->title ?? '' }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-3" id="step1_div">
                                        <div class="col-12 text-end">
                                            @if (request()->query('policy') == null )
                                            <button class="btn btn-success green-gradient border-radius-md" id="btn_validate_policy" type="submit">
                                                Continue
                                                <span id="saveAccuralPolicy" class="d-none"><x-spinner style="width: 13px;height:13px;" /></span>
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @if (decrypt_id(request()->query('policy')) == 'show' && request()->query('policy_id') != null)
                    <div class="col-lg-3 mt-lg-0" id="leaveType_div">
                        <div class="card card-body px-0">
                            <div class="card-body pt-0 px-0">
                                <div class="row mt-2 mb-0 p-3 pt-0">
                                    @foreach ($policy->leaveTypes ?? [] as $type)
                                    <div class="col-md-12 d-flex justify-content-between px-4 div__pointer div_sidebar {{ $loop->first ? 'active_policy' : '' }}" data-id="{{ $loop->iteration ?? '' }}">
                                        <div class="pt-1">
                                            <p style="margin-bottom: 0px; padding-top: 5px; padding-bottom: 5px;">{{ $type->leaveType->title ?? '' }}</p>
                                        </div>
                                        <div>
                                            <span style="margin-top: 7px;" class="badge {{ $type->leaveType->leave_type  == 'paid' ? 'badge-success' : 'badge-danger' }} px-3">{{ $type->leaveType->leave_type ?? '' }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 mt-lg-0" id="leaveTypeForm_div">
                        @php
                            $yesNoOptions =['1'=>'Yes', '0'=>'No'];
                            $units = ['days'=>'Days', 'hours'=>'Hours'];
                            $rolloverUnits = ['days'=>'Days', 'hours'=>'Hours', 'percent' => 'Percent'];
                            $rolloverExpiryOptions = ['specefic_date' => 'On a specific date','when_year_end' => 'When the accrual year ends'];
                            $accrualStartConditions = [
                                'start_of_year' => 'Beginning of the accrual year',
                                'start_of_month' => 'Beginning of the month',
                                'end_of_month' => 'End of each month',
                                'mid_month_twice' => '1st and 15th of each month',
                                'every_x_months' => 'After every X months',
                                'every_x_weeks' => 'After every X weeks',
                                'every_x_days' => 'After every X days',
                                'after_probation' => 'After Probationary Period (110 days after hired)',
                            ];
                        @endphp
                        @foreach ($policy->leaveTypes ?? [] as $policyLeaveType)
                            <div class="card card-body p-3 {{ !$loop->first ? 'd-none' : '' }}" id="form_{{ $loop->iteration ?? '' }}">
                                <form action="{{ route('settings.accrual_policy_detail.store',['id'=>encrypt_id($policyLeaveType->id)]) }}" method="post" id="form_submit_{{ $policyLeaveType->id }}">
                                    <div class="card-body pt-0 px-0 border rounded">
                                        <div class="row mt-2 mb-0">
                                            <div class="col-md-12 px-4">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1"> Enable the Leave Type <span class="text-bolder setLeaveTypeVal">{{ $policyLeaveType->leaveType->title }}</span> in this Leave Policy? </label>
                                                <div class="py-1 d-flex mt-0 pt-0">
                                                    @foreach ($yesNoOptions as $key => $value)
                                                        <div class="form-check mt-2 ps-2 text-dark">
                                                            <input class="form-check-input" @checked(isset($policyLeaveType->is_enabled) && $key == $policyLeaveType->is_enabled) type="radio" value="{{ $key }}" name="is_enabled" />
                                                            <label class="custom-control-label">{{ ucfirst($value ?? '') }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1"> Automatically approve <span class="text-bolder setLeaveTypeVal">{{ $policyLeaveType->leaveType->title }}</span> Requests? </label>
                                                <div class="py-1 d-flex mt-0 pt-0">
                                                    @foreach ($yesNoOptions as $key => $value)
                                                        <div class="form-check mt-2 ps-2 text-dark">
                                                            <input class="form-check-input" @checked(isset($policyLeaveType->auto_approve_requests) && $key == $policyLeaveType->auto_approve_requests) type="radio" value="{{ $key }}" name="auto_approve_requests" />
                                                            <label class="custom-control-label">{{ ucfirst($value ?? '') }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1">
                                                    Should the system automatically calculate accurals and update the employee's <span class="text-bolder setLeaveTypeVal">{{ $policyLeaveType->leaveType->title }}</span> Leave Type?
                                                </label>
                                                <div class="py-1 d-flex mt-0 pt-0">
                                                    @foreach ($yesNoOptions as $key => $value)
                                                        <div class="form-check mt-2 ps-2 text-dark">
                                                            <input class="form-check-input auto_accrual" @checked(isset($policyLeaveType->auto_accrual_enabled) && $key == $policyLeaveType->auto_accrual_enabled) data-id="{{ $policyLeaveType->id ?? '' }}" type="radio" value="{{ $key }}" name="auto_accrual_enabled" />
                                                            <label class="custom-control-label">{{ ucfirst($value ?? '') }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4 {{ isset($policyLeaveType->auto_accrual_enabled) && $policyLeaveType->auto_accrual_enabled == '1' ? '' : 'd-none' }}" id="annual_accrual_amount_{{ $policyLeaveType->id ?? '' }}">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1">
                                                    What are the total number of days / hours that the employee accrues in a year?
                                                </label>
                                                <div class="row px-1 mt-2">
                                                    <div class="col-md-6">
                                                        <div class="input-group input-group-outline my-1">
                                                            <input type="number" class="form-control" id="annualAccrualAmount_{{ $policyLeaveType->id ?? '' }}" name="annual_accrual_amount" placeholder="Number of Days" value="{{ $policyLeaveType->annual_accrual_amount ?? '' }}" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group input-group-outline my-1">
                                                            <select class="form-control" name="annual_accrual_unit" id="annualAccrualUnit_{{ $policyLeaveType->id ?? '' }}">
                                                                <option value="" selected>Select</option>
                                                                @foreach ($units as $key => $value)
                                                                    <option @selected(isset($policyLeaveType->annual_accrual_unit) && $key == $policyLeaveType->annual_accrual_unit) value="{{ $key }}">{{ $value }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4 mt-2 {{ isset($policyLeaveType->auto_accrual_enabled) && $policyLeaveType->auto_accrual_enabled == '1' ? '' : 'd-none' }}"  id="accrual_start_condition_{{ $policyLeaveType->id ?? '' }}">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1">
                                                    How often does the employee accrue time from the yearly total?
                                                </label>
                                                <div class="row px-1 mt-2">
                                                    <div class="col-md-12">
                                                        <div class="row px-1 mt-2">
                                                            <div class="col-md-12">
                                                                <div class="input-group input-group-outline my-1">
                                                                    <select class="form-control accrualStartCondition" data-id="{{ $policyLeaveType->id ?? '' }}" name="accrual_start_condition" id="accrualStartCondition_{{ $policyLeaveType->id ?? '' }}">
                                                                        <option value="">Select weeks, months, years</option>
                                                                        @foreach ($accrualStartConditions as $key => $value)
                                                                            <option @selected(isset($policyLeaveType->accrual_start_condition) && $key == $policyLeaveType->accrual_start_condition) value="{{ $key ?? '' }}">{{ $value ?? '' }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div id="inputFieldContainer_{{ $policyLeaveType->id ?? '' }}" class="{{ isset($policyLeaveType->accrual_start_condition) && ($policyLeaveType->accrual_start_condition == 'every_x_months' || $policyLeaveType->accrual_start_condition == 'every_x_weeks' || $policyLeaveType->accrual_start_condition == 'every_x_days') ? '' : 'd-none' }}">
                                                                <label id="accrualStartConditionLabel_{{ $policyLeaveType->id ?? '' }}" class="form-label"></label>
                                                                <div class="input-group input-group-outline">
                                                                    <input type="number" class="form-control" id="accrualStartConditionValue_{{ $policyLeaveType->id ?? '' }}" name="accrual_condition_val" placeholder="Enter value" value="{{ $policyLeaveType->accrual_condition_val ?? '' }}" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4 mt-2">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1">
                                                    Carry over negative accrual balances as Borrowed at the end of the year?
                                                </label>
                                                <div class="py-1 d-flex mt-0 pt-0">
                                                    @foreach ($yesNoOptions as $key => $value)
                                                        <div class="form-check mt-2 ps-2 text-dark">
                                                            <input class="form-check-input" @checked(isset($policyLeaveType->carry_negative_as_borrowed) && $policyLeaveType->carry_negative_as_borrowed == $key) type="radio" value="{{ $key }}" name="carry_negative_as_borrowed" />
                                                            <label class="custom-control-label">{{ ucfirst($value ?? '') }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1">
                                                    Can time be rolled over to the following year?
                                                </label>
                                                <div class="py-1 d-flex mt-0 pt-0">
                                                    @foreach ($yesNoOptions as $key => $value)
                                                        <div class="form-check mt-2 ps-2 text-dark">
                                                            <input class="form-check-input isRolloverAllow" @checked(isset($policyLeaveType->is_rollover_allowed) && $policyLeaveType->is_rollover_allowed == $key) data-id="{{ $policyLeaveType->id ?? '' }}" type="radio" value="{{ $key }}" name="is_rollover_allowed" />
                                                            <label class="custom-control-label">{{ ucfirst($value ?? '') }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4 {{ isset($policyLeaveType->is_rollover_allowed) && $policyLeaveType->is_rollover_allowed == 1 ? '' :'d-none' }}" id="rollover_div_{{ $policyLeaveType->id ?? '' }}">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1">
                                                    Is there a maximum number of days / hours that can be rolled over?
                                                </label>
                                                <div class="row px-1 mt-2">
                                                    <div class="col-md-6">
                                                        <div class="input-group input-group-outline my-1">
                                                            <input type="number" class="form-control" id="rolloverAmount_{{ $policyLeaveType->id ?? '' }}" value="{{ $policyLeaveType->rollover_amount }}" name="rollover_amount" placeholder="Number of Days" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group input-group-outline my-1">
                                                            <select class="form-control" name="rollover_unit" id="rolloverUnt_{{ $policyLeaveType->id ?? '' }}">
                                                                <option value="" selected>Select</option>
                                                                @foreach ($rolloverUnits as $key => $value)
                                                                    <option @selected(isset($policyLeaveType->rollover_unit) && $policyLeaveType->rollover_unit == $key) value="{{ $key }}">{{ ucfirst($value ?? '') }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4 mt-2 {{ isset($policyLeaveType->is_rollover_allowed) && $policyLeaveType->is_rollover_allowed == 1 ? '' : 'd-none' }}" id="rollover_expiry_div_{{ $policyLeaveType->id ?? '' }}">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1">
                                                    Does the rolled over time expire?
                                                </label>
                                                <div class="py-1 d-flex mt-0 pt-0">
                                                    @foreach ($yesNoOptions as $key => $value)
                                                        <div class="form-check mt-2 ps-2 text-dark">
                                                            <input class="form-check-input rolloverExpiryEnable" @checked(isset($policyLeaveType->rollover_expiry_enabled) && $policyLeaveType->rollover_expiry_enabled == $key) data-id="{{ $policyLeaveType->id ?? '' }}" type="radio" value="{{ $key }}" name="rollover_expiry_enabled" />
                                                            <label class="custom-control-label">{{ ucfirst($value ?? '') }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4 {{ isset($policyLeaveType->is_rollover_allowed) && isset($policyLeaveType->rollover_expiry_enabled) && $policyLeaveType->is_rollover_allowed == 1 && $policyLeaveType->rollover_expiry_enabled == 1 ? '' : 'd-none' }}" id="rollover_expiry_div_select_{{ $policyLeaveType->id ?? '' }}">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1">
                                                    When does the rolled over time expire?
                                                </label>
                                                <div class="row px-1 mt-2">
                                                    <div class="col-md-12">
                                                        <div class="input-group input-group-outline my-1">
                                                            <select class="form-control rolloverExpiry" data-id="{{ $policyLeaveType->id ?? '' }}" name="rollover_expiry" id="rolloverExpiry_{{ $policyLeaveType->id ?? '' }}">
                                                                <option value="" selected>Select</option>
                                                                @foreach ($rolloverExpiryOptions as $key => $value)
                                                                    <option @selected(isset($policyLeaveType->rollover_expiry) && $policyLeaveType->rollover_expiry == $key) value="{{ $key }}">{{ ucfirst($value ?? '') }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 {{ isset($policyLeaveType->rollover_expiry) && $policyLeaveType->rollover_expiry == 'specefic_date' ? '' : 'd-none' }}" id="rollover_expiry_date_div_{{ $policyLeaveType->id ?? '' }}">
                                                        <div class="input-group input-group-outline my-1">
                                                            <input type="date" min="{{ now()->toDateString() }}" id="rolloverExpiryDateInput_{{ $policyLeaveType->id ?? '' }}" class="form-control" name="rollover_expiry_date" value="{{ isset($policyLeaveType->rollover_expiry_date) ? $policyLeaveType->rollover_expiry_date : '' }}" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4 mt-2">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1">
                                                    Is there a maximum amount of time an employee can accrue?
                                                </label>
                                                <div class="py-1 d-flex mt-0 pt-0">
                                                    @foreach ($yesNoOptions as $key => $value)
                                                        <div class="form-check mt-2 ps-2 text-dark">
                                                            <input class="form-check-input hasAccrualCap" @checked(isset($policyLeaveType->has_accrual_cap) && $policyLeaveType->has_accrual_cap == $key) data-id="{{ $policyLeaveType->id ?? '' }}" type="radio" value="{{ $key }}" name="has_accrual_cap" />
                                                            <label class="custom-control-label">{{ ucfirst($value ?? '') }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="col-md-12 px-4 {{ isset($policyLeaveType->has_accrual_cap) && $policyLeaveType->has_accrual_cap == 1 ? '' : 'd-none' }}" id="accrual_cap_div_{{ $policyLeaveType->id ?? '' }}">
                                                <label class="custom-control-label col-12 pb-0 mb-0" for="customCheck1">
                                                    Maximum accrued days / hours?
                                                </label>
                                                <div class="row px-1 mt-2">
                                                    <div class="col-md-6">
                                                        <div class="input-group input-group-outline my-1">
                                                            <input type="number" class="form-control" value="{{ $policyLeaveType->accrual_cap_amount ?? '' }}" id="accuralCapAmount_{{ $policyLeaveType->id ?? '' }}" name="accrual_cap_amount" placeholder="Number of Days" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group input-group-outline my-1">
                                                            <select class="form-control" name="accrual_cap_unit" id="accrualCapUnit_{{ $policyLeaveType->id ?? '' }}">
                                                                <option value="" selected>Select</option>
                                                                @foreach ($units as $key => $value)
                                                                    <option @selected(isset($policyLeaveType->accrual_cap_unit) && $policyLeaveType->accrual_cap_unit == $key) value="{{ $key }}">{{ $value }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 text-end mt-4">
                                        <span id="spinner_{{ $policyLeaveType->id ?? '' }}" role="status" class="d-none">
                                            <x-spinner style="width: 27px;height:27px;" />
                                        </span>
                                        <button type="submit" class="btn btn-primary btn-sm px-4 btn_submit_details" data-id="{{ $policyLeaveType->id ?? '' }}">
                                            Save
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
</main>
@endsection 
@push('custom-css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .small-icon {
        font-size: 20px;
    }
    .select2-container .select2-selection--multiple {
        border-radius: 5px;
        border: 1px solid #ddd;
        color: black;
        padding-top: 5px !important;
        padding-bottom: 7px !important;
    }
    .select2-container--default .select2-selection--multiple {
        font-size: 12px;
    }
    .select2-container--default .select2-results__option {
        font-size: 12px;
    }
    .div__pointer {
        cursor: pointer;
    }
    .active_policy {
        background-color: #d3d3d357 !important;
        border-radius: 5px !important;
    }
</style>
@endpush 
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        $("#leave_type").select2({
            placeholder: "Leave Type",
            allowClear: true,
            width: "100%",
        });

        $('#newAccrualPolicyForm').validate({
            rules: {
                name: {
                    required: true,
                },
                description: {
                    required: true,
                },
                years_of_experience: {
                    required: true,
                },
                'leave_type[]': {
                    required: true,
                }
            },
            messages: {
                name: {
                    required: "Please enter name",
                },
                description: {
                    required: "Please enter description",
                },
                years_of_experience: {
                    required: "Please enter years of experience",
                },
                'leave_type[]': {
                    required: "Please select leave type",
                }
            },
            errorPlacement: function (error, element) {
                error.insertAfter(element.closest(".input-group"));
            }
        });

        $(document).on('click','.div_sidebar',function(){
            $(this).addClass('active_policy');
            $('.div_sidebar').not(this).removeClass('active_policy');

            let clicked = $(this).data('id');
            let count = '{{ $policy ? $policy->leaveTypes->count() : 0 }}';

            for (let index = 1; index <= count; index++) {
                if (index == clicked) {
                    $('#form_'+index).removeClass('d-none');
                } else {
                    $('#form_'+index).addClass('d-none');
                }
            }
        });

        $(document).on('click','.btn_submit_details', function(e) {
            e.preventDefault();
            let policyDetailId = $(this).data('id');
            let form = $(`#form_submit_${policyDetailId}`);
            let route = form.attr('action');
            let formData = form.serialize();
            $('#spinner_'+policyDetailId).removeClass('d-none');
            let $btn = $(this);
            $btn.attr('disabled', true).text('Saving...');
            $.ajax({
                url: route,
                method: form.attr('method') || 'POST', // fallback to POST if method is not specified
                data: formData,
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                success: function(response) {
                    $('#spinner_'+policyDetailId).addClass('d-none');
                    $btn.attr('disabled', false).text('Save');
                },
                error: function(xhr) {
                    console.error('Error:', xhr.responseText);
                    $('#spinner_'+policyDetailId).addClass('d-none');
                    $btn.attr('disabled', false).text('Save');
                }
            });
        });

        $(document).on('click','.auto_accrual', function(e) {
            let dataId = $(this).data('id');
            if($(this).val() == 1) {
                $('#annual_accrual_amount_'+dataId).removeClass('d-none');
                $('#accrual_start_condition_'+dataId).removeClass('d-none');
            } else {
                $('#annual_accrual_amount_'+dataId).addClass('d-none');
                $('#accrual_start_condition_'+dataId).addClass('d-none');

                $('#annualAccrualAmount_'+dataId).val('');
                $('#annualAccrualUnit_'+dataId).val('');
                $('#accrualStartCondition_'+dataId).val('');
                $('#accrualStartConditionValue_'+dataId).val('');
                $('#inputFieldContainer_'+dataId).addClass('d-none');
            }
        });
        $(document).on('click','.isRolloverAllow', function(e) {
            let dataId = $(this).data('id');
            if($(this).val() == 1) {
                $('#rollover_div_'+dataId).removeClass('d-none');
                $('#rollover_expiry_div_'+dataId).removeClass('d-none');
            } else {
                $('#rollover_div_'+dataId).addClass('d-none');
                $('#rollover_expiry_div_'+dataId).addClass('d-none');
                $('#rollover_expiry_div_select_'+dataId).addClass('d-none');

                $('#rolloverAmount_'+dataId).val('');
                $('#rolloverUnt_'+dataId).val('');
                // $('#rollover_expiry_div_' + dataId + ' input[type="radio"]').prop('checked', false);
                $('#rolloverExpiryDateInput_'+dataId).val('');
                $('#rollover_expiry_date_div_'+dataId).addClass('d-none');
                $('#rolloverExpiry_'+dataId).val('');

                $('#rollover_expiry_div_' + dataId + ' input[type="radio"]').prop('checked', false).removeAttr('name');
            }
        });
        $(document).on('click','.rolloverExpiryEnable', function(e) {
            let dataId = $(this).data('id');
            if($(this).val() == 1) {
                $('#rollover_expiry_div_select_'+dataId).removeClass('d-none');
            } else {
                $('#rollover_expiry_div_select_'+dataId).addClass('d-none');
                $('#rolloverExpiryDateInput_'+dataId).val('');
                $('#rolloverExpiry_'+dataId).val('');
                $('#rollover_expiry_date_div_'+dataId).addClass('d-none');
            }
        });

        $(document).on('change', '.rolloverExpiry', function() {
            let dataId = $(this).data('id');
            let rolloverExpiry = $(this).val();
            if (rolloverExpiry === "specefic_date") {
                $('#rollover_expiry_date_div_'+dataId).removeClass('d-none');
            } else {
                $('#rollover_expiry_date_div_'+dataId).addClass('d-none');
                $('#rolloverExpiryDateInput_'+dataId).val('');
            }
        });

        $(document).on('click','.hasAccrualCap', function(e) {
            let dataId = $(this).data('id');
            if($(this).val() == 1) {
                $('#accrual_cap_div_'+dataId).removeClass('d-none');
            } else {
                $('#accrual_cap_div_'+dataId).addClass('d-none');
                $('#accuralCapAmount_'+dataId).val('');
                $('#accrualCapUnit_'+dataId).val('');
            }
        });

        $(document).on('change', '.accrualStartCondition', function() {
            let dataId = $(this).data('id');
            let accrualStartCondition = $(this).val();
            if(accrualStartCondition == 'every_x_weeks' || accrualStartCondition == 'every_x_months' || accrualStartCondition == 'every_x_days') {
                $('#inputFieldContainer_'+dataId).removeClass('d-none');
                const condition = accrualStartCondition;
                const parts = condition.split('_');
                const unit = parts[parts.length - 1];
                $('#accrualStartConditionLabel_'+dataId).text('Enter ' + unit.charAt(0).toUpperCase() + unit.slice(1));
            } else {
                $('#accrualStartConditionValue_' + dataId).val('');
                $('#inputFieldContainer_'+dataId).addClass('d-none');
            }
        });
    });
</script>
@endsection
