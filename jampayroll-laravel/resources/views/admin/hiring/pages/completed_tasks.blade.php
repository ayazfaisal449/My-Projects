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
                        <a class="nav-link mb-0 px-0 py-1 active" href="{{ route('recruitment-onboarding.on-boarding-checklist.checklist.completed') }}">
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
                            <div class="card-header pb-0">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="mb-0">Completed Tasks</h5>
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
                    </div>
                </div>

                <!-- Card header -->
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
                    console.log(response);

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
