@extends('admin.layouts.app') 
@section('page_heading', 'Recruitment & Onboarding') 
@section('content')

<div class="container-fluid py-2">
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <x-validation-error />
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="py-1">
                                <a href="{{ url()->previous() }}"><i class="fas fa-arrow-left"></i></a>
                                Edit Job
                            </h5>
                        </div>
                    </div>
                    <form id="create_job" action="{{ route('recruitment-onboarding.job-posting.update', ['id' => encrypt_id($job->id)]) }}" method="post">
                        @csrf   
                        @method('PUT')
                        <div class="row px-5">
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Job Title</label>
                                    <input placeholder="UI/UX Designer" type="text" name="job_title" value="{{ old('job_title',$job->job_title ?? '') }}" class="form-control border rounded w-100" />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Employment Type</label>
                                    @php
                                        $employment_types = [
                                            "Regular",
                                            "Contract",
                                            "Part Time",
                                            "Internship",
                                            "Temporary",
                                            "Volunteer",
                                        ];
                                    @endphp
                                    <select class="form-select border-top-0 px-2 border rounded w-100" placeholder="Regular" name="employment_type">
                                        <option value="">Select Type</option>
                                        @foreach ($employment_types as $type)
                                            <option @selected(old('employment_type',$job->employment_type) == $type) value="{{ $type }}">{{ $type }}</option>
                                        @endforeach
                                    </select> 
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Department</label>
                                    <input placeholder="Design" type="text" name="department" value="{{ old('department',$job->department) }}" class="form-control border rounded w-100" />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Role</label>
                                    <input placeholder="Design" type="text" name="role" value="{{ old('role',$job->role) }}" class="form-control border rounded w-100" />
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Expected Closing Date</label>
                                    <input type="date" name="expected_closing_date" value="{{ old('expected_closing_date',$job->expected_closing_date) }}" class="form-control border rounded w-100" />
                                </div>
                            </div>
                             <div class="col-md-12 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Job Location</label>
                                    <select class="form-select border-top-0 px-2 border rounded w-100" name="location_id">
                                        <option value="">Select Type</option>
                                        @foreach ($locations as $location)
                                            <option @selected($location->id == $job->location_id) value="{{ $location->id ?? '' }}">{{ $location->location_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Job Description</label>
                                    <textarea placeholder="Description" name="job_description" class="form-control border rounded w-100">{{ old('job_description',$job->job_description) }}</textarea>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="py-0 my-1 text-end">
                                    <button type="submit" class="btn btn-sm btn-success border-radius-md green-gradient p-2 px-4">
                                        Save
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection 
@section('scripts')
<script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
        searchable: false,
        fixedHeight: true,
        perPageSelect: false,
    });
    $("#mysearch").on("keyup", function () {
        dataTableSearch.search(this.value).draw();
    });
</script>
<script>
    var win = navigator.platform.indexOf("Win") > -1;
    if (win && document.querySelector("#sidenav-scrollbar")) {
        var options = {
            damping: "0.5",
        };
        Scrollbar.init(document.querySelector("#sidenav-scrollbar"), options);
    }
        
    if (document.getElementById("notification-time")) {
        var element = document.getElementById("notification-time");
        const example = new Choices(element, {
            searchEnabled: false,
        });
    }
</script>
<script>
    $(document).ready(function () {
        $.validator.addMethod("futureDate", function(value, element) {
            let today = new Date();
            today.setHours(0, 0, 0, 0);
            let inputDate = new Date(value);
            inputDate.setHours(0, 0, 0, 0);
            return this.optional(element) || inputDate >= today;
        }, "Please enter a date today or in the future.");

        $('#create_job').validate({
            rules: {
                job_title: {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                },
                employment_type: {
                    required: true,
                },
                department: {
                    required: true,
                    minlength: 3,
                    maxlength: 50,
                },
                role: {
                    required: true,
                    minlength: 3,
                    maxlength: 50,
                },
                expected_closing_date: {
                    required: true,
                    futureDate: true,
                },
                job_location: {
                    required: true,
                    minlength: 3,
                    maxlength: 200,
                },
                job_description: {
                    required: true,
                }
            },
            messages: {
                job_title: {
                    required: "Please enter a job title.",
                    minlength: "Job title must be at least 3 characters.",
                    maxlength: "Job title cannot exceed 100 characters."
                },
                employment_type: {
                    required: "Please select an employment type.",
                },
                department: {
                    required: "Please enter a department.",
                    minlength: "Department must be at least 3 characters.",
                    maxlength: "Department cannot exceed 50 characters."
                },
                role: {
                    required: "Please enter a role.",
                    minlength: "Role must be at least 3 characters.",
                    maxlength: "Role cannot exceed 50 characters."
                },
                expected_closing_date: {
                    required: "Please enter an expected closing date.",
                },
                job_location: {
                    required: "Please enter a job location.",
                    minlength: "Job location must be at least 3 characters.",
                    maxlength: "Job location cannot exceed 200 characters."
                },
                job_description: {
                    required: "Please enter a job description.",
                }
            }
        });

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
    });
</script>
@endsection
