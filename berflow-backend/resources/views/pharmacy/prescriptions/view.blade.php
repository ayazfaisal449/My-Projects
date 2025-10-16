@extends('layouts.portal.master')
@section('title')
    Prescription
@endsection
@section('type')
    Pharmacy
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
            <div>
                <img src="{{ asset('portal/assets/img/Prescriptions.png') }}" class="mx-1" />
            </div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">/
                Prescriptions
            </li>
        </ol>
        <h6>Prescriptions</h6>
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
                        <div class="d-lg-flex">
                            <!-- <div class="d-flex gap-3 text-align-center"> -->
                            <div class="row d-flex">
                                <div class="col-md-2">
                                    <img src="{{ $appointment->patient?->user?->getUserPic() }}"
                                        class="w-100 img-fluid border-radius-lg" alt="Header Image" />

                                </div>
                                <div class="col-md-4">
                                    <div class="my-auto ">
                                        <h6 class="mb-0">{{ $appointment->patient?->user?->first_name .' '. $appointment->patient?->user?->last_name }} -<b class="text-success">ID:
                                                RB12345</b>
                                        </h6>
                                        <p class="text-sm font-weight-normal text-info">Patient</p>
                                    </div>
                                </div>
                            </div>

                            <div class="ms-auto">
                                <div class="col-md-10">
                                    <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                            aria-hidden="true"></i>{{ $appointment->patient?->user->patient?->street_address.','. $appointment->patient?->user?->patient?->city.','. $appointment->patient?->user?->patient?->state .''. $appointment->patient?->user?->patient?->zip_code}}</p>
                                </div>

                            </div>
                        </div>
                        <h5 class="mt-3">Personal Details</h5>
                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                        <div class="row mt-2">
                            <div class="row d-flex  justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">First Name</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $appointment->patient?->user?->first_name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Last Name</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $appointment->patient?->user?->last_name }}</p>
                                </div>
                            </div>

                            <div class="row d-flex   my-2 justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Date of Birth</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $appointment->patient?->dob }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Contact</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal"><i class="fa fa-whatsapp text-lg text-success"
                                            aria-hidden="true"></i>{{ $appointment->patient?->contact }}</p>
                                </div>
                            </div>
                        </div>

                        <h5 class="mt-3">Treatment Details</h5>

                        @foreach($appointment->appointmentPrescriptions as $p)
                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                        <div class="row mt-2">
                            <div class="row ">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Medicine Name</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $p->medicine_name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Medicine Type</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $p->medicine_type }}</p>
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Dosage</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $p->dosage }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Length of Treatment</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $p->length_treatment }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Warning</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $p->warning }}</p>
                                </div>
                            </div>
                            <div class="row ">

                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Notes</p>
                                </div>
                                <div class="col-6">
                                    <p class="text-sm font-weight-normal">{{ $p->description }}</p>
                                </div>
                            </div>

                        </div>
                    @endforeach


                        <h5 class="mt-3">Bill</h5>
                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                        <div class="row mt-2">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Bill</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">$ {{ $appointment->pharmacyPrescription?->bill }}</p>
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
