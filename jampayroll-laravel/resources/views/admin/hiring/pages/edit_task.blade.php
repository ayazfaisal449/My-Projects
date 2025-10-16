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
                <div class="tab-content">
                    <div class="tab-pane fade show active">
                        <form action="{{ route('recruitment-onboarding.on-boarding-checklist.checklist.update',['id'=>encrypt_id($task->id)]) }}" method="post" id="addNewTaskForm">
                            @csrf
                            @method('PUT')
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-6 text-end h5">Edit Task</div>
                                    <div class="col-3"></div>
                                    <div class="col-3 text-end">
                                        <div>
                                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                                <label class="form-label">Select Due Date</label>
                                                <input type="date" min="{{ \Carbon\Carbon::today()->toDateString() }}" name="due_date" class="form-control w-100" value="{{ old('due_date',$task->due_date) }}" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="input-group input-group-outline mb-3 focused is-focused">
                                            <label class="form-label">Description</label>
                                            <textarea placeholder="Enter Description" name="description" class="form-control w-100">{{ old('description',$task->description) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="input-group input-group-outline mb-3 focused is-focused">
                                            <label class="form-label">Assigned To</label>
                                            <select name="assign_to" class="form-select px-2 border rounded border-top-0 w-100">
                                                <option value="">Select</option>
                                                @foreach ($users as $user)
                                                    <option @selected((old('assign_to') != null && $user->id == old('assign_to')) || $user->id == $task->assigned_to) value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="input-group input-group-outline mb-3 focused is-focused">
                                            <label class="form-label">Set Priority</label>
                                            @php
                                                $priority = ['low'=>'Low', 'moderate'=>'Moderate', 'high'=>'High'];
                                            @endphp
                                            <select name="priority" class="form-select px-2 border rounded border-top-0 w-100">
                                                <option value="">Select</option>
                                                @foreach($priority as $key => $value)
                                                    <option @selected((old('priority') != null && old('priority') == $key) || $key == $task->priority) value="{{ $key }}">
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 text-end">
                                        <button type="submit" class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-3">
                                            Update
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    $(document).ready(function() {
        // Custom method to check for today or future date
        $.validator.addMethod("futureOrToday", function(value, element) {
            let inputDate = new Date(value);
            let today = new Date();
            
            // Clear the time part for accurate comparison
            inputDate.setHours(0,0,0,0);
            today.setHours(0,0,0,0);

            return this.optional(element) || inputDate >= today;
        }, "Please select today or a future date");

        $('#addNewTaskForm').validate({
            rules: {
                due_date: {
                    required: false,
                    futureOrToday: true
                },
                description: {
                    required: true,
                },
                assign_to:{
                    required: false,
                },
                priority:{
                    required: true,
                }
            },
            messages: {
                due_date: {
                    required: "Please enter due date",
                    futureOrToday: "Due date cannot be in the past"
                },
                description: {
                    required: "Please enter description",
                },
                assign_to:{
                    required: "Please select user",
                },
                priority:{
                    required: "Please select priority",
                }
            }
        });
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
@endsection
