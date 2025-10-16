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
            <div class="card min-vh-70 border-bottom-end-radius-0 border-bottom-start-radius-0">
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
                                @include("admin.payrolls.reports.partials.reports_header")
                                <div class="col-12 text-center h5">
                                    Department Breakdown
                                </div>
                                <div class="col-12 text-center text-success text-bold">
                                    1 March 2024 to 31 March 2024
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3 justify-content-center">
                    <div class="col-12">


                            <h5 class="text-dark px-5">
                                PAY FREQUENCY: &nbsp;&nbsp;&nbsp;  Biweekly
                            </h5>
                            <h6 class="text-dark px-5">
                                DEPARTMENT:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   001 - AIDES
                            </h6>
                            <div class="row px-6">
                                <hr class="bg-gray-600">
                            </div>
                            <div class="row px-3">
                                <div class="table-responsive ">
                                    <table class="table table-borderless">
                                        <thead class="bg-lightgreen border-radius-xl">
                                            <tr>
                                                <th>Check Date</th>
                                                <th>Name</th>
                                                <th>Hours</th>
                                                <th>Total Paid</th>
                                                <th>Tax Withheld</th>
                                                <th>Deductions</th>
                                                <th>Net Pay</th>
                                                <th>Check No</th>
                                                <th>Employer Liability</th>
                                                <th>Total Expense</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td colspan="10">
                                                    <hr class="bg-success">
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot class="border-0">
                                            <tr>
                                                <td class="text-bold" colspan="3">Department Totals: 001-AIDES</td>
                                                <td class="text-success text-bold">$4.173.75</td>
                                                <td class="text-success text-bold">$4.173.75</td>
                                                <td class="text-success text-bold">$515.18</td>
                                                <td class="text-success text-bold" colspan="2">$3,518.21</td>
                                                <td class="text-success text-bold" >$3,518.21</td>
                                                <td class="text-success text-bold" >$4,545.28</td>

                                            </tr>
                                            <tr>
                                                <td class="text-bold" colspan="3">Department Totals: 001-AIDES</td>
                                                <td class="text-success text-bold" colspan="7">$4.173.75</td>

                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>


                    </div>

                    <div class="col-10">
                        <hr class="border border-success bg-success border-1">
                    </div>
                    <div class="col-12  my-3 px-4">
                        <div class="card border px-5 shadow-none">
                            <div class="card-header">

                                <div class="row my-2">
                                    <div class="col-2 text-bold">
                                        DEPARTMENT:
                                    </div>
                                    <div class="col-3 text-bold">
                                        AIDES NUTRITION -002
                                    </div>
                                </div>
                            </div>
                            <div class="row px-3 ">
                                <div class="table-responsive ">
                                    <table class="table table-borderless">
                                        <thead class="bg-lightgreen border-radius-xl">
                                            <tr>
                                                <th>Check Date</th>
                                                <th>Name</th>
                                                <th>Hours</th>
                                                <th>Total Paid</th>
                                                <th>Tax Withheld</th>
                                                <th>Deductions</th>
                                                <th>Net Pay</th>
                                                <th>Check No</th>
                                                <th>Employer Liability</th>
                                                <th>Total Expense</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">01/14/2022</td>
                                                <td class="text-center">Adams. Lois K</td>
                                                <td class="text-center">5.00</td>
                                                <td class="text-center">75.00</td>
                                                <td class="text-center">6.28</td>
                                                <td class="text-center">0.00</td>
                                                <td class="text-center">68.72</td>
                                                <td class="text-center">CK</td>
                                                <td class="text-center">81.75</td>
                                                <td class="text-center">81.75</td>
                                            </tr>
                                            <tr>
                                                <td colspan="10">
                                                    <hr class="bg-success">
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot class="border-0">
                                            <tr>
                                                <td class="text-bold" colspan="3">Department Totals: 001-AIDES</td>
                                                <td class="text-success text-bold">$4.173.75</td>
                                                <td class="text-success text-bold">$4.173.75</td>
                                                <td class="text-success text-bold">$515.18</td>
                                                <td class="text-success text-bold" colspan="2">$3,518.21</td>
                                                <td class="text-success text-bold" >$3,518.21</td>
                                                <td class="text-success text-bold" >$4,545.28</td>

                                            </tr>
                                            <tr>
                                                <td class="text-bold" colspan="3">Department Totals: 001-AIDES</td>
                                                <td class="text-success text-bold" colspan="7">$4.173.75</td>

                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-10">
                        <hr class="border border-success bg-success border-1">
                    </div>
                    <div class="col-12  my-3 px-4">
                        <div class="card border px-5 shadow-none">

                            <div class="row px-3 ">
                                <div class="table-responsive ">
                                    <table class="table table-borderless">


                                        <tbody class="border-0">
                                            <tr>
                                                <td class="text-bold" colspan="3">Pay Frequency Totals: Biweekly</td>
                                                <td class="text-success text-bold">$4.173.75</td>
                                                <td class="text-success text-bold">$4.173.75</td>
                                                <td class="text-success text-bold">$515.18</td>
                                                <td class="text-success text-bold" colspan="2">$3,518.21</td>
                                                <td class="text-success text-bold" >$3,518.21</td>
                                                <td class="text-success text-bold" >$4,545.28</td>

                                            </tr>
                                            <tr>
                                                <td class="text-bold" colspan="3">Total Net Pays For Biweekly Frequency:</td>
                                                <td class="text-success text-bold" colspan="7">$20</td>

                                            </tr>
                                            <tr>
                                                <td class="text-bold" colspan="3">Company Totals:</td>
                                                <td class="text-success text-bold">$4.173.75</td>
                                                <td class="text-success text-bold">$4.173.75</td>
                                                <td class="text-success text-bold">$515.18</td>
                                                <td class="text-success text-bold" colspan="2">$3,518.21</td>
                                                <td class="text-success text-bold" >$3,518.21</td>
                                                <td class="text-success text-bold" >$4,545.28</td>

                                            </tr>
                                            <tr>
                                                <td class="text-bold" colspan="3">Total Net Pays For Company:</td>
                                                <td class="text-success text-bold" colspan="7">$20</td>

                                            </tr>
                                        </tbody>
                                    </table>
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
