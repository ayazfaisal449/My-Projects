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
        
        table td {
            text-align: center;
        }

        .top_left_radius {
            border-top-left-radius: 12px !important;
        }
        .top_right_radius {
            border-top-right-radius: 12px !important;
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
                                            <input placeholder="Select date range" type="text" name="city" class="form-control date-range-picker">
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
                                    Bank Reports
                                </div>
                                <div class="col-12 text-center text-success text-bold">
                                    2024
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row px-4">
                    <h6 class="my-4">
                        First Global Bank (FGB)
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead class="bg-lightgreen">
                                <tr>
                                    <th class="top_left_radius">Date</th>
                                    <th>Branch Transit</th>
                                    <th>Debiting Account</th>
                                    <th>Currency of Debiting Account</th>
                                    <th>Transfer Amount</th>
                                    <th>Currency of Transfer Account</th>
                                    <th>Internal Transfer Code</th>
                                    <th>Beneficiary Account</th>
                                    <th>Beneficiary Name</th>
                                    <th class="top_right_radius">ACH Transit Code</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                   
                                </tr>
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                   
                                </tr>
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                </tr>      
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                </tr>      
                            </tbody>
                        </table>
                    </div>
                    <h6 class="my-4">
                        First Global Bank (FGB)
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead class="bg-lightgreen">
                                <tr>
                                    <th class="top_left_radius">Date</th>
                                    <th>Branch Transit</th>
                                    <th>Debiting Account</th>
                                    <th>Currency of Debiting Account</th>
                                    <th>Transfer Amount</th>
                                    <th>Currency of Transfer Account</th>
                                    <th>Internal Transfer Code</th>
                                    <th>Beneficiary Account</th>
                                    <th>Beneficiary Name</th>
                                    <th class="top_right_radius">ACH Transit Code</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                </tr>
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                </tr>
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                </tr>      
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                </tr>      
                            </tbody>
                        </table>
                    </div>
                    <h6 class="my-4">
                        First Global Bank (FGB)
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead class="bg-lightgreen">
                                <tr>
                                    <th class="top_left_radius">Date</th>
                                    <th>Branch Transit</th>
                                    <th>Debiting Account</th>
                                    <th>Currency of Debiting Account</th>
                                    <th>Transfer Amount</th>
                                    <th>Currency of Transfer Account</th>
                                    <th>Internal Transfer Code</th>
                                    <th>Beneficiary Account</th>
                                    <th>Beneficiary Name</th>
                                    <th class="top_right_radius">ACH Transit Code</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                </tr>
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                </tr>
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                </tr>      
                                <tr>
                                    <td>2024/03/27</td>
                                    <td>084</td>
                                    <td>
                                        990848764650
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        92817.50
                                    </td>
                                    <td>
                                        JMD
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        501950020746325
                                    </td>
                                    <td>
                                        50195002
                                    </td>
                                </tr>      
                            </tbody>
                        </table>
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
            dateFormat: "Y-m-d",
            showMonths: 2, 
        });
    });
</script>

@endsection
