@extends('layouts.portal.master')
@section('title')
    Setting
@endsection
@section('type')
    Hospital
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

        .nav.nav-pills .nav-link.active {
            animation: 0.2s ease;
            border: 2px solid #AEB9FF;
            color: #1F36C7;
            background: transparent linear-gradient(180deg, #FFFFFF 0%, #FFFFFF 100%) 0% 0% no-repeat padding-box;
        }

        .nav.nav-pills .nav-link.active .nav-link1 {
            font-weight: 500;
            color: #1F36C7;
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
            height: 200px;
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

        .avatar-edit {
            position: relative;
            right: 0;
            bottom: 0;
            /* background-color: #fff; */
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            z-index: 1;
            align-items: center;
            justify-content: center;
            /* border: 2px solid #ddd; */
            cursor: pointer;
        }

        .avatar-profile {
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            border-radius: 50rem;
            height: 90px;
            width: 90px;
            transition: all .2s ease-in-out;
        }

        .avatar-edit input {
            display: none;
        }

        .avatar-edit label {
            display: inline-block;
            width: 150%;
            height: 150%;
            margin-left: 120px;
            margin-top: -9px;
            position: absolute;
            z-index: 1;
            cursor: pointer;
            background: url("{{ asset('portal/assets/img/camera\ copy.png') }}") center center no-repeat;
            background-size: 150%;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Settings gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Settings
            </li>
        </ol>
        <h6>Settings</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row card py-5 px-2 mx-2">

            <div class="col-lg-12 col-md-10 col-12 m-auto mt-2">
                <div class="banner-container position-relative mb-4">
                    <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                        class="banner-background w-100">
                </div>
                <div class="card mt-n8 mx-auto" style="max-width: 90%;">
                    <div class="card-header p-0 position-relative mx-3"></div>
                    <div class="col-lg-12 mt-4 p-4">
                        <div class="row">
                            <div class="d-lg-flex">
                                <div class="d-flex gap-3 text-align-center flex-wrap">
                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}" class="avatar img-fluid"
                                        alt="Header Image" />

                                    <div class="my-auto">
                                        <h6 class="mb-0">{{ $nurse->user->first_name . ' ' . $nurse->user->last_name }}<b
                                                class="text-success"></b>
                                        </h6>
                                        <p class="text-sm font-weight-normal text-info">{{ $nurse->user->type }}</p>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                            aria-hidden="true"></i>{{ $nurse->street_address }},{{ $nurse->state }}<br />
                                        {{ $nurse->city }},
                                        {{ $nurse->zip_code }}</p>
                                </div>
                            </div>

                        </div>
                        <div class="d-flex justify-content-between mb-0 pb-0">
                            <h5 class="mt-3 mb-0">Personal Details</h5>

                        </div>
                        <div>
                            <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                            <div class="row mt-2">
                                <div class="row ">
                                    <div class="col-3">
                                        <p class="text-sm font-weight-bold text-dark">Full Name</p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-sm font-weight-normal">
                                            {{ $nurse->user->first_name . ' ' . $nurse->user->last_name }}</p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-sm font-weight-bold text-dark">Services</p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-sm font-weight-normal">{{ $nurse->services ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="row ">
                                    <div class="col-3">
                                        <p class="text-sm font-weight-bold text-dark">Area of Experties</p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-sm font-weight-normal">
                                            {{ $nurse->specialty_area_of_services ?? '' }}</p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-sm font-weight-bold text-dark">Qualification</p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-sm font-weight-normal">{{ $nurse->qualification ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="row ">
                                    <div class="col-3">
                                        <p class="text-sm font-weight-bold text-dark">Experience</p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-sm font-weight-normal">{{ $nurse->experience ?? '' }}</p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-sm font-weight-bold text-dark">Contact #</p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-sm font-weight-normal">{{ $nurse->contact ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="row ">
                                    <div class="col-3">
                                        <p class="text-sm font-weight-bold text-dark">Email</p>
                                    </div>
                                    <div class="col-3">
                                        <p class="text-sm font-weight-normal">{{ $nurse->user->email }}</p>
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
@section('script')
@endsection
