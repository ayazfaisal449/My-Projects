@extends('layouts.portal.master')
@section('title')
    Pharmacies
@endsection
@section('type')
    Hospital
@endsection
@section('style')
    <style>
        .card {
            pointer-events: auto;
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
            a overflow: hidden;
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
            <div><img src="{{ asset('portal/assets/img/Pharmacies  gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Pharmacies
            </li>
        </ol>
        <h6>Pharmacies</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Pharmacies </h5>
                            </div>
                            <div class="ms-auto my-auto d-flex align-items-center gap-2">
                                <!-- Search Form -->
                                <div class="flex-grow-1" style="max-width: 300px;">
                                    <form method="POST" action="{{ route('doctor.pharmacies.index') }}" class="mb-0">
                                        @csrf
                                        <div class="input-group">
                                            {{-- <span class="input-group-text text-body">
                                                <i class="fas fa-search" aria-hidden="true"></i>
                                            </span> --}}
                                            <input type="text" style="height: 42px;" name="search" class="form-control"
                                                placeholder="Search pharmacy..." value="{{ request('search') }}"
                                                aria-label="Search pharmacies">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Add New Button -->
                                <div>
                                    @if (empty(auth()->user()->added_by))
                                        <a href="#" class="btn btn-info" data-bs-toggle="modal"
                                            data-bs-target="#addimport">
                                            <i class="fas fa-plus me-1"></i> ADD NEW
                                        </a>
                                    @endif
                                </div>

                                <!-- View Toggle Buttons -->
                                <div class="d-flex gap-1">
                                    <button class="btn btn-outline-secondary p-0 border-0" onclick="switchBackDocument()">
                                        <img src="{{ asset('portal/assets/img/grid view.png') }}" width="40px"
                                            alt="Grid view">
                                    </button>
                                    <button class="btn btn-outline-secondary p-0 border-0" onclick="switchDocument()">
                                        <img src="{{ asset('portal/assets/img/table view.png') }}" width="40px"
                                            alt="Table view">
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="" id="Divone">
                        <div class="mx-3 border-radius-lg" style="background-color: #DFF7F5;">
                            <h5 class="p-3">Pharmacies Requests</h5>
                            <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                                @if ($pendingAffiliations->count() > 0)
                                    <!-- Carousel Indicators -->
                                    <div class="carousel-indicators">
                                        @for ($i = 0; $i < ceil($pendingAffiliations->count() / 4); $i++)
                                            <button type="button" data-bs-target="#carouselExampleIndicators"
                                                data-bs-slide-to="{{ $i }}"
                                                class="{{ $i === 0 ? 'active' : '' }}"
                                                aria-label="Slide {{ $i + 1 }}"></button>
                                        @endfor
                                    </div>

                                    <!-- Carousel Items -->
                                    <div class="carousel-inner">
                                        @foreach ($pendingAffiliations->chunk(4) as $index => $chunk)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <!-- Desktop View (4 items per slide) -->
                                                <div class="row mx-3 d-none d-md-flex">
                                                    @foreach ($chunk as $affiliation)
                                                        <div class="col-md-3">
                                                            <div class="card my-4 py-4">
                                                                <div class="dropdown pt-2 text-end me-3 text-dark">
                                                                    <a href="javascript:;" class="text-secondary ps-4"
                                                                        id="dropdownCam{{ $affiliation->id }}"
                                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="fas fa-ellipsis-h"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                                                        aria-labelledby="dropdownCam{{ $affiliation->id }}">
                                                                        <li><a class="dropdown-item border-radius-md"
                                                                                href="{{ route('doctor.pharmacies.prescription.index', encrypt_id($affiliation->pharmacy_id)) }}">View</a>
                                                                        </li>
                                                                    </ul>
                                                                </div>

                                                                <div class="d-flex justify-content-center">
                                                                    <img src="{{ $affiliation->pharmacy->user->profile_picture ? asset('assets/upload/profile-images/' . $affiliation->pharmacy->user->profile_picture) : asset('portal/assets/images/user.png') }}"
                                                                        class="w-25 rounded-circle"
                                                                        style="border: 3px solid #e5e5e5;" />
                                                                    <i class="fa fa-circle {{ $affiliation->status == 'Active' ? 'text-success' : 'text-danger' }} active-circle"
                                                                        aria-hidden="true"></i>
                                                                </div>

                                                                <div class="text-center">
                                                                    <h6 class="">
                                                                        {{ $affiliation->pharmacy?->user?->first_name }}
                                                                        {{ $affiliation->pharmacy?->user?->last_name }}
                                                                    </h6>
                                                                    <p class="text-info mb-0">
                                                                        {{ $affiliation->pharmacy->your_location ?? 'N/A' }}
                                                                    </p>
                                                                    <p class="mb-0">
                                                                        {{ $affiliation->pharmacy->user->email ?? 'N/A' }}
                                                                    </p>
                                                                    <p class="mb-0">
                                                                        {{ $affiliation->pharmacy->phone_number ?? 'N/A' }}
                                                                    </p>
                                                                    <hr class="horizontal dark" />

                                                                    <form
                                                                        action="{{ route('doctor.pharmacies.update-affiliation', encrypt_id($affiliation->id)) }}"
                                                                        method="POST" style="display: inline;">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <input type="hidden" name="status"
                                                                            value="Rejected">
                                                                        <button type="submit"
                                                                            class="btn bg-gradient-danger">REJECT</button>
                                                                    </form>

                                                                    <form
                                                                        action="{{ route('doctor.pharmacies.update-affiliation', encrypt_id($affiliation->id)) }}"
                                                                        method="POST" style="display: inline;">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <input type="hidden" name="status"
                                                                            value="Approved">
                                                                        <button type="submit"
                                                                            class="btn bg-gradient-success">APPROVE</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <!-- Mobile View (1 item per slide) -->
                                                <div class="row d-flex d-md-none">
                                                    @foreach ($chunk as $affiliation)
                                                        <div class="col-md-3">
                                                            <div class="card my-4 py-4 mx-2">
                                                                <div class="dropdown pt-2 text-end me-3 text-dark">
                                                                    <a href="javascript:;" class="text-secondary ps-4"
                                                                        id="dropdownCamMobile{{ $affiliation->id }}"
                                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="fas fa-ellipsis-h"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                                                        aria-labelledby="dropdownCamMobile{{ $affiliation->id }}">
                                                                        <li><a class="dropdown-item border-radius-md"
                                                                                href="{{ route('hospital.pharmacies.prescription.index', encrypt_id($affiliation->pharmacy_id)) }}">View</a>
                                                                        </li>
                                                                    </ul>
                                                                </div>

                                                                <div class="d-flex justify-content-center">
                                                                    <img src="{{ $affiliation->pharmacy->user->profile_picture ? asset('assets/upload/profile-images/' . $affiliation->pharmacy->user->profile_picture) : asset('portal/assets/images/user.png') }}"
                                                                        class="w-25 rounded-circle"
                                                                        style="border: 3px solid #e5e5e5;" />
                                                                    <i class="fa fa-circle text-success active-circle"
                                                                        aria-hidden="true"></i>
                                                                </div>

                                                                <div class="text-center">
                                                                    <h6 class="">
                                                                        {{ $affiliation->pharmacy?->user?->first_name }}
                                                                        {{ $affiliation->pharmacy?->user?->last_name }}
                                                                    </h6>
                                                                    <p class="text-info mb-0">
                                                                        {{ $affiliation->pharmacy->your_location ?? 'N/A' }}
                                                                    </p>
                                                                    <p class="mb-0">
                                                                        {{ $affiliation->pharmacy->user->email ?? 'N/A' }}
                                                                    </p>
                                                                    <p class="mb-0">
                                                                        {{ $affiliation->pharmacy->phone_number ?? 'N/A' }}
                                                                    </p>
                                                                    <hr class="horizontal dark" />

                                                                    <form
                                                                        action="{{ route('hospital.pharmacies.update-affiliation', encrypt_id($affiliation->id)) }}"
                                                                        method="POST" style="display: inline;">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <input type="hidden" name="status"
                                                                            value="Rejected">
                                                                        <button type="submit"
                                                                            class="btn bg-gradient-danger">REJECT</button>
                                                                    </form>

                                                                    <form
                                                                        action="{{ route('hospital.pharmacies.update-affiliation', encrypt_id($affiliation->id)) }}"
                                                                        method="POST" style="display: inline;">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <input type="hidden" name="status"
                                                                            value="Approved">
                                                                        <button type="submit"
                                                                            class="btn bg-gradient-success">APPROVE</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Carousel Controls -->
                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                @else
                                    <div class="p-4 text-center">
                                        <p>No pending pharmacy requests found.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="m-3 border-radius-lg" style="border: 1px solid #DFF7F5;">


                            <h5 class="p-3">All Pharmacies</h5>

                            @if ($pharmacies->count() > 0)
                                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                                    <!-- Carousel Indicators -->
                                    <div class="carousel-indicators">
                                        @for ($i = 0; $i < ceil($pharmacies->count() / 4); $i++)
                                            <button type="button" data-bs-target="#carouselExampleIndicators"
                                                data-bs-slide-to="{{ $i }}"
                                                class="{{ $i === 0 ? 'active' : '' }}"
                                                aria-label="Slide {{ $i + 1 }}"></button>
                                        @endfor
                                    </div>

                                    <!-- Carousel Items -->
                                    <div class="carousel-inner mb-3">
                                        @foreach ($pharmacies->chunk(4) as $index => $chunk)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <!-- Desktop View (4 items per slide) -->
                                                <div class="row mx-3 d-none d-md-flex">
                                                    @foreach ($chunk as $pharmacy)
                                                        <div class="col-md-3">
                                                            <div class="card my-4 py-4">
                                                                <div class="dropdown pt-2 text-end me-3 text-dark">
                                                                    <a href="javascript:;" class="text-secondary ps-4"
                                                                        id="dropdownCam{{ $pharmacy?->id }}"
                                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="fas fa-ellipsis-h"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                                                        aria-labelledby="dropdownCam{{ $pharmacy?->id }}">
                                                                        <li><a class="dropdown-item border-radius-md"
                                                                                href="{{ route('doctor.pharmacies.prescription.index', encrypt_id($pharmacy?->pharmacy_id)) }}">View</a>
                                                                        </li>
                                                                        {{-- <li><a class="dropdown-item border-radius-md"
                                                                                href="#" data-bs-toggle="modal"
                                                                                data-bs-target="#editPharmacyModal{{ $pharmacy?->id }}">Edit</a>
                                                                        </li> --}}
                                                                    </ul>
                                                                </div>

                                                                <div class="d-flex justify-content-center">
                                                                    <img src="{{ $pharmacy->pharmacy?->user?->profile_picture ? asset('assets/upload/profile-images/' . $pharmacy?->user?->profile_picture) : asset('portal/assets/images/user.png') }}"
                                                                        class="w-25 rounded-circle"
                                                                        style="border: 3px solid #e5e5e5;" />
                                                                    <i class="fa fa-circle text-{{ $pharmacy?->status === 'Active' ? 'success' : 'danger' }} active-circle"
                                                                        aria-hidden="true"></i>
                                                                </div>

                                                                <div class="text-center">
                                                                    <h6 class="">
                                                                        {{ $pharmacy->pharmacy?->user?->first_name }}
                                                                        {{ $pharmacy->pharmacy?->user?->last_name }}
                                                                    </h6>
                                                                    <p class="text-info mb-0">
                                                                        {{ $pharmacy->pharmacy?->your_location ?? 'N/A' }}
                                                                    </p>
                                                                    <p>{{ $pharmacy->pharmacy?->user->email ?? 'N/A' }}</p>
                                                                    <p>{{ $pharmacy?->pharmacy?->phone_number ?? 'N/A' }}
                                                                    </p>

                                                                    <hr class="horizontal dark" />
                                                                    <span
                                                                        class="badge badge-{{ $pharmacy?->status === 'Active' ? 'success' : 'danger' }} badge-lg mb-4">
                                                                        {{ $pharmacy?->status }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <!-- Mobile View (1 item per slide) -->
                                                <div class="row d-flex d-md-none">
                                                    @foreach ($chunk as $pharmacy)
                                                        <div class="col-md-3">
                                                            <div class="card my-4 py-4 mx-2">
                                                                <!-- Same content as desktop but single item -->
                                                                <div class="dropdown pt-2 text-end me-3 text-dark">
                                                                    <a href="javascript:;" class="text-secondary ps-4"
                                                                        id="dropdownCamMobile{{ $pharmacy?->id }}"
                                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="fas fa-ellipsis-h"></i>
                                                                    </a>
                                                                    <ul class="dropdown-menu dropdown-menu-end me-sm-n4 px-2 py-3"
                                                                        aria-labelledby="dropdownCamMobile{{ $pharmacy?->id }}">
                                                                        <li><a class="dropdown-item border-radius-md"
                                                                                href="{{ route('hospital.pharmacies.prescription.index', encrypt_id($pharmacy?->pharmacy_id)) }}">View</a>
                                                                        </li>
                                                                    </ul>
                                                                </div>

                                                                <div class="d-flex justify-content-center">
                                                                    <img src="{{ $pharmacy->pharmacy?->user?->profile_picture ? asset('assets/upload/profile-images/' . $pharmacy?->user?->profile_picture) : asset('portal/assets/images/user.png') }}"
                                                                        class="w-25 rounded-circle"
                                                                        style="border: 3px solid #e5e5e5;" />
                                                                    <i class="fa fa-circle text-{{ $pharmacy?->status === 'Active' ? 'success' : 'danger' }} active-circle"
                                                                        aria-hidden="true"></i>
                                                                </div>

                                                                <div class="text-center">
                                                                    <h6 class="">
                                                                        {{ $pharmacy->pharmacy?->user?->first_name }}
                                                                        {{ $pharmacy->pharmacy?->user?->last_name }}
                                                                    </h6>
                                                                    <p class="text-info mb-0">
                                                                        {{ $pharmacy->pharmacy?->your_location ?? 'N/A' }}
                                                                    </p>
                                                                    <p>{{ $pharmacy->pharmacy?->user->email ?? 'N/A' }}</p>
                                                                    <p>{{ $pharmacy->pharmacy?->phone_number ?? 'N/A' }}
                                                                    </p>

                                                                    <hr class="horizontal dark" />
                                                                    <span
                                                                        class="badge badge-{{ $pharmacy?->status === 'Active' ? 'success' : 'danger' }} badge-lg mb-4">
                                                                        {{ $pharmacy?->status }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Carousel Controls -->
                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            @else
                                <div class="p-4 text-center">
                                    <p>No pharmacies found.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div id="Divtwo" style="display: none;">
                        <!-- <div class="card-header pb-0">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="d-lg-flex">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h5 class="mb-0">Pharmacies </h5>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="ms-auto my-auto d-flex gap-1">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="input-group">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="input-group-text text-body"><i class="fas fa-search"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        aria-hidden="true"></i></span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <input type="text" class="form-control" placeholder="Type here...">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="#" class="btn btn-info " data-bs-toggle="modal"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                data-bs-target="#addimport"> ADD NEW</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <img src="{{ asset('portal/assets/img/grid view.png') }}" width="40px"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                onclick="switchBackDocument()" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <img src="{{ asset('portal/assets/img/table view.png') }}" width="40px"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                onclick="switchDocument()" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div> -->
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">PHARMACY NAME</th>
                                        <th class="text-dark opacity-9">PHARMACIST</th>
                                        <th class="text-dark opacity-9">CONTACT</th>
                                        <th class="text-dark opacity-9">EMAIL</th>
                                        <th class="text-dark opacity-9">LOCATION</th>
                                        <th class="text-dark opacity-9">STATUS</th>
                                        <th class="text-dark opacity-9">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pharmacies as $pharmacy)
                                        <tr>
                                            <td class="text-sm">
                                                <h6>{{ $loop->iteration }}</h6>
                                            </td>
                                            <td class="text-sm">
                                                <h6>{{ $pharmacy?->pharmacy?->user?->first_name }}
                                                    {{ $pharmacy?->pharmacy?->user?->last_name }}
                                                </h6>
                                            </td>
                                            <td class="text-sm">
                                                <h6>{{ $pharmacy?->pharmacy?->pharmacist ?? 'N/A' }}</h6>
                                            </td>
                                            <td class="text-sm">
                                                {{ $pharmacy?->pharmacy->phone_number ?? 'N/A' }}
                                            </td>
                                            <td class="text-sm">
                                                {{ $pharmacy?->pharmacy->user->email ?? 'N/A' }}
                                            </td>
                                            <td class="text-sm">
                                                {{ $pharmacy?->pharmacy->your_location ?? 'N/A' }}
                                            </td>
                                            <td>
                                                <div class="dropleft ms-3">
                                                    <button class="btn dropdown-toggle" type="button"
                                                        id="dropdownStatus{{ $pharmacy->id }}" data-bs-toggle="dropdown"
                                                        aria-expanded="false"
                                                        style="background: {{ $pharmacy->status === 'Active' ? '#C8FFDC' : '#FFC8C8' }};
                                                        color: {{ $pharmacy->status === 'Active' ? '#2DB25E' : '#DB2525' }};">
                                                        {{ $pharmacy->status }}
                                                    </button>
                                                    <ul class="dropdown-menu"
                                                        aria-labelledby="dropdownStatus{{ $pharmacy->id }}">
                                                        <li>
                                                            <form
                                                                action="{{ route('doctor.pharmacies.update-status', encrypt_id($pharmacy->id)) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="status" value="Active">
                                                                <button type="submit"
                                                                    class="dropdown-item">Active</button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <form
                                                                action="{{ route('doctor.pharmacies.update-status', encrypt_id($pharmacy->id)) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="status" value="In-active">
                                                                <button type="submit"
                                                                    class="dropdown-item">Inactive</button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                            <td class="">
                                                <a
                                                    href="{{ route('doctor.pharmacies.prescription.index', encrypt_id($pharmacy->pharmacy_id)) }}">
                                                    <img src="{{ asset('portal/assets/img/view.png') }}"
                                                        alt="View Pharmacy" />
                                                    @if ($pharmacy->request_status === 'Pending')
                                                        <form
                                                            action="{{ route('doctor.pharmacies.update-affiliation', encrypt_id($pharmacy->id)) }}"
                                                            method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="Rejected">
                                                            <button type="submit"
                                                                class="btn p-0 border-0 bg-transparent">
                                                                <img src="{{ asset('portal/assets/img/cancel.png') }}"
                                                                    style="padding-top: 10px;" alt="Reject Request" />
                                                            </button>
                                                        </form>

                                                        <form
                                                            action="{{ route('doctor.pharmacies.update-affiliation', encrypt_id($pharmacy->id)) }}"
                                                            method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="Approved">
                                                            <button type="submit"
                                                                class="btn p-0 border-0 bg-transparent">
                                                                <img src="{{ asset('portal/assets/img/Approve.png') }}"
                                                                    style="padding-top: 10px;" alt="Approve Request" />
                                                            </button>
                                                        </form>
                                                    @endif
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="modal fade" id="addimport" tabindex="-1" role="dialog" aria-labelledby="modal-default"
        aria-hidden="true">
        <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-title-default">Add New Pharmacy</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="pharmacyForm">
                    <div class="modal-body">
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Pharmacy Name<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-1">
                                <input type="text" name="pharmacy_name" class="form-control"
                                    placeholder="Enter Pharmacy Name">
                            </div>
                            <div id="pharmacy_name_error" class="text-danger text-xs mb-2" style="display: none;"></div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Pharmacist<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-1">
                                <input type="text" name="pharmacist" class="form-control"
                                    placeholder="Enter Pharmacist">
                            </div>
                            <div id="pharmacist_error" class="text-danger text-xs mb-2" style="display: none;"></div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Location<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-1">
                                <input type="text" name="location" class="form-control" placeholder="Enter Location">
                            </div>
                            <div id="location_error" class="text-danger text-xs mb-2" style="display: none;"></div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Contact<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-1">
                                <input type="text" name="contact" class="form-control" placeholder="Enter Contact">
                            </div>
                            <div id="contact_error" class="text-danger text-xs mb-2" style="display: none;"></div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Email<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-1">
                                <input type="email" name="email" class="form-control" placeholder="Enter Email">
                            </div>
                            <div id="email_error" class="text-danger text-xs mb-2" style="display: none;"></div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" id="pharmacySubmit" class="btn btn-info">ADD</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function switchDocument() {
            if (document.getElementById('Divone')) {

                if (document.getElementById('Divone').style.display == 'none') {
                    document.getElementById('Divone').style.display = 'block';
                    document.getElementById('Divtwo').style.display = 'none';
                } else {
                    document.getElementById('Divone').style.display = 'none';
                    document.getElementById('Divtwo').style.display = 'block';
                }
            }
        }

        function switchBackDocument() {
            if (document.getElementById('Divtwo')) {

                if (document.getElementById('Divtwo').style.display == 'none') {
                    document.getElementById('Divtwo').style.display = 'block';
                    document.getElementById('Divone').style.display = 'none';
                } else {
                    document.getElementById('Divtwo').style.display = 'none';
                    document.getElementById('Divone').style.display = 'block';
                }
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            // Form submission handler
            $('#pharmacyForm').submit(function(e) {
                e.preventDefault();
                clearErrors();

                // Get form data
                var formData = {
                    pharmacy_name: $('input[name="pharmacy_name"]').val(),
                    pharmacist: $('input[name="pharmacist"]').val(),
                    location: $('input[name="location"]').val(),
                    contact: $('input[name="contact"]').val(),
                    email: $('input[name="email"]').val(),

                    _token: '{{ csrf_token() }}'
                };

                // Client-side validation
                var isValid = true;

                if (!formData.pharmacy_name) {
                    showError('pharmacy_name', 'Pharmacy name is required');
                    isValid = false;
                }

                if (!formData.pharmacist) {
                    showError('pharmacist', 'Pharmacist name is required');
                    isValid = false;
                }

                if (!formData.location) {
                    showError('location', 'Location is required');
                    isValid = false;
                }

                if (!formData.contact) {
                    showError('contact', 'Contact is required');
                    isValid = false;
                } else if (!/^[0-9+\- ]+$/.test(formData.contact)) {
                    showError('contact', 'Invalid contact number');
                    isValid = false;
                }

                if (!formData.email) {
                    showError('email', 'Email is required');
                    isValid = false;
                } else if (!/^\S+@\S+\.\S+$/.test(formData.email)) {
                    showError('email', 'Invalid email format');
                    isValid = false;
                }


                if (!isValid) return;

                // Generate password (8 characters with letters and numbers)
                formData.password = generatePassword(8);

                // Disable submit button during AJAX call
                $('#pharmacySubmit').prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...'
                );

                // AJAX request
                $.ajax({
                    url: '{{ route('doctor.pharmacies.store') }}',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            showSuccessAlert(
                                'Pharmacy created successfully! Credentials have been sent to the email.'
                            );
                            $('#addimport').modal('hide');
                            // Optionally refresh the page or update the table
                            location.reload();
                        } else {
                            // Handle server-side validation errors
                            if (response.errors) {
                                $.each(response.errors, function(field, message) {
                                    showError(field, message[0]);
                                });
                            } else {
                                showError('general', response.message || 'An error occurred');
                            }
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            // Laravel validation errors
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, message) {

                                if (field === 'limit') {
                                    showErrorAlert(message[0]);
                                } else {

                                    showError(field, message[0]);
                                }
                            });
                        } else {
                            showError('general', xhr.responseJSON.message ||
                                'An error occurred while processing your request');
                        }
                    },
                    complete: function() {
                        $('#pharmacySubmit').prop('disabled', false).html('ADD');
                    }
                });
            });

            // Helper functions
            function showError(field, message) {
                $('#' + field + '_error').text(message).show();
                $('[name="' + field + '"]').addClass('is-invalid');
            }

            function clearErrors() {
                $('.text-danger').hide();
                $('.is-invalid').removeClass('is-invalid');
            }

            function showSuccessAlert(message) {
                showNotify(message, 'success');
            }

            function generatePassword(length) {
                var charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
                var password = "";
                for (var i = 0; i < length; i++) {
                    password += charset.charAt(Math.floor(Math.random() * charset.length));
                }
                return password;
            }
        });

        function showErrorAlert(message) {
            showNotify(message, 'error');
        }
    </script>
@endsection
