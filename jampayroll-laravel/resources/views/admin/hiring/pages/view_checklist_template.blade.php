@extends('admin.layouts.app') 
@section('page_heading', 'Recruitment & Onboarding') 
@section('content') 
@include('admin.hiring.tabs')
<div class="container-fluid py-1">
    <div class="row">
        <div class="col-6">
            <div class="nav-wrapper position-relative end-0">
                <ul class="nav nav-pills nav-fill p-1 text-sm" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link mb-0 px-0 py-1" href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist.lists') }}">
                            Assigned Checklists
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mb-0 px-0 py-1" href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist.completed') }}">
                            Completed Tasks
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mb-0 px-0 py-1 active" href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.lists') }}">
                            Checklist Templates
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid py-1">
    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-12 h5">
                            <a href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.lists') }}">
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                            {{ $checklist->title ?? '--' }}
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card bg-lightgreen shadow-none">
                            <div class="row card-body">
                                @foreach ($checklistDetails as $checklistDetail)
                                    <div class="col-2 mb-2">
                                        Task {{ $loop->iteration ?? '' }}:
                                    </div>
                                    <div class="col-10 text-bold mb-2">
                                        {{ $checklistDetail->description ?? '' }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection @push('custom-css')
<style>
    .nav-pills .nav-link {
        color: #333;
        /* Default color for non-active tabs */
        background-color: transparent;
        /* Ensure no background color */
        border-bottom: 2px solid transparent;
        /* Invisible underline for non-active tabs */
    }

    .nav-pills .nav-link.active {
        color: #09c063;
        /* Active tab color */
        background-color: transparent;
        box-shadow: none;
        /* Remove background color */
        border-bottom: 3px solid #09c063;
        border-radius: 0%;
        /* Green underline for active tab */
    }
</style>
@endpush 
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
    $(document).ready(function () {
        $(".dataTable-container").css("height", "100%");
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
@endsection
