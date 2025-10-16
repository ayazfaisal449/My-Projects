@extends('admin.layouts.app') 
@section('page_heading', 'Recruitment & Onboarding') 
@section('content') 
@include('admin.hiring.tabs')
<div class="container-fluid py-1">
    <div class="row mt-2">
        <div class="col-12">
            <div class="card vh-100">
                {{-- Card Header --}}
                <div class="card-header pb-0">
                    <x-validation-error />
                    <div class="row">
                        <div class="col-md-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <h5 class="mb-0">Recruitment</h5>
                                </div>
                                <div class="col-md-8">
                                    <form action="{{ route('recruitment-onboarding.applicant-tracking.lists') }}" method="get">
                                        <select class="form-select form-select-sm border rounded" name="job" id="jobPosting">
                                            <option disabled value="">Select Job Posting</option>
                                            @foreach ($jobs as $job)
                                                @php
                                                    $jobID = encrypt_id($job->id);
                                                @endphp
                                                <option @selected($job->id == decrypt_id(request()->query('job'))) value="{{ $jobID }}">{{ $job->job_title }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </div>
                                
                            </div>
                        </div>

                        <div class="col-md-1 text-end">
                            <a href="javascript:void(0)" data-id="grid_link" class="btn btn-info text-white btn-sm h6 px-2 py-1 bg-gradient-info d-none changeView">
                                <i class="fas fa-th-large"></i>
                            </a>
                            <a href="javascript:void(0)" data-id="list_link" class="btn btn-info text-white btn-sm h6 px-2 py-1 bg-gradient-info changeView">
                                <i class="fa-solid fa-list-ul"></i>
                            </a>
                        </div>
                        <div class="col-md-4 col-sm-12 px-1">
                            <div class="row">
                                <div class="col-6 px-1">
                                    <div class="input-group input-group-outline mb-3">
                                        @php
                                            $filterStatuses = [
                                                'applied'=>'Applied',
                                                'shortlisted'=>'Shortlisted',
                                                'first_interview'=>'First Interview',
                                                'second_interview'=>'Second Interview',
                                                'offering'=>'Offering',
                                                'hired'=>'Hired', 
                                                'rejected'=>'Rejected'
                                            ];
                                        @endphp
                                        <form action="{{ route('recruitment-onboarding.applicant-tracking.lists') }}" method="get">
                                            <input type="hidden" name="job" value="{{ request()->has('job') ? request()->query('job') : encrypt_id($latestJob) }}">
                                            <select class="form-select px-4 border" name="status" onchange="this.form.submit()">
                                                <option value="all">Filter By Status</option>
                                                @foreach ($filterStatuses as $key => $status)
                                                    <option @selected(request()->has('status') && request()->query('status') == $key) value="{{ $key }}">{{ $status }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-6 px-1">
                                    <div class="input-group input-group-outline">
                                        <input type="text" class="form-control border rounded" id="gridSearch" placeholder="Search..."  />
                                        <input type="text" class="form-control border rounded d-none" id="mysearch" placeholder="Search..." />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-12 px-1 text-end">
                            <button type="button" @disabled($latestJob == null) class="btn btn-success btn btn-sm btn-success border-radius-md green-gradient text-xs py-2" data-bs-toggle="modal" data-bs-target="#addcandidate">
                                <i class="fa fa-circle-plus"></i> New Candidate
                            </button>
                        </div>
                    </div>
                </div>
                {{-- Table View --}}
                @php
                    $stages = [
                        ['title' => 'Candidate List', 'data' => $applies,           'status' => 'applied'],
                        ['title' => 'Shortlisted',    'data' => $shortlisted,       'status' => 'shortlisted'],
                        ['title' => '1st Interview',  'data' => $firstInterviews,   'status' => 'first_interview'],
                        ['title' => '2nd Interview',  'data' => $secondInterviews,  'status' => 'second_interview'],
                        ['title' => 'Offering',       'data' => $offering,          'status' => 'offering'],
                        ['title' => 'Hired',          'data' => $hired,             'status' => 'hired'],
                        ['title' => 'Rejected',       'data' => $rejected,          'status' => 'rejected'],
                    ];
                    $statuses = [
                        'applied' => 'Applied',
                        'shortlisted' => 'Shortlisted',
                        'first_interview' => '1st Interview',
                        'second_interview' => '2nd Interview',
                        'offering' => 'Offering',
                        'hired' => 'Hired',
                        'rejected' => 'Rejected',
                    ];
                @endphp
                <div class="table-responsive d-none" id="table-view">
                    <table class="table table-flush" id="datatable-search">
                        <thead class="thead-light bg-lightgreen">
                            <tr>
                                <th>Profile</th>
                                <th>Candidate Name</th>
                                <th>Experience (Years)</th>
                                <th>Domain</th>
                                <th>Resume</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($stages as $stage)
                                @foreach ($stage['data'] as $applicant)
                                <tr data-id="{{ $applicant->id }}">
                                    <td class="text-sm font-weight-normal">
                                        <img src="{{ $applicant->photo ? asset($applicant->photo) : asset('assets/img/defaultEmp.png') }}" class="avatar avatar-sm" />
                                    </td>
                                    <td class="text-sm font-weight-normal">{{ $applicant->name ?? '' }}</td>
                                    <td class="text-sm font-weight-normal">{{ $applicant->experience ?? '' }} Year</td>
                                    <td class="text-sm font-weight-normal">{{ $applicant->job_title ?? '' }}</td>
                                    <td class="text-sm font-weight-normal">
                                        {{-- <a href="{{ route('recruitment-onboarding.applicant-tracking.download',['path'=>$applicant->resume]) }}" class="text-info text-decoration-underline"> --}}
                                        <a href="{{ asset($applicant->resume) ?? '' }}" target="__blank" class="text-info text-decoration-underline">
                                            {{ Str::limit($applicant->resume_name,18,'...') ?? '' }}
                                        </a>
                                    </td>
                                    <td class="text-sm font-weight-normal d-flex align-items-center justify-content-center gap-2">
                                        <div class="input-group input-group-outline mb-3 focused is-focused">
                                            <span class="input-group-text px-2 text-dark z-index2"><i class="fa fa-chevron-down"></i></span>
                                            <select name="pay_type" data-id="{{ $applicant->id ?? '' }}" id="select_{{ $applicant->id ?? '' }}" class="form-control {{ highlightApplication($applicant->status) }} status-dropdown">
                                                @foreach ($statuses as $key => $status)
                                                    <option @selected($key == $applicant->status) value="{{ $key ?? '' }}">{{ $status ?? '' }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <x-spinner style="font-size: 12px;width: 15px;height: 14px;display:none;" :id="'spinner_'.$applicant->id ?? ''" />
                                    </td>
                                </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Grid View --}}
                <div class="container-fluid overflow-hidden">
                    <div class="overflow-auto" style="white-space: nowrap;">
                        <div class="row flex-nowrap p-3 pt-0 pb-1 gx-3" id="grid-view" style="min-height: 80vh;">          
                            @foreach ($stages as $stage)
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-3 d-flex flex-column" style="min-height: 100%;"> 
                                    <div class="card h-100 bg-lightgreen shadow-none">
                                        <div class="card-header bg-transparent">
                                            <div class="row">
                                                <div class="col-10 text-bold">
                                                    {{ $stage['title'] }} (<span id="count-{{ $stage['status'] }}">{{ $stage['data']->count() ?? 0 }}</span>)
                                                </div>
                                                <div class="col-2 text-end">
                                                    <a href="javascript:void(0)" id="{{ $stage['status'] }}" data-bs-toggle="modal" data-bs-target="#addcandidate" class="text-info btnAddCandidateInStage">
                                                        <i class="fa-solid fa-circle-plus"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                    
                                        <div class="card-body p-2 overflow-y-auto overflow-x-hidden candidate-list" id="stage-{{ Str::slug($stage['title']) }}" data-stage="{{ $stage['title'] }}" style="height: calc(80vh - 60px);"> <!-- Adjusted height calculation -->
                                            @if($stage['data']->count() > 0)
                                                @foreach ($stage['data'] as $applicant)
                                                    @php
                                                        $ApplicantId = encrypt_id($applicant->id);
                                                    @endphp
                                                    <div class="card bg-white shadow-none mb-2 w-100 draggable" data-search-data="{{ $applicant->name }}"  id="draggable_{{ $applicant->id ?? '' }}" data-id="{{ $applicant->id }}">
                                                        <div class="row p-2">
                                                            <div class="col-12 d-flex align-items-center gap-3 py-2">
                                                                <img src="{{ $applicant->photo != null ? asset($applicant->photo) : asset('assets/img/defaultEmp.png') }}" class="avatar avatar-sm" alt="" />
                                                                <a href="javascript:void(0)" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <h6 class="text-success">{{ Str::limit($applicant->name,13,'...') }}</h6>
                                                                </a>
                                                                <a href="javascript:void(0)" style="padding-bottom: 12px;" class="text-info" data-bs-toggle="modal" data-bs-target="#editCandidate_{{ $ApplicantId ?? '' }}">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>
                                                                <ul class="dropdown-menu dropdown-menu-end px-2 py-3">
                                                                    <div class="card bg-white">
                                                                        <div class="card-header pb-1 pt-2 px-2 border border-top-0 border-end-0 border-start-0">
                                                                            Candidate Card
                                                                        </div>
                                                                        <div class="card-body px-4 py-1">
                                                                            <div class="row">
                                                                                <div class="col-12 py-2 bg-lightgreen border-radius-xl">
                                                                                    <img src="{{ asset($applicant->photo ?? '') }}" class="avatar avatar-md" alt="" />
                                                                                </div>
                                                                                <div class="col-12">
                                                                                    <div class="text-success text-bold">
                                                                                        {{ $applicant->name ?? '' }} 
                                                                                    </div>
                                                                                    <div>Exp: <span class="text-bold"> {{ $applicant->experience ?? '' }} Years</span></div>
                                                                                    <div>
                                                                                        Domain: <a class="text-bold">{{  Str::limit($applicant->job_title,18,'...') }}</a>
                                                                                        <div class="d-flex">
                                                                                            Resume:
                                                                                            <a href="{{ route('recruitment-onboarding.applicant-tracking.download',['path'=>$applicant->resume]) }}"
                                                                                                class="text-info text-decoration-underline">
                                                                                                {{ Str::limit($applicant->resume_name,18,'...') ?? '' }}
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </ul>
                                                            </div>
                                                            <div class="col-12 text-xs">
                                                                <div class="py-1">Exp: <span class="text-bold">{{ $applicant->experience ?? '' }} Years</span></div>
                                                                <div class="py-1">Domain: <span class="text-bold">{{ $applicant->job_title ?? '' }}</span></div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Edit Applicant Modal --}}
                                                    <div class="modal fade" id="editCandidate_{{ $ApplicantId ?? '' }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <form id="applicant_edit_form_{{ $ApplicantId ?? '' }}" action="{{ route('recruitment-onboarding.applicant-tracking.update',['id' => $ApplicantId]) }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            @method('put')
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header border-0">
                                                                        <h6 class="modal-title font-weight-bold" id="exampleModalLabel">Edit Candidate</h6>
                                                                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">×</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body text-dark pt-0">
                                                                        <div class="row">
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label class="form-label">Candidate Name</label>
                                                                                <div class="input-group input-group-outline focused is-focused">
                                                                                    <input type="text" name="name" value="{{ old('name',$applicant->name ?? '') }}" class="form-control w-100 rounded" />
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label class="form-label">Email</label>
                                                                                <div class="input-group input-group-outline focused is-focused">
                                                                                    <input type="text" name="email" value="{{ old('email',$applicant->email ?? '') }}" class="form-control w-100 rounded" />
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label class="form-label">Experience (Years)</label>
                                                                                <div class="input-group input-group-outline focused is-focused">
                                                                                    <input type="number" name="experience" value="{{ old('experience',$applicant->experience ?? '') }}" class="form-control w-100 rounded" />
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label class="form-label">Profession/Current Job Title</label>
                                                                                <div class="input-group input-group-outline focused is-focused">
                                                                                    <input type="text" name="job_title" value="{{ old('job_title',$applicant->job_title ?? '') }}" class="form-control w-100 rounded" />
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label class="form-label">Schedule Interview</label>
                                                                                <div class="input-group input-group-outline focused is-focused">
                                                                                    <input type="date" name="schedule_interview" value="{{ $applicant->schedule_interview ? \Carbon\Carbon::parse($applicant->schedule_interview)->format('Y-m-d') : '' }}" class="form-control w-100 rounded" />
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label class="form-labe fw-bold">Upload Resume: </label>
                                                                                <div class="d-md-flex d-sm-inline">
                                                                                    <label for="resume_upload_{{ $ApplicantId }}" class="btn upload-btn mx-1 py-2 text-xs">
                                                                                        <i class="fa fa-cloud-upload"></i>
                                                                                        Upload
                                                                                    </label>
                                                                                    <input type="file" id="resume_upload_{{ $ApplicantId }}" onchange="showResumeName(event)" accept="application/pdf" onchange="previewPDF(event)" name="resume" class="form-control d-none" />
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <div id="resume-preview-{{ $ApplicantId ?? '' }}" class="mb-2" style=" display: flex; align-items: center;">
                                                                                <img style="width: 24px;margin-right:10px;" src="https://cdn-icons-png.flaticon.com/512/337/337946.png" alt="pdf" /> 
                                                                                <a href="{{ route('recruitment-onboarding.applicant-tracking.download',['path'=>$applicant->resume]) }}"><span class="text-info text-decoration-underline">{{ $applicant->resume_name ?? '' }}</span></a>
                                                                                </div>                    
                                                                            </div>
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label class="form-label fw-bold">Profile Photo: </label>
                                                                                <div class="d-md-flex d-sm-inline">
                                                                                    <label for="profile_upload_{{ $ApplicantId ?? '' }}" class="btn upload-btn mx-1 py-2 text-xs">
                                                                                        <i class="fa fa-cloud-upload"></i>
                                                                                        Upload
                                                                                    </label>
                                                                                    <input type="file" id="profile_upload_{{ $ApplicantId ?? '' }}" accept=".jpg,.jpeg,.png" name="photo" class="form-control d-none" onchange="previewImage(event)" />
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <img id="image-preview-{{ $ApplicantId }}" src="{{ asset($applicant->photo ?? '') }}" style="max-width: 100px;" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer border-0 pt-0">
                                                                        <button type="submit" class="btn btn-primary green-gradient px-4 btnUpdate" id="{{ $ApplicantId }}">
                                                                            Update
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @endforeach
                                            @else
                                                {{-- <div class="d-flex align-items-center justify-content-center h-100">
                                                    <div class="text-muted" style="font-size: 13px;">
                                                        {{ __('No Candidates!') }}
                                                    </div>
                                                </div> --}}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>       
            </div>
        </div>
    </div>
</div>

@if ($latestJob)
   @php $applicantRoute = route('recruitment-onboarding.applicant-tracking.store',['id'=>encrypt_id($latestJob)]); @endphp
@else
   @php $applicantRoute = ''; @endphp
@endif
<div class="modal fade" id="addcandidate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form id="applicant_add_form" action="{{ $applicantRoute ?? '' }}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="current_status" id="status_hidden" />
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h6 class="modal-title font-weight-bold" id="exampleModalLabel">New Candidate</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body text-dark pt-0">
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <label class="form-label">Candidate Name</label>
                            <div class="input-group input-group-outline focused is-focused">
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control w-100 rounded" />
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <label class="form-label">Email</label>
                            <div class="input-group input-group-outline focused is-focused">
                                <input type="text" name="email" value="{{ old('email') }}" class="form-control w-100 rounded" />
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <label class="form-label">Experience (Years)</label>
                            <div class="input-group input-group-outline focused is-focused">
                                <input type="number" name="experience" value="{{ old('experience') }}" class="form-control w-100 rounded" />
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <label class="form-label">Profession/Current Job Title</label>
                            <div class="input-group input-group-outline focused is-focused">
                                <input type="text" name="job_title" value="{{ old('job_title') }}" class="form-control w-100 rounded" />
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <label class="form-label">Schedule Interview</label>
                            <div class="input-group input-group-outline focused is-focused">
                                <input type="date" name="schedule_interview" value="{{ old('schedule_interview') }}" class="form-control w-100 rounded" />
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <label class="form-labe fw-bold">Upload Resume: </label>
                            <div class="d-md-flex d-sm-inline">
                                <label for="resume_upload" class="btn upload-btn mx-1 py-2 text-xs">
                                    <i class="fa fa-cloud-upload"></i>
                                    Upload
                                </label>
                                <input type="file" id="resume_upload" onchange="showResumeName(event)" accept="application/pdf" onchange="previewPDF(event)" name="resume" class="form-control d-none" />
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <div id="resume-preview" class="mb-2" style=" display: flex; align-items: center;">
                                <!-- Preview will appear here -->
                            </div>                    
                        </div>
                        {{-- <div class="col-md-12 col-sm-12">
                            <a href=""> 
                                <span class="text-info text-decoration-underline">Resume.pdf</span> 
                                <img src="{{asset('assets/img/pdf.png')}}" alt="" /> 
                            </a>
                        </div> --}}
                        <div class="col-md-12 col-sm-12">
                            <label class="form-label fw-bold">Profile Photo: </label>
                            <div class="d-md-flex d-sm-inline">
                                <label for="profile_upload" class="btn upload-btn mx-1 py-2 text-xs">
                                    <i class="fa fa-cloud-upload"></i>
                                    Upload
                                </label>
                                <input type="file" id="profile_upload" accept=".jpg,.jpeg,.png" name="photo" class="form-control d-none" onchange="previewImage(event)" />
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <img id="image-preview" style="max-width: 100px;" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary green-gradient px-4">Save</button>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection 
@push('custom-css')
<style>
    .upload-btn {
        background: #afafaf 0% 0% no-repeat padding-box;
        opacity: 0.5;
        color: #000000;
    }
    .bg-purple-light {
        background-color: #e0cffe;
        color: #5a32a3;
    }
</style>
@endpush 
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="{{ asset('assets/js/jquery-search.js') }}"></script>
<script>
    const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
        searchable: false,
        fixedHeight: true,
        perPageSelect: false,
    });
    $("#mysearch").on("keyup", function () {
        dataTableSearch.search(this.value).draw();
    });
    $(".changeView").click(function () {
        let dataId  = $(this).data("id");
        $(".changeView").toggleClass("d-none");
        $("#grid-view,#table-view").toggleClass("d-none");
        if (dataId == 'list_link') {
            $('#gridSearch').addClass('d-none');
            $('#mysearch').removeClass('d-none');
        }
        if (dataId == 'grid_link') {
            $('#gridSearch').removeClass('d-none');
            $('#mysearch').addClass('d-none');
        }
    });
    $(document).ready(function () {
        $(".dataTable-container").css("height", "100%");
    });

    $(document).ready(function () {
        $('#jobPosting').change(function () {
            $(this).parent().submit();
        });

        $.validator.setDefaults({
            ignore: [] 
        });
        $('#applicant_add_form').validate({
            rules: {
                name: {
                    required: true,
                    maxlength: 100
                },
                email: {
                    required: true,
                    email:true,
                    maxlength: 100
                },
                experience: {
                    required: true,
                },
                job_title: {
                    required: true,
                    maxlength: 100
                },
                 resume: {
                    required: true,
                },
                // photo: {
                //     required: true,
                // }
            },
            messages: {
                name: {
                    required: "Please enter name",
                    maxlength: "Name must be less than 100 characters"
                },
                experience: {
                    required: "Please enter experience",
                },
                job_title: {
                    required: "Please enter job title",
                    maxlength: "Job title must be less than 100 characters"
                },
                resume: {
                    required: "Please upload resume",
                },
                // photo: {
                //     required: "Please upload photo",
                // }
            }
        });

        $(document).on('click', '.btnUpdate', function() {
            let id = $(this).attr('id');
            $('#applicant_edit_form_'+id).validate({
                rules: {
                    name: {
                        required: true,
                        maxlength: 100
                    },
                    experience: {
                        required: true,
                    },
                    job_title: {
                        required: true,
                        maxlength: 100
                    }
                },
                messages: {
                    name: {
                        required: "Please enter name",
                        maxlength: "Name must be less than 100 characters"
                    },
                    experience: {
                        required: "Please enter experience",
                    },
                    job_title: {
                        required: "Please enter job title",
                        maxlength: "Job title must be less than 100 characters"
                    }
                }
            });
        });

        let stageIds = [
            '#stage-candidate-list',
            '#stage-shortlisted',
            '#stage-1st-interview',
            '#stage-2nd-interview',
            '#offering',
            '#hired',
            '#rejected',
        ];
        stageIds.forEach(function(id) {
            $(`${id} > div`).jqSearch({
                searchInput: '#gridSearch',
                searchTarget: 'data'
            });
        });

        $(document).on('click', '.btnAddCandidateInStage', function() {
            let id = $(this).attr('id');
            $('#status_hidden').val(id);
        });
    });
</script>
<script>
    if (document.getElementById("notification-time")) {
        var element = document.getElementById("notification-time");
        const example = new Choices(element, {
            searchEnabled: false,
        });
    }

    var win = navigator.platform.indexOf("Win") > -1;
    if (win && document.querySelector("#sidenav-scrollbar")) {
        var options = {
            damping: "0.5",
        };
        Scrollbar.init(document.querySelector("#sidenav-scrollbar"), options);
    }
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('image-preview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    function showResumeName(event) {
        const file = event.target.files[0];
        const previewContainer = document.getElementById('resume-preview');
        previewContainer.innerHTML = ''; // clear previous preview

        if (file && file.type === "application/pdf") {
            const icon = document.createElement('img');
            icon.src = 'https://cdn-icons-png.flaticon.com/512/337/337946.png'; // generic PDF icon
            icon.alt = 'PDF icon';
            icon.style.width = '24px';
            icon.style.marginRight = '10px';

            const fileName = document.createElement('span');
            fileName.textContent = file.name;

            previewContainer.appendChild(icon);
            previewContainer.appendChild(fileName);
        } else {
            alert("Only PDF files are allowed.");
        }
    }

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

</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        let isDragDropUpdate = false;

        function updateStageCount(oldStage, newStage) {
            const oldCountEl = document.getElementById('count-' + oldStage);
            const newCountEl = document.getElementById('count-' + newStage);

            if (oldCountEl && newCountEl) {
                let oldCount = parseInt(oldCountEl.textContent) || 0;
                let newCount = parseInt(newCountEl.textContent) || 0;

                oldCountEl.textContent = Math.max(oldCount - 1, 0);
                newCountEl.textContent = newCount + 1;
            }
        }

        const lists = document.querySelectorAll('.candidate-list');
        lists.forEach(list => {
            new Sortable(list, {
                group: 'shared',
                animation: 150,
                onAdd: function (evt) {
                    const applicantId = evt.item.dataset.id;
                    const newStage = evt.to.dataset.stage;
                    $.ajax({
                        url: "{{ route('recruitment-onboarding.applicant-tracking.update-status') }}",
                        type: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        data: {
                            applicant_id: applicantId,
                            stage: newStage,
                            type:'drag'
                        },
                        success: function (response) {
                            if (response.success) {
                                const $select = $('#select_' + applicantId);
                                isDragDropUpdate = true;
                                $select.val(response.status).change();
                                $select.removeClass(response.old_class).addClass(response.new_class);
                                updateStageCount(response.old_status, response.status);
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        });

        $(document).on('change', '.status-dropdown', function () {
            if (isDragDropUpdate) {
                isDragDropUpdate = false; 
                return;
            }

            const applicantId = $(this).data('id');
            const newStage = $(this).val();
            $('#spinner_' + applicantId).show();
            $.ajax({
                url: "{{ route('recruitment-onboarding.applicant-tracking.update-status') }}",
                type: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    applicant_id: applicantId,
                    stage: newStage,
                    type:'select'
                },
                success: function (response) {
                    
                    if (response.success) {
                        const $card = $('#draggable_' + applicantId);
                        console.log($card.length);
                        
                        
                        let status = {
                            applied: 'candidate-list',
                            shortlisted: 'shortlisted',
                            first_interview: '1st-interview',
                            second_interview: '2nd-interview',
                            offering: 'offering',
                            hired: 'hired',
                            rejected: 'rejected'
                        };
                        
                        const $newColumn = $('#stage-' + status[newStage]);
                        console.log('Abb',newStage);
                        
                        if ($card.length && $newColumn.length) {
                            $newColumn.append($card);
                            const $select = $('#select_' + applicantId);
                            $select.removeClass(response.old_class).addClass(response.new_class);
                            updateStageCount(response.old_status, response.status);
                            console.log(response.old_status, response.status);
                        }
                    }
                    $('#spinner_' + applicantId).hide();
                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                    $('#spinner_' + applicantId).hide();
                }
            });
        });
    });
</script>


@endsection
