<div class="tab-pane fade show  my-3" id="details" role="tabpanel" aria-labelledby="home-tab">
    <div class="row">
        <div class="col-10">
            <h5>Employment Details</h5>
        </div>
        <div class="col-2 text-end">
            {{-- <a href="javascript:void" id="edit-personal">
                <span class="avatar avatar-xs text-success bg-light"> <i class="fa fa-edit"></i></span>
            </a> --}}
        </div>
       
    </div>
    <div class="row px-1">
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Employee ID</label>
                <div class="">
                    <label class="form-label mt-2 ">EMP - {{ $employee->id ?? '' }}</label>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Department</label>
                <div class="">
                    <label class="form-label mt-2 ">{{ $employee->companyDetails->department->department_name ?? '' }}</label>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Status</label>
                <div class="">
                    <label class="form-label mt-2 {{ $user->verify == '1' ? 'text-success' : 'text-danger' }}">{{ $user->verify == '1' ? 'Active' : 'Inactive' }}</label>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Work Email</label>
                <div class="">
                    <label class="form-label mt-2 ">{{ $employee->user->email ?? '' }}</label>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Job Title</label>
              
                <div class="">
                    <label class="form-label mt-2 ">{{ $employee->companyDetails->job_title ?? '' }}</label>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Role</label>
              
                <div class="">
                    <label class="form-label mt-2 ">{{ ucfirst($user->getRoleNames()[0] ?? '') }}</label>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Site</label>
          
                <div class="">
                    <label class="form-label mt-2 ">{{ ucfirst($employee->companyDetails->location ?? '') }}</label>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Hire Date</label>
                
                <div class="">
                    <label class="form-label mt-2 ">{{ $employee->companyDetails->hire_date ?? '' }}</label>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Location</label>
                
                <div class="personal_Info">
                    <label class="form-label mt-2 ">{{ $employee->companyDetails->location ?? '' }}</label>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Is Contractor</label>
             
                <div class="personal_Info">
                    <label class="form-label mt-2 ">{{ $employee->companyDetails->is_contractor == '1' ? 'Yes' : 'No' }}</label>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 px-4">
            <div class="">
                <label class="form-label mt-2 text-bold">Shif</label>
                @php
                    $shift = $employee->companyDetails->shift()->first();
                @endphp
                <div style="line-height: 7px;">
                    <label class="form-label mt-2 ">{{ ucfirst($shift->title ?? '') }}</label> <br>
                    <label class="form-label mt-2 ">Timing: {{ $shift->shift_start ?? '' }} to {{ $shift->shift_end ?? '' }}</label>
                    <label class="form-label mt-2 ">Break Time: {{ $shift->break_start ?? '' }} to {{ $shift->break_end ?? '' }}</label>
                </div>
            </div>
        </div>
    </div>
</div>
