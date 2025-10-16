@extends('employee.layouts.app') 
@section('content')
<div class="container-fluid py-0">
    <div class="row d-flex">
        <div class="col-sm-3 d-flex">
            <div class="card w-100">
                <div class="card-body p-3 position-relative d-flex flex-column">
                    <div class="row flex-grow-1">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="font-weight-bolder mb-0 text-success">
                                ${{ number_format($basicSalary) ?? '' }}
                            </h5>
                            <span class="text-sm text-end font-weight-bolder mt-auto mb-0">Base Salary</span>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/basic_salary.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                    {{-- <div class="mt-auto">
                        <a href="" class="text-grey"><i class="fa fa-undo" aria-hidden="true"></i> Update Now</a>
                    </div> --}}
                </div>
            </div>
        </div>
        <div class="col-sm-3 d-flex">
            <div class="card w-100">
                <div class="card-body p-3 position-relative d-flex flex-column">
                    <div class="row flex-grow-1">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="font-weight-bolder mb-0 text-success">
                                {{ number_format($totalLateArrivals) }}
                            </h5>
                            <span class="text-sm text-end font-weight-bolder mt-auto mb-0">Late Arrivals</span>
                            <p class="text-xs text-grey mb-1">
                                (YTD)
                            </p>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/late_arrivals.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                    {{-- <div class="mt-auto">
                        <a href="" class="text-grey"><i class="fa fa-undo" aria-hidden="true"></i> Update Now</a>
                    </div> --}}
                </div>
            </div>
        </div>
        <div class="col-sm-3 d-flex">
            <div class="card w-100">
                <div class="card-body p-3 position-relative d-flex flex-column">
                    <div class="row flex-grow-1">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="font-weight-bolder mb-0 text-success">
                                {{ number_format($leaveTaken) ?? '' }}
                            </h5>
                            <span class="text-sm text-end font-weight-bolder mt-auto mb-0">Leaves Taken</span>
                            <p class="text-xs text-grey mb-1">
                                (YTD)
                            </p>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/leaves.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                    {{-- <div class="mt-auto">
                        <a href="" class="text-grey"><i class="fa fa-undo" aria-hidden="true"></i> Update Now</a>
                    </div> --}}
                </div>
            </div>
        </div>
        <div class="col-sm-3 d-flex">
            <div class="card w-100">
                <div class="card-body p-3 position-relative d-flex flex-column">
                    <div class="row flex-grow-1">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="text-success mb-0">
                                ${{ number_format($grossSalary,2) ?? '' }}
                            </h5>
                            <span class="text-sm text-end font-weight-bolder mt-auto mb-0 text-nowrap">Gross Salary</span>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/gross_income.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                    {{-- <div class="mt-auto">
                        <a href="" class="text-grey"><i class="fa fa-undo" aria-hidden="true"></i> Update Now</a>
                    </div> --}} 
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-1">
    <div class="row mt-3 mb-3 d-flex">
        <div class="col-8 d-flex">
            <div class="card mt-n1 shadow-none flex-grow-1">
                <div class="row p-3">
                    <div class="col-8 d-flex gap-2">
                        <h6 class="text-success">
                            Attendance
                        </h6>
                        <a href="javascript:void(0)" class="text-success" data-bs-toggle="modal" data-bs-target="#attendance_note">
                            <i class="fa-solid fa-clipboard"></i>
                        </a>
                    </div>
                    <div class="col-4 text-end">
                        <a href="{{ route('employee.attendance') }}" class="text-info text-decoration-underline">
                            View Attendance Record
                        </a>
                    </div>
                    <div class="col-12 pb-0">
                        <div class="card border px-2 shadow-none">
                            <div class="row">
                                <div class="col-6">
                                    <table class="table table-borderless">
                                        <thead>
                                            <tr>
                                                <th>Break</th>
                                                <td>1h</td>
                                            </tr>
                                            <tr>
                                                <th>Overtime</th>
                                                <td>{{ $overtimeFormatted ?? 'N/A' }}</td>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <div class="col-6">
                                    <table class="table table-borderless">
                                        <thead>
                                            @if (isset($todayClocked->status) && !in_array($todayClocked->status,$statuses))
                                            <tr>
                                                <th>Clocked In</th>
                                                <td>{{ isset($todayClocked) && isset($todayClocked->clock_in) ? \Carbon\Carbon::parse($todayClocked->clock_in)->format('d-m-Y h:i A') : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Clocked Out</th>
                                                <td>{{ isset($todayClocked) && isset($todayClocked->clock_out) ? \Carbon\Carbon::parse($todayClocked->clock_out)->format('d-m-Y h:i A') : 'N/A' }}</td>
                                            </tr>
                                            @else
                                            <tr>
                                                <th>Clocked In</th>
                                                <td>N/A</td>
                                            </tr>
                                            <tr>
                                                <th>Clocked Out</th>
                                                <td>N/A</td>
                                            </tr>
                                            @endif
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- Clock In Card -->
                        <div class="card border my-3 shadow-none clock_in_row {{ $openAttendance ? 'd-none' : '' }}">
                            <div class="row">
                                <!-- Timer Section -->
                                <div class="col-8 p-4">
                                    <div class="text-start">
                                        <div class="d-flex justify-content-start gap-2">
                                            <div class="time-box small-box">
                                                <span>00</span>
                                                <div class="label">Hours</div>
                                            </div>
                                            <div class="time-box small-box">
                                                <span>00</span>
                                                <div class="label">Minutes</div>
                                            </div>
                                            <div class="time-box small-box">
                                                <span>00</span>
                                                <div class="label">Seconds</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4 p-4 mt-4">
                                    <form method="POST" action="{{ route('employee.clock.in') }}">
                                        @csrf
                                        <button type="submit" @disabled($hasClockedToday) class="btn btn-info bg-gradient-info clock_in_out text-sm" id="clock_in">
                                            @if ($hasClockedToday)
                                            <i class="fa fa-check-circle" aria-hidden="true"></i>
                                            Clocked In @else
                                            <i class="fa fa-clock" aria-hidden="true"></i>
                                            Clock In @endif
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Clock Out Card -->
                        <div class="card border mt-3 mb-1 shadow-none clock_out_row {{ $openAttendance ? '' : 'd-none' }}">
                            <div class="row align-items-center">
                                <!-- Timer Section -->
                                <div class="col-8 p-4">
                                    <div class="text-start">
                                        <div class="d-flex justify-content-start gap-2">
                                            <div class="time-box small-box">
                                                <span id="hours">00</span>
                                                <div class="label">Hours</div>
                                            </div>
                                            <div class="time-box small-box">
                                                <span id="minutes">00</span>
                                                <div class="label">Minutes</div>
                                            </div>
                                            <div class="time-box small-box">
                                                <span id="seconds">00</span>
                                                <div class="label">Seconds</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Clock Out Button -->
                                <div class="col-4 p-4 mt-4 text-end">
                                    <form method="POST" action="{{ route('employee.clock.out') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-info bg-gradient-danger clock_in_out text-sm w-100" id="clock_out">
                                            <i class="fa fa-clock" aria-hidden="true"></i>
                                            Clock Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4 d-flex">
            <div class="card h-100 w-100" style="background-color: #cae5d8;">
                <div class="card-body d-flex justify-content-center w-100 h-100">
                    <img src="{{ asset('assets/img/clock.svg') }}" width="100%" height="100%" class="" alt="profile-image" />
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card h-100">
                <div class="card-header pb-1">
                    <div class="row">
                        <div class="col-sm-12">
                            <h6 class="text-success">Announcements</h6>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-2 pb-1">
                    <div style="max-height: 350px; overflow-y: auto; overflow-x: hidden;">
                        @forelse ($birthdayEmployees as $employee) 
                           @php $user = $employee->user; @endphp
                           <div class="d-flex mb-2 align-items-center py-1 green-gradient-background px-0">
                              <div class="d-block d-md-flex align-items-center px-2">
                                 <a href="javascript:;">
                                       @if ($user->documents()->where('type', 'emp_profile')->exists()) @php $document = $user->documents()->where('type', 'emp_profile')->first(); @endphp
                                       <img src="{{ asset($document->path) }}" class="avatar" />
                                       @else
                                       <img src="{{ asset('assets/img/defaultEmp.png') }}" class="avatar" />
                                       @endif
                                 </a>
                                 <div class="mx-0 mx-md-3">
                                       <a href="javascript:;" class="text-dark font-weight-600 text-sm">{{ $employee->first_name }} {{ $employee->last_name }}</a>
                                       <small class="d-block text-muted">Has birthday today.</small>
                                 </div>
                              </div>
                              <div>
                                 <img src="{{ asset('assets/img/cake.png') }}" class="avatar" alt="profile-image" />
                              </div>
                              <div class="text-end ms-auto">
                                 <!-- Optional content can go here -->
                              </div>
                              <img src="{{ asset('assets/img/poppers.png') }}" alt="Right Corner Image" class="image-corner" />
                           </div>
                        @empty
                           <div class="border-top border-bottom rounded p-4 text-center bg-white text-muted mt-1">
                                <i class="fas fa-bullhorn fa-3x mb-3"></i>
                                <p class="mb-0 font-weight-bold">No announcements at this time.</p>
                            </div>
                        @endforelse 
                        <h6 class="mt-4">Employees out of Office</h6>
                        <div class="row p-3">
                            @forelse ($leaveRequests as $leave) 
                              @php 
                                 $employee = $leave->employee; 
                                 $start = \Carbon\Carbon::parse($leave->start_date); 
                                 $end = \Carbon\Carbon::parse($leave->end_date); 
                                 $todayOnly = $start->isSameDay($end) && $start->isToday(); 
                              @endphp
                              <div class="col-sm-8">
                                 <div class="d-flex align-items-center py-3">
                                       <div class="d-block d-md-flex align-items-center">
                                          <a href="javascript:;">
                                             <img
                                                   src="{{ $employee->documents()->where('type', 'emp_profile')->exists() 
                                                      ? asset($employee->documents()->where('type', 'emp_profile')->first()->path)
                                                      : asset('assets/img/defaultEmp.png') }}"
                                                   class="avatar"
                                                   alt="profile-image"
                                             />
                                          </a>
                                          <div class="mx-0 mx-md-3">
                                             <a href="javascript:;" class="text-dark font-weight-600 text-sm">
                                                   {{ $employee->first_name }} {{ $employee->last_name }}
                                             </a>
                                             <small class="d-block text-muted">{{ $leave->reason }}</small>
                                          </div>
                                       </div>
                                 </div>
                              </div>

                              <div class="col-sm-4">
                                 <div class="text-danger text-end py-4 px-2">
                                       {{ $todayOnly ? 'Only Today' : $start->format('d') . ' to ' . $end->format('d') }}
                                 </div>
                              </div>

                              <div class="col-12 px-4">
                                 <div class="border"></div>
                              </div>
                            @empty
                              <div class="col-12 p-3 text-center text-muted border-top border-bottom rounded">
                                 <i class="fas fa-info-circle fa-3x mb-3"></i>
                                 <p class="mb-0 font-weight-bold">No employees are currently marked as out of office.</p>
                              </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="attendance_note" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Attendance Note</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="NoteForm" action="{{ route('employee.attendance.note') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="py-1">
                            <label class="form-label text-bold mb-0">Note</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" placeholder="Enter Note" class="form-control w-100 rounded" name="note" />
                            </div>
                        </div>
                        <div class="py-1 my-3 text-end">
                            <button type="submit" class="btn btn-sm btn-success border-radius-md green-gradient px-5">
                                Send
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection @push('custom-css')
<style>
    .bread-crumb-expection {
        display: none !important;
    }
    .time-box {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 10px 12px;
        min-width: 70px;
        text-align: center;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
    }

    .time-box span {
        font-size: 24px;
        font-weight: bold;
        color: #198754;
    }

    .time-box .label {
        font-size: 11px;
        color: #6c757d;
        margin-top: 2px;
    }

    .small-box {
        padding: 8px 10px;
        min-width: 60px;
    }

    .table thead th {
        border-bottom: 0px !important;
    }
</style>
@endpush @section('scripts')
<script src="https://cdn.jsdelivr.net/npm/luxon@3/build/global/luxon.min.js"></script>
<script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Luxon Timer Script -->
@if ($openAttendance)
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const DateTime = luxon.DateTime;
        const clockInTime = DateTime.fromISO("{{ isset($openAttendance->clock_in) ? \Carbon\Carbon::parse($openAttendance->clock_in)->toIso8601String() : '' }}");

        function updateTimer() {
            const now = DateTime.now();
            const diff = now.diff(clockInTime, ["hours", "minutes", "seconds"]).toObject();

            document.getElementById("hours").textContent = String(Math.floor(diff.hours)).padStart(2, "0");
            document.getElementById("minutes").textContent = String(Math.floor(diff.minutes)).padStart(2, "0");
            document.getElementById("seconds").textContent = String(Math.floor(diff.seconds)).padStart(2, "0");
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    });
</script>
@endif
<script>
    // Error display
    @if(session('success'))
       Swal.fire({
          title: "Success!",
          text: @json(session('success')),
          icon: "success",
          confirmButtonText: "OK",
       });
    @endif
    @if(session('error'))
       Swal.fire({
          title: "Error!",
          text: @json(session('error')),
          icon: "error",
          confirmButtonText: "OK",
       });
    @endif

    $(document).ready(function () {
       $('#NoteForm').validate({
          rules: {
             note: {
                required: true,
                maxlength: 150,
                minlength: 10,
             }
          },
          messages: {
             note: {
                required: "Please enter note",
                maxlength: "Note must be less than 150 characters",
                minlength: "Note must be at least 10 characters",
             }
          }
       });
    });
</script>
@endsection
