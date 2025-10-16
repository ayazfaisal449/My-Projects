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
                        <a class="nav-link mb-0 px-0 py-1 active" href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist.lists') }}">
                            Assigned Checklists
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mb-0 px-0 py-1" href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist.completed') }}">
                            Completed Tasks
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mb-0 px-0 py-1" href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.lists') }}">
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
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="payroll_frequency" role="tabpanel" aria-labelledby="home-tab">
                        @if (request()->query('type') != null && request()->query('type') == 'assigned')
                            {{-- Assign Checklist Template --}}
                            <h5 class="card-header">
                                {{ $checklist->title }}
                                <a href="#" class="" data-bs-toggle="dropdown" id="navbarDropdownMenuLink2">
                                    <i class="fa-solid fa-list-ul"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink2">
                                    <li>
                                        <a class="dropdown-item text-info" href="#" data-bs-toggle="modal" data-bs-target="#dueDateModal"> <i class="fa-solid fa-calendar-days"></i> Set Due Date </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item text-warning" href="#" data-bs-toggle="modal" data-bs-target="#AssignTomodal"> <i class="fa-solid fa-clipboard-user"></i> Assign To </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item text-success" href="#" data-bs-toggle="modal" data-bs-target="#priorityModal"> <i class="fa-solid fa-arrow-up-wide-short"></i> Set Priority </a>
                                    </li>
                                </ul>
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <thead class="bg-lightgreen">
                                        <tr>
                                            <th width="70%">Checklist Title</th>
                                            <th width="30%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($checklistDetails as $detail)
                                            <tr>
                                                <td class="px-4">
                                                    <div><strong>{{ $detail->description ?? '' }}</strong></div>

                                                    {{-- Assigned Date --}}
                                                    @if($detail->due_date)
                                                        <div class="text-muted small mt-1">
                                                            <i class="fa-solid fa-calendar-days me-1"></i>
                                                            Due: {{ \Carbon\Carbon::parse($detail->due_date)->format('M d, Y') }}
                                                        </div>
                                                    @endif

                                                    {{-- Assigned User --}}
                                                    @if($detail->user)
                                                        <div class="text-muted small mt-1">
                                                            <i class="fa-solid fa-user me-1"></i>
                                                            Assigned to: {{ $detail->user->name }}
                                                        </div>
                                                    @endif

                                                    {{-- Priority --}}
                                                    @if($detail->priority)
                                                        <div class="text-muted small mt-1">
                                                            <i class="fa-solid fa-arrow-up-wide-short me-1"></i>
                                                            Priority: {{ ucfirst($detail->priority) }}
                                                        </div>
                                                    @endif
                                                </td>

                                                <td class="px-4 text-nowrap">
                                                    <span id="loader_temp_{{ $detail->id }}" class="d-none">
                                                        <x-spinner class="text-success" style="width: 14px; height: 14px;" />
                                                    </span>

                                                    {{-- Action buttons --}}
                                                    <a href="javascript:void(0);" class="text-info btn_load_model" data-id="{{ $detail->id }}" data-type="load_date" title="Assign Date">
                                                        <i class="fa-solid fa-calendar-days"></i>
                                                    </a>

                                                    <a href="javascript:void(0);" class="text-warning mx-1 btn_load_model" data-id="{{ $detail->id }}" data-type="load_user" title="Assign User">
                                                        <i class="fa-solid fa-clipboard-user"></i>
                                                    </a>

                                                    <a href="javascript:void(0);" class="text-success btn_load_model" data-id="{{ $detail->id }}" data-type="load_priority" title="Set Priority">
                                                        <i class="fa-solid fa-arrow-up-wide-short"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center">
                                                    <p>No checklist found</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="card-header pb-0">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="mb-0">Assigned Checklists</h5>
                                    </div>

                                    <div class="col-md-4 col-sm-12 px-1 text-end">
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#assignChecklistModel" class="btn btn-success btn btn-sm btn-success border-radius-md green-gradient text-xs py-2">
                                            <i class="fa fa-circle-plus"></i> Assign Checklist
                                        </a>
                                        <a href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist.create') }}" id="new_task" class="btn btn-success btn btn-sm btn-success border-radius-md green-gradient text-xs py-2">
                                            <i class="fa fa-circle-plus"></i> Add New Task
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                @forelse ($checklists as $checklist)
                                    <div class="card bg-lightgreen my-2 shadow-none" id="model_{{ $checklist->id ?? '' }}">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-8">
                                                    <div class="form-check ps-0">
                                                        <span id="loader_{{ $checklist->id ?? '' }}" class="d-none"><x-spinner class="text-success" style="width: 14px; height: 14px;" /></span>
                                                        <input class="form-check-input makeComplete" @checked($checklist->status == 'completed') type="checkbox" value="{{ $checklist->id ?? '' }}" />
                                                        <label id="label_{{ $checklist->id ?? '' }}" class="custom-control-label {{ $checklist->status == 'completed' ? 'text-decoration-line-through' : '' }}">
                                                            {{ Str::limit($checklist->description,80,'...') ?? '' }}
                                                        </label>
                                                    </div>
                                                </div>
                                                <!-- Date and edit icon -->
                                                <div class="col-4 text-end">
                                                    <span class="border {{ $checklist->due_date != null ? 'border-info text-info' : 'border-secondary text-secondary' }} rounded-pill py-1 px-3 small">
                                                        {{ $checklist->due_date != null ? \Carbon\Carbon::parse($checklist->due_date)->format('d-m-y') : '00-00-00' }}
                                                    </span> 
                                                    <span>
                                                        <a href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist.edit',['id'=>encrypt_id($checklist->id)]) }}"><i class="fa fa-edit text-info px-2 cursor-pointer"></i></a>
                                                    </span>
                                                </div>
                                                <!-- Additional Row for Assigned To and Priority -->
                                                <div class="col-md-4 py-1 px-3">
                                                    <span>Assigned To: {{ $checklist->user?->name ?? '—' }}</span>
                                                </div>
                                                <div class="col-8 py-1">
                                                    @php $priority = $checklist->priority ?? ''; $class = match($priority) { 'high' => 'badge-danger', 'moderate' => 'badge-warning', default => 'badge-success', }; @endphp
                                                    <div class="badge {{ $class }} px-4">
                                                        {{ ucfirst($priority) }}
                                                    </div>
                                                </div>
                                                <div class="col-12"></div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="card bg-lightgreen my-2 shadow-none">
                                        <div class="card-body text-center">
                                            <p class="text-secondary">No checklist found</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card header -->
            </div>
        </div>
    </div>
</div>

{{-- Checklist Template --}}
<div class="modal fade" id="assignChecklistModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h6 class="modal-title font-weight-bold" id="exampleModalLabel">Select Checklist Template</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form id="checklistTempForm" action="{{ route('recruitment-onboarding.on-boarding-checklist.checklist.lists') }}" method="get">
                <input type="hidden" name="type" value="assigned" />
                <div class="modal-body text-dark my-2">
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            {{-- <label class="form-label">Candidate Name</label> --}}
                            <div class="input-group input-group-outline focused is-focused">
                                <select name="template" class="form-select w-100 border px-2">
                                    <option value="">Select template</option>
                                    @foreach ($templates as $template)
                                        <option value="{{ encrypt_id($template->id ?? '') }}">{{ $template->title ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary green-gradient px-4">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>

@isset($checklist)
    {{-- Due Date Modal --}}
    <div class="modal fade" id="dueDateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h6 class="modal-title font-weight-bold">
                        <i class="fa-solid fa-calendar-days text-info"></i> Due Date
                    </h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="dueDateForm" action="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.bulk-status',['id'=>encrypt_id($checklist->id),'status_type'=>'date']) }}" method="post">
                    @csrf
                    <div class="modal-body text-dark my-2">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <label class="form-label">Due Date</label>
                                <div class="input-group input-group-outline focused is-focused">
                                    <input type="date" min="{{ \Carbon\Carbon::today()->toDateString() }}" name="due_date" class="form-control w-100" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary green-gradient px-4">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Assign to Modal --}}
    <div class="modal fade" id="AssignTomodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h6 class="modal-title font-weight-bold">
                        <i class="fa-solid fa-clipboard-user text-warning"></i> Assign To
                    </h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="assignUserForm" action="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.bulk-status',['id'=>encrypt_id($checklist->id),'status_type'=>'assign_user']) }}" method="post">
                    @csrf
                    <div class="modal-body text-dark my-2">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <label class="form-label">Select the employee you want to assign the task?</label>
                                <div class="input-group input-group-outline focused is-focused">
                                    <select name="assign_to" class="form-select px-3 border rounded w-100">
                                        <option value="">Select</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary green-gradient">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Priority Modal --}}
    <div class="modal fade" id="priorityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h6 class="modal-title font-weight-bold">
                        <i class="fa-solid fa-arrow-up-wide-short text-success"></i>Set Priority
                    </h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="setPriorityForm" action="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.bulk-status',['id'=>encrypt_id($checklist->id),'status_type'=>'priority']) }}" method="post">
                    @csrf
                    <div class="modal-body text-dark my-2">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <label class="form-label">Select the priority of the tasks</label>
                                <div class="input-group input-group-outline focused is-focused">
                                    @php
                                        $priority = ['low'=>'Low', 'moderate'=>'Moderate', 'high'=>'High'];
                                    @endphp
                                    <select name="priority" class="form-select px-2 border rounded w-100">
                                        <option value="">Select</option>
                                        @foreach($priority as $key => $value)
                                            <option value="{{ $key }}">
                                                {{ $value }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary green-gradient px-4">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endisset

<div class="modal fade" id="dynamic_model_status" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h6 class="modal-title font-weight-bold" id="dynamic_model_status_title">
                    <i class="fa-solid fa-arrow-up-wide-short text-success"></i>Set Priority
                </h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form id="handleDynamicForm" action="" method="post">
                @csrf
                <div class="modal-body text-dark my-2">
                    <div class="row">
                        <div class="col-md-12 col-sm-12" id="dynamic_form_fields">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" id="btn_handle_status" class="btn btn-primary green-gradient px-4">Save</button>
                </div>
            </form>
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
    $("#saveTemp").click(function () {
        $("#assignmodal").modal("toggle");
        $(".other_view").addClass("d-none");
        $("#template_view").removeClass("d-none");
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
</script>
<script>
    $(document).ready(function () {
        let currentModal = null;
        $(document).on("click", ".makeComplete", function () {
            let val = $(this).val();
            $("#loader_" + val).removeClass("d-none");
            let status = $(this).is(":checked") ? "completed" : "pending";
            $.ajax({
                url: "{{ route('recruitment-onboarding.on-boarding-checklist.checklist.update-status',['id' => 'id']) }}".replace("id", val),
                type: "POST",
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                data: { status: status },
                success: function (response) {
                    if (response.status) {
                        $("#label_" + val).toggleClass("text-decoration-line-through");
                        $("#loader_" + val).addClass("d-none");
                        $('#model_'+val).remove();
                    }
                    $("#loader_" + val).addClass("d-none");
                },
                error: function (response) {
                    $("#loader_" + val).addClass("d-none");
                },
            });
        });

        // Define reusable validation rules
        const dateValidationRules = {
            rules: {
                due_date: {
                    required: true
                }
            },
            messages: {
                due_date: {
                    required: "Due date is required."
                }
            }
        };
        $('#dueDateForm').validate(dateValidationRules);

        const userValidationRules = {
            rules: {
                assign_to: {
                    required: true,
                }
            },
            messages: {
                assign_to: {
                    required: "Please select an assignee.",
                }
            }
        };
        $('#assignUserForm').validate(userValidationRules);

        const priorityValidationRules = {
            rules: {
                priority: {
                    required: true,
                }
            },
            messages: {
                priority: {
                    required: "Please select a priority.",
                }
            }
        };
        $('#setPriorityForm').validate(priorityValidationRules);

        $('#checklistTempForm').validate({
            rules: {
                template: {
                    required: true,
                }
            },
            messages: {
                template: {
                    required: "Please select a template.",
                }
            }
        });

        $(document).on("click", ".btn_load_model", function () {
            let id = $(this).data("id");
            let type = $(this).data("type");
            $('#loader_temp_'+id).removeClass("d-none");
            $.ajax({
                url: "{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.load-template') }}",
                type: "POST",
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                data: { id: id, type: type },
                success: function (response) {
                    if(response.status) {
                        currentModal = type;
                        $('#handleDynamicForm').attr('action', response.url);
                        $('#dynamic_model_status_title').html(response.title);
                        $('#dynamic_form_fields').html(response.html);
                        $('#dynamic_model_status').modal('show');
                        $('#loader_temp_'+id).addClass("d-none");
                    }

                },
                error: function (response) {
                    $('#loader_temp_'+id).addClass("d-none");
                }
            });
        });

    });
</script>
@endsection
