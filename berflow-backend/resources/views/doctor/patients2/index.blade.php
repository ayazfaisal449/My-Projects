@extends('layouts.portal.master')
@section('title')
    Patients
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
            <div><img src="{{ asset('portal/assets/img/Patients gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Patients
            </li>
        </ol>
        <h6>Patients</h6>

    </nav>
@endsection
@section('content')
    <!-- End Navbar -->
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0 mb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Patients</h5>

                            </div>
                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                    <a href="{{ route('doctor.patients.create') }}" class="btn btn-info "> ADD NEW</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-0 my-0 py-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">PATIENT NAME</th>
                                        <th class="text-dark opacity-9">CONTACT</th>
                                        <th class="text-dark opacity-9">EMAIL</th>
                                        <th class="text-dark opacity-9">GENDER</th>
                                        <th class="text-dark opacity-9">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">01</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">(005)866-9822</td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            <h6>Male</h6>
                                        </td>
                                        <td class="">
                                            <a href="{{ route('doctor.patients.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">02</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/marie.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">(005)866-9822</td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            <h6>Female</h6>
                                        </td>
                                        <td class="">
                                            <a href="{{ route('doctor.patients.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">03</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">(005)866-9822</td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            <h6>Male</h6>
                                        </td>
                                        <td class="">
                                            <a href="{{ route('doctor.patients.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">04</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">(005)866-9822</td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            <h6>Male</h6>
                                        </td>
                                        <td class="">
                                            <a href="{{ route('doctor.patients.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">05</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/marie.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">(005)866-9822</td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            <h6>Female</h6>
                                        </td>
                                        <td class="">
                                            <a href="{{ route('doctor.patients.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">06</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">(005)866-9822</td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            <h6>Male</h6>
                                        </td>
                                        <td class="">
                                            <a href="{{ route('doctor.patients.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">07</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/marie.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">(005)866-9822</td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            <h6>Female</h6>
                                        </td>
                                        <td class="">
                                            <a href="{{ route('doctor.patients.view') }}">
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
@endsection
@section('script')
@endsection
