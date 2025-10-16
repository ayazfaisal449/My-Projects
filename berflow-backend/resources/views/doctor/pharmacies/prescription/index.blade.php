@extends('layouts.portal.master')
@section('title')
    Pharmacies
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
            <div><img src="{{ asset('portal/assets/img/Pharmacies  gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Pharmacies
            </li>
        </ol>
        <h6>Pharmacies</h6>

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
                                    <div class="col-md-2">

                                        <img src="{{ $pharmacy->user->profile_picture ? asset('assets/upload/profile-images/' . $pharmacy->user->profile_picture) : asset('portal/assets/images/user.png') }}"
                                            class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                    </div>
                                    <div class="col-md-4">
                                        <div class="my-auto">
                                            <h6 class="mb-0">
                                                {{ $pharmacy->user ? $pharmacy->user->first_name . ' ' . $pharmacy->user->last_name : '' }}
                                            </h6>
                                            {{-- <p class="text-sm font-weight-normal">Registration # :<small
                                                    class="text-info font-weight-bold">CH12345</small></p> --}}
                                            <h5 class="mt-3 mb-0"><span
                                                    class="badge badge-success badge-lg">{{ $affiliatedHospital?->status }}</span>
                                            </h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="ms-auto">
                                    <div class="col-md-10">

                                        <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                aria-hidden="true"></i>{{ $pharmacy->your_location ?? '' }}<br />
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <h5 class="mt-3">Basic Details :</h5>
                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                        <div class="row mt-2">
                            <div class="row ">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Pharmacy Name</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">
                                        {{ $pharmacy->user ? $pharmacy->user->first_name . ' ' . $pharmacy->user->last_name : '' }}
                                    </p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Contact #:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $pharmacy->phone_number ?? '' }}</p>
                                </div>
                            </div>

                            <div class="row d-flex   ">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Pharmacist</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">
                                        {{ $pharmacy->user ? $pharmacy->user->first_name . ' ' . $pharmacy->user->last_name : '' }}
                                    </p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Email</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">
                                        {{ $pharmacy->user ? $pharmacy->user->email : '' }}</p>
                                </div>
                            </div>

                        </div>
                        <div class="card-body px-0 pb-0">
                            <h5 class="mx-2">Prescription</h5>
                            <div class="table-responsive">
                                <table class="table table-flush" id="products-list">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-dark opacity-9">ID</th>
                                            <th class="text-dark opacity-9">PATIENT NAME</th>
                                            <th class="text-dark opacity-9">SHARED DATE</th>
                                            <th class="text-dark opacity-9">DOCTOR</th>
                                            <th class="text-dark opacity-9">LOCATION</th>
                                            <th class="text-dark opacity-9">BILL</th>
                                            <th class="text-dark opacity-9">STATUS</th>
                                            <th class="text-dark opacity-9">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($prescriptions->isNotEmpty())
                                            @foreach ($prescriptions as $prescription)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $prescription?->appointment->patient->user->first_name ?? '' }}
                                                        {{ $prescription?->appointment->patient->user->last_name ?? '' }}
                                                    </td>
                                                    <td>{{ optional($prescription->shared_date)->format('m/d/Y') ?? 'Not shared' }}
                                                    </td>
                                                    <td>Dr.
                                                        {{ $prescription->appointment->doctor->user->first_name ?? '' }}
                                                        {{ $prescription->appointment->doctor->user->last_name ?? '' }}
                                                    </td>
                                                    <td>{{ $pharmacy->your_location ?? '' }}</td>
                                                    <td>${{ number_format($prescription->bill ?? 0, 2) }}</td>
                                                    <td>
                                                        @php
                                                            $status = $prescription->status ?? 'PENDING';
                                                            $color = match (strtolower($status)) {
                                                                'COMPLETED' => 'success',
                                                                'PENDING' => 'warning',
                                                                default => 'info',
                                                            };
                                                        @endphp
                                                        <span
                                                            class="badge badge-{{ $color }}">{{ strtoupper($status) }}</span>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="delete-prescription"
                                                            data-id="{{ encrypt_id($prescription->id) }}">
                                                            <i class="fas fa-trash  text-lg text-secondary"></i>
                                                        </a>

                                                        <a
                                                            href="{{ route('hospital.pharmacies.prescription.view', encrypt_id($prescription->id)) }}">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif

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
    <script>
        // on delete-doctor click
        $(document).on('click', '.delete-prescription', function() {
            var prescriptionId = $(this).data('id');
            var url = "{{ route('hospital.pharmacies.prescription.delete', ':id') }}";
            url = url.replace(':id', prescriptionId);
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: 'The nurse has been deleted. Redirecting in 3 seconds...',
                                    icon: 'success',
                                    timer: 3000,
                                    timerProgressBar: true,
                                    willClose: () => {
                                        window.location.href =
                                            "{{ route('hospital.pharmacies.prescription.index', encrypt_id($pharmacy->id)) }}";
                                    }
                                });
                            } else {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong.',
                                    'error'
                                );
                            }
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Something went wrong.',
                                'error'
                            )
                        }
                    });
                }
            })

        })
    </script>
@endsection
