 @extends('admin.layouts.app') @section('page_heading', 'Employee Management') @section('content')
 <main class="main-content mt-0 px-5">
     <h4 class="m-3">
         <a href="{{ route('emp.lists') }}"><i class="fa fa-arrow-left"></i></a> &nbsp; Add Employee
     </h4>
     @php
         $genders = ['male', 'female'];
         $maritals = ['single', 'married', 'divorced'];
         $reports = ['hr_manager' => 'Hr Manager', 'manager' => 'Manager'];
         $statuses = ['active' => 'Active', 'inactive' => 'Inactive'];
         $pay_rates = ['hour' => 'Per Hour', 'month' => 'Per Month', 'year' => 'Per Year'];
         $deduction_types = ['Pre-Tax', 'Post-Tax'];
         $deduction_amounts = ['debit' => 'Debit', 'credit' => 'Credit'];
     @endphp
     <form id="addEmployeeForm" method="POST" action="{{ route('emp.store') }}" enctype="multipart/form-data">
         @csrf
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
                             <input placeholder="TRN" type="number" name="trn" class="form-control w-100 rounded"
                                 value="{{ old('trn') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">NIS ID Number <strong>*</strong></label>
                             <input placeholder="NIS ID Number" type="number" name="nis_id"
                                 class="form-control w-100 rounded" value="{{ old('nis_id') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">First Name<strong>*</strong></label>
                             <input placeholder="First Name" type="text" name="first_name"
                                 class="form-control w-100 rounded" value="{{ old('first_name') }}" />
                         </div>
                     </div>

                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Last Name<strong>*</strong></label>
                             <input placeholder="Last Name" type="text" name="last_name"
                                 class="form-control w-100 rounded" value="{{ old('last_name') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Date of Birth<strong>*</strong></label>
                             <input type="date" name="dob" class="form-control w-100 rounded"
                                 value="{{ old('dob') }}" />
                         </div>
                     </div>

                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Mobile Number<strong>*</strong></label>
                             <input placeholder="Mobile Number" type="number" name="mobile"
                                 class="form-control w-100 rounded" value="{{ old('mobile') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Personal Email Address<strong>*</strong></label>
                             <input placeholder="Email Address" type="email" name="email"
                                 class="form-control w-100 rounded" value="{{ old('email') }}" />
                         </div>
                     </div>

                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Gender <strong>*</strong></label>
                             <select class="form-select border border-top-0 px-2 w-100 rounded" name="gender">
                                 <option selected value="">Select Gender</option>
                                 @foreach ($genders as $gender)
                                     <option @selected(old('gender') == $gender) value="{{ $gender }}">
                                         {{ ucfirst($gender) }}</option>
                                 @endforeach
                             </select>
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Marital Status <strong>*</strong></label>
                             <select class="form-select border border-top-0 px-2 w-100 rounded" name="martial_status">
                                 <option selected value="">Select Marital</option>
                                 @foreach ($maritals as $marital)
                                     <option @selected(old('martial_status') == $marital) value="{{ $marital }}">
                                         {{ ucfirst($marital) }}</option>
                                 @endforeach
                             </select>
                         </div>
                     </div>

                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Nationality</label>
                             <input placeholder="Nationality" type="text" name="nationality"
                                 class="form-control w-100 rounded" value="{{ old('nationality') }}" />
                         </div>
                     </div>
                     <div class="col-md-12 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Comment</label>
                             <input placeholder="Comments" type="text" name="comment"
                                 class="form-control w-100 rounded" value="{{ old('comment') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="d-md-flex align-items-center">
                             <label class="form-label mt-2 fw-bold">Profile Photo:</label>
                             <label for="profile_upload" class="btn upload-btn mx-3 py-2">
                                 <i class="fa fa-cloud-upload"></i> Upload
                             </label>
                             <input type="file" id="profile_upload" accept=".jpg,.jpeg,.png" name="profile_photo"
                                 class="form-control d-none" />
                         </div>
                         <!-- Optimized image preview -->
                         <div id="profile_preview_container" class="d-none mt-2">
                             <img src="" id="profile_image" class="img-thumbnail shadow-sm border rounded"
                                 style="width: 120px; height: 120px; object-fit: cover;" />
                         </div>
                     </div>

                     <div class="col-md-6 col-sm-12">
                         <div class="d-md-flex align-items-center">
                             <label class="form-label mt-2 fw-bold">Attachment:</label>
                             <label for="attachment_upload" class="btn upload-btn mx-3 py-2">
                                 <i class="fa fa-cloud-upload"></i> Upload
                             </label>
                             <input type="file" id="attachment_upload" accept=".pdf,.doc,.docx,.txt"
                                 name="profile_attachment[]" multiple class="form-control d-none" />
                         </div>
                         <!-- Attachment preview container -->
                         <div id="attachments_preview_container" class="mt-2">
                             <!-- Files will be added here dynamically -->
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
                             <input placeholder="Street Address" type="text" name="street_address"
                                 class="form-control border-top-0 w-100 rounded"
                                 value="{{ old('street_address') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">City/Town <strong>*</strong></label>
                             <span class="input-group-text px-3"><i class="fas fa-map-marker-alt"></i></span>
                             <input placeholder="City" type="text" name="city"
                                 class="form-control border-top-0 w-100 rounded" value="{{ old('city') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Post Office <strong>*</strong></label>
                             <span class="input-group-text px-3"><i class="fas fa-map-marker-alt"></i></span>
                             <input placeholder="Post Office" type="text" name="post_office"
                                 class="form-control border-top-0 w-100 rounded" value="{{ old('post_office') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Parish <strong>*</strong></label>
                             <span class="input-group-text px-3"><i class="fas fa-map-marker-alt"></i></span>
                             <input placeholder="Parish" type="text" name="parish_city"
                                 class="form-control border-top-0 w-100 rounded" value="{{ old('parish_city') }}" />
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
                         <input class="form-check-input" @checked(old('is_contractor') == '1') name="is_contractor"
                             type="checkbox" value="1" />
                         <label class="custom-control-label" for="is_contractor">Contractor</label>
                     </div>
                     <div class="col-md-6 col-sm-12 mb-4">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Employee ID <strong>*</strong></label>
                             <input placeholder="Employee ID" type="text" name="employee_id"
                                 class="form-control w-100 rounded" value="{{ old('employee_id') }}" />
                         </div>
                     </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Work Email <strong>*</strong></label>
                            <input placeholder="Work Email" type="text" name="work_email" class="form-control w-100 rounded" value="{{ old('work_email') }}" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Location<strong>*</strong></label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="location">
                                <option value="">Select Location</option>
                                @foreach ($locations as $location)
                                    <option @selected(old('location') == $location->id) value="{{ $location->id }}">
                                        {{ $location->location_name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                            {{-- <input placeholder="Location" type="text" name="location" class="form-control w-100 rounded" value="{{ old('location') }}" /> --}}
                        </div>
                    </div>

                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Hire Date<strong>*</strong></label>
                             <input placeholder="" type="date" name="hire_date"
                                 class="form-control w-100 rounded" value="{{ old('hire_date') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Department<strong>*</strong></label>
                             <select class="form-select border border-top-0 px-2 w-100 rounded" name="department">
                                 <option value="">Select Department</option>
                                 @foreach ($departments as $department)
                                     <option @selected(old('department') == $department->id) value="{{ $department->id }}">
                                         {{ $department->department_name ?? '' }}</option>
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
                                    <option @selected(old('job_title') == $job->id) value="{{ $job->id }}">
                                        {{ $job->job_title ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                            {{-- <input placeholder="Manager" type="text" name="job_title" class="form-control w-100 rounded" value="{{ old('job_title') }}" /> --}}
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Report To<strong>*</strong></label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="report_to">
                                <option value="">Select Manager</option>
                                @foreach ($reports as $key => $val)
                                    <option @selected(old('report_to') == $key) value="{{ $key }}">{{ ucfirst($val) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused" required>
                            <label class="form-label">Status<strong>*</strong></label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="status">
                                @foreach ($statuses as $key => $val)
                                    <option @selected(old('status') == $key) value="{{ $key }}">{{ $val }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused" required>
                            <label class="form-label">Shift<strong>*</strong></label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" id="shift_select" name="shift">
                                <option value="">Select Shift</option>
                                @foreach ($shifts as $shift)
                                    <option @selected(old('shift') == $shift->id) value="{{ $shift->id ?? '' }}">{{ $shift->title ?? '' }}</option>
                                @endforeach
                            </select>
                            <small class="d-none" id="shift_loader">Loading...</small>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Default Hours (per day)</label>
                            <input placeholder="5.00" type="number" step="any" name="per_day" id="hours_per_day" class="form-control" value="{{ old('per_day') }}" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Default Hours (per week)</label>
                            <input placeholder="4.00" type="number" step="any" name="per_week" id="hours_per_week" class="form-control" value="{{ old('per_week') }}" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4">
                <div class="row px-4">
                    <h5 class="mb-4">Compensation Details</h5>
                </div>
                <div class="row px-4" id="compensation_details">
                    @forelse (old('compension',[]) as $compnsion)
                    <div class="col-md-4 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Amount</label>
                            <input type="number" placeholder="Enter Amount" name="compension[{{ $loop->index }}][amount]" class="form-control" value="{{ $compnsion['amount'] ?? '' }}" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Pay Type<strong>*</strong></label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="compension[{{ $loop->index }}][pay_type_id]">
                                @foreach ($payTypes as $payType)
                                    <option @selected($payType->id == $compnsion['pay_type_id']) value="{{ $payType->id ?? '' }}">{{ $payType->pay_type ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Pay Rates<strong>*</strong></label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="compension[{{ $loop->index }}][pay_rate]">
                                @foreach ($pay_rates as $key => $value)
                                    <option @selected($key == $compnsion['pay_rate']) value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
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
                    <div class="col-md-4 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Pay Rates<strong>*</strong></label>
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
                                    <option @selected($policy->id == old('policy_id')) value="{{ $policy->id ?? '' }}">{{ $policy->policy_name ?? '' }}</option>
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
                                @foreach ($deduction_types as $type)
                                <div class="form-check ps-3">
                                    <input class="form-check-input mt-2" type="radio" @checked((old('deduction_type') != null && old('deduction_type') == $type) || $loop->first) name="deduction_type" value="{{ $type }}" />
                                    <label class="custom-control-label my-1">{{ $type }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Deduction Name <strong>*</strong></label>
                            <input placeholder="Enter" type="text" name="deduction_name" class="form-control w-100 rounded" value="{{ old('deduction_name') }}" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Amount</label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="deduction_amount">
                                @foreach ($deduction_amounts as $key => $value)
                                    <option @selected($key == old('deduction_amount')) value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Threshold</label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="deduction_threshold">
                                @foreach ($deduction_amounts as $key => $value)
                                    <option @selected($key == old('deduction_threshold')) value="{{ $key }}">{{ $value }}</option>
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
                                @foreach ($deduction_types as $type)
                                    <div class="form-check ps-3">
                                        <input class="form-check-input mt-2" type="radio" @checked((old('tax_type') != null && old('tax_type') == $type) || $loop->first) name="tax_type" value="{{ $type }}" />
                                        <label class="custom-control-label my-1">{{ $type }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Tax Name <strong>*</strong></label>
                            <input placeholder="Enter" type="text" name="tax_name" class="form-control w-100 rounded" value="{{ old('tax_name') }}" />
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Amount</label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="tax_amount">
                                @foreach ($deduction_amounts as $key => $value)
                                    <option @selected($key == old('tax_amount')) value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <label class="form-label">Threshold</label>
                            <select class="form-select border border-top-0 px-2 w-100 rounded" name="tax_threshold">
                                @foreach ($deduction_amounts as $key => $value)
                                    <option @selected($key == old('tax_threshold')) value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div> --}}
            <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4 mb-5">
                <div class="row px-4">
                    <h5 class="mb-4">Emergency Contact</h5>

                     <div class="col-12 my-4">
                         Emergency Contact #1
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Name</label>
                             <input placeholder="Name" type="text" name="emergency_name"
                                 class="form-control w-100 rounded" value="{{ old('emergency_name') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Relation</label>
                             <input placeholder="Brother" type="text" name="emergency_relation"
                                 class="form-control w-100 rounded" value="{{ old('emergency_relation') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Phone #</label>
                             <input placeholder="Enter Phone" type="number" name="emergency_phone"
                                 class="form-control w-100 rounded" value="{{ old('emergency_phone') }}" />
                         </div>
                     </div>
                     <div class="col-12 my-4">
                         Emergency Contact #2
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Name</label>
                             <input placeholder="Name" type="text" name="emergency_name2"
                                 class="form-control w-100 rounded" value="{{ old('emergency_name2') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Relation</label>
                             <input placeholder="Brother" type="text" name="emergency_relation2"
                                 class="form-control w-100 rounded" value="{{ old('emergency_relation2') }}" />
                         </div>
                     </div>
                     <div class="col-md-6 col-sm-12">
                         <div class="input-group input-group-outline mb-3 focused is-focused">
                             <label class="form-label">Phone #</label>
                             <input placeholder="Enter Phone" type="number" name="emergency_phone2"
                                 class="form-control w-100 rounded" value="{{ old('emergency_phone2') }}" />
                         </div>
                     </div>
                     <div class="col-12">
                         <div class="align-content-end text-end my-4">
                             <button class="btn btn-success green-gradient border-radius-md px-5"
                                 type="submit">Save</button>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </form>
 </main>
 @endsection @push('custom-css')
 <style>
     body {
         overflow-x: hidden !important;
     }

     .radio-container:checked+label .custom-radio {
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
     $(document).ready(function() {
         let defaultPayCount = {{ count(old('compension', [])) }};
         let pay_type_count = defaultPayCount > 0 ? defaultPayCount : 1;
         let payType = @json($payTypes);


         $("label").click(function() {
             $(".custom-radio").removeClass("btn-outline-success");
             $(this).addClass("btn-outline-success");
         });

         $("#addMorePayType").click(function() {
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
             payType.forEach(function(type) {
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

         $(document).on("click", ".removePayType", function() {
             var id = $(this).attr("id");
             $(".div_" + id).remove();
         });

       // Validation for the form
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
                location: { required: !0},
                hire_date: { required: !0, date: !0 },
                department: { required: !0 },
                job_title: { required: !0 },
                report_to: { required: !0 },
                status: { required: !0 },
                shift: { required: !0 },
                deduction_name: { required: !0, minlength: 3, maxlength: 20 },
                // tax_name: { required: !0, minlength: 3, maxlength: 20 },
                // emergency_name: { required: !1, minlength: 3, maxlength: 25 },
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
                // deduction_name: { required: "Please select Deduction Name", minlength: "Minimum 3 characters required", maxlength: "Maximum 20 characters allowed" },
                // tax_name: { required: "Please select Tax Name", minlength: "Minimum 3 characters required", maxlength: "Maximum 20 characters allowed" },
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
