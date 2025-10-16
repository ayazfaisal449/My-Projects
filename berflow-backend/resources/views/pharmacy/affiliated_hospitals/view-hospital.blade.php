@extends('layouts.portal.master')
@section('title')
    Affiliated Hospital
@endsection
@section('type')
    Pharmacy
@endsection
@section('style')
    <style>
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
                <img src="{{ asset('portal/assets/img/hospital-grey-com.png') }}" class="mx-1" />
            </div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">/
                Affiliated Hospitals
            </li>
        </ol>
        <h6>Affiliated Hospitals</h6>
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

                <div class="card mt-n8 mx-auto" style="max-width: 90%;">
                    <div class="card-header p-0 position-relative mx-3"></div>
                    <div class="card-body">
                        <div class="d-lg-flex">
                            <div class="row d-flex">
                                <div class="col-md-2">
                                    <img src="{{ $hospital->user?->getUserPic() }}"
                                        class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                </div>
                                <div class="col-md-4">
                                    <div class="my-auto">
                                        <h6 class="mb-0">{{ $hospital->user?->first_name .' '. $hospital->user?->last_name  }} - <b class="text-success"></b></h6>
                                        <p class="text-sm font-weight-normal text-info">Hospital</p>
                                    </div>
                                </div>
                            </div>

                            <div class="ms-auto">
                                <div class="col-md-10">
                                    <p class="font-weight-normal">
                                        <p class=" font-weight-normal">
                                            <i class="fa fa-map-marker text-danger mx-2" aria-hidden="true"></i>
                                            {{ $hospital->user?->street_address . ' ' . $hospital->user?->city . ' ' . $hospital->user?->state . '' . $hospital->user?->zip_code }}
                                        </p>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-5">
                            <div class="row">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">First Name</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $hospital->user?->first_name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Contact #:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $hospital->phone_number }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Last Name</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $hospital->user?->last_name  }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Email</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $hospital->user?->email }}</p>
                                </div>
                            </div>
                        </div>

                        <hr class="horizontal my-5 dark" />
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
