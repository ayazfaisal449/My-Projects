@extends('admin.layouts.app') 
@section('page_heading','Employee Management') 
@section('content') 
@include('admin.employee.cards')

<div class="container-fluid py-1">
    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-md-4">
                            <h5 class="mb-0">Time Tracking</h5>
                        </div>
                        <div class="col-md-2 align-content-end px-1">
                            <div class="input-group input-group-outline mb-1">
                                <form action="{{ route('emp.time-tracking.lists') }}" method="get">
                                    <input type="date" id="dateFilter" value="{{ request()->query('date') != null ? request()->query('date') : now()->toDateString() }}" name="date" class="form-control" />
                                </form>
                            </div>
                        </div>

                        <div class="col-md-2 align-content-end px-1">
                            @php
                                $statusesFilter = [
                                    'Present' => 'present',
                                    'Absent' => 'absent',
                                    'Leave' => 'leave',
                                    'Holiday' => 'holiday',
                                ];
                            @endphp
                            <div class="input-group input-group-outline mb-1">
                                <span class="right-input-group-text px-2">
                                    <i class="fas fa fa-filter"></i>
                                </span>
                                <form action="{{ route('emp.time-tracking.lists') }}" method="get">
                                    <select name="status" class="form-control right-group" onchange="this.form.submit()">
                                        <option value="">Filter Status</option>
                                        @foreach ($statusesFilter as $label => $value)
                                            <option value="{{ $value }}" @selected(request()->has('status') && request()->query('status') == $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @if (request()->has('date') && request()->query('date') != null)
                                        <input type="hidden" name="date" value="{{ request()->query('date') }}">
                                    @endif
                                </form>
                            </div>
                        </div>
                        <div class="col-md-2 align-content-end px-1">
                            <div class="input-group input-group-outline mb-1">
                                <span class="right-input-group-text px-3"><i class="fas fa fa-search"></i></span>
                                <input placeholder="Search" type="text" id="mysearch" class="form-control right-group" />
                            </div>
                        </div>
                        <div class="col-md-2 px-0">
                            <button class="btn btn-success green-gradient text-xxs px-3 mb-0"><i class="fa fa-upload"></i> Export into PDF</button>
                        </div>
                        <div class="col-12">
                            <div>
                                <a href="{{ route('emp.time-tracking.attendance') }}" class="text-decoration-underline text-info">
                                    View Current Month
                                </a>
                            </div>
                            <div class="text-bold text-success">
                                ({{ request()->has('date') && request()->query('date') != null ? \Carbon\Carbon::parse(request()->query('date'))->format('j-F-Y l') : now()->format('j-F-Y l') }})
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-flush" id="datatable-search">
                        <thead class="thead-light bg-lightgreen">
                            <tr>
                                <th>Employee Name</th>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Total Hours</th>
                                <th>
                                    {{-- Payable Hours --}}
                                    Scheduled Hours
                                </th>
                                <th>Overtime Hours</th>
                                <th>Status</th>
                                <th>Modification Request</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attendances as $attendance) 
                                @php 
                                    $clockIn = \Carbon\Carbon::parse($attendance->clock_in); 
                                    $clockOut = \Carbon\Carbon::parse($attendance->clock_out); 
                                    $diff = $clockOut->diff($clockIn);

                                    // Calculate the overtime hours 
                                    $workedMinutes = abs($clockOut->diffInMinutes($clockIn)); // total worked time in minutes, always positive 
                                    $payableMinutes = ($attendance->employee->companyDetails->per_day ?? 8) * 60; // convertpayable hours to minutes 
                                    $overtimeMinutes = max(0, $workedMinutes - $payableMinutes); // avoid negative values 
                                    $overtimeHours = floor($overtimeMinutes / 60); 
                                    $overtimeRemainingMinutes = $overtimeMinutes % 60;

                                    $class = match($attendance->status) {
                                        'present' => 'success',
                                        'absent' => 'danger',
                                        'leave' => 'warning',
                                        'weekend' => 'info',
                                        default => 'secondary',
                                    };
                                @endphp
                                <tr class="text-sm font-weight-normal">
                                    <td>{{ $attendance->employee->first_name ?? '' }} {{ $attendance->employee->last_name ?? '' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($attendance->clock_in)->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($attendance->clock_in)->format('l') }}</td>
                                    @if (!in_array($attendance->status,$statuses))
                                        <td>{{ isset($attendance->clock_in) ? \Carbon\Carbon::parse($attendance->clock_in)->format('g:i:s A') : '00:00' }}</td>
                                        <td>{{ isset($attendance->clock_out) ? \Carbon\Carbon::parse($attendance->clock_out)->format('g:i:s A') : '00:00' }}</td>      
                                        <td>
                                            @if (isset($attendance->clock_in) && isset($attendance->clock_out)) {{ $diff->h }} hrs {{ $diff->i }} mins @else N/A @endif
                                        </td>                                  
                                    @else
                                        <td>00:00</td>
                                        <td>00:00</td>
                                        <td>0 hrs 0 mins</td>
                                    @endif
                                    <td>{{ $attendance->employee->companyDetails->per_day ?? '' }} hrs</td>
                                    @if (!in_array($attendance->status,$statuses))
                                        <td>@if (isset($attendance->clock_in) && isset($attendance->clock_out)) {{ $overtimeHours }} hrs {{ $overtimeRemainingMinutes }} mins @else N/A @endif</td></td>
                                    @else
                                        <td>0 hrs 0 mins</td>
                                    @endif
                                    <td>
                                        <span class="text-{{ $class }}">{{ ucfirst($attendance->status ?? 'N/A') }}</span>
                                    </td>
                                    <td>
                                        <span class="text-small mw-30" style="color: #ab46d6;">{{ $attendance->note ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#attendance_{{ $attendance->id ?? '' }}">
                                            <i class="text-success fa fa-edit"></i>
                                        </a>
                                        <div class="modal fade" id="attendance_{{ $attendance->id ?? '' }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                                            <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Attendance</h6>
                                                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <form id="form_edit_{{ $attendance->id ?? '' }}" action="{{ route('emp.time-tracking.update.attendance',$attendance) }}" method="post">
                                                        @csrf
                                                        @method("PUT")
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    Date: {{ $attendance->created_at->format('d-m-Y') }}
                                                                </div>
                                                                <div class="col-6 text-end">
                                                                    Day: {{ $attendance->created_at->format('l') }}
                                                                </div>
                                                            </div>
                                                            <div class="py-1">
                                                                <label class="form-label text-bold mb-0">Time in</label>
                                                                <div class="input-group input-group-outline my-1">
                                                                    <input type="time" class="form-control w-100 rounded" name="clock_in" value="{{ isset($attendance->clock_in) ? \Carbon\Carbon::parse($attendance->clock_in)->format('h:i:s') : '' }}" />
                                                                </div>
                                                            </div>
                                                            <div class="py-1">
                                                                <label class="form-label text-bold mb-0">Time Out</label>
                                                                <div class="input-group input-group-outline my-1">
                                                                    <input type="time" class="form-control w-100 rounded" name="clock_out" value="{{ isset($attendance->clock_out) ? \Carbon\Carbon::parse($attendance->clock_out)->format('h:i:s') : '' }}"  />
                                                                </div>
                                                            </div>
                                                            <div class="py-1 my-3 text-end">
                                                                <button type="submit" class="btn btn-sm btn-success border-radius-md green-gradient px-5 btnUpdateTime" id="{{ $attendance->id ?? '' }}">
                                                                    Update
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
@section('scripts')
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
    $(document).ready(function () {
        $(document).on('click', '.btnUpdateTime', function() {
            var id = $(this).attr('id');
            $('#form_edit_' + id).validate({
                rules: {
                    clock_in: {
                        required: true,
                    },
                    clock_out: {
                        required: false,
                    }
                },
                messages: {
                    clock_in: {
                        required: "Please enter clock in time",
                    },
                    clock_out: {
                        required: "Please enter clock out time",
                    }
                }
            });
        });
        $('#dateFilter').on('change', function () {
            this.form.submit();
        });
    });
</script>
@endsection
