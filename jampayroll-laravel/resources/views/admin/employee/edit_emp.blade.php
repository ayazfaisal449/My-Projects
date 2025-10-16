@extends('admin.layouts.app') 
@section('page_heading', 'Employee Management') 
@section('content')
<main class="main-content mt-0 px-5">
    <h4 class="m-3">
        <a href="{{ route('emp.lists') }}"><i class="fa fa-arrow-left"></i></a> &nbsp; Edit Employee
    </h4>
    <form id="addEmployeeForm" method="POST" action="{{ route('emp.update',['id'=>encrypt_id($employee->id)]) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @php
            $taxes = [ 'Pre-Tax','Post-Tax'];
            $cards = [ 'debit' => 'Debit', 'credit' => 'Credit'];
        @endphp
        <div class="row min-vh-60 m-3 border-radius-xl bg-lightgreen shadow justify-content-center">
            <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4 mt-5">
                <div class="row px-4">
                    <div class="col-md-12">
                        <x-validation-error />
                    </div>
                    <h5 class="mb-4">Personal Details</h5>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">TRN <strong>*</strong></label>
                            <input placeholder="TRN" type="number" name="trn" value="{{ old('trn',$employee->trn) }}" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">NIS ID Number <strong>*</strong></label>
                            <input placeholder="NIS ID Number" type="number" value="{{ old('nis_id',$employee->nis_id) }}" name="nis_id" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">First Name<strong>*</strong></label>
                            <input placeholder="First Name" type="text" value="{{ old('first_name',$employee->first_name) }}" name="first_name" class="form-control w-100 rounded" />
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Last Name<strong>*</strong></label>
                            <input placeholder="Last Name" type="text" value="{{ old('last_name',$employee->last_name) }}" name="last_name" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Date of Birth<strong>*</strong></label>
                            <input placeholder="" type="date" value="{{ old('dob',$employee->dob) }}" name="dob" placeholder=" " class="form-control w-100 rounded" />
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Mobile Number<strong>*</strong></label>
                            <input placeholder="Mobile Number" value="{{ old('mobile',$employee->mobile) }}" type="number" name="mobile" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Personal Email Address<strong>*</strong></label>
                            <input placeholder="Email Address" value="{{ old('email',$employee->email) }}" type="email" name="email" class="form-control w-100 rounded" />
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Gender <strong>*</strong></label>
                            @php
                                $genders = ['male' => 'Male', 'female' => 'Female'];
                            @endphp
                            <select class="form-select border border-top-0 px-2 w-100 rounded" id="loction" name="gender">
                                <option selected value="">Select Gender</option>
                                @foreach ($genders as $key => $gender)
                                <option value="{{ $key }}" @selected($employee->gender == $key)>{{ $gender }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Marital Status <strong>*</strong></label>
                            @php
                            $marital_status = ['single' => 'Single', 'married' => 'Married', 'divorced'=>'Divorced'];
                            @endphp
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="martial_status">
                                <option selected value="">Select Marital</option>
                                @foreach ($marital_status as $key => $marital)
                                <option value="{{ $key }}" @selected($employee->martial_status == $key)>{{ $marital }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Nationality</label>
                            <input placeholder="Nationality" type="text" value="{{ old('nationality',$employee->nationality) }}" name="nationality" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-12 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Comment</label>
                            <input placeholder="Comments" type="text" value="{{ old('comment',$employee->comment) }}" name="comment" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="d-md-flex align-items-center">
                            <label class="form-label mt-2 fw-bold">Profile Photo:</label>
                            <label for="profile_upload" class="btn upload-btn mx-3 py-2">
                                <i class="fa fa-cloud-upload"></i> Upload
                            </label>
                            <input type="file" id="profile_upload" accept=".jpg,.jpeg,.png" name="profile_photo" class="form-control d-none" />
                        </div>
                        @php
                          $profileExists = $employee->user->documents()->where('type','emp_profile');
                          $attachments = $employee->user->documents()->where('type','emp_attachment')->get();
                        @endphp
                        <!-- Optimized image preview -->
                        <div id="profile_preview_container" class="{{ $profileExists->exists() ? '' : 'd-none' }} mt-2">
                            <img src="{{ asset($profileExists->exists() ? $profileExists->value('path') : '') }}" id="profile_image" class="img-thumbnail shadow-sm border rounded" 
                                style="width: 120px; height: 120px; object-fit: cover;" />
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="d-md-flex align-items-center">
                            <label class="form-label mt-2 fw-bold">Attachment:</label>
                            <label for="attachment_upload" class="btn upload-btn mx-3 py-2">
                                <i class="fa fa-cloud-upload"></i> Upload
                            </label>
                            <input type="file" id="attachment_upload" accept=".pdf,.doc,.docx,.txt" name="profile_attachment[]" multiple class="form-control d-none" />
                        </div>
                        <!-- Attachment preview container -->
                        <div id="attachments_preview_container" class="mt-2">
                            <!-- Files will be added here dynamically -->
                            @foreach ($attachments as $attachment)
                                <div id="attachment_div_{{ $attachment->id ?? '' }}" class="d-flex align-items-center justify-content-between bg-light p-2 mb-2 rounded">
                                    <div class="d-flex align-items-center">
                                        @if ($attachment->extension == 'pdf')
                                            <i class="fas fa-file-pdf me-2 text-danger"></i>
                                        @elseif ($attachment->extension == 'doc' || $attachment->extension == 'docx')
                                            <i class="fas fa-file-word me-2 text-primary"></i>
                                        @else
                                        <i class="fas fa-regular fa-file-lines text-secondary me-2"></i>
                                        @endif
                                        <span class="small">{{ $attachment->name ?? '' }}</span>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-link text-danger btn_remove_attachment" id="btn_remove_{{ $attachment->id ?? '' }}" data-id="{{ $attachment->id }}">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4">
                <div class="row px-4">
                    <h5 class="mb-4">Address Details</h5>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Street Address <strong>*</strong></label>
                            <span class="input-group-text px-3"><i class="fas fa-map-marker-alt"></i></span>
                            <input placeholder="Street Address" type="text" value="{{ $employee->address->street_address ?? '' }}" name="street_address" class="form-control border-top-0 w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">City/Town <strong>*</strong></label>
                            <span class="input-group-text px-3"><i class="fas fa-map-marker-alt"></i></span>
                            <input placeholder="City" type="text" value="{{ old('city',$employee->address->city ?? '') }}" name="city" class="form-control border-top-0 w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Post Office <strong>*</strong></label>
                            <span class="input-group-text px-3"><i class="fas fa-map-marker-alt"></i></span>
                            <input placeholder="Post Office" value="{{ old('post_office',$employee->address->post_office ?? '') }}" type="text" name="post_office" class="form-control border-top-0 w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Parish <strong>*</strong></label>
                            <span class="input-group-text px-3"><i class="fas fa-map-marker-alt"></i></span>
                            <input placeholder="Parish" type="text" value="{{ old('parish_city',$employee->address->parish_city ?? '') }}" name="parish_city" class="form-control border-top-0 w-100 rounded" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4">
                <div class="row px-4">
                    <div class="col-md-10 col-sm-10 mb-4">
                        <h5 class="">Employment Details</h5>
                    </div>
                    <div class="col-md-2 col-sm-2 text-end">
                        <input class="form-check-input" @checked($employee->companyDetails->is_contractor == 1)  name="is_contractor" type="checkbox" value="1" />
                        <label class="custom-control-label"for="is_contractor">Contractor</label>
                    </div>
                    <div class="col-md-6 col-sm-12 mb-4">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Employee ID <strong>*</strong></label>
                            <input placeholder="Employee ID" value="{{ old('employee_id',$employee->companyDetails->emp_id) }}" type="text" name="employee_id" class="form-control w-100 rounded" />
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Work Email <strong>*</strong></label>
                            <input placeholder="Work Email" type="text" value="{{ old('work_email',$employee->user->email) }}" name="work_email" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Location<strong>*</strong></label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="location">
                                <option value="">Select Location</option>
                                @foreach ($locations as $location)
                                    <option @selected($employee->companyDetails->location_id == $location->id) value="{{ $location->id }}">
                                        {{ $location->location_name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                            {{-- <input placeholder="Location" type="text" value="{{ old('location',$employee->companyDetails->location) }}" name="location" class="form-control w-100 rounded" /> --}}
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Hire Date<strong>*</strong></label>
                            <input placeholder="" type="date" value="{{ old('hire_date',$employee->companyDetails->hire_date) }}" name="hire_date" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Department<strong>*</strong></label>
                                <select class="form-select border border-top-0 px-2 w-100 rounded" name="department">
                                    <option value="">Select Department</option>
                                    @foreach ($departments as $department)
                                        <option @selected($department->id == $employee->companyDetails->department_id) value="{{ $department->id }}">{{ $department->department_name ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Job Title<strong>*</strong></label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="job_title">
                                <option value="">Select Job</option>
                                @foreach ($jobs as $job)
                                    <option @selected($employee->companyDetails->job_carrer_id == $job->id) value="{{ $job->id }}">
                                        {{ $job->job_title ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                            {{-- <input placeholder="Manager" type="text" value="{{ old('job_title',$employee->companyDetails->job_title) }}" name="job_title" class="form-control w-100 rounded" /> --}}
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Report To<strong>*</strong></label>
                            @php
                                $reportsTo = ['hr_manager'=> 'Hr Manager','manager'=>'Manager'];
                            @endphp
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="report_to">
                                @foreach ($reportsTo as $key => $value)
                                <option value="{{ $key }}" @selected($key == $employee->companyDetails->report_to)>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused" required>
                            <label class="form-label">Status<strong>*</strong></label>
                            @php
                                $status = ['1'=> 'Active','0'=>'Inactive'];
                            @endphp
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="status">
                                @foreach ($status as $key => $value)
                                <option value="{{ $key }}" @selected($key == $employee->user->verify)>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused" required>
                            <label class="form-label">Shift<strong>*</strong></label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="shift" id="shift_select">
                                <option value="">Select Shift</option>  
                                @foreach ($shifts as $shift)
                                    <option @selected($employee->companyDetails->shift_id == $shift->id) value="{{ $shift->id ?? '' }}">{{ $shift->title ?? '' }}</option>
                                @endforeach
                            </select>
                            <small class="d-none" id="shift_loader">Loading...</small>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Default Hours (per day)</label>
                            <input placeholder="5.00" type="number" id="hours_per_day" step="any" value="{{ old('per_day',$employee->companyDetails->per_day) }}" name="per_day" class="form-control" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Default Hours (per week)</label>
                            <input placeholder="4.00" type="number" id="hours_per_week" step="any" value="{{ old('per_week',$employee->companyDetails->per_week) }}" name="per_week" class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4">
                <div class="row px-4">
                    <h5 class="mb-4">Compensation Details</h5>
                </div>
                <div class="row px-4" id="compensation_details">
                    @forelse ($employee->compensations as $compensation)
                        <div class="col-md-4 col-sm-12">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Amount</label>
                                <input type="number" placeholder="Enter Amount" name="compension[{{ $loop->index }}][amount]" class="form-control" value="{{ $compensation->amount ?? '' }}" />
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12 div_{{ $loop->index }}">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Pay Type<strong>*</strong></label>
                                <select class="form-select border border-top-0 px-2 w-100 rounded" name="compension[{{ $loop->index }}][pay_type_id]">
                                    @foreach ($payTypes as $payType)
                                        <option @selected($payType->id == $compensation->pay_type_id) value="{{ $payType->id ?? '' }}">{{ $payType->pay_type ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12 d-flex gap-2 div_{{ $loop->index }}">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Pay Rates<strong>*</strong></label>
                                @php $pay_rates = [ 'hour' => 'Per Hour', 'month' => 'Per Month', 'year' => 'Per Year'] @endphp
                                <select class="form-select border border-top-0 px-2 w-100 rounded" name="compension[{{ $loop->index }}][pay_rate]">
                                    @foreach ($pay_rates as $key => $value)
                                        <option @selected($compensation->pay_rate == $key) value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if ($loop->index != 0)
                            <button type="button" class="btn btn-danger btn-sm mt-2 removePayType" id="{{ $loop->index }}" style="margin-top: 3px !important;">
                                <i class="fa fa-trash"></i>
                            </button>
                            @endif
                        </div>
                    @empty
                        <div class="col-md-4 col-sm-12">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Amount</label>
                                <input type="number" placeholder="Enter Amount" name="compension[0][amount]" class="form-control" value="{{ old('amount') }}" />
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Pay Type<strong>*</strong></label>
                                <select class="form-select border border-top-0 px-2 w-100 rounded" name="compension[0][pay_type_id]">
                                    @foreach ($payTypes as $payType)
                                        <option value="{{ $payType->id ?? '' }}">{{ $payType->pay_type ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12 d-flex gap-2">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Pay Rates<strong>*</strong></label>
                                @php $pay_rates = [ 'hour' => 'Per Hour', 'month' => 'Per Month', 'year' => 'Per Year'] @endphp
                                <select class="form-select border border-top-0 px-2 w-100 rounded" name="compension[0][pay_rate]">
                                    @foreach ($pay_rates as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endforelse
                </div>
                <div class="row px-4">
                    <div class="col-md-12">
                        <a href="javascript:void(0)" id="addMorePayType" class="text-info fw-bold"> <u>+Add additional pay types</u></a>
                    </div>
                </div>
            </div>
              <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4">
                <div class="row px-4">
                    <h5 class="mb-4">Policy</h5>
                    <div class="col-md-12 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Policy</label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="policy_id">
                                <option value="">Select Policy</option>
                                @foreach ($policies as $policy)
                                    <option @selected($policy->id == $employee->policy_id) value="{{ $policy->id ?? '' }}">{{ $policy->policy_name ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4">
                <div class="row px-4">
                    <h5 class="mb-4">Deductions</h5>
                    <div class="col-12 my-4">
                        <div class="card row-bg-green border-radius-lg">
                            <div class="d-flex py-1">
                                @foreach ($taxes as $type)
                                    <div class="form-check ps-3">
                                        <input class="form-check-input mt-2" type="radio" @checked($type == $employee->deduction->deduction_type) name="deduction_type" value="{{ $type ?? '' }}" />
                                        <label class="custom-control-label my-1" for="deduction_type">{{ $type ?? '' }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Deduction Name <strong>*</strong></label>
                            <input placeholder="Enter" type="text" name="deduction_name" value="{{ old('deduction_name',$employee->deduction->deduction_name) }}" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Amount</label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="deduction_amount">
                                @foreach ($cards as $key => $value)
                                    <option value="{{ $key }}" @selected($key == $employee->deduction->deduction_amount)>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Threshold</label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="deduction_threshold">
                                @foreach ($cards as $key => $value)
                                    <option value="{{ $key }}" @selected($key == $employee->deduction->deduction_threshold)>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4">
                <div class="row px-4">
                    <h5 class="mb-4">Taxes</h5>
                    <div class="col-12 my-4">
                        <div class="card row-bg-green border-radius-lg">
                            <div class="d-flex py-1">
                                @foreach ($taxes as $type)
                                    <div class="form-check ps-3">
                                        <input class="form-check-input mt-2" type="radio" @checked($type == $employee->tax->tax_type) name="tax_type" value="{{ $type ?? '' }}" />
                                        <label class="custom-control-label my-1" for="tax_type">{{ $type ?? '' }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Tax Name <strong>*</strong></label>
                            <input placeholder="Enter" type="text" name="tax_name" value="{{ old('tax_name',$employee->tax->tax_name) }}" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Amount</label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="tax_amount">
                                @foreach ($cards as $key => $value)
                                <option value="{{ $key }}" @selected($key == $employee->tax->tax_amount)>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Threshold</label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="tax_threshold">
                                @foreach ($cards as $key => $value)
                                <option value="{{ $key }}" @selected($key == $employee->tax->tax_threshold)>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div> --}}
            <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4 mb-5">
                <div class="row px-4">
                    <h5 class="mb-4">Emergency Contact</h5>
                    @if (isset($employee->emergencyContacts) && $employee->emergencyContacts->count() == 2)
                        @foreach ($employee->emergencyContacts as $contact)
                            @if ($loop->iteration == 1)
                                <div class="col-12 my-4">
                                    Emergency Contact #{{ $loop->iteration }}
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <label class="form-label">Name</label>
                                        <input placeholder="Name" type="text" name="emergency_name" value="{{ old('emergency_name',$contact->emergency_name) }}" class="form-control w-100 rounded" />
                                        <input type="hidden" name="emergency_id" value="{{ $contact->id }}">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <label class="form-label">Relation</label>
                                        <input placeholder="Relationship" type="text" name="emergency_relation" value="{{ old('emergency_relation',$contact->emergency_relation) }}" class="form-control w-100 rounded" />
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <label class="form-label">Phone #</label>
                                        <input placeholder="Phone" type="text" name="emergency_phone" value="{{ old('emergency_phone',$contact->emergency_phone) }}" class="form-control w-100 rounded" />
                                    </div>
                                </div>  
                            @else 
                                <div class="col-12 my-4">
                                    Emergency Contact #{{ $loop->iteration }}
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <label class="form-label">Name</label>
                                        <input placeholder="Name" type="text" value="{{ old('emergency_name2',$contact->emergency_name) }}" name="emergency_name2" class="form-control w-100 rounded" />
                                        <input type="hidden" name="emergency_id2" value="{{ $contact->id }}">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <label class="form-label">Relation</label>
                                        <input placeholder="Brother" type="text" value="{{ old('emergency_relation2',$contact->emergency_relation) }}" name="emergency_relation2" class="form-control w-100 rounded" />
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <label class="form-label">Phone #</label>
                                        <input placeholder="Enter Phone" type="number" value="{{ old('emergency_phone2',$contact->emergency_phone) }}" name="emergency_phone2" class="form-control w-100 rounded" />
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                    @if (isset($employee->emergencyContacts) && $employee->emergencyContacts->count() == 1)
                        @foreach ($employee->emergencyContacts as $contact)
                            <div class="col-12 my-4">
                                Emergency Contact #{{ $loop->iteration }}
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Name</label>
                                    <input placeholder="Name" type="text" name="emergency_name" value="{{ old('emergency_name',$contact->emergency_name) }}" class="form-control w-100 rounded" />
                                    <input type="hidden" name="emergency_id" value="{{ $contact->id }}">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Relation</label>
                                    <input placeholder="Relationship" type="text" name="emergency_relation" value="{{ old('emergency_relation',$contact->emergency_relation) }}" class="form-control w-100 rounded" />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Phone #</label>
                                    <input placeholder="Phone" type="text" name="emergency_phone" value="{{ old('emergency_phone',$contact->emergency_phone) }}" class="form-control w-100 rounded" />
                                </div>
                            </div>
                            <div class="col-12 my-4">
                                Emergency Contact #2
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Name</label>
                                    <input placeholder="Name" type="text" name="emergency_name2" class="form-control w-100 rounded" />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Relation</label>
                                    <input placeholder="Brother" type="text" name="emergency_relation2" class="form-control w-100 rounded" />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Phone #</label>
                                    <input placeholder="Enter Phone" type="number" name="emergency_phone2" class="form-control w-100 rounded" />
                                </div>
                            </div>
                        @endforeach
                    @endif
                    <div class="col-12">
                        <div class="align-content-end text-end my-4">
                            <button class="btn btn-success green-gradient border-radius-md px-5" type="submit">Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</main>
@endsection 
@push('custom-css')
<style>
    body {
        overflow-x: hidden !important;
    }

    .radio-container:checked + label .custom-radio {
        background-color: #007bff;
        color: #fff;
    }

    .fs-Small {
        font-size: small !important;
    }

    .upload-btn {
        background: #afafaf 0% 0% no-repeat padding-box;
        opacity: 0.5;
        color: #000000;
    }
</style>
@endpush 
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        let defaultPayCount = {{ $employee->compensations->count() }};
        let pay_type_count = defaultPayCount > 0 ? defaultPayCount : 1;
        let payType = @json($payTypes);

        $("label").click(function () {
            $(".custom-radio").removeClass("btn-outline-success");
            $(this).addClass("btn-outline-success");
        });

        $("#addMorePayType").click(function () {
            var html = "";

            // Start Pay Type Select
            html += `
                <div class="col-md-4 col-sm-12 div_${pay_type_count}"">
                    <div class="input-group input-group-outline mb-3 focused is-focused">
                        <label class="form-label">Amount</label>
                        <input type="number" placeholder="Enter Amount" name="compension[${pay_type_count}][amount]" class="form-control" />
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 div_${pay_type_count}" >
                    <div class="input-group input-group-outline mb-3 focused is-focused">
                        <label class="form-label">Pay Type<strong>*</strong></label>
                        <select class="form-select border border-top-0 px-2 w-100 rounded" name="compension[${pay_type_count}][pay_type_id]">
            `;

            // Dynamically generate Pay Type options from `payType`
            payType.forEach(function (type) {
                html += `<option value="${type.id}">${type.pay_type}</option>`;
            });

            // Close Pay Type Select
            html += `
                        </select>
                    </div>
                </div>
            `;

            // Pay Rate Dropdown
            html += `
                <div class="col-md-4 col-sm-12 div_${pay_type_count} d-flex gap-2">
                    <div class="input-group input-group-outline mb-3 focused is-focused">
                        <label class="form-label">Pay Rates<strong>*</strong></label>
                        <select class="form-select border border-top-0 px-2 w-100 rounded" name="compension[${pay_type_count}][pay_rate]">
                            <option value="hour">Per Hour</option>
                            <option value="month">Per Month</option>
                            <option value="year">Per Year</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm mt-2 removePayType" id="${pay_type_count}" style="margin-top: 3px !important;">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            `;

            $("#compensation_details").append(html);

            // Add jQuery validation rules dynamically
            $(`[name="compension[${pay_type_count}][pay_type_id]"]`).rules("add", {
                required: true,
                messages: {
                    required: "Please select Pay Type",
                },
            });

            // Add jQuery validation rules dynamically
            $(`[name="compension[${pay_type_count}][pay_rate]"]`).rules("add", {
                required: true,
                messages: {
                    required: "Please enter Pay Rates",
                },
            });
            pay_type_count++;
        });

        $(document).on("click", ".removePayType", function () {
            var id = $(this).attr("id");
            $(".div_" + id).remove();
        });

        $(document).on("click", ".btn_remove_attachment", function () {
            let id = $(this).data("id");
            $('#btn_remove_'+id).html('<div class="spinner-border" style="width:17px;height:17px;" role="status"><span class="visually-hidden">Loading...</span></div>');
            $.ajax({
                type: "POST",
                url: "{{ route('emp.remove.attachment',['id' => 'id']) }}".replace('id', id),
                data: { id: id, 'user_id': '{{ $employee->user->id }}' },
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                success: function (response) {
                    console.log(response);
                    if (response.success) {
                        $('#attachment_div_' + id).remove();
                        $('#btn_remove_'+id).html('Loading...');
                    }
                }
            });
        });

        // Validation
        $("#addEmployeeForm").validate({
            rules: {
                trn: { required: !0, maxlength: 15 },
                nis_id: { required: !0, number: !0 },
                first_name: { required: !0, minlength: 3, maxlength: 20 },
                last_name: { required: !0, minlength: 3, maxlength: 20 },
                dob: { required: !0, date: !0 },
                mobile: { required: !0, number: !0, minlength: 10, maxlength: 15 },
                email: { required: !0, email: !0 },
                gender: { required: !0 },
                martial_status: { required: !0 },
                nationality: { required: !1, minlength: 3, maxlength: 20 },
                comment: { required: !1, maxlength: 200 },
                city: { required: !0, minlength: 3, maxlength: 20 },
                street_address: { required: !0, minlength: 10, maxlength: 50 },
                post_office: { required: !0 },
                parish_city: { required: !0 },
                employee_id: { required: !0 },
                work_email: { required: !0, email: !0 },
                location: { required: !0 },
                hire_date: { required: !0, date: !0 },
                department: { required: !0 },
                job_title: { required: !0 },
                report_to: { required: !0 },
                status: { required: !0 },
                shift: { required: !0 },
                deduction_name: { required: !0, minlength: 3, maxlength: 20 },
                tax_name: { required: !0, minlength: 3, maxlength: 20 },
                emergency_name: { required: !1, minlength: 3, maxlength: 25 },
                emergency_name2: { required: !1, minlength: 3, maxlength: 25 },
                emergency_relation: { required: !1, minlength: 3, maxlength: 20 },
                emergency_relation2: { required: !1, minlength: 3, maxlength: 20 },
                emergency_phone: { required: !1, number: !0 },
                emergency_phone2: { required: !1, number: !0 },
                "compension[0][pay_type_id]": { required: !0 },
                "compension[0][pay_rate]": { required: !0 },
            },
            messages: {
                trn: { required: "Please enter TRN" },
                nis_id: { required: "Please enter NIS ID" },
                first_name: { required: "Please enter First Name" },
                last_name: { required: "Please enter Last Name" },
                dob: { required: "Please enter Date of Birth" },
                mobile: { required: "Please enter Mobile Number", number: "Please enter a valid number", minlength: "Minimum 10 digits required", maxlength: "Maximum 15 digits allowed" },
                email: { required: "Please enter Email", email: "Please enter a valid email address" },
                gender: { required: "Please select Gender" },
                martial_status: { required: "Please select Martial Status" },
                nationality: { required: "Please select Nationality", minlength: "Minimum 3 characters required", maxlength: "Maximum 20 characters allowed" },
                comment: { required: "Please enter Comment", maxlength: "Maximum 200 characters allowed" },
                city: { required: "Please enter City", minlength: "Minimum 3 characters required", maxlength: "Maximum 20 characters allowed" },
                street_address: { required: "Please enter Street Address", minlength: "Minimum 10 characters required", maxlength: "Maximum 50 characters allowed" },
                post_office: { required: "Please enter Post Office" },
                parish_city: { required: "Please select Parish" },
                employee_id: { required: "Please enter Employee ID" },
                work_email: { required: "Please enter Work Email", email: "Please enter a valid email address" },
                location: { required: "Please enter Location" },
                hire_date: { required: "Please enter Hire Date" },
                department: { required: "Please enter Department" },
                job_title: { required: "Please select Job Title" },
                report_to: { required: "Please select Report To" },
                status: { required: "Please select Status" },
                shift: { required: "Please select Shift" },
                deduction_name: { required: "Please select Deduction Name", minlength: "Minimum 3 characters required", maxlength: "Maximum 20 characters allowed" },
                tax_name: { required: "Please select Tax Name", minlength: "Minimum 3 characters required", maxlength: "Maximum 20 characters allowed" },
                emergency_name: { required: "Please select Emergency Relation", minlength: "Minimum 3 characters required", maxlength: "Maximum 20 characters allowed" },
                emergency_name2: { required: "Please enter Emergency Name 2", minlength: "Minimum 3 characters required", maxlength: "Maximum 25 characters allowed" },
                emergency_relation: { required: "Please select Emergency Relation", minlength: "Minimum 3 characters required", maxlength: "Maximum 20 characters allowed" },
                emergency_relation2: { required: "Please select Emergency Relation 2", minlength: "Minimum 3 characters required", maxlength: "Maximum 20 characters allowed" },
                emergency_phone: { required: "Please enter Emergency Phone", number: "Please enter a valid phone number" },
                emergency_phone2: { required: "Please enter Emergency Phone 2", number: "Please enter a valid phone number" },
                "compension[0][pay_type_id]": { required: "Please select Pay Type" },
                "compension[0][pay_rate]": { required: "Please select Pay Rates" },
            },
        });

        // Display success message if session has 'success'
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

        // Calculating shift automatically
        $('#shift_select').change(function () {
            let val = $(this).val();
            let url = "{{ route('emp.auto-calculate-hours') }}"+"?shift_id="+val;
            if (val != '') {
                $('#shift_loader').removeClass('d-none');
               $.ajax({
                    type: "get",
                    url: url,
                    success: function (response) {
                        if (response) {
                            $('#hours_per_day').val(response.hours);
                            $('#hours_per_week').val(response.weeklyHours);
                        }
                        $('#shift_loader').addClass('d-none');
                    }
                });   
            } else {
                $('#hours_per_day').val('');
                $('#hours_per_week').val('');
            }
        });
    });
</script>
<script>
    // Document preview
    document.addEventListener("DOMContentLoaded",function(){const e=document.getElementById("profile_upload"),a=document.getElementById("profile_image"),s=document.getElementById("profile_preview_container"),c=document.getElementById("attachment_upload"),l=document.getElementById("attachments_preview_container");let o=[];function m(){l.innerHTML="",0!==o.length&&o.forEach((e,t)=>{const n=document.createElement("div");n.className="d-flex align-items-center justify-content-between bg-light p-2 mb-2 rounded";const a=document.createElement("div");a.className="d-flex align-items-center";const s=document.createElement("i");s.className="fas fa-regular fa-file-lines me-2",e.type.includes("pdf")?s.className="fas fa-solid fa-file-pdf me-2 text-danger":(e.type.includes("word")||e.name.endsWith(".doc")||e.name.endsWith(".docx"))&&(s.className="fas fa-solid fa-file-word me-2 text-info");const d=document.createElement("span");d.textContent=e.name,d.className="small";const i=document.createElement("button");i.type="button",i.className="btn btn-sm btn-link text-danger",i.innerHTML='<i class="fa fa-times"></i>',i.addEventListener("click",()=>function(e){o.splice(e,1),m();const t=new DataTransfer;o.forEach(e=>t.items.add(e)),c.files=t.files}(t)),a.appendChild(s),a.appendChild(d),n.appendChild(a),n.appendChild(i),l.appendChild(n)})}e.addEventListener("change",function(e){const t=e.target.files[0];if(t&&t.type.startsWith("image/")){t;const n=new FileReader;n.onload=function(e){a.src=e.target.result,s.classList.remove("d-none")},n.readAsDataURL(t)}}),c.addEventListener("change",function(e){const t=Array.from(e.target.files);t.forEach(t=>{o.some(e=>e.name===t.name&&e.size===t.size&&e.lastModified===t.lastModified)||o.push(t)}),m()})});
</script>
@endsection
