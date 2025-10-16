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
                        <a class="nav-link mb-0 px-0 py-1 active" role="tab" aria-selected="false">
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
                        <div class="col-7 h5">
                            Checklist Templates
                        </div>
                        <div class="col-3">
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" id="mysearch" placeholder="Search...">
                            </div>
                        </div>
                        <div class="col-2 px-0">
                            <a href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.create') }}" class="btn btn-success btn btn-sm btn-success border-radius-md green-gradient text-xs" style="padding-top: 11px;padding-bottom:11px;">
                                Create New Template
                            </a>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table" id="datatable">
                        <thead class="bg-lightgreen">
                            <tr>
                                <th width="10%">ID</th>
                                <th width="70%">Checklist Title</th>
                                <th width="20%">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse ($checklists as $checklist)
                            <tr>
                                <td class="px-4">TMP-{{ $loop->iteration ?? '' }}</td>
                                <td class="px-4">   
                                    {{ Str::limit($checklist->title, 100, '...') }}
                                </td>
                                <td class="px-4 d-flex gap-1">
                                    <a href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.view',['id'=>encrypt_id($checklist->id)]) }}" data-bs-toggle="tooltip" data-bs-original-title="view"> <i class="fa fa-eye text-info"></i></a>
                                    <a href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.edit',['id'=>encrypt_id($checklist->id)]) }}" data-bs-toggle="tooltip" data-bs-original-title="edit">
                                        <i class="text-success fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.delete',['id'=>encrypt_id($checklist->id)]) }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 m-0 delete-temp" style="font-size: 14px;">
                                            <i class="fa fa-trash text-danger">delete</i>
                                        </button>
                                    </form>
                                    {{-- <a href="" data-bs-toggle="tooltip" data-bs-original-title="delete"> <i class="fa fa-trash text-danger"></i></a> --}}
                                </td>
                            </tr>
                            @empty
                            <tr class="text-center">
                                <td colspan="3">No Data Found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Card header -->
            </div>
        </div>
    </div>
</div>
@endsection 
@push('custom-css')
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
    .dataTable-wrapper .dataTable-top{
        padding:0px !important;
    }
    .card .card-header{
        padding-bottom: 0px;
    }
</style>
@endpush 
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>
<script>
    const dataTableSearch = new simpleDatatables.DataTable("#datatable", {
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
    if (document.getElementById("notification-time")) {
        var element = document.getElementById("notification-time");
        const example = new Choices(element, {
            searchEnabled: false,
        });
    }
</script>
<script>
$(document).ready(function () {
    $(document).on("click", ".delete-temp", function (e) {
        e.preventDefault();
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $(this).closest("form").submit();
            }
        });
    });
});
</script>
@endsection
