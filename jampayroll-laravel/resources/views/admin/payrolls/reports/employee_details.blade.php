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

        .table-body {
            width: 90% !important;
            margin: 0 auto;
            /* Center the tbody within the table */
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
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-sm-8">
                            <div class="nav-wrapper position-relative end-0">
                                <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link mb-0 px-2 py-1 active" data-bs-toggle="tab" href="#payroll_frequency" role="tab" aria-selected="true">
                                            Standard Reports
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link mb-0 px-2 py-1" data-bs-toggle="tab" href="#shifts" role="tab" aria-selected="false">
                                            Tax Reports
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link mb-0 px-2 py-1" data-bs-toggle="tab" href="#shifts" role="tab" aria-selected="false">
                                            Banking Reports
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-4 d-flex justify-content-end align-items-center">
                            <div class="me-2">
                                <div class="input-group input-group-outline">
                                    <input placeholder="Select date range" type="text" name="city" class="form-control date-range-picker">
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
                                @include('admin.payrolls.reports.partials.reports_header')

                                <div class="col-12 text-center h5">
                                    Employee Details
                                </div>
                                <div class="col-12 text-center text-success text-bold">
                                    1 March 2024 to 31 March 2024
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="row px-5">

                                <div class="col-3">
                                    <h5>
                                        PAY FREQUENCY:
                                    </h5>
                                </div>
                                <div class="col-3">
                                    <h6>
                                        Biweekly
                                    </h6>
                                </div>

                            </div>
                            <div class="row px-5 mb-2">

                                <div class="col-3">
                                    <h6>
                                        DEPARTMENT:
                                    </h6>
                                </div>
                                <div class="col-3">
                                    <h6>
                                        001 - AIDES
                                    </h6>
                                </div>

                            </div>
                            <h5 class="text-dark px-5">
                                Employee: John Doe
                            </h5>
                            <div class="row my-2 px-5">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="card shadow-none bg-lightgreen px-4">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Pay Types</th>
                                                            <th>Hours</th>
                                                            <th>Rate</th>
                                                            <th>Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table-body bg-white px-3">
                                                        <tr class="">
                                                            <td class="">
                                                                Regular (Gross Pay)
                                                            </td>
                                                            <td class="">
                                                                132.00
                                                            </td>
                                                            <td class="">
                                                                19.5000
                                                            </td>
                                                            <td class="">
                                                                2,577.90
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="">
                                                                Overtime
                                                            </td>
                                                            <td class="">
                                                                132.00
                                                            </td>
                                                            <td class="">
                                                                19.5000
                                                            </td>
                                                            <td class="">
                                                                2,577.90
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="">
                                                                Holiday
                                                            </td>
                                                            <td class="">
                                                                132.00
                                                            </td>
                                                            <td class="">
                                                                19.5000
                                                            </td>
                                                            <td class="">
                                                                2,577.90
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="">
                                                                Bonus
                                                            </td>
                                                            <td class="">
                                                                132.00
                                                            </td>
                                                            <td class="">
                                                                19.5000
                                                            </td>
                                                            <td class="">
                                                                2,577.90
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot class="bg-lightgreen border-top-0 border-bottom-1">
                                                        <tr>
                                                            <th></th>
                                                            <th class="text-success">142.20</th>
                                                            <th></th>
                                                            <th class="text-success">142.20</th>

                                                        </tr>
                                                        <tr>
                                                            <th class="px-6 border-0" colspan="4">
                                                                <hr class="bg-success">
                                                            </th>

                                                        </tr>
                                                    </tfoot>

                                                </table>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table">

                                                    <tbody class="table-body bg-white px-3">
                                                        <tr class="">
                                                            <td class="">
                                                                Tax
                                                            </td>
                                                            <td class="text-success text-center">
                                                                132.00
                                                            </td>

                                                        </tr>
                                                        <tr class="">
                                                            <td class="">
                                                                Deduction
                                                            </td>
                                                            <td class="text-success text-center">
                                                                132.00
                                                            </td>

                                                        </tr>


                                                    </tbody>
                                                    <tfoot class="border-0">
                                                        <tr class="">
                                                            <td class="px-5 border-0" colspan="2">
                                                                <hr class="bg-success">
                                                            </td>


                                                        </tr>
                                                    </tfoot>


                                                </table>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table">

                                                    <tbody class="">
                                                        <tr class="">
                                                            <td class="">
                                                                Total Net Pay
                                                            </td>
                                                            <td class="text-success text-center">
                                                                132.00
                                                            </td>

                                                        </tr>



                                                    </tbody>
                                                    <tfoot class="border-0">
                                                        <tr class="">
                                                            <td class="px-5 border-0" colspan="2">
                                                                <hr class="bg-success">
                                                            </td>


                                                        </tr>
                                                    </tfoot>


                                                </table>
                                            </div>
                                            <div class="row">
                                                <div class="col-12">
                                                    Check Date: 04/11/2024 / Direct Deposit / Checking / Account No: XXXXXX5408 $1,030.07
                                                </div>
                                                <div class="col-12">
                                                    Check Date: 04/11/2024 / Direct Deposit / Checking / Account No: XXXXXX5408 $1,030.07
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h5 class="text-dark px-5">
                                Employee: Henry Wotton
                            </h5>
                            <div class="row my-2 px-5">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="card shadow-none bg-lightgreen px-4">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Pay Types</th>
                                                            <th>Hours</th>
                                                            <th>Rate</th>
                                                            <th>Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table-body bg-white px-3">
                                                        <tr class="">
                                                            <td class="">
                                                                Regular (Gross Pay)
                                                            </td>
                                                            <td class="">
                                                                132.00
                                                            </td>
                                                            <td class="">
                                                                19.5000
                                                            </td>
                                                            <td class="">
                                                                2,577.90
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="">
                                                                Overtime
                                                            </td>
                                                            <td class="">
                                                                132.00
                                                            </td>
                                                            <td class="">
                                                                19.5000
                                                            </td>
                                                            <td class="">
                                                                2,577.90
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="">
                                                                Holiday
                                                            </td>
                                                            <td class="">
                                                                132.00
                                                            </td>
                                                            <td class="">
                                                                19.5000
                                                            </td>
                                                            <td class="">
                                                                2,577.90
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="">
                                                                Bonus
                                                            </td>
                                                            <td class="">
                                                                132.00
                                                            </td>
                                                            <td class="">
                                                                19.5000
                                                            </td>
                                                            <td class="">
                                                                2,577.90
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot class="bg-lightgreen border-top-0 border-bottom-1">
                                                        <tr>
                                                            <th></th>
                                                            <th class="text-success">142.20</th>
                                                            <th></th>
                                                            <th class="text-success">142.20</th>

                                                        </tr>
                                                        <tr>
                                                            <th class="px-6 border-0" colspan="4">
                                                                <hr class="bg-success">
                                                            </th>

                                                        </tr>
                                                    </tfoot>

                                                </table>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table">

                                                    <tbody class="table-body bg-white px-3">
                                                        <tr class="">
                                                            <td class="">
                                                                Tax
                                                            </td>
                                                            <td class="text-success text-center">
                                                                132.00
                                                            </td>

                                                        </tr>
                                                        <tr class="">
                                                            <td class="">
                                                                Deduction
                                                            </td>
                                                            <td class="text-success text-center">
                                                                132.00
                                                            </td>

                                                        </tr>


                                                    </tbody>
                                                    <tfoot class="border-0">
                                                        <tr class="">
                                                            <td class="px-5 border-0" colspan="2">
                                                                <hr class="bg-success">
                                                            </td>


                                                        </tr>
                                                    </tfoot>


                                                </table>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table">

                                                    <tbody class="">
                                                        <tr class="">
                                                            <td class="">
                                                                Total Net Pay
                                                            </td>
                                                            <td class="text-success text-center">
                                                                132.00
                                                            </td>

                                                        </tr>



                                                    </tbody>
                                                    <tfoot class="border-0">
                                                        <tr class="">
                                                            <td class="px-5 border-0" colspan="2">
                                                                <hr class="bg-success">
                                                            </td>


                                                        </tr>
                                                    </tfoot>


                                                </table>
                                            </div>
                                            <div class="row">
                                                <div class="col-12">
                                                    Check Date: 04/11/2024 / Direct Deposit / Checking / Account No: XXXXXX5408 $1,030.07
                                                </div>
                                                <div class="col-12">
                                                    Check Date: 04/11/2024 / Direct Deposit / Checking / Account No: XXXXXX5408 $1,030.07
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                @include('admin.payrolls.reports.partials.footer')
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
