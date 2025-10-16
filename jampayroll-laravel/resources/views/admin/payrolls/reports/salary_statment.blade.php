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

        table th, table td {
            padding: 10px; 
            vertical-align: middle;
        }

        table th, table td {
            text-align: left;
        }

        table td i {
            vertical-align: middle;
        }

        table td {
            padding-left: 25px !important;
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
                                    Employee's Salary Statement
                                </div>
                                <div class="col-12 text-center text-success text-bold">
                                    2024
                                </div>
                                

                            </div>
                            
                        </div>
                    </div>

                </div>
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead class="bg-lightgreen">
                            <tr>
                                <th>EMPLOYEE ID</th>
                                <th>EMPLOYEE NAME</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>EMP-01</td>
                                <td>Emily James</td>
                                <td>
                                    <a href="{{url('/payroll/salary_statment/view')}}">
                                        <i class="fa fa-eye text-info"></i>
                                    </a>
                                    <a href="" class="text-success">
                                        <i class="fa-solid fa-cloud-arrow-down"></i>
                                    </a>
                                </td>
                               
                            </tr>
                            <tr>
                                <td>EMP-01</td>
                                <td>Emily James</td>
                                <td>
                                    <a href="{{url('/payroll/salary_statment/view')}}">
                                        <i class="fa fa-eye text-info"></i>
                                    </a>
                                    <a href="" class="text-success">
                                        <i class="fa-solid fa-cloud-arrow-down"></i>
                                    </a>
                                </td>
                               
                            </tr>
                            <tr>
                                <td>EMP-01</td>
                                <td>Emily James</td>
                                <td>
                                    <a href="{{url('/payroll/salary_statment/view')}}">
                                        <i class="fa fa-eye text-info"></i>
                                    </a>
                                    <a href="" class="text-success">
                                        <i class="fa-solid fa-cloud-arrow-down"></i>
                                    </a>
                                </td>
                               
                            </tr>
                            <tr>
                                <td>EMP-01</td>
                                <td>Emily James</td>
                                <td>
                                    <a href="{{url('/payroll/salary_statment/view')}}">
                                        <i class="fa fa-eye text-info"></i>
                                    </a>
                                    <a href="" class="text-success">
                                        <i class="fa-solid fa-cloud-arrow-down"></i>
                                    </a>
                                </td>
                               
                            </tr>
                            <tr>
                                <td>EMP-01</td>
                                <td>Emily James</td>
                                <td>
                                    <a href="{{url('/payroll/salary_statment/view')}}">
                                        <i class="fa fa-eye text-info"></i>
                                    </a>
                                    <a href="" class="text-success">
                                        <i class="fa-solid fa-cloud-arrow-down"></i>
                                    </a>
                                </td>
                               
                            </tr>
                           
                            
                        </tbody>
                    </table>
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
