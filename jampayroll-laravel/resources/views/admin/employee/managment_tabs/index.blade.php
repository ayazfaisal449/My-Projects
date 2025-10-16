<div class="row my-3 px-0">
    <div class="col-9">Personal Information</div>
    <div class="col-3">
        <div class="d-flex justify-content-center text-success">
            <span class="my-1">Geo Fencing</span>
            <div class=" mx-2 form-check form-switch my-auto is-filled text-success">
                <input class="form-check-input" checked="" type="checkbox" id="flexSwitchCheckDefault2">
            </div>
            <div class="avatar avatar-sm shadow">
                <a href="{{ route('emp.edit',$employee) }}">
                    <i class="fa fa-edit text-success"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-6 my-2">
        <div class="table-responsive">
                <table class="table align-items-center mb-0 table-borderless">
                    <tr>
                        <td> TRN</td>    
                        <td class="text-dark"> {{ $employee->trn ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td> First Name</td>    
                        <td class="text-dark">{{ $employee->first_name ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td> Date of Birth</td>    
                        <td class="text-dark">{{ $employee->dob ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td> Personal Email Address</td>    
                        <td class="text-dark"> {{ $employee->email ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td> Marital Status</td>    
                        <td class="text-dark"> {{ ucfirst($employee->martial_status) ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td> Comment</td>    
                        <td class="text-dark">{{ $employee->comment ?? '' }}</td>    
                    </tr>
                </table>
        </div>
    </div>
    <div class="col-6 my-2">
        <div class="table-responsive">
                <table class="table align-items-center mb-0 table-borderless">
                    <tr>
                        <td> NIS ID Number</td>    
                        <td class="text-dark">{{ $employee->nis_id ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td> Last Name</td>    
                        <td class="text-dark"> {{ ucfirst($employee->last_name ?? '') }}</td>    
                    </tr>
                    <tr>
                        <td>Mobile Number</td>    
                        <td class="text-dark">{{ $employee->mobile ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td> Gender</td>    
                        <td class="text-dark"> {{ ucfirst($employee->gender ?? '') }}</td>    
                    </tr>
                    <tr>
                        <td> Nationality</td>    
                        <td class="text-dark"> {{ ucfirst($employee->nationality ?? '') }}</td>    
                    </tr>
                </table>
        </div>
    </div>
    <hr class="horizontal dark my-3">
    <h6 class="my-2">Address Details</h6>
    <div class="col-6 ">
        
        <div class="table-responsive ">
                <table class="table align-items-center mb-0 table-borderless">
                    <tr>
                        <td> Street Address</td>    
                        <td class="text-dark"> {{ $employee->address->street_address ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td>Post Office</td>    
                        <td class="text-dark">{{ $employee->address->post_office ?? '' }}</td>    
                    </tr>
                   
                </table>
        </div>
    </div>
    <div class="col-6 ">
        
        <div class="table-responsive ">
                <table class="table align-items-center mb-0 table-borderless">
                    <tr>
                        <td> City/Town</td>    
                        <td class="text-dark"> {{ $employee->address->city ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td>Parish</td>    
                        <td class="text-dark">{{ $employee->address->parish_city ?? '' }}</td>    
                    </tr>
                   
                </table>
        </div>
    </div>
    <hr class="horizontal dark my-3">
    <h6 class="my-2">Employment Details</h6>
    <div class="col-6 ">
        
        <div class="table-responsive ">
                <table class="table align-items-center mb-0 table-borderless">
                    <tr>
                        <td> Employee ID</td>    
                        <td class="text-dark"> {{ $employee->companyDetails->emp_id ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td>Is Contractor</td>    
                        <td class="text-dark"> {{ $employee->companyDetails->is_contractor == '1' ? 'Yes' : 'No' }}</td>    
                    </tr>
                    <tr>
                        <td> Department</td>    
                        <td class="text-dark">{{$employee->companyDetails->department->department_name ?? ''}}</td>    
                    </tr>
                    <tr>
                        <td>Report To</td>    
                        <td class="text-dark"> {{ ucfirst($employee->companyDetails->report_to ?? '') }}</td>    
                    </tr>
                    <tr>
                        <td> Shift</td>    
                        <td class="text-dark"> {{ ucfirst($employee->companyDetails->shift->title ?? '') }}</td>    
                    </tr>
                    <tr>
                        <td> Default Hours (per week)</td>    
                        <td class="text-dark">{{ $employee->companyDetails->per_week ?? '' }}</td>    
                    </tr>
                </table>
        </div>
    </div>
    <div class="col-6">
        {{-- <h6 class="my-2"></h6> --}}
        <div class="table-responsive">
                <table class="table align-items-center mb-0 table-borderless">
                    <tr>
                        <td> Work Email</td>    
                        <td class="text-dark">{{ $employee->user->email ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td>Hire Date</td>    
                        <td class="text-dark"> {{ $employee->companyDetails->hire_date }}</td>    
                    </tr>
                    <tr>
                        <td>Job Title</td>    
                        <td class="text-dark">{{ $employee->companyDetails->job->job_title ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td> Location</td>    
                        <td class="text-dark"> {{ $employee->companyDetails->location->location_name ?? '' }}</td>    
                    </tr>
                    <tr>
                        <td> Status</td>    
                        <td class="text-dark"> {{ $employee->companyDetails->status == '1' ? 'Active' : 'Inactive' }}</td>    
                    </tr>
                    <tr>
                        <td> Default Hours (per day)</td>    
                        <td class="text-dark"> {{ $employee->companyDetails->per_day }}</td>    
                    </tr>
                </table>
        </div>
    </div>
    <hr class="horizontal dark my-3">
    <h6 class="my-2">Attachments</h6>
    <div class="col-6">
        @php
            $attachments = $employee->user->documents()->where('type','emp_attachment')->get();
        @endphp
         @forelse ($attachments as $attachment)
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
                <a href="{{ route('emp.download',['path' => $attachment->path]) }}" class="text-info">
                    <i class="fas fa-solid fa-download me-2"></i>
                </a>
            </div>
        @empty
        <div class="d-flex align-items-center justify-content-between bg-light p-2 mb-2 rounded">
            <div class="d-flex align-items-center text-secondary">
                <span class="small">
                    No Attachments
                </span>
            </div>
        </div>
        @endforelse 
    </div>
</div>
