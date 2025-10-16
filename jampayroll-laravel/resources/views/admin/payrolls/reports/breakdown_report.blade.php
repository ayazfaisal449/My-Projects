@extends('admin.layouts.app')
@section('page_heading', 'Payroll Management')
@section('content')
@include('admin.payrolls.tabs')
@section('links')
    <style>
        .nav-pills .nav-link {
            color: #333;
            background-color: transparent;
            border-bottom: 2px solid transparent;
        }
        .nav-pills .nav-link.active {
            color: #09C063;
            background-color: transparent;
            box-shadow: none;
            border-bottom: 3px solid #09C063;
            border-radius: 0%;
        }
        .customSize {
            font-size: 17px;
        }
        table td {
            font-size: 14px;
            padding-left: 23px !important;
        }
        .table_top_left_border {
            border-top-left-radius: 12px;
        }
        .table_top_right_border {
            border-top-right-radius: 12px;
        } 
        .table_bottom_left_border {
            border-bottom-left-radius: 12px;
        }
        .table_bottom_right_border {
            border-bottom-right-radius: 12px;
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
                                        href="#payroll_frequency" role="tab" aria-selected="true">
                                        Standard Reports
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link mb-0 px-0 py-1 " data-bs-toggle="tab" href="#tax_reports"
                                        role="tab" aria-selected="false">
                                        Tax Reports
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link mb-0 px-0 py-1 " data-bs-toggle="tab" href="#banking_reports"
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
                        <div class="tab-pane fade show active" id="payroll_frequency" role="tabpanel"
                            aria-labelledby="home-tab">
                            
                            <div class="row mt-3">
                                
                                <div class="col-8 text-start">
                                    <a href="{{url('/payroll/reports')}}" class="btn btn-sm btn-success  border-radius-md green-gradient  py-2">
                                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                        Back
                                    </a>
                                </div>
                                <div class="col-3 text-end">
                                    <div class="">
                                        <div class="input-group input-group-outline mb-3">
                                            <input placeholder="Select date range" type="text" name="city"
                                                class="form-control date-range-picker">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 px-0">
                                    <a href=""
                                        class="btn btn-sm btn-success  border-radius-md green-gradient  py-2">
                                        <i class="fa-solid fa-cloud-arrow-down"></i> Pdf
                                    </a>
                                </div>
                                <div class="col-12 text-center h5">
                                    Tax Breakdown
                                </div>
                                <div class="col-12 text-center text-success text-bold">
                                    1 March 2024 to 31 March 2024
                                </div>
                            </div>
                            <div class="row justify-content-center mt-1">
                                <div class="col-10 h6" style="padding-left: 0px;">
                                    PAY FREQUENCY: Biweekly
                                </div>
                                <div class="col-10 px-0">
                                    <hr class="bg-gray-600 mt-0" />
                                </div>
                                <div class="col-11 px-5 py-2">
                                    <h5 class="customSize">Net Pay</h5>
                                    <div class="card border-radius-md shadow-none mb-2 border rounded">
                                        <div class="row p-2 m-3 rounded bg-lightgreen justify-content-center">
                                            <div class="col-10 ">
                                                <span class="text-success">Checks</span>
                                            </div>
                                            <div class="col-2 text-end pb-1">
                                                <span class="text-success">242.22</span>
                                            </div>
                                            <div class="col-10 pb-1">
                                                <span class="text-success">Subtotal Net Pay</span>
                                            </div>
                                            <div class="col-2 text-end pb-1">
                                                <span class="text-success">242.22</span>
                                            </div>
                                            <div class="col-10 pb-1">
                                                <span class="text-success">Total Net Pay Liability (Net Cash)</span>
                                            </div>
                                            <div class="col-2 text-end pb-1">
                                                <span class="text-success">242.22</span>
                                            </div>
                                        </div>
                                    </div>
                                    <h5 class="customSize">Taxes</h5>
                                    <div class="card border-radius-md shadow-none mb-2 border rounded">
                                        <div class="row p-4 m-3 rounded bg-lightgreen justify-content-center">
                                            <div class="col-md-12">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Net Pay</th>
                                                            <th>EE Withheld</th>
                                                            <th>ER Contribution</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white">
                                                        <tr>
                                                            <td class="table_top_left_border">Income Tax (Paye)</td>
                                                            <td>$ 120</td>
                                                            <td>$ 120</td>
                                                            <td class="table_top_right_border">$ 120</td>
                                                        </tr>
                                                        <tr>
                                                            <td>NIS</td>
                                                            <td>$ 120</td>
                                                            <td>$ 120</td>
                                                            <td>$ 120</td>
                                                        </tr>
                                                        <tr>
                                                            <td>NHT</td>
                                                            <td>$ 120</td>
                                                            <td>$ 120</td>
                                                            <td>$ 120</td>
                                                        </tr>
                                                        <tr>
                                                            <td>EDU TAX</td>
                                                            <td>$ 120</td>
                                                            <td>$ 120</td>
                                                            <td>$ 120</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="table_bottom_left_border">PAYE (Income Taxes)</td>
                                                            <td>$ 120</td>
                                                            <td>$ 120</td>
                                                            <td class="table_bottom_right_border">$ 120</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-10">
                                                <hr class="bg-success border border-success ">
                                            </div>
                                            <div class="col-10">
                                                <div class="row">
                                                    <div class="col-md-12 d-flex justify-content-between">
                                                        <h6>Total Net Pay</h6>
                                                        <h6 class="text-success">4,371.64</h6>
                                                    </div>
                                                    <div class="col-mt-12 text-end">
                                                        <span style="font-style: italic;">20 Employee Transactions</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-10">
                                                <hr class="bg-success border border-success ">
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row p-2">
                                                    <div class="col-md-12 bg-white p-3 rounded">
                                                        <h6>Total Biweekly Pay Frequency</h6>
                                                        <div class="row">
                                                            <div class="col-md-6 text-start pb-1"><span class="text-dark">Total Direct Deposit (FSDD)</span></div>
                                                            <div class="col-md-6 text-end pb-1"><span class="text-success">$4,371.67</span></div>
                                                            <div class="col-md-6 text-start pb-1"><span class="text-dark">Total Taxes</span></div>
                                                            <div class="col-md-6 text-end pb-1"><span class="text-success">$4,371.67</span></div>
                                                            <div class="col-md-6 text-start pb-1"><span class="text-dark">Total Amount ADP Debited From Your Account(S)</span></div>
                                                            <div class="col-md-6 text-end pb-1"><span class="text-success">$4,371.67</span></div>
                                                            <div class="col-md-6 text-start pb-1"><span class="text-dark">Total Direct Deposit (FSDD)</span></div>
                                                            <div class="col-md-6 text-end pb-1"><span class="text-success">$4,371.67</span></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade show" id="banking_reports" role="tabpanel" aria-labelledby="home-tab">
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
                                <div class="col-4 my-2">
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
