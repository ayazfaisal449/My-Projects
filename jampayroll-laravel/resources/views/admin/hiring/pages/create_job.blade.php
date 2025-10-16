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
                                New Job
                            </h5>
                        </div>
                    </div>
                    <form id="create_job" action="{{ route('recruitment-onboarding.job-posting.store') }}" method="post">
                        @csrf   
                        <div class="row px-5">
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Job Title</label>
                                    <input placeholder="UI/UX Designer" type="text" name="job_title" value="{{ old('job_title') }}" class="form-control border rounded w-100" />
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
                                            <option @selected(old('employment_type') == $type) value="{{ $type }}">{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Department</label>
                                    <input placeholder="Design" type="text" name="department" value="{{ old('department') }}" class="form-control border rounded w-100" />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Role</label>
                                    <input placeholder="Design" type="text" name="role" value="{{ old('role') }}" class="form-control border rounded w-100" />
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Expected Closing Date</label>
                                    <input type="date" name="expected_closing_date" value="{{ old('expected_closing_date') }}" class="form-control border rounded w-100" />
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Job Location</label>
                                    <select class="form-select border-top-0 px-2 border rounded w-100" name="location_id">
                                        <option value="">Select Type</option>
                                        @foreach ($locations as $location)
                                            <option value="{{ $location->id ?? '' }}">{{ $location->location_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Job Description</label>
                                    <textarea placeholder="Description" name="job_description" class="form-control border rounded w-100">{{ old('job_description') }}</textarea>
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
