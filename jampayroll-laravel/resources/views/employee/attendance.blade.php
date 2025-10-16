@extends('employee.layouts.app') @section('content')
<div class="container-fluid py-0">
    <div class="row">
        <div class="col-sm-3">
            <div class="card">
                <div class="card-body p-3 position-relative">
                    <div class="row">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="font-weight-bolder mb-0 text-success">
                                $1635
                            </h5>
                            <span class="text-sm text-end font-weight-bolder mt-auto mb-0">Basic Salary</span>
                            <div class="mt-3">
                                <a href="" class="text-grey"><i class="fa fa-undo" aria-hidden="true"></i> Update Now</a>
                            </div>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/basic_salary.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card">
                <div class="card-body p-3 position-relative">
                    <div class="row">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="font-weight-bolder mb-0 text-success">
                                7
                            </h5>
                            <span class="text-sm text-end font-weight-bolder mt-auto mb-0">Late Arrivals</span>
                            <div class="mt-3">
                                <a href="" class="text-grey"><i class="fa fa-undo" aria-hidden="true"></i> Update Now</a>
                            </div>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/late_arrivals.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card">
                <div class="card-body p-3 position-relative">
                    <div class="row">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="font-weight-bolder mb-0 text-success">
                                10
                            </h5>
                            <span class="text-sm text-end font-weight-bolder mt-auto mb-0">Leaves</span>
                            <div class="mt-3">
                                <a href="" class="text-grey"><i class="fa fa-undo" aria-hidden="true"></i> Update Now</a>
                            </div>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/leaves.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card">
                <div class="card-body p-3 position-relative">
                    <div class="row">
                        <div class="col-7 text-start">
                            <p class="text-sm mb-1 text-capitalize font-weight-bold"></p>
                            <h5 class="text-success mb-0">
                                $1635
                            </h5>
                            <span class="text-sm text-end font-weight-bolder mt-auto mb-0 text-nowrap">Gross Income</span>
                            <div class="mt-3">
                                <a href="" class="text-grey"><i class="fa fa-undo" aria-hidden="true"></i> Update Now</a>
                            </div>
                        </div>
                        <div class="col-5">
                            <img src="{{ asset('assets/img/gross_income.png') }}" class="my-2" style="width: 100%; height: 64%;" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-1">
    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-md-4">
                            <h5 class="mb-0">Attendance Record</h5>
                        </div>
                        <div class="col-2 px-2">
                            <div class="input-group input-group-outline focused is-focused">
                                {{-- <span class="input-group-text px-1"><i class="fas fa-info-circle"></i></span> --}}
                                <div class="custom-dropdown">
                                    <button class="border-info text-info mydropdown-toggle d-flex justify-content-between align-items-center text-sm" id="dropdownMenuButton" onclick="toggleDropdown(event)">
                                        <span>Key</span>
                                        <span class="text-end"><i class="fas fa-info-circle"></i></span>
                                    </button>

                                    <div class="dropdown-menu" id="dropdownMenu">
                                        <a class="dropdown-item" href="#"><span class="status present">P</span> Present</a>
                                        <a class="dropdown-item" href="#"><span class="status absent">A</span> Absent</a>
                                        <a class="dropdown-item" href="#"><span class="status sick-leave">SL</span> Sick Leave</a>
                                        <a class="dropdown-item" href="#"><span class="status weekend">W</span> Weekend</a>
                                        <a class="dropdown-item" href="#"><span class="status holiday">H</span> Holiday</a>
                                        <a class="dropdown-item" href="#"><span class="status vacation-leave">VL</span> Vacation Leave</a>
                                        <a class="dropdown-item" href="#"><span class="status urgent-leave">UL</span> Urgent Leave</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 align-content-end px-0">
                            <div class="input-group input-group-outline">
                                <input placeholder="Current Month" type="text" name="" class="form-control" id="daterange" />
                            </div>
                        </div>
                        <div class="col-md-2 align-content-end px-1">
                            <div class="input-group input-group-outline">
                                <span class="right-input-group-text px-1"><i class="fas fa fa-filter"></i></span>
                                <select name="" class="form-control right-group" id="">
                                    <option value="">Filter By</option>
                                    <option value="">Employee ID</option>
                                    <option value="">Status</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 align-content-end px-0">
                            <div class="input-group input-group-outline px-0">
                                <span class="right-input-group-text px-1"><i class="fas fa fa-search"></i></span>
                                <input placeholder="Search" type="text" id="mysearch" class="form-control right-group" />
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-3 d-flex align-items-center justify-content-center">
                            <div class="text-bold text-success w-100">
                                Year | {{ $selectedYear }}
                            </div>
                            <div class="input-group input-group-outline">
                                <form action="{{ route('employee.attendance') }}" method="get">
                                    <select style="width: 150px;" class="form-select border px-2" name="year" id="year-select" onchange="this.form.submit()">
                                        @foreach($availableYears as $year)
                                            <option value="{{ $year }}" {{ $year == $selectedYear ? 'selected' : '' }}>{{ $year }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive mt-0">
                    <table class="table table-borderless" id="datatable-search">
                        <thead class="thead-light bg-lightgreen">
                            <tr>
                                <th class="text-start">Month</th>
                                @for ($i = 1; $i < 32; $i++)
                                    <th>{{ $i }}</th>
                                @endfor
                                <th>Payable Hours</th>
                                <th>Presents</th>
                                <th>Absents</th>
                                <th>Leaves</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach(range(1, 12) as $monthNumber)
                                @php
                                    $monthPadded = str_pad($monthNumber, 2, '0', STR_PAD_LEFT);
                                    $monthRecords = $attendanceData[$monthPadded] ?? [];
                                    $monthName = \Carbon\Carbon::create()->month($monthNumber)->format('F');
                                    $daysInMonth = \Carbon\Carbon::create($selectedYear, $monthNumber, 1)->daysInMonth;
                                    $createMonth = \Carbon\Carbon::create($selectedYear, $monthNumber);

                                    // Initialize counters
                                    $presents = 0;
                                    $absents = 0;
                                    $leaves = 0;
                                    $weekends = 0;

                                    // Calculate counts for each status
                                    foreach ($monthRecords as $dayRecords) {
                                        foreach ($dayRecords as $record) {
                                            switch ($record->status) {
                                                case 'present':
                                                    $presents++;
                                                    break;
                                                case 'absent':
                                                    $absents++;
                                                    break;
                                                case 'leave':
                                                    $leaves++;
                                                    break;
                                            }
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td class="text-start" style="{{ $createMonth->isCurrentYear() && $monthNumber == now()->month ? 'background-color:rgba(9, 192, 99, 0.06);' : '' }}">
                                        @if ($createMonth->isCurrentYear() && $monthNumber == now()->month)
                                            <span class="py-1 text-secondary text-sm text-bold border-2 border-radius-sm" data-toggle="tooltip" data-placement="top" title="Current Month">
                                                {{ $monthName }}
                                                <i class="fa fa-calendar-check text-success" ></i>
                                            </span>
                                        @else
                                            <span class="py-1 text-secondary text-sm text-bold border-2 border-radius-sm">
                                                {{ $monthName }}
                                            </span>
                                        @endif
                                    </td>
                                    
                                    @for($day = 1; $day <= 31; $day++)
                                        @php
                                            $dayPadded = str_pad($day, 2, '0', STR_PAD_LEFT);
                                            $record = $monthRecords[$dayPadded][0] ?? null;
                                            
                                            // Check if day exists in this month
                                            $dayExists = $day <= $daysInMonth;
                                            
                                            // If no record but valid date, check if it's weekend
                                            if (!$record && $dayExists) {
                                                $date = \Carbon\Carbon::create($selectedYear, $monthNumber, $day);
                                                if ($date->isWeekend()) {
                                                    $record = (object)[
                                                        'status' => 'weekend',
                                                        'leaveType' => null
                                                    ];
                                                }
                                            }
                                        @endphp
                                        
                                        <td class="text-center p-4" style="{{ $date->isCurrentYear() && $monthNumber == now()->month ? 'background-color:rgba(9, 192, 99, 0.06);' : '' }}">
                                            @if($dayExists)
                                                @if ($record)
                                                    @php
                                                        $symbol = match($record->status) {
                                                            'present' => 'P',
                                                            'absent' => 'A', 
                                                            'leave' => 'L',
                                                            'weekend' => 'W',
                                                            'sick' => 'SL',
                                                            default => '',
                                                        };
                                        
                                                        $class = match($record->status) {
                                                            'present' => 'success',
                                                            'absent' => 'danger',
                                                            'leave' => 'warning',
                                                            'weekend' => 'customInfo',
                                                            'sick' => 'danger',
                                                            default => 'secondary',
                                                        };
                                                    @endphp
                                                    <span 
                                                        data-toggle="tooltip" data-placement="top" 
                                                        title="{{ $record->status == 'leave' ? ($record->leaveType->title ?? 'Leave') : ucfirst($record->status) }}" 
                                                        class="border border-{{ $class }} px-2 py-1 text-{{ $class }} text-xxs text-bold border-2 border-radius-sm">
                                                        {{ $symbol }}
                                                    </span>
                                                @else
                                                    <span class="border border-light px-2 py-1 text-muted text-xxs text-bold border-2 border-radius-sm">
                                                        —
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                    @endfor
                                    
                                    {{-- Summary columns --}}
                                    <td>{{ auth()->user()->employee->companyDetails->per_day }}</td>
                                    <td>{{ $presents }}</td>
                                    <td>{{ $absents }}</td>
                                    <td>{{ $leaves }}</td>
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
@push('custom-css')
<style>
    .text-customInfo {
        color:#1a73e86e !important;
    }
    .border-customInfo {
        border-color: #1a73e86e !important;
    }
    .bread-crumb-expection {
        display: none !important;
    }

    .input-group.input-group-outline .right-group {
        padding: 0.625rem 1.45rem !important;
    }

    .custom-dropdown {
        position: relative;
        display: inline-block;
        width: 100% !important;
    }

    .mydropdown-toggle {
        background-color: #fff;
        border: 1px solid #ddd;
        padding: 9px 12px;
        border-radius: 4px;
        cursor: pointer;
        width: 100%;
        /* text-align: left; */
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        background-color: #fff;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        padding: 8px;
        border-radius: 8px;
        min-width: 180px;
        z-index: 1000;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        padding: 4px 8px;
        color: #333;
        text-decoration: none;
        font-size: 14px;
    }

    .dropdown-item:hover {
        background-color: #f2f2f2;
    }

    .status {
        font-weight: bold;
        margin-right: 8px;
        font-size: 14px;
    }

    .status.present {
        color: #339537;
    }

    .status.absent {
        color: #d9534f;
    }

    .status.sick-leave {
        color: #f0ad4e;
    }

    .status.weekend {
        color: #5bc0de;
    }

    .status.holiday {
        color: #f7a35c;
    }

    .status.vacation-leave {
        color: #ff9f40;
    }

    .status.urgent-leave {
        color: #ff6347;
    }

    #datatable-search thead th,
    #datatable-search tbody td {
        padding: 7px !important;
    }
    #datatable-search .text-center {
        padding: 7px !important;
    }
    th {
        font-size: 13px !important;
        color: black !important;
        text-align: center !important;
    }
</style>
@endpush 
@section('scripts')
<script>
    const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
        searchable: false,      
        fixedHeight: false,
        perPageSelect: false,
        perPage: 12,
        paginate: false,
        labels: {info: "", },
        sortable: false
    });

    $("#mysearch").on("keyup", function () {
        dataTableSearch.search(this.value).draw();
    });
</script>
<script>
    function toggleDropdown(event) {
        event.stopPropagation(); // Prevents window click listener from closing immediately
        var dropdown = document.getElementById("dropdownMenu");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    // Close dropdown if clicked outside
    window.onclick = function (event) {
        if (!event.target.closest(".custom-dropdown")) {
            // Checks if click is outside the custom dropdown
            var dropdowns = document.getElementsByClassName("dropdown-menu");
            for (var i = 0; i < dropdowns.length; i++) {
                dropdowns[i].style.display = "none";
            }
        }
    };
</script>
<script>
    $(document).ready(function () {
        $("#daterange").daterangepicker(
            {
                opens: "left", // Options: 'left', 'right', 'center'
                locale: {
                    format: "MM/DD/YYYY", // Customize the date format
                },
            },
            function (start, end, label) {
                console.log("Selected date range: " + start.format("YYYY-MM-DD") + " to " + end.format("YYYY-MM-DD"));
            }
        );
    });
</script>
@endsection
