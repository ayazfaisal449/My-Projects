@extends('admin.layouts.app') 
@section('content')
<style>
    .bread-crumb-expection {
        display: none !important;
    }
</style>
<div class="container-fluid">
    <div class="row align-items-stretch">
        <div class="col-sm-3">
            <div class="card h-100">
                <div class="card-body p-3 py-2 position-relative">
                    <div class="row">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="font-weight-bolder mb-0">
                                {{ number_format($employeeCount) }}
                            </h5>
                            <span class="text-xxs font-weight-bolder mt-auto mb-0">Employees</span>
                            <div class="mt-3">
                                <a href="#" class="text-grey text-sm"> <i class="fa fa-undo" aria-hidden="true"></i> Update Now </a>
                            </div>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/employees.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="card h-100">
                <div class="card-body p-3 py-2 position-relative">
                    <div class="row">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="font-weight-bolder mb-0">${{ number_format($monthlyPayrollCost,2) ?? '' }}</h5>
                            <span class="text-xxs font-weight-bolder mt-auto mb-0">Monthly Payroll Cost</span>
                            {{-- <div class="mt-3">
                                <a href="" class="text-grey text-sm"> <i class="fa fa-undo" aria-hidden="true"></i> Update Now </a>
                            </div> --}}
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/MSR.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="card h-100">
                <div class="card-body p-3 py-2 position-relative">
                    <div class="row">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="font-weight-bolder mb-0">{{ isset($recruitmentSummary[3]) ? number_format($recruitmentSummary[3]) : '' }}</h5>
                            <span class="text-xxs font-weight-bolder mt-auto mb-0">Scheduled Interviews</span>
                            <div class="mt-3">
                                <a href="{{ route('recruitment-onboarding.job-posting.lists') }}" class="text-grey text-sm"> <i class="fa fa-undo" aria-hidden="true"></i> Update Now </a>
                            </div>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/jps.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="card h-100">
                <div class="card-body p-3 py-2 position-relative">
                    <div class="row">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            @isset($currentPayroll)
                                <h5 class="badge mb-0 {{ $currentPayroll->status == 'draft' ? 'bg-info text-light' : 'bg-success' }}">
                                    {{ $currentPayroll->status == 'draft' ? 'Processing' : 'Closed' }}
                                </h5>
                            @else
                                <h5 class="badge badge-secondary mb-0">Not Active</h5>
                            @endisset
                                <span class="text-xxs font-weight-bolder mt-auto mb-0 text-nowrap">
                                    Payroll for Current Period
                                </span>
                                <div class="mt-3">
                                    <a href="{{ route('payroll-processor.schedule-list.index') }}" class="text-grey text-sm"> <i class="fa fa-undo" aria-hidden="true"></i> Update Now </a>
                                </div>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/pcm.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-1">
    <div class="row mt-2 align-items-strech">
        <div class="col-8">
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
                        @forelse ($birthdayEmployees as $employee) @php $user = $employee->user; @endphp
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
                            <div class="border-top border-bottom rounded p-4 text-center bg-white text-muted">
                                <i class="fas fa-bullhorn fa-3x mb-3"></i>
                                <p class="mb-0 font-weight-bold">No announcements at this time.</p>
                            </div>
                        @endforelse 
                        <h6 class="mt-4">Employees out of Office</h6>
                        <div class="row">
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
                            <div class="col-12 p-4 text-center text-muted border-top border-bottom bg-white">
                                <i class="fas fa-info-circle fa-3x mb-3"></i>
                                <p class="mb-0 font-weight-bold">No employees are currently marked as out of office.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6 col-sm-12 text-success">Attendance</div>
                        <div class="col-md-6 col-sm-12">
                            <div class="input-group input-group-outline mb-3">
                                <span class="input-group-text px-2"><i class="fa fa-chevron-down"></i></span>
                                <select class="form-control border text-start" id="pie_chart_filter">
                                    <option value="today">Today</option>
                                    <option value="yesterday">Yesterday</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="leaveChart" height="300px" width="300px"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-2 py-1">
        <div class="col-12">
            <div class="card">
                {{-- <span>Yearly Attendance - 2024</span> --}}
                <div class="card-header pt-4 pb-0 mt-1 text-success h6 ms-4" style="position: absolute;">
                    Yearly Attendance - {{ date('Y') }}
                </div>
                <div class="card-body mt-1">
                    <canvas id="attendanceChart" height="400px"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <div class="card-header pt-4 pb-0 mt-1 text-success h6 ms-4" style="position: absolute;">
                    Monthly Recruitment Summary
                </div>
                <div class="card-body mt-1">
                    <canvas id="recruitmentChart" height="400px"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection @section('scripts')
<script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
<script>
    var ctx = document.getElementById('attendanceChart').getContext('2d');
    var attendanceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                    label: 'Present',
                    data: @json($presentData),
                    backgroundColor: '#09C063', // Green for 'Present'
                    borderColor: '#09C063',
                    borderWidth: 1
                },
                {
                    label: 'Absent',
                    data: @json($absentData),
                    backgroundColor: '#6488EA', // Light green for 'Absent'
                    borderColor: '#6488EA',
                    borderWidth: 1
                },
                {
                    label: 'Leave',
                    data: @json($monthlyLeaveData),
                    backgroundColor: '#F4DD59', // Light green for 'Leave'
                    borderColor: '#F4DD59',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // This allows the chart to take the defined height
            plugins: {
                // title: {
                //     display: true,
                //     text: 'Yearly Attendance - 2024', // Title text
                //     align: 'start', // Align title to the left
                //     font: {
                //         size: 20 // Font size of the title
                //     },
                //     padding: {
                //         top: 10,
                //         left:100,
                //         bottom: 20
                //     }
                // },
                legend: {
                    position: 'top', // Position the legend at the top
                    align: 'end', // Align the legend to the right
                    labels: {
                        usePointStyle: true, // Use point style for labels (optional)
                        boxWidth: 5 // Adjust the box size of the legend
                    },
                    padding: {
                        top: 5 // Add some padding between the title and the legend
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 15 // Customize this step size as needed
                    }
                }
            }
        }
    });

    const ctr = document.getElementById('recruitmentChart').getContext('2d');
    const recruitmentChart = new Chart(ctr, {
        type: 'bar',
        data: {
            labels: [
                'Shortlisted Candidates',
                'Pending Interviews',
                'Schedule Interviews',
                'Upcoming Evaluations',
                'Offer Made',
                'Candidate Joined'
            ],
            datasets: [{
                label: 'No Of Employees',
                data: @json($recruitmentSummary),
                backgroundColor: '#21A364', // Green color
                borderColor: '#21A364', // Green border color
                borderWidth: 1,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            // scales: {
            //     x: {
            //         barPercentage: 0.3, // Decrease the width of the bars (0.5 means 50% of the available space)
            //         categoryPercentage: 0.3, // Decrease the width of the bars' category (0.5 means 50% of the available space)
            //     },
            //     y: {
            //         beginAtZero: true,
            //         ticks: {
            //             stepSize: 15,
            //             max: 100
            //         }
            //     }
            // },
            scales: {
                xAxes: [{
                    barThickness: 4, // number (pixels) or 'flex'
                    maxBarThickness: 4 // number (pixels)
                }]
            },
            plugins: {
                legend: {
                    position: 'top', // Position the legend at the top
                    align: 'end', // Align the legend to the right
                    labels: {
                        usePointStyle: true, // Use point style for labels (optional)
                        boxWidth: 8 // Adjust the box size of the legend
                    },
                    padding: {
                        top: 10 // Add some padding between the title and the legend
                    }
                }
            }
        }
    });

    const cty = document.getElementById('leaveChart').getContext('2d');
    const leaveChart = new Chart(cty, {
        type: 'pie',
        data: {
            labels: ['Vacation Leave', 'Sick Leave', 'Present', 'Absent'],
            datasets: [{
                data: @json($pieChat),
                backgroundColor: ['#6488EA', '#09C063', '#547565', '#F4DD59'],
                borderColor: ['#6488EA', '#09C063', '#547565', '#F4DD59'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom', // You can adjust the position
                },
                tooltip: {
                    enabled: true // Enable tooltips if you want to show data on hover
                }
            }
        }
    });
</script>
<script>
    $(document).ready(function () {
        $("#pie_chart_filter").on("change", function () {
            var selectedDate = $(this).val();

            $.ajax({
                url: "{{ route('dashboard.pieChartData') }}",
                type: "GET",
                data: { date: selectedDate },
                success: function (response) {
                    // Update the pie chart
                    if (response.data) {
                        leaveChart.data.datasets[0].data = response.data;
                        leaveChart.update();
                    }
                },
                error: function (xhr) {
                    console.error("Error fetching pie chart data", xhr.responseText);
                },
            });
        });
    });
</script>

@endsection
