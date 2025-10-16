@extends('admin.layouts.app') 
@section('page_heading', 'Recruitment & Onboarding') 
@section('content') 
@include('admin.hiring.tabs')
<div class="container-fluid py-1">
    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-md-4">
                            <h5 class="mb-0">Job Posted</h5>
                        </div>

                        <div class="col-md-2 text-end">
                            <a href="javascript:void(0)" data-id="grid_link" class="btn btn-info text-white btn-sm h6 px-2 py-1 bg-gradient-info d-none changeView">
                                <i class="fas fa-th-large"></i>
                            </a>
                            <a href="javascript:void(0)" data-id="list_link" class="btn btn-info text-white btn-sm h6 px-2 py-1 bg-gradient-info changeView">
                                <i class="fa-solid fa-list-ul"></i>
                            </a>
                            <a href="{{ url('/payroll/offcycle-gen') }}">
                                <button class="btn btn-warning text-xxs px-3">
                                    <i class="fa fa-upload"></i> Export
                                </button>
                            </a>
                        </div>
                        <div class="col-md-4 col-sm-12 px-0">
                            <div class="row pe-3">
                                <div class="col-6 px-1">
                                    <form id="status_form" action="{{ route('recruitment-onboarding.job-posting.lists') }}" method="get">
                                        <div class="input-group input-group-outline mb-3">
                                        <span class="input-group-text px-2"><i class="fa fa-chevron-down"></i></span>
                                        <select class="form-control border" name="status" id="filter_select">
                                            <option value="all">Filter By Status</option>
                                            @foreach($statues as $key => $status)
                                                <option @selected(request()->has('status') && $key == request()->query('status')) value="{{ $key }}">
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    </form>
                                </div>
                                <div class="col-6 px-0">
                                    <div class="input-group input-group-outline">
                                        <input type="text" class="form-control" id="gridSearch" placeholder="Search..."  />
                                        <input type="text" class="form-control d-none" id="mysearch" placeholder="Search..."  />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-12 px-0">
                            <a href="{{ route('recruitment-onboarding.job-posting.create') }}" class="btn btn-success btn btn-sm btn-success border-radius-md green-gradient text-sm py-2"><i class="fa fa-circle-plus"></i> Add New Job</a>
                        </div>
                    </div>
                </div>
                <div class="table-responsive d-none" id="table-view">
                    <table class="table table-flush" id="datatable-search">
                        <thead class="thead-light bg-lightgreen">
                            <tr>
                                <th>Designation</th>
                                <th>Candidates</th>
                                <th>Department</th>
                                <th>Created At</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jobs as $job)
                            @php
                                $jobTblID = encrypt_id($job->id);
                            @endphp
                            <tr>
                                <td class="text-sm font-weight-normal">{{ $job->job_title ?? '' }}</td>
                                <td class="text-sm font-weight-normal">10</td>
                                <td class="text-sm font-weight-normal">{{ $job->department ?? '' }}</td>
                                <td class="text-sm font-weight-normal">{{ $job->created_at->format('d-M-Y') }}</td>
                                <td class="text-sm font-weight-normal">
                                    <span class="w-85 badge badge-{{ jobStatusClass($job->status) }} py-2 px-3">
                                        <i class="{{ jobStatusIcon($job->status) }}"></i> {{ $job->status == 'in_progress' ? 'In Progress' : ucfirst($job->status) }}
                                    </span>
                                </td>
                                <td class="text-sm font-weight-normal">
                                    <a href="{{ route('recruitment-onboarding.job-posting.show',['id' => $jobTblID]) }}"><i class="text-info fa fa-lg fa-eye"></i></a>
                                    <a href="{{ route('recruitment-onboarding.job-posting.edit',['id' => $jobTblID]) }}"><i class="text-success fa fa-lg fa-edit"></i></a>
                                </td>
                            </tr>
                            @empty
                                
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="row p-3" id="items-to-search">
                    @forelse ($jobs as $job)
                        @php
                            $jobID = encrypt_id($job->id);
                        @endphp

                        <div class="col-md-6 p-3" data-search-data="{{ $job->job_title ?? '' }}">
                            <div class="card bg-lightgreen p-4 shadow-none h-100">
                                <div class="row h-100">

                                    <!-- Job Info Section -->
                                    <div class="col-md-7 d-flex flex-column justify-content-between">

                                        <!-- Job Title + Dropdown -->
                                        <div class="dropdown">
                                            <a href="#" class="text-decoration-none" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <h6 class="text-truncate mb-3" style="max-width: 100%;">
                                                    <span id="main_icon_{{ $jobID }}" class="px-2 text-{{ jobStatusClass($job->status) }}">
                                                        <i class="fa fa-suitcase"></i>
                                                    </span>
                                                    {{ $job->job_title ?? 'Job Title' }}
                                                </h6>
                                            </a>
                                            <div class="dropdown-menu p-0 shadow">
                                                <div class="card border-0 mb-0">
                                                    <div class="card-header bg-white border-bottom py-2 px-3">
                                                        <strong>Job Info</strong>
                                                    </div>
                                                    <div class="card-body py-2 px-3">
                                                        <p class="mb-1 text-bold text-success">{{ $job->job_title ?? '' }}</p>
                                                        <p class="mb-1">Department: <strong>{{ $job->department ?? '' }}</strong></p>
                                                        <p class="mb-1">Role: <strong>{{ $job->role ?? '' }}</strong></p>
                                                        <p class="mb-0">Closing Date:
                                                            <span class="text-info ms-1">
                                                                {{ \Carbon\Carbon::parse($job->expected_closing_date)->format('d-m-Y') }}
                                                            </span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Job Details Grid -->
                                        <div class="row mt-2 text-sm">
                                            <div class="col-5">Department:</div>
                                            <div class="col-7 fw-bold text-truncate" data-bs-toggle="tooltip" title="{{ $job->department ?? '' }}">
                                                {{ $job->department ?? '' }}
                                            </div>

                                            <div class="col-5">Candidates:</div>
                                            <div class="col-7 fw-bold">{{ $job->applicants()->count() ?? '' }}</div>

                                            <div class="col-5">Created at:</div>
                                            <div class="col-7 fw-bold">{{ $job->created_at->format('d-M-Y') }}</div>
                                            
                                            <div class="col-5">Closing Date:</div>
                                            <div class="col-7 fw-bold">{{ \Carbon\Carbon::parse($job->expected_closing_date)->format('d-m-Y') }}</div>

                                        </div>
                                    </div>

                                    <!-- Status and Action Buttons -->
                                    <div class="col-md-5 d-flex flex-column justify-content-between">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <!-- Spinner (Hidden by default) -->
                                            <div id="spinner_{{ $jobID }}" class="me-2" style="display: none;">
                                                <div class="spinner-border text-dark" role="status" style="width: 1.5rem; height: 1.5rem;">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                            </div>

                                            <!-- Status Dropdown -->
                                            <div class="flex-grow-1">
                                                <div class="input-group input-group-sm">
                                                    <select
                                                        id="{{ $jobID }}"
                                                        class="form-select pay_type {{ jobStatusClass($job->status, 'border-') }} text-{{ jobStatusClass($job->status) }}"
                                                    >
                                                        <option value="" disabled>Select Status</option>
                                                        @foreach($statues as $key => $status)
                                                            <option value="{{ $key }}" @selected($job->status == $key)>{{ $status }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Action Icons -->
                                        <div class="d-flex justify-content-end gap-2" style="font-size: 14px;">
                                            <a href="{{ route('recruitment-onboarding.job-posting.show', ['id' => $jobID]) }}" class="text-info" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="{{ route('recruitment-onboarding.job-posting.edit', ['id' => $jobID]) }}" class="text-success" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @empty
                        <div class="card">
                            <div class="card-body">
                                <div class="alert alert-light text-center" role="alert">
                                    No Job Posting Found
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection @push('custom-css')
<style>
    .input-group.input-group-outline .custom-padding {
        padding: 0.325rem 0.85rem !important;
    }
    .icon-padding {
        padding: 0.45rem 0.3rem !important;
    }
</style>
@endpush 
@section('scripts')
<script src="{{ asset('assets/js/jquery-search.js') }}"></script>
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
    $(document).ready(function () {
        $(".dataTable-container").css("height", "100%");
    });
    $(".changeView").click(function () {
        let dataId  = $(this).data("id");
        $(".changeView").toggleClass("d-none");
        $("#items-to-search,#table-view").toggleClass("d-none");
        if (dataId == 'list_link') {
            $('#gridSearch').addClass('d-none');
            $('#mysearch').removeClass('d-none');
        }
        if (dataId == 'grid_link') {
            $('#gridSearch').removeClass('d-none');
            $('#mysearch').addClass('d-none');
        }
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
</script>
<script>
    if (document.getElementById('notification-time')) {
        var element = document.getElementById('notification-time');
        const example = new Choices(element, {
            searchEnabled: false
        });
    };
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

    $(document).ready(function () {
        $('#items-to-search > div').jqSearch({
            searchInput:'#gridSearch',
            searchTarget:'data'
        });

        $(document).on('change', '.pay_type', function () {
            let id = $(this).attr('id');
            let status = $(this).val();
            $('#spinner_'+id).show();
            $.ajax({
                type: "POST",
                url: "{{ route('recruitment-onboarding.job-posting.update-status') }}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: id,
                    status: status,
                },
                success: function (response) {
                    $('#spinner_'+id).hide();
                    if (response.success) {
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload(); // This refreshes the page
                            }
                        });

                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: response.message,
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                }
            });
        });

        $('#filter_select').on('change', function () {
            $('#status_form').submit();
        });
    });
</script>
@endsection
