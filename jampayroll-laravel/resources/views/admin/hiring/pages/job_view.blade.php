@extends('admin.layouts.app') 
@section('page_heading', 'Recruitment & Onboarding') 
@section('content')
<div class="container-fluid py-2">
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="py-1">
                                <a href="{{ url()->previous() }}"><i class="fas fa-arrow-left"></i></a>
                                Graphic Designer
                            </h5>
                        </div>
                     </div>
                </div>
                <div class="card-body px-5">
                    <div class="row bg-lightgreen shadow">
                        <div class="col-3 my-3">Job Title:</div>
                        <div class="col-3 text-bold my-3">{{ $job->job_title ?? '' }}</div>
                        <div class="col-3 my-3">Employment Type:</div>
                        <div class="col-3 text-bold my-3">{{ $job->employment_type ?? '' }}</div>
                        <div class="col-3 my-3">Department:</div>
                        <div class="col-3 text-bold my-3">{{ $job->department ?? '' }}</div>
                        <div class="col-3 my-3">Role:</div>
                        <div class="col-3 text-bold my-3">{{ $job->role ?? '' }}</div>
                        <div class="col-3 my-3">Expected Closing Date:</div>
                        <div class="col-3 text-bold my-3">
                            <span class="border border-info border-2 p-1 text-info border-radius-lg">
                                {{ $job->expected_closing_date ?? '' }}
                            </span>
                        </div>
                        <div class="col-3 my-3">Location:</div>
                        <div class="col-3 text-bold my-3">
                            {{ $job->location->location_name ?? '' }}
                        </div>
                        <div class="col-12 mb-2 mt-3">Job Description:</div>
                        <div class="col-12 text-bold mb-3">
                            {{ $job->job_description ?? '' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>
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
</script>
<script>
    if (document.getElementById("notification-time")) {
        var element = document.getElementById("notification-time");
        const example = new Choices(element, {
            searchEnabled: false,
        });
    }
</script>
@endsection