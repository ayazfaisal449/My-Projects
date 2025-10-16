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
                            <div class="row">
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
                              
                                

                            </div>
                            
                        </div>
                    </div>

                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="row px-5">
                                <div class="col-9 my-2">
                                    <img src="{{ asset('assets/img/small-logos/logo.png') }}" style="height: 90%;width: 12%;" class="my-2" alt="main_logo">
                                </div>
                                <div class="col-3 my-2">
                                    <h6 class="my-2">TRN:1234567890</h6>
                                </div>
                                <div class="col-8">
                                    <div>
                                        42 Decarteret Rd,test town
                                    </div>
                                    <div>
                                        Manchester,Mandeville PO
                                    </div>
                                </div>
                                <div class="col-4">
                                    <h6>
                                        Pay Stub Details:
                                    </h6>
                                    <div class="px-3">
                                        <div class="table-responsive table-borderless">
                                            <table class="table">
            
                                                <tr>
                                                    <td class="text-bold">PAY DATE:</td>
                                                    <td class="text-bold">12-03-2024</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-bold">NET PAY:</td>
                                                    <td class="text-bold text-success">$ 4,371.67</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h5 class="text-dark px-5">
                                Employee Details
                            </h5>
                            <div class="row my-2 px-5">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="card shadow-none bg-lightgreen">
                                            <div class="card-body">
                                                <div class="card p-4">
                                                    <div class="">
            
                                                        <div class="row  py-2">
                                                            <div class="col-8 text-bold">Name:</div>
                                                            <div class="col-4 text-normal">John Doe</div>
                                                        </div>
                                                        <div class="row py-2">
                                                            <div class="col-8 text-bold">Email:</div>
                                                            <div class="col-4 text-normal">john@gmail.com</div>
                                                        </div>
                                                        <div class="row py-2">
                                                            <div class="col-8 text-bold">Contact:</div>
                                                            <div class="col-4 text-normal">123-456-789</div>
                                                        </div>
                                                        <div class="row py-2">
                                                            <div class="col-8 text-bold">Address:</div>
                                                            <div class="col-4 text-normal">42 Decarteret Rd, test town <br> Manchester, Mandeville PO</div>
                                                        </div>
            
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h5 class="text-dark px-5 mt-4">
                                Salary Details
                            </h5>
                            <div class="row my-2 px-5">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="card shadow-none bg-lightgreen">
                                            <div class="card-body ">
                                                <div class="row px-4">
                                                    <div class="col-4 text-bold px-2">Pay</div>
                                                    <div class="col-4 text-bold">Current Salary</div>
                                                    <div class="col-4 text-bold">Year To Date</div>
                                                </div>
                                                <div class="card p-4">
                                                    <div class="">
            
                                                        <div class="row  py-2">
                                                            <div class="col-4 text-normal">Salary</div>
                                                            <div class="col-4 text-bold text-success">$ 4,371.67</div>
                                                            <div class="col-4 text-bold text-success">$ 4,371.67</div>
                                                        </div>
            
            
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h5 class="text-dark px-5 mt-4">
                                Tax Details
                            </h5>
                            <div class="row my-2 px-5">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="card shadow-none bg-lightgreen">
                                            <div class="card-body ">
                                                <div class="row px-4">
                                                    <div class="col-4 text-bold px-2">Tax Name</div>
                                                    <div class="col-4 text-bold">Amount</div>
                                                    <div class="col-4 text-bold">Year To Date</div>
                                                </div>
                                                <div class="card p-4">
                                                    <div class="">
            
                                                        <div class="row  py-2">
                                                            <div class="col-4 text-normal">Income Tax</div>
                                                            <div class="col-4 text-bold text-success">$ 4,371.67</div>
                                                            <div class="col-4 text-bold text-success">$ 4,371.67</div>
                                                        </div>
            
            
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h5 class="text-dark px-5 mt-4">
                                Deduction Details
                            </h5>
                            <div class="row my-2 px-5">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="card shadow-none bg-lightgreen">
                                            <div class="card-body ">
                                                <div class="row px-4">
                                                    <div class="col-4 text-bold px-2">Deduction Name</div>
                                                    <div class="col-4 text-bold">Amount</div>
                                                    <div class="col-4 text-bold">Year To Date</div>
                                                </div>
                                                <div class="card p-4">
                                                    <div class="">
            
                                                        <div class="row  py-2">
                                                            <div class="col-4 text-normal">Medical</div>
                                                            <div class="col-4 text-bold text-success">$ 4,371.67</div>
                                                            <div class="col-4 text-bold text-success">$ 4,371.67</div>
                                                        </div>
            
            
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h5 class="text-dark px-5 mt-4">
                                Summary
                            </h5>
                            <div class="row my-2 px-5">
                                <div class="card border shadow-none">
                                    <div class="card-body">
                                        <div class="card shadow-none bg-lightgreen">
                                            <div class="card-body ">
                                                <div class="card shadow-none">
                                                    <div class="row px-4 py-2">
                                                        <div class="col-10">Total Pay</div>
                                                        <div class="col-2">$ 41,041.67</div>
                                                    </div>
                                                    <div class="row px-4 py-2">
                                                        <div class="col-10">Total Taxes</div>
                                                        <div class="col-2">$ 11,402.80</div>
                                                    </div>
                                                    <div class="row px-4 py-2">
                                                        <div class="col-10">Total Deductions</div>
                                                        <div class="col-2">$ 2,803.90</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" px-5 py-2">
                                        <div class="border border-success"></div>
                                    </div>
                                    <div class="row px-6">
                                        <div class="col-10 px-4">
                                            Net Pay
                                        </div>
                                        <div class="col-2 text-success">
                                            $ 2,683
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
