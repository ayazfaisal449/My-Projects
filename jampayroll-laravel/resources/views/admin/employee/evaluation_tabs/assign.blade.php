<div class="row mt-2">
    <div class="col-12">
        @if (request()->has('edit') && request()->edit == 'yes')
            @php
                $route = route('emp.performance-evaluations.assign.template', ['evaluation_id'=>request()->get('evaluation_id'),'edit' => 'yes']);
            @endphp
        @else 
            @php
                $route = route('emp.performance-evaluations.assign.template');
            @endphp
        @endif
        <form id="assignTemplate" action="{{ $route }}" method="post">
            @csrf
            <div class="card mb-3">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <x-validation-error /> 
                    <div class="row">
                        <div class="col-md-12 my-4">
                            <h5 class="mb-0 text-center">Assign Evaluation</h5>
                        </div>

                        <div class="col-6 my-2">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Evaluation Type</label>
                                <select class="form-control pb-4 w-100" name="evaluation_type" id="evaluation_type">
                                    <option value="">Select Evaluation Type</option>
                                    @foreach (evaluationTypes() as $key => $value)
                                        <option @selected(isset($assignEvaluation->evaluation_type) && $key == $assignEvaluation->evaluation_type) value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-6 my-2">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Choose Template</label>
                                <select class="form-control pb-4 w-100" id="templates" name="template">
                                    <option value="">Select Template</option>
                                    @foreach ($evaluationTemplates ?? [] as $template)
                                    <option @selected($template->id == $assignEvaluation->evaluation_template_id) value="{{ $template->id }}">{{ $template->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="{{ isset($assignEvaluation->evaluation_type) && ($assignEvaluation->evaluation_type == 'peer_evaluation' || $assignEvaluation->evaluation_type == 'manager_evaluation')? 'col-6 my-2' : 'd-none col-6 my-2' }} " id="evaluation_for_div">
                            {{-- custonSelect2LabelForAssignTo --}}
                            <label for="assign_to" class="m-0" style="font-size: 13px;">Evaluation For</label>
                            <select class="form-control w-100 global_select2 border-0" name="evaluation_for[]" id="employee_select" multiple>
                                @foreach ($employees as $employee)
                                    <option @selected(isset($employeeTobeEvaluatedIds) && in_array($employee->id, $employeeTobeEvaluatedIds)) value="{{ $employee->id }}">{{ $employee->employeeDetails->first_name ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="
                        @if (isset($assignEvaluation->evaluation_type) && $assignEvaluation->evaluation_type == 'self_evaluation')
                            col-12 my-2
                        @elseif(isset($assignEvaluation->evaluation_type) && ($assignEvaluation->evaluation_type == 'peer_evaluation' || $assignEvaluation->evaluation_type == 'manager_evaluation'))
                        col-6 my-2
                        @else
                        d-none col-6 my-2
                        @endif" id="assign_to_div">
                            {{-- custonSelect2Label --}}
                            <label for="employee_select" class="m-0"  style="font-size: 13px;">Assigned To</label>
                            <select class="form-control w-100 border-0" name="assign_to[]" id="assign_to" {{ isset($assignEvaluation->evaluation_type) && $assignEvaluation->evaluation_type == 'manager_evaluation' ? '' : 'multiple' }}>
                                @foreach ($employeeForEdit as $employee) 
                                <option @selected(isset($employeeToPerformEvaluationIds) && in_array($employee->id, $employeeToPerformEvaluationIds)) value="{{ $employee->id }}">{{ $employee->employeeDetails->first_name ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        @php
                            $schedules = ['daily'=>'Daily','weekly'=>'Weekly','monthly'=>'Monthly','yearly'=>'Yearly','weekdays'=>'Weekdays','custom'=>'Custom'];
                        @endphp
                        <div class="col-6 my-2">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Repeat</label>
                                <select class="form-control pb-4 w-100" name="schedule" id="schedule">
                                    <option value="" selected>Select Schedule</option>
                                    @foreach ($schedules as $key => $schedule)
                                        <option @selected(isset($assignEvaluation->schedule) && $key == $assignEvaluation->schedule) value="{{ $key }}">{{ $schedule ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row {{ isset($assignEvaluation->schedule) && $assignEvaluation->schedule == 'custom' ? '' : 'd-none' }}" id="custom_schedule">
                                <div class="col-md-12">
                                    <span class="text-danger">
                                        <span class="text-dark" style="font-size: 14px;">Repeat every...</span>
                                    </span>
                                </div>
                                <div class="col-4">
                                    <div class="input-group input-group-outline">
                                        <input type="number" value="{{ isset($assignEvaluation->repeat_every) ? $assignEvaluation->repeat_every : '' }}" class="form-control" name="custom_schedule_val" placeholder="Enter Number"/>
                                    </div>
                                </div>
                                @php
                                    $customSchedules = ['days'=>'Days','weeks'=>'Weeks','months'=>'Months','years'=>'Years'];
                                @endphp
                                <div class="col-8">
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <select class="form-control pb-4 w-100" name="custom_schedule">
                                            <option value="" selected>Select Schedule</option>
                                            @foreach ($customSchedules as $key => $schedule)
                                                <option @selected(isset($assignEvaluation->time_unit) && $key == $assignEvaluation->time_unit) value="{{ $key }}">{{ $schedule ?? '' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="align-content-end text-end px-3 my-4">
                                @if (request()->has('edit') && request()->edit == 'yes')
                                <a href="{{ route('emp.performance-evaluations.lists') }}" class="btn btn-success green-gradient border-radius-md px-3 limited_assign">Back</a>
                                @endif
                                <button class="btn btn-success green-gradient border-radius-md px-3 limited_assign" type="submit">Assign</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if (request()->has('edit') && request()->edit == 'yes')
            <div class="card mt-1 limited_assign mb-3">
                <div class="table-responsive mt-3">
                    <table class="table table-borderless">
                        <thead class="bg-lightgreen">
                            <tr>
                                <th>Employee Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employeeToPerformEvaluation as $employee)
                            <tr>
                                <td class="px-4">
                                    @if (isset($employee->user->employeeDetails->first_name))
                                    @dd('first_name')
                                        {{ $employee->user->employeeDetails->first_name ?? '' }}
                                    @elseif ($employee->employeeDetails->first_name)
                                        {{ $employee->employeeDetails->first_name ?? '' }}
                                    @endif
                                </td>
                                <td class="px-4">
                                    @if (isset($assignEvaluation->evaluation_type) && $assignEvaluation->evaluation_type == 'self_evaluation')
                                        <span class="datePicker" id="{{ $employee->pivot->id ?? '' }}" data-type="{{ isset($assignEvaluation->evaluation_type) ? $assignEvaluation->evaluation_type : '' }}" data-id="{{ $employee->id ?? '' }}">
                                            <i class="fa-solid fa-calendar-days text-info"></i>
                                        </span>
                                        <span id="datePickerDisplayVal_{{ $employee->id ?? '' }}">
                                            {{ isset($employee->pivot->due_date) ? \Carbon\Carbon::parse($employee->pivot->due_date)->format('d M Y') : '' }}
                                        </span>
                                        <input type="hidden" id="datepickerInputVal_{{ $employee->id ?? '' }}" readonly class="border-0" />
                                    @endif
                                    @if (isset($assignEvaluation->evaluation_type) && $assignEvaluation->evaluation_type != 'self_evaluation') 
                                        <span class="datePicker" id="{{ $employee->pivot->id ?? '' }}" data-type="{{ isset($assignEvaluation->evaluation_type) ? $assignEvaluation->evaluation_type : '' }}" data-id="{{ $employee->id ?? '' }}">
                                            <i class="fa-solid fa-calendar-days text-info"></i>
                                        </span>
                                        <span id="datePickerDisplayVal_{{ $employee->id ?? '' }}">
                                            {{ isset($employee->pivot->due_date) ? \Carbon\Carbon::parse($employee->pivot->due_date)->format('d M Y') : '' }}
                                        </span>
                                        <input type="hidden" id="datepickerInputVal_{{ $employee->id ?? '' }}" readonly class="border-0" />
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            {{-- <tr>
                                <td class="px-4">Nicolas Porter</td>
                                <td class="px-4">18 March 2024</td>
                            </tr>
                            <tr>
                                <td class="px-4">Joe Fox</td>
                                <td class="px-4">
                                    <span id="datepicker2">
                                        <i class="fa-solid fa-calendar-days text-info"></i>
                                    </span>
                                    <span id="datePickerDisplayVal2"></span>
                                    <input type="hidden" id="datepickerInputVal2" readonly class="border-0" />
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4">Dan Fuller</td>
                                <td class="px-4">
                                    <span id="datepicker3">
                                        <i class="fa-solid fa-calendar-days text-info"></i>
                                    </span>
                                    <span id="datePickerDisplayVal3"></span>
                                    <input type="hidden" id="datepickerInputVal3" readonly class="border-0" />
                                </td>
                            </tr> --}}
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('#evaluation_type').on('change', function() {
            var evaluation_type = $(this).val();
            if(evaluation_type != '') {
                $.ajax({
                    type: "POST",
                    url: "{{ route('emp.performance-evaluations.get.evaluation.template',['type' => ':type']) }}".replace(':type', evaluation_type),
                    data: {evaluation_type: evaluation_type},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.success) {
                            if (response.templates.length > 0) {
                                var templates = response.templates;
                                // use foreach 
                                $('#templates').html('');
                                $('#templates').append('<option value="">Select Template</option>');
                                $.each(templates, function(index, template) {
                                    $('#templates').append('<option value="' + template.id + '">' + template.title + '</option>');
                                });
                                if (evaluation_type == 'self_evaluation') 
                                {
                                    $('#assign_to_div').removeClass('d-none').addClass('col-12');
                                    $('#evaluation_for_div').addClass('d-none');

                                    const $select = $('#assign_to');
                                    $select.attr('multiple', true);
                                    $select.html('');
                                    if (response.employees.length > 0) {
                                        $select.append('<option value="">Select Employee</option>');

                                        $.each(response.employees, function(index, employee) {
                                            $select.append(
                                                '<option value="' + employee.id + '">' + 
                                                employee.employee_details.first_name + 
                                                '</option>'
                                            );
                                        });

                                        // If you're using Select2, refresh it
                                        $select.trigger('change');

                                    } else {
                                        $select.html('<option value="">No Employees Found</option>');
                                    }
                                } else if(evaluation_type == 'peer_evaluation') {
                                    $('#assign_to_div').removeClass('d-none col-12').addClass('col-6');
                                    $('#evaluation_for_div').removeClass('d-none');
                                    $('#assign_to').attr('multiple', true);
                                    // $('#assign_to').html('');
                                     $('#assign_to').val(null).trigger('change');
                                } else if(evaluation_type == 'manager_evaluation') {
                                    $('#assign_to_div').removeClass('d-none col-12').addClass('col-6');
                                    $('#evaluation_for_div').removeClass('d-none');
                                    $('#assign_to').val(null).trigger('change');
                                    $('#assign_to').removeAttr('multiple');
                                }
                            } else {
                                $('#templates').html('<option value="">No Templates Found</option>');
                                $('#evaluation_for_div').addClass('d-none');
                                $('#assign_to_div').addClass('d-none');
                                $('#assign_to').val(null).trigger('change');
                                $('#employee_select').val(null).trigger('change');
                            }
                        }
                    }
                });
            } else {
                $('#templates').html('<option value="">Select Template</option>');
            }
        });

        $('#employee_select').on('change', function() {
            var assign_to = $(this).val();
            if(assign_to != '') {
                $.ajax({
                    type: "POST",
                    url:"{{ route('emp.performance-evaluations.get.assigned.employee.list') }}",
                    data:{selected_employee: assign_to},
                    headers: {
                        'accept': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.success) {
                            const $select = $('#assign_to');
                            $select.html(''); // Clear existing options

                            if (response.employees.length > 0) {
                                $select.append('<option value="">Select Employee</option>');

                                $.each(response.employees, function(index, employee) {
                                    $select.append(
                                        '<option value="' + employee.id + '">' + 
                                        employee.employee_details.first_name + 
                                        '</option>'
                                    );
                                });

                                // If you're using Select2, refresh it
                                $select.trigger('change');

                            } else {
                                $select.html('<option value="">No Employees Found</option>');
                            }
                        }
                    },
                    error: function (error) {
                        console.log(error);
                    }
                });
            } else {
                $('#assign_to').html('<option value="">Select Employee</option>').trigger('change');
            }
        });

        $('#schedule').on('change', function() {
            var scheduleVal = $(this).val();
            if (scheduleVal == 'custom') {
                $('#custom_schedule').removeClass('d-none');
            } else {
                $('input[name="custom_schedule_val"]').val('');
                $('select[name="custom_schedule"]').val(null).trigger('change');
                $('#custom_schedule').addClass('d-none');
            }
        });
    });
</script>

