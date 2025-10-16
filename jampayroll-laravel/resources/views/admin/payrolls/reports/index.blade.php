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
                    <div class="col-lg-6 col-sm-8">
                        <div class="nav-wrapper position-relative end-0">
                            <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link mb-0 px-0 py-1  active " data-bs-toggle="tab"
                                        href="#standard_reports" role="tab" aria-selected="true">
                                        Standard Reports
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link mb-0 px-0 py-1 " data-bs-toggle="tab" href="#tax-reports"
                                        role="tab" aria-selected="false">
                                        Tax Reports
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link mb-0 px-0 py-1 " data-bs-toggle="tab" href="#bank-reports"
                                        role="tab" aria-selected="false">
                                        Banking Reports
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-1">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="standard_reports" role="tabpanel"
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
                                    <a href="{{ url('/payroll/payroll_summary') }}" class="text-info">
                                        <div class="card shadow-none p-2 bg-lightgreen border-radius-md">

                                            <div class="row ">
                                                <div class="col-1">
                                                    <span><i class="fa-solid fa-clipboard-list fa-xl"></i></span>

                                                </div>
                                                <div class="col-11">
                                                    <span class="text-bold">Payroll Summary</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-4  text-info  my-2">
                                    <a href="{{ url('/payroll/payroll_cost') }}" class="text-info">
                                        <div class="card shadow-none p-2 bg-lightgreen border-radius-md">

                                            <div class="row ">
                                                <div class="col-1">
                                                    <span><i class="fa-solid fa-clipboard-list fa-xl"></i></span>

                                                </div>
                                                <div class="col-11">
                                                    <span class="text-bold">Monthly Payroll Cost</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-4  text-info  my-2">
                                    <a href="{{ url('/payroll/cash_report') }}" class="text-info">
                                        <div class="card shadow-none p-2 bg-lightgreen border-radius-md">

                                            <div class="row ">
                                                <div class="col-1">
                                                    <span><i class="fa-solid fa-clipboard-list fa-xl"></i></span>

                                                </div>
                                                <div class="col-11">
                                                    <span class="text-bold">Cash Requirements Report</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-4   text-info  my-2">
                                    <a href="{{ url('/payroll/salary_statment') }}" class="text-info">
                                        <div class="card shadow-none p-2 bg-lightgreen border-radius-md">

                                            <div class="row ">
                                                <div class="col-1">
                                                    <span><i class="fa-solid fa-clipboard-list fa-xl"></i></span>

                                                </div>
                                                <div class="col-11">
                                                    <span class="text-bold">Employee's Salary Statement</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-4   text-info  my-2">
                                    <a href="{{ url('/payroll/departmental_report') }}" class="text-info">
                                        <div class="card shadow-none p-2 bg-lightgreen border-radius-md">
                                            <div class="row ">
                                                <div class="col-1">
                                                    <span><i class="fa-solid fa-clipboard-list fa-xl"></i></span>

                                                </div>
                                                <div class="col-11">
                                                    <span class="text-bold">Department's Breakdown</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-4   text-info   my-2">

                                    <a href="{{ url('/payroll/employee_details') }}" class="text-info">
                                        <div class="card shadow-none p-2 bg-lightgreen border-radius-md">
                                            <div class="row ">
                                                <div class="col-1">
                                                    <span><i class="fa-solid fa-clipboard-list fa-xl"></i></span>

                                                </div>
                                                <div class="col-11">
                                                    <span class="text-bold">Payroll Details</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade " id="tax-reports" role="tabpanel"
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
                        <div class="tab-pane fade " id="bank-reports" role="tabpanel"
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
                        <div class="tab-pane fade " id="bank-reports" role="tabpanel"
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
                                    <a href="{{ url('/payroll/payroll_summary') }}" class="text-info">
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

@endsection
