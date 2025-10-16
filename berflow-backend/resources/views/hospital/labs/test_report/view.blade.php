@extends('layouts.portal.master')
@section('title')
    Lab Prescription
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
        <div class="card p-3">
            <div class="row d-flex justify-content-center">
                <div class="card p-3 col-md-10  m-4" style="box-shadow: #0F4593;">

                    <div class="d-flex justify-content-between flex-wrap col-md-12">
                        <img src="{{ asset('portal/assets/img/sidebar logo.png') }}" class=" img-fluid"
                            style="width: 13%;" />
                        <p>20/10/2023</p>
                    </div>
                    <p>ID : RB12345</p>
                    <h5 class="text-center " style="color: #0F4593;">TEST REPORT</h5>
                    <div class="row mt-2">
                        <div class="row ">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Test Name :</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">Sample Test</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Shared Report :</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">20/10/2023</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Test Type :</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">MRI</p>
                            </div>
                            <div class="col-md-3">
                                <span class="badge badge-success badge-lg">COMPLETED</span>
                            </div>

                        </div>
                        <hr class="horizontal dark my-5" style="border-bottom: 1px solid #939090;" />
                        <div class="row   ">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Instructions :</p>
                            </div>
                            <div class="col-md-12">
                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text and a dollar sit amet.
                                    Lore ipsum is just a dummy placeholder. Lorem Ipsum is simply dummy text of the
                                    printing and typesetting industry. Lorem Ipsum has been.
                                    Lorem ipsum is a dummy text and a dollar sit amet. Lore ipsum is just a dummy
                                    placeholder. Lorem Ipsum is simply dummy text of the printing and typesetting
                                    industry. Lorem Ipsum has been.</p>
                            </div>
                        </div>
                        <hr class="horizontal dark my-5" style="border-bottom: 1px solid #939090;" />
                        <p class="text-sm font-weight-bold text-dark">Report :</p>
                        <div class="d-flex justify-content-start gap-3 ">
                            <div>
                                <a href="#" class="btn btn-info ">DOWNLOAD REPORT</a>
                            </div>
                            <div>
                                <a href="#" class="btn btn-outline-info "> VIEW REPORT</a>
                            </div>
                        </div>


                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection
