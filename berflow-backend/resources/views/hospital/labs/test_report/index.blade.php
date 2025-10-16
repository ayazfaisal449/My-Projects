@extends('layouts.portal.master')
@section('title')
    Lab
@endsection
@section('type')
    Doctor
@endsection
@section('style')
    <style>
        .fc-event {
            border-radius: 30px !important;
            /* Rounded corners */
            padding: 5px 10px;
            /* Add some padding */
            font-size: 14px;
            /* Adjust font size */
            color: white;
            /* Text color */
            border: none;
            /* Remove borders */
        }

        .active-circle {
            position: absolute;
            margin-left: 45px;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 1,
                'wght' 700,
                'GRAD' 0,
                'opsz' 24
        }


        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 170px;
            /* Default height */
        }

        /* Background image */
        .banner-background {
            object-fit: cover;
            height: 100%;
        }

        /* Text and content styling */
        .banner-content {
            background: transparent;

            height: 100%;
            padding: 30px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
                /* Adjust height for smaller screens */
            }

            .banner-content h4 {
                font-size: 18px;
                /* Adjust font size for smaller screens */
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Labs gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Labs
            </li>
        </ol>
        <h6>Labs</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row card py-5 px-2 mx-2">
            <div class="col-md-12 m-auto mt-2">
                <!-- Image container -->
                <div class="banner-container position-relative mb-4">
                    <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                        class="banner-background w-100">
                </div>

                <!-- Card content -->
                <div class="card mt-n8 mx-auto" style="max-width: 90%;">
                    <div class="card-header p-0 position-relative mx-3"></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="d-lg-flex">
                                <!-- <div class="d-flex gap-3 text-align-center"> -->
                                <div class="row d-flex">
                                    <div class="d-flex gap-3 text-align-center flex-wrap">
                                        <img src="{{ asset('portal/assets/img/team-3.jpg') }}" class="avatar img-fluid"
                                            alt="Header Image" />
                                    </div>
                                    <div class="col-md-4">
                                        <div class="my-auto ">
                                            <h6 class="mb-0">Sara Hughes -<b class="text-success">ID:
                                                    RB12345</b>
                                            </h6>
                                            <h5 class="mt-3 mb-0"><span class="badge badge-success badge-lg">ACTIVE</span>
                                            </h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="ms-auto">
                                    <div class="col-md-10">
                                        <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                aria-hidden="true"></i>112 Hawkin Street,US California,
                                            00000</p>
                                    </div>

                                </div>
                            </div>
                            <!-- <div class="d-lg-flex">
                                                                                        <div class="d-flex gap-3 text-align-center">
                                                                                            <img src="{{ asset('portal/assets/img/team-3.jpg') }}" class="w-8 img-fluid border-radius-lg"
                                                                                                alt="Header Image" />
                                                                                            <div class="my-auto">
                                                                                                <h6 class="mb-0">Pharmacy Name-<b class="text-success">ID: RB12345</b></h6>

                                                                                                <h5 class="mt-3 mb-0"><span
                                                                                                        class="badge badge-success badge-lg">ACTIVE</span>
                                                                                                </h5>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="ms-auto">
                                                                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                                                                    aria-hidden="true"></i>112 Hawkin Street,US<br /> California,
                                                                                                00000</p>
                                                                                        </div>
                                                                                    </div> -->
                        </div>

                        <div class="row mt-4">
                            <div class="row d-flex  justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Pharmacy Name</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">Medi Sure</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Contact #:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">(123) 456 7890</p>
                                </div>
                            </div>

                            <div class="row d-flex   my-2 justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Pharmacist</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">Amanda Stanley</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Email</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">medi@gmail.com</p>
                                </div>
                            </div>

                        </div>
                        <div class="card-body px-0 pb-0">
                            <h5 class="mx-2">Test Reports</h5>
                            <div class="table-responsive">
                                <table class="table table-flush" id="products-list">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-dark opacity-9">TEST NAME</th>
                                            <th class="text-dark opacity-9">TYPE</th>
                                            <th class="text-dark opacity-9">PATIENT NAME</th>
                                            <th class="text-dark opacity-9">REPORT DATE</th>
                                            <th class="text-dark opacity-9">SHARED DATE</th>
                                            <th class="text-dark opacity-9">BILL</th>
                                            <th class="text-dark opacity-9">STATUS</th>
                                            <th class="text-dark opacity-9">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <h6 class=" my-auto">Sample Test</h6>
                                            </td>
                                            <td class="text-sm">
                                                MRI
                                            </td>
                                            <td class="text-sm">
                                                <h6>Kathryn Estrada</h6>
                                            </td>
                                            <td class="text-sm">
                                                20/10/2024
                                            </td>
                                            <td class="text-sm">
                                                20/10/2024
                                            </td>

                                            <td class="text-sm">
                                                <h6>$ 10</h6>
                                            </td>

                                            <td class="text-sm">
                                                <span class="badge badge-success badge-lg">COMPLETED</span>
                                            </td>
                                            <td class="">

                                                <a href="">
                                                    <i class="fas fa-trash  text-lg text-secondary"></i>
                                                </a>
                                                <a href="{{ route('hospital.labs.test_report.view') }}">
                                                    <i class="fas fa-eye text-secondary text-lg"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <h6 class=" my-auto">Sample Test</h6>
                                            </td>
                                            <td class="text-sm">
                                                MRI
                                            </td>
                                            <td class="text-sm">
                                                <h6>Kathryn Estrada</h6>
                                            </td>
                                            <td class="text-sm">
                                                20/10/2024
                                            </td>
                                            <td class="text-sm">
                                                20/10/2024
                                            </td>

                                            <td class="text-sm">
                                                <h6>$ 10</h6>
                                            </td>

                                            <td class="text-sm">
                                                <span class="badge badge-danger badge-lg">CANCELLED</span>
                                            </td>
                                            <td class="">

                                                <a href="">
                                                    <i class="fas fa-trash  text-lg text-secondary"></i>
                                                </a>
                                                <a href="{{ route('hospital.labs.test_report.view') }}">
                                                    <i class="fas fa-eye text-secondary text-lg"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <h6 class=" my-auto">Sample Test</h6>
                                            </td>
                                            <td class="text-sm">
                                                MRI
                                            </td>
                                            <td class="text-sm">
                                                <h6>Kathryn Estrada</h6>
                                            </td>
                                            <td class="text-sm">
                                                20/10/2024
                                            </td>
                                            <td class="text-sm">
                                                20/10/2024
                                            </td>

                                            <td class="text-sm">
                                                <h6>$ 10</h6>
                                            </td>

                                            <td class="text-sm">
                                                <span class="badge badge-success badge-lg">COMPLETED</span>
                                            </td>
                                            <td class="">

                                                <a href="">
                                                    <i class="fas fa-trash  text-lg text-secondary"></i>
                                                </a>
                                                <a href="{{ route('hospital.labs.test_report.view') }}">
                                                    <i class="fas fa-eye text-secondary text-lg"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <h6 class=" my-auto">Sample Test</h6>
                                            </td>
                                            <td class="text-sm">
                                                MRI
                                            </td>
                                            <td class="text-sm">
                                                <h6>Kathryn Estrada</h6>
                                            </td>
                                            <td class="text-sm">
                                                20/10/2024
                                            </td>
                                            <td class="text-sm">
                                                20/10/2024
                                            </td>

                                            <td class="text-sm">
                                                <h6>$ 10</h6>
                                            </td>
                                            <td class="text-sm">
                                                <span class="badge badge-info badge-lg">PENDING</span>
                                            </td>
                                            <td class="">

                                                <a href="">
                                                    <i class="fas fa-trash  text-lg text-secondary"></i>
                                                </a>
                                                <a href="{{ route('hospital.labs.test_report.view') }}">
                                                    <i class="fas fa-eye text-secondary text-lg"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <h6 class=" my-auto">Sample Test</h6>
                                            </td>
                                            <td class="text-sm">
                                                MRI
                                            </td>
                                            <td class="text-sm">
                                                <h6>Kathryn Estrada</h6>
                                            </td>
                                            <td class="text-sm">
                                                20/10/2024
                                            </td>
                                            <td class="text-sm">
                                                20/10/2024
                                            </td>

                                            <td class="text-sm">
                                                <h6>$ 10</h6>
                                            </td>

                                            <td class="text-sm">
                                                <span class="badge badge-secondary badge-lg">CONFIRMED</span>
                                            </td>
                                            <td class="">

                                                <a href="">
                                                    <i class="fas fa-trash  text-lg text-secondary"></i>
                                                </a>
                                                <a href="{{ route('hospital.labs.test_report.view') }}">
                                                    <i class="fas fa-eye text-secondary text-lg"></i>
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
        </div>


    </div>
@endsection
@section('script')
@endsection
