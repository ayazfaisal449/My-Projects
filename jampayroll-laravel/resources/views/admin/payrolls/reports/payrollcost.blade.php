@extends('admin.layouts.app')
@section('page_heading', 'Payroll Management')
@section('content')
    @include('admin.payrolls.tabs')
@section('links')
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
            color: #09C063;
            /* Active tab color */
            background-color: transparent;
            box-shadow: none;
            /* Remove background color */
            border-bottom: 3px solid #09C063;
            border-radius: 0%;
            /* Green underline for active tab */
        }
    </style>
@endsection
<div class="container-fluid py-1 min-vh-75">

    <div class="row mt-2">
        <div class="col-12">
            <div class="card min-vh-70">
                <!-- Card header -->
                <div class="card-header pb-0 pt-2 px-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="col-lg-6 col-sm-8">
                            <div class="nav-wrapper position-relative end-0">
                                <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link mb-0 px-0 py-1 active" data-bs-toggle="tab"
                                            href="#payroll_frequency" role="tab" aria-selected="true">
                                            Standard Reports
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#shifts"
                                            role="tab" aria-selected="false">
                                            Tax Reports
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#shifts"
                                            role="tab" aria-selected="false">
                                            Banking Reports
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-center gap-1">
                            <div class="col-lg-8 col-sm-6">
                                <div class="input-group input-group-outline me-2">
                                    <input placeholder="Select date range" type="text" name="city" class="form-control date-range-picker">
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-8 mt-2">
                                <a href="" class="btn border-radius-md py-1 px-2" style="font-size: 12px; background-color: blue; color: white;">
                                    <i class="fa-solid fa-print"></i> Print
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- <div class="card-header pb-0 pt-2 px-1">
                    <div class="col-lg-6 col-sm-8">
                        <div class="nav-wrapper position-relative end-0">
                            <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link mb-0 px-0 py-1  active " data-bs-toggle="tab"
                                        href="#payroll_frequency" role="tab" aria-selected="true">
                                        Standard Reports
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link mb-0 px-0 py-1 " data-bs-toggle="tab" href="#shifts"
                                        role="tab" aria-selected="false">
                                        Tax Reports
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link mb-0 px-0 py-1 " data-bs-toggle="tab" href="#shifts"
                                        role="tab" aria-selected="false">
                                        Banking Reports
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div> --}}
                <div class="card-body pt-1">

                    <div class="tab-content" id="myTabContent">

                        <div class="tab-pane fade show active" id="payroll_frequency" role="tabpanel" aria-labelledby="home-tab">

                            <div class="col-8 text-start mt-4">
                                <a href="{{url('/payroll/reports')}}" class="btn btn-sm btn-success  border-radius-md green-gradient  py-2">
                                    <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                    Back
                                </a>
                            </div>

                            @include('admin.payrolls.reports.partials.reports_header')

                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead class="bg-lightgreen">
                            <tr>
                                <th>Month</th>
                                <th class="text-end">Employees</th>
                                <th class="text-end">Taxes</th>
                                <th class="text-end">Deduction</th>
                                <th class="text-end">Gross Income</th>
                                <th class="text-end">TOTAL PAYROLL COST</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>January</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>February</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>March</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>April</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>May</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>June</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>July</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>August</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>September</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>October</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>November</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                            <tr>
                                <td>December</td>
                                <td class="text-end">98</td>
                                <td class="text-end">$140.00</td>
                                <td class="text-end">$90.00</td>
                                <td class="text-end">$124,903.00</td>
                                <td class="text-end">$124,903.00</td>
                            </tr>
                        </tbody>
                        <tfoot class="border-0">
                            <tr>
                                <td class="text-bold" colspan="2"><strong>Total Amount</strong></td>
                                <td class="text-bold text-success text-end">$1,680.00</td>
                                <td class="text-bold text-success text-end">$1,080.00</td>
                                <td class="text-bold text-success text-end">$1,498,836.00</td>
                                <td class="text-bold text-success text-end">$1,498,836.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @include('admin.payrolls.reports.partials.footer')
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<!-- Include CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Include JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr(".date-range-picker", {
            mode: "range",
            dateFormat: "Y-m-d", // Customize the format as needed
            showMonths: 2, // Display two months side by side
        });
    });
</script>

@endsection
