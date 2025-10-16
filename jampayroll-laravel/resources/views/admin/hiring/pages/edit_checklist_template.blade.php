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
                <div class="card-header"></div>
                <div class="card-body">
                    <form id="createTemplate" action="{{ route('recruitment-onboarding.on-boarding-checklist.checklist_template.update',['id'=>encrypt_id($checklist->id)]) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-6">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Enter Checklist Title</label>
                                    <input type="text" name="title" class="form-control w-100" placeholder="Enter Title" value="{{ $checklist->title ?? '' }}" />
                                </div>
                            </div>
                            <div class="col-12" id="Task_div">
                                   @forelse ($checklistDetails as $detail)
                                    <div class="task-item" id="task-{{$loop->index}}">
                                        <label class="form-label">Task {{ $loop->iteration ?? '' }}</label>
                                        <div class="input-group input-group-outline focused is-focused">
                                            <label class="form-label">Description</label>
                                            <textarea placeholder="Enter Text" name="task[{{ $loop->index ?? '' }}]" class="form-control w-100">{{ $detail->description ?? '' }}</textarea>
                                        </div>
                                        <div class="text-end"> 
                                            <a href="javascript:void(0)" data-id="{{ $loop->index ?? ''}}" class="text-danger text-decoration-underline btn_remove_task" title="Remove">
                                                Remove
                                            </a>  
                                        </div>
                                    </div>
                                @empty
                                    <label class="form-label">Task 1</label>
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <label class="form-label">Description</label>
                                        <textarea placeholder="Enter Text" name="task[0]" class="form-control w-100"></textarea>
                                    </div>
                                @endforelse
                            </div>
                            <div class="col-12">
                                <button type="button" id="addMoreBtn" class="text-info text-decoration-underline border-0 bg-transparent">
                                    <i class="fa fa-plus"></i>
                                    Add More
                                </button>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-3">
                                    Save
                                </button>
                            </div>
                        </div>
                    </form>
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
    $(".changeView").click(function () {
        $(".changeView").toggleClass("d-none");
        $("#grid-view,#table-view").toggleClass("d-none");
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

    $(document).ready(function () {
        $(".dataTable-container").css("height", "100%");

        let defaultPayCount = {{ count(old('task',$checklistDetails)) }};
        let taskIndex = defaultPayCount > 0 ? defaultPayCount : 1;
        let taskArray = @json(old('task', $checklistDetails));

        // validation
        let validator = $('#createTemplate').validate({
            rules: {
                title: {
                    required: true,
                },
                'task[0]': {
                    required: true,
                }
            },
            messages: {
                title: {
                    required: "Please enter title",
                },
                'task[0]': {
                    required: "Please enter task",
                }
            }
        });

        // Add rules to old('task') fields after validator is ready
        if (taskArray.length > 0) {
            for (let i = 0; i < taskArray.length; i++) {
                let $el = $(`[name="task[${i}]"]`);
                if ($el.length > 0) {
                    $el.rules("add", {
                        required: true,
                        messages: {
                            required: "Please enter task",
                        },
                    });
                }
            }
        }

        // Add More Button
        $('#addMoreBtn').click(function (e) {
            e.preventDefault();

            let html = `
                <div class="task-item" id="task-${taskIndex}">
                    <label class="form-label">Task ${taskIndex + 1}</label>  
                    <div class="input-group input-group-outline focused is-focused">
                        <label class="form-label">Description</label>
                        <textarea placeholder="Enter Text" name="task[${taskIndex}]" class="form-control w-100"></textarea>
                    </div>
                    <div class="text-end"> 
                        <a href="javascript:void(0)" data-id="${taskIndex}" class="text-danger text-decoration-underline btn_remove_task" title="Remove">
                            Remove
                        </a>  
                    </div>
                </div>
            `;
            $('#Task_div').append(html);

            // Add validation rule dynamically after DOM insert
            let $newField = $(`[name="task[${taskIndex}]"]`);
            if ($newField.length > 0) {
                $newField.rules("add", {
                    required: true,
                    messages: {
                        required: "Please enter task",
                    },
                });
            }

            taskIndex++;
        });

        // Remove task
        $(document).on('click', '.btn_remove_task', function (e) {
            e.preventDefault();
            let taskId = $(this).data('id');
            $('#task-' + taskId).remove();
        });
    });

</script>
@endsection
