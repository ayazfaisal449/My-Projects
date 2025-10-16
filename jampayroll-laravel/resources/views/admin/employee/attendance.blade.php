@extends('admin.layouts.app') 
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
                                <form method="GET" action="{{ route('emp.time-tracking.attendance') }}">
                                    <input type="month" name="month" class="form-control" value="{{ "$year-$month" }}" onchange="this.form.submit()" />
                                </form>
                            </div>
                        </div>
                        <div class="col-2 px-2">
                            <div class="input-group input-group-outline focused is-focused">
                                {{-- <span class="input-group-text px-1"><i class="fas fa-info-circle"></i></span> --}}
                                <div class="custom-dropdown">
                                    <button class="mydropdown-toggle d-flex justify-content-between align-items-center" id="dropdownMenuButton" onclick="toggleDropdown(event)">
                                        <span>Key</span>
                                        <span class="text-end"><i class="fas fa-info-circle"></i></span>
                                    </button>
                                    @php
                                        $month = request()->has('month') && request()->query('month') != null ? request()->query('month') : null;
                                    @endphp

                                    <div class="dropdown-menu" id="dropdownMenu">
                                        <a class="dropdown-item" href="{{ route('emp.time-tracking.attendance',$month ? ['month' => $month] : []) }}"><span class="status text-danger">CF</span> Clear Filter</a>
                                        <a class="dropdown-item" href="{{ route('emp.time-tracking.attendance', ['type' => 'present'] + ($month ? ['month' => $month] : [])) }}"><span class="status present">P</span> Present</a>
                                        <a class="dropdown-item" href="{{ route('emp.time-tracking.attendance', ['type' => 'absent'] + ($month ? ['month' => $month] : [])) }}"><span class="status absent">A</span> Absent</a>
                                        <a class="dropdown-item" href="{{ route('emp.time-tracking.attendance', ['type' => 'leave'] + ($month ? ['month' => $month] : [])) }}"><span class="status sick-leave">L</span> Leave</a>
                                        <a class="dropdown-item" href="{{ route('emp.time-tracking.attendance', ['type' => 'holiday'] + ($month ? ['month' => $month] : [])) }}"><span class="status holiday">H</span> Holiday</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 align-content-end px-1">
                            <div class="input-group input-group-outline mb-1">
                                <span class="right-input-group-text px-1"><i class="fas fa fa-search"></i></span>
                                <input placeholder="Search" type="text" id="mysearch" class="form-control right-group" />
                            </div>
                        </div>
                        <div class="col-md-2 px-0">
                            <button class="btn btn-success green-gradient text-xxs px-3 mb-0"><i class="fa fa-upload"></i> Export into PDF</button>
                        </div>
                        <div class="col-12">
                            <div class="text-bold text-success">
                                Month | {{ request()->has('month') && request()->query('month') != null ? \Carbon\Carbon::parse(request()->query('month'))->format('F') : \Carbon\Carbon::now()->format('F') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless" id="datatable-search">
                        <thead class="thead-light bg-lightgreen text-center">
                            <tr>
                                <th>Employee Name</th>
                                @for ($i = 1; $i <= $daysInMonth; $i++)
                                    <th>
                                        {{-- @if ($i == now()->day) class="text-decoration-underline text-success" @endif --}}
                                        <span>
                                            {{ $i }}
                                        </span>
                                    </th>
                                @endfor
                                <th>Payable Hours</th>
                                <th>Presents</th>
                                <th>Absents</th>
                                <th>Leaves</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($employees as $employee)
                                <tr>
                                    <td class="py-3 text-start align-middle">
                                        <span class="text-info fw-semibold" style="font-size: 14px;">
                                            {{ $employee->first_name ?? '' }}
                                        </span>
                                    </td>
                                    
                            
                                    @for ($day = 1; $day <= $daysInMonth; $day++)
                                        @php
                                            $dateFormatted = str_pad($day, 2, '0', STR_PAD_LEFT);
                                            $record = $attendanceData[$employee->id][$dateFormatted][0] ?? null;

                                            $selectedMonth = request()->query('month');
                                            $year = $selectedMonth ? \Carbon\Carbon::parse($selectedMonth)->format('Y') : now()->format('Y');
                                            $month = $selectedMonth ? \Carbon\Carbon::parse($selectedMonth)->format('m') : now()->format('m');

                                            // Check if this date is a weekend (Saturday or Sunday)
                                            $dateString = "{$year}-{$month}-{$dateFormatted}";
                                            $isWeekend = (date('N', strtotime($dateString))) >= 6;
                                        @endphp
                            
                                        <td class="text-center p-4">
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
                                                        'weekend' => 'info',
                                                        default => 'secondary',
                                                    };
                                                @endphp
                                                <span data-toggle="tooltip" data-placement="top" title="{{ $record->status == 'leave' ? ucfirst($record->leaveType->title ?? '') : ucfirst($record->status ?? '') }}" class="border border-{{ $class }} px-2 py-1 text-{{ $class }} text-xxs text-bold border-2 border-radius-sm">
                                                    {{ $symbol }}
                                                </span>
                                            @elseif($isWeekend)
                                                <span data-toggle="tooltip" data-placement="top" title="Weekend" class="border border-customInfo px-2 py-1 text-customInfo text-xxs text-bold border-2 border-radius-sm">
                                                    W
                                                </span>
                                            @else
                                                <span class="border border-light px-2 py-1 text-muted text-xxs text-bold border-2 border-radius-sm">
                                                    —
                                                </span>
                                            @endif
                                        </td>
                                    @endfor
                            
                                    @php
                                        $statuses = collect($attendanceData[$employee->id] ?? [])->flatten();
                            
                                        $presents = $statuses->where('status', 'present')->count();
                                        $absents = $statuses->where('status', 'absent')->count();
                                        $leaves = $statuses->where('status', 'leave')->count();
                                        $hours = $employee->companyDetails->per_day ?? 0 ;
                                    @endphp
                            
                                    <td>{{ $hours }}</td>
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
        padding: 6.5px 12px;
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
        // perPage: 0, 
        paginate: false,
        // labels: {info: "", },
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
@endsection
