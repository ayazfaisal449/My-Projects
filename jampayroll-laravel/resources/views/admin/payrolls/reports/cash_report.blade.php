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
<div class="container-fluid py-1 min-vh-75 ">

    <div class="row mt-2">
        <div class="col-12">
            <div class="card min-vh-70 border-bottom-end-radius-0 border-bottom-start-radius-0">
                <!-- Card header -->

                <div class="card-header pb-0 pt-2 px-1">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <!-- Navigation Tabs -->
                        <div class="col-lg-6 col-sm-8 d-flex align-items-center">
                            <div class="nav-wrapper position-relative end-0 w-100">
                                <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link mb-0 px-3 py-1 active" data-bs-toggle="tab"
                                            href="#payroll_frequency" role="tab" aria-selected="true">
                                            Standard Reports
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link mb-0 px-3 py-1" data-bs-toggle="tab" href="#shifts"
                                            role="tab" aria-selected="false">
                                            Tax Reports
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link mb-0 px-3 py-1" data-bs-toggle="tab" href="#shifts"
                                            role="tab" aria-selected="false">
                                            Banking Reports
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- Date Picker and PDF Button -->
                        <div class="d-flex align-items-center">
                            <div class="me-2">
                                <div class="input-group input-group-outline">
                                    <input placeholder="Select date range" type="text" name="city"
                                        class="form-control date-range-picker">
                                </div>
                            </div>
                            <a href="#" class="btn btn-sm btn-success border-radius-md green-gradient py-2 mt-2">
                                <i class="fa-solid fa-cloud-arrow-down"></i> PDF
                            </a>
                        </div>
                    </div>

                </div>
                <div class="card-body pt-1">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="payroll_frequency" role="tabpanel" aria-labelledby="home-tab">
                            <div class="row mt-3">
                                <div class="col-8 text-start">
                                    <a href="{{url('/payroll/reports')}}" class="btn btn-sm btn-success  border-radius-md green-gradient  py-2">
                                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                        Back
                                    </a>
                                </div>
                                @include('admin.payrolls.reports.partials.reports_header')
                                <div class="col-12 text-center h5">
                                    Cash Requirements Report
                                </div>
                                <div class="col-12 text-center text-success text-bold">
                                    1 March 2024 to 31 March 2024
                                </div>


                            </div>
                            <div class="row justify-content-center mt-1">
                                <div class="col-5 h6">
                                    Total Cash Required
                                </div>
                                <div class="col-5 h6 text-center">
                                    $5,699.34
                                </div>
                                <div class="col-10 px-0">
                                    <hr class="bg-gray-600 mt-0" />
                                </div>
                                <div class="col-11 px-5 py-2">
                                    <div class="card bg-lightgreen border-radius-md shadow-none mb-2">
                                        <div class="row p-2 py-3">
                                            <div class="col-8 ">Debit For Checks (Net Pay)</div>
                                            <div class="col-2  text-center  text-bold text-success">$ 124,903</div>
                                        </div>
                                    </div>
                                    <div class="card bg-lightgreen border-radius-md shadow-none mb-2">
                                        <div class="row p-2 py-3">
                                            <div class="col-8 ">Debit For FSDD (Full Service Direct Deposit)</div>
                                            <div class="col-2  text-center  text-bold text-success">$ 4,371.67</div>
                                        </div>
                                    </div>
                                    <div class="card bg-lightgreen border-radius-md shadow-none mb-2">
                                        <div class="row p-2 py-3">
                                            <div class="col-8 ">Debit For Taxes</div>
                                            <div class="col-2  text-center  text-bold text-success">$ 4,371.67</div>
                                        </div>
                                    </div>
                                    <div class="card bg-lightgreen border-radius-md shadow-none mb-2">
                                        <div class="row p-2 py-3">
                                            <div class="col-8 ">Total Cash Required For Investors Savings Bank, Routing/Transit No. (ABA) 221272031, Bank Account No. XXXXX0094</div>
                                            <div class="col-2  text-center  text-bold text-success">$ 5,699.34</div>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @include('admin.payrolls.reports.partials.footer')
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
