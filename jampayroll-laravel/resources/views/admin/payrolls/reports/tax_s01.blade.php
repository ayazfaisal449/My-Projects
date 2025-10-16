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
        .table tbody td {
            padding: 5px; 
            text-align: center; 
        }
        .table thead {
            padding: 5px; 
            text-align: center; 
            justify-content: center;
            line-height: 14px;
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
                                    S01
                                </div>
                                <div class="col-12 text-center text-success text-bold">
                                    2024
                                </div>
                                

                            </div>
                            
                        </div>
                    </div>

                </div>
                <div class="table-responsive">
                    <table class="table table-borderless p-0">
                        <thead class="bg-lightgreen">
                            <tr>
                                <th>Name</th>
                                <th>Employee TRN</th>
                                <th>Employee NIS</th>
                                <th>Gross Emoluments<br/>(Cash)</th>
                                <th>Gross Emoluments<br/>(Kind)</th>
                                <th>Super- Annuation</th>
                                <th>No Of Weekly<br/>NIS & NHT</th>
                                <th>NIS</th>
                                <th>NIT</th>
                                <th>Education Tax</th> <!-- New column -->
                                <th>Pay Income Tax</th> <!-- New column -->
                                <th>Heart Contribution</th> <!-- New column -->
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>NIT</td>
                                <td>263000020</td>
                                <td> M832396 </td>
                                <td>100000</td>
                                <td>100,000.00</td>
                                <td></td>
                                <td>5</td>
                                <td>6000</td>
                                <td>5000</td>
                                <td>$134.44</td> <!-- Education Tax -->
                                <td></td> <!-- Pay Income Tax -->
                                <td>2861.53</td> <!-- Heart Contribution -->
                            </tr>
                            <tr>
                                <td>NIT</td>
                                <td>263000020</td>
                                <td>M832396</td>
                                <td>100000</td>
                                <td>100,000.00</td>
                                <td></td>
                                <td>5</td>
                                <td>6000</td>
                                <td>5000</td>
                                <td>$155.43</td> <!-- Education Tax -->
                                <td></td> <!-- Pay Income Tax -->
                                <td>2861.53</td> <!-- Heart Contribution -->
                            </tr>
                            <tr>
                                <td>NIT</td>
                                <td>263000020</td>
                                <td>M832396</td>
                                <td>100000</td>
                                <td>100,000.00</td>
                                <td></td>
                                <td>5</td>
                                <td>6000</td>
                                <td>5000</td>
                                <td>$134.44</td> <!-- Education Tax -->
                                <td></td> <!-- Pay Income Tax -->
                                <td>2861.53</td> <!-- Heart Contribution -->
                            </tr>
                            <tr>
                                <td>NIT</td>
                                <td>263000020</td>
                                <td>M832396</td>
                                <td>100000</td>
                                <td>100,000.00</td>
                                <td></td>
                                <td>5</td>
                                <td>6000</td>
                                <td>5000</td>
                                <td>$155.43</td> <!-- Education Tax -->
                                <td></td> <!-- Pay Income Tax -->
                                <td>2861.53</td> <!-- Heart Contribution -->
                            </tr>
                            <tr>
                                <td>NIT</td>
                                <td>263000020</td>
                                <td>M832396</td>
                                <td>100000</td>
                                <td>100,000.00</td>
                                <td></td>
                                <td>5</td>
                                <td>6000</td>
                                <td>5000</td>
                                <td>$134.44</td> <!-- Education Tax -->
                                <td></td> <!-- Pay Income Tax -->
                                <td>2861.53</td> <!-- Heart Contribution -->
                            </tr>
                            <tr>
                                <td>NIT</td>
                                <td>263000020</td>
                                <td>M832396</td>
                                <td>100000</td>
                                <td>100,000.00</td>
                                <td></td>
                                <td>5</td>
                                <td>6000</td>
                                <td>5000</td>
                                <td>$155.43</td> <!-- Education Tax -->
                                <td></td> <!-- Pay Income Tax -->
                                <td>2861.53</td> <!-- Heart Contribution -->
                            </tr>
                            <tr>
                                <td>NIT</td>
                                <td>263000020</td>
                                <td>M832396</td>
                                <td>100000</td>
                                <td>100,000.00</td>
                                <td></td>
                                <td>5</td>
                                <td>6000</td>
                                <td>5000</td>
                                <td>$134.44</td> <!-- Education Tax -->
                                <td></td> <!-- Pay Income Tax -->
                                <td>2861.53</td> <!-- Heart Contribution -->
                            </tr>
                            <tr>
                                <td>NIT</td>
                                <td>263000020</td>
                                <td>M832396</td>
                                <td>100000</td>
                                <td>100,000.00</td>
                                <td></td>
                                <td>5</td>
                                <td>6000</td>
                                <td>5000</td>
                                <td>$155.43</td> <!-- Education Tax -->
                                <td></td> <!-- Pay Income Tax -->
                                <td>2861.53</td> <!-- Heart Contribution -->
                            </tr>
                            <tr>
                                <td>NIT</td>
                                <td>263000020</td>
                                <td>M832396</td>
                                <td>100000</td>
                                <td>100,000.00</td>
                                <td></td>
                                <td>5</td>
                                <td>6000</td>
                                <td>5000</td>
                                <td>$134.44</td> <!-- Education Tax -->
                                <td></td> <!-- Pay Income Tax -->
                                <td>4221.22</td> <!-- Heart Contribution -->
                            </tr>
                            <tfoot class="border-0 text-center">
                                <tr>
                                    <th colspan="3" class="text-start">Total Amount</th>
                                    <th colspan="3" class="text-success">1,499,384.62</th>
                                    <th class="text-success">89,963.08</th>
                                    <th class="text-success">74,969.23</th>
                                </tr>
                            </tfoot>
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
