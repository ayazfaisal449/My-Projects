@extends('layouts.portal.master')
@section('title')
    Owner View
@endsection
@section('type')
    Super Admin
@endsection
@section('style')
    <style>
        /* General button styling */
        .fc-toolbar-chunk button {
            padding: 5px 10px;
            margin: 2px;
            font-size: 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        /* Active button styling */
        .fc-toolbar-chunk .fc-button-active {
            background-color: #007bff;
            /* Highlight active button */
            color: white;
        }

        /* Responsive adjustments for small screens */
        @media (max-width: 768px) {
            .fc-toolbar-chunk {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
                justify-content: center;
                /* Center-align buttons */
            }

            .fc-toolbar-chunk button {
                padding: 8px;
                font-size: 12px;
                /* Smaller font for buttons */
                margin: 4px;
                flex: 1;
                /* Buttons take equal width */
            }

            /* Adjust title styling */
            .fc-toolbar-title {
                font-size: 16px;
                text-align: center;
                margin-bottom: 10px;
            }
        }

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
            <div><img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Owners
            </li>
        </ol>
        <h6>Owners</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-3">
        <div class="row card py-5 px-2 mx-2">
            <div class="col-lg-12 col-md-10 col-12 m-auto">
                <!-- Image container -->
                <div class="banner-container position-relative mb-4">
                    <img src="/portal/assets/img/header-img.png" alt="pattern-lines" class="banner-background w-100">
                </div>

                <!-- Card content -->
                @foreach ($user->addedHospitals as $i => $hospital)
                    <div class="card {{ $i == 0 ? 'mt-n8' : 'mt-3' }} mx-auto" style="max-width: 90%;">
                        <div class="card-header p-0 position-relative mx-3"></div>

                        <div class="card-body">

                            <div class="row">
                                <div class="d-lg-flex">
                                    <div class="d-flex gap-3 text-align-center flex-wrap">
                                        <img src="{{ $hospital?->user?->getUserPic() }}" class="avatar img-fluid"
                                            alt="Header Image" />
                                        <div class="my-auto">
                                            <h6 class="mb-0">
                                                {{ $hospital?->user?->first_name . ' ' . $hospital?->user?->last_name }}<b
                                                    class="text-success">-ID: RB12345</b></h6>
                                            <p class="text-sm font-weight-normal">Registration # :<small
                                                    class="text-info font-weight-bold">CH12345</small></p>

                                        </div>
                                    </div>
                                    <div class="ms-auto">
                                        <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                aria-hidden="true"></i>{{ $hospital->street_address . ',' . $hospital->city . ',' . $hospital->state . ' ' . $hospital->zip_code }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="row ">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">First Name</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $hospital?->user?->first_name }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Contact #:</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $hospital->phone_number }}</p>
                                    </div>
                                </div>

                                <div class="row d-flex   ">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Last Name</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $hospital?->user?->last_name }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Email</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $hospital?->user?->email }}</p>
                                    </div>
                                </div>

                            </div>


                        </div>


                    </div>

            </div>
            @endforeach




        </div>
    </div>


    </div>
@endsection

@section('script')
@endsection
