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

    <div class="row">
        <div class="col-12">
            <div class="card min-vh-70">
                <!-- Card header -->
                <div class="card-header pb-0 pt-2 px-1">
                    <div class="row align-items-center">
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
                                        <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#tax_reports"
                                            role="tab" aria-selected="false">
                                            Tax Reports
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#banking_reports"
                                            role="tab" aria-selected="false">
                                            Banking Reports
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-4 d-flex justify-content-end align-items-center">
                            <div class="me-2">
                                <div class="input-group input-group-outline">
                                    <input placeholder="Select date range" type="text" name="city"
                                        class="form-control date-range-picker">
                                </div>
                            </div>
                            <a href="" class="btn btn-sm btn-success border-radius-md green-gradient py-2 mt-3">
                                <i class="fa-solid fa-cloud-arrow-down"></i> Pdf
                            </a>
                        </div>

                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="payroll_frequency" role="tabpanel"
                            aria-labelledby="home-tab">
                            <div class="row">
                                <div class="col-8 text-start">
                                    <a href="{{url('/payroll/reports')}}" class="btn btn-sm btn-success  border-radius-md green-gradient  py-2">
                                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                        Back
                                    </a>
                                </div>
                                @include('admin.payrolls.reports.partials.reports_header')

                                <div class="col-12 text-center h5">
                                    Payroll Summary
                                </div>
                                <div class="col-12 text-center text-success text-bold">
                                    1 March 2024 to 31 March 2024
                                </div>

                            </div>
                            <div class="row justify-content-center mt-1">
                                <div class="col-5 h6">
                                    Pay Components
                                </div>
                                <div class="col-5 h6 text-center">
                                    Amount
                                </div>
                                <div class="col-10 px-0">
                                    <hr class="bg-gray-600 mt-0" />
                                </div>
                                <div class="col-11 px-5 py-2">
                                    <div class="card bg-lightgreen border-radius-md shadow-none mb-2">
                                        <div class="row p-2">
                                            <div class="col-8 ">Employee's Net Pay</div>
                                            <div class="col-2  text-center ">$ 124,903</div>
                                            <div class="col-6"></div>
                                            <div class="col-4">
                                                <hr class="bg-success border border-success ">
                                            </div>
                                            <div class="col-6"></div>
                                            <div class="col-2 text-bold text-success text-center">Total Gross Pay</div>
                                            <div class="col-2 text-bold text-success text-center">$ 124,903</div>

                                        </div>
                                    </div>

                                    <div class="card bg-lightgreen border-radius-md shadow-none mb-2">
                                        <div class="row p-2">
                                            <div class="col-8 ">Deductions</div>
                                            <div class="col-2  text-center "></div>
                                            <div class="col-8 ">Medical</div>
                                            <div class="col-2  text-center ">$ 120</div>
                                            <div class="col-8 ">Food</div>
                                            <div class="col-2  text-center ">$ 100</div>
                                            <div class="col-6"></div>
                                            <div class="col-4">
                                                <hr class="bg-success border border-success ">
                                            </div>
                                            <div class="col-6"></div>
                                            <div class="col-2 text-bold text-success text-center">Total Allowances</div>
                                            <div class="col-2 text-bold text-success text-center">$ 220</div>

                                        </div>
                                    </div>
                                    <div class="card bg-lightgreen border-radius-md shadow-none mb-2">
                                        <div class="row p-2">
                                            <div class="col-8 text-bold ">Taxes</div>
                                            <div class="col-2  text-center "></div>
                                            <div class="col-8 ">Income Tax</div>
                                            <div class="col-2  text-center ">$ 10</div>
                                            <div class="col-8 ">SSS</div>
                                            <div class="col-2  text-center ">$ 20</div>
                                            <div class="col-8 ">Pag-IBIG Fund</div>
                                            <div class="col-2  text-center ">$ 30</div>
                                            <div class="col-8 ">PhilHealth</div>
                                            <div class="col-2  text-center ">$ 40</div>
                                            <div class="col-6"></div>
                                            <div class="col-4">
                                                <hr class="bg-success border border-success ">
                                            </div>
                                            <div class="col-6"></div>
                                            <div class="col-2 text-bold text-success text-center">Total Deductions</div>
                                            <div class="col-2 text-bold text-success text-center">$ 100</div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            @include('admin.payrolls.reports.partials.footer')
                        </div>
                        <div class="tab-pane fade show" id="tax_reports" role="tabpanel"
                            aria-labelledby="home-tab">
                            <div class="row">
                                <div class="col-9"></div>
                                <div class="col-3 text-end">
                                    <div class="">
                                        <div class="input-group input-group-outline mb-3">
                                            <span class="right-input-group-text px-3"><i
                                                    class="fas fa fa-search"></i></span>
                                            <input placeholder="Search reports by name" type="text" name="city"
                                                class="form-control right-group">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4     my-2">
                                    <a href="{{ url('/payroll/breakdown_report') }}" class="text-info">
                                        <div class="card shadow-none p-2 bg-lightgreen border-radius-md">

                                            <div class="row ">
                                                <div class="col-1">
                                                    <span><i class="fa-solid fa-clipboard-list fa-xl"></i></span>

                                                </div>
                                                <div class="col-11">
                                                    <span class="text-bold">Tax Breakdown Report</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-4  text-info  my-2">
                                    <a href="{{ url('/payroll/tax_s01') }}" class="text-info">
                                        <div class="card shadow-none p-2 bg-lightgreen border-radius-md">

                                            <div class="row ">
                                                <div class="col-1">
                                                    <span><i class="fa-solid fa-clipboard-list fa-xl"></i></span>

                                                </div>
                                                <div class="col-11">
                                                    <span class="text-bold">S01</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                            </div>
                        </div>
                        <div class="tab-pane fade show" id="banking_reports" role="tabpanel"
                        aria-labelledby="home-tab">
                        <div class="row">
                            <div class="col-9"></div>
                            <div class="col-3 text-end">
                                <div class="">
                                    <div class="input-group input-group-outline mb-3">
                                        <span class="right-input-group-text px-3"><i
                                                class="fas fa fa-search"></i></span>
                                        <input placeholder="Search reports by name" type="text" name="city"
                                            class="form-control right-group">
                                    </div>
                                </div>
                            </div>
                            <div class="col-4     my-2">
                                <a href="{{ url('/payroll/bank_report') }}" class="text-info">
                                    <div class="card shadow-none p-2 bg-lightgreen border-radius-md">

                                        <div class="row ">
                                            <div class="col-1">
                                                <span><i class="fa-solid fa-clipboard-list fa-xl"></i></span>

                                            </div>
                                            <div class="col-11">
                                                <span class="text-bold">Bank Reports</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    </div>

                </div>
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
