@extends('layouts.portal.master')
@section('title')
    Hospital
@endsection
@section('type')
    Owner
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
            height: 150px;
            /* Default height */
        }

        .bg-info {
            background-color: #140f4b !important;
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

        .custom-background {
            background-image: url("{{ asset('portal/assets/img/header-img.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            height: 150px;
            border-radius: 16px;
        }

        @media (max-width: 768px) {
            .custom-background {
                height: 400px;
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/hospital-grey-com.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Hospital
            </li>
        </ol>
        <h6> Hospital</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row card py-3 px-2 mx-1">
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
                                    @if (file_exists(public_path('portal/assets/upload' . $hospital->user->profile_picture) && $hospital->user->profile_picture))
                                        <img src="{{ asset('portal/assets/upload' . $hospital->user->profile_picture) }}') }}"
                                            class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                    @else
                                        <img src="{{ asset('portal/assets/images/user.png') }}"
                                            class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <div class="my-auto ">
                                        <h6 class="mb-0">City Hospital-<b class="text-success">ID:
                                                {{ $hospital->id ?? '' }}</b>
                                        </h6>
                                        <p>Registration # : <b
                                                class="text-info">{{ $hospital->registration_number ?? '' }}</b>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="ms-auto">
                                <div class="col-md-10">
                                    <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                            aria-hidden="true"></i>{{ $hospital->street_address }}</p>
                                </div>

                            </div>
                        </div>
                        <!-- <div class="row">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="d-lg-flex">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="d-flex gap-3 text-align-center">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <img src="{{ asset('portal/assets/img/team-3.jpg') }}" class="w-8 img-fluid border-radius-lg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                alt="Header Image" />
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="my-auto">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <h6 class="mb-0">City Hospital-<b class="text-success">ID: RB12345</b></h6>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p>Registration # : <b class="text-info">CH1234</b></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="ms-auto">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    aria-hidden="true"></i>112 Hawkin Street,US<br /> California,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                00000</p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div> -->

                        <div class="row mt-4">
                            <div class="row d-flex  justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">First Name</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $hospital->user->first_name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Email</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $hospital->user->email }}</p>
                                </div>
                            </div>

                            <div class="row my-2">
                                @if ($hospital->user->last_name)
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Last Name</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $hospital->user->last_name }}</p>
                                    </div>
                                @endif

                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Contact #</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $hospital->phone_number }}</p>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <p class="text-sm font-weight-bold text-dark">Managed By</p>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <p class="text-sm font-weight-normal">{{ $hospital->managed_by }}</p>
                                </div>
                            </div>

                        </div>
                        <div class="row  py-2 ">
                            <div class="col-md-6">
                                <div class="nav  flex-row nav-pills   my-3 v-links p-1  " id="v-pills-tab" role="tablist"
                                    aria-orientation="horizontal">
                                    <button class="nav-link h-navlinks py-2 v-links my-0 active " id="v-pills-home-tab"
                                        data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab"
                                        aria-controls="v-pills-profile" aria-selected="false">
                                        <a class="nav-link1 d-flex align-items-center px-0 mx-0 ">
                                            Doctors
                                        </a>
                                    </button>
                                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Vaccine-tab"
                                        data-bs-toggle="pill" data-bs-target="#v-pills-Vaccine" type="button"
                                        role="tab" aria-controls="v-pills-Vaccine" aria-selected="false">
                                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                                            Patients
                                        </a>
                                    </button>
                                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Allergies-tab"
                                        data-bs-toggle="pill" data-bs-target="#v-pills-Allergies" type="button"
                                        role="tab" aria-controls="v-pills-Allergies" aria-selected="false">
                                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">Appointments
                                        </a>
                                    </button>
                                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Diagnosis-tab"
                                        data-bs-toggle="pill" data-bs-target="#v-pills-Diagnosis" type="button"
                                        role="tab" aria-controls="v-pills-Diagnosis" aria-selected="false">
                                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                                            Pharmacies
                                        </a>
                                    </button>

                                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3"
                                        id="v-pills-PastSurgeries-tab" data-bs-toggle="pill"
                                        data-bs-target="#v-pills-PastSurgeries" type="button" role="tab"
                                        aria-controls="v-pills-PastSurgeries" aria-selected="false">
                                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                                            Labs
                                        </a>
                                    </button>


                                </div>
                            </div>
                            <div class="col-md-12 m-auto border-radius-lg p-3 mt-2" style="border: 1px solid #E7E7E7;">
                                <div class="tab-content" id="v-pills-tabContent">
                                    <!-- Doctors Tab -->
                                    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                                        aria-labelledby="v-pills-home-tab"
                                        data-url="{{ route('owner.hospitals.tab.data', ['id' => encrypt_id($hospital->id), 'tab' => 'doctors']) }}">
                                        <div class="text-center py-5">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p>Loading doctors data...</p>
                                        </div>
                                    </div>

                                    <!-- Patients Tab -->
                                    <div class="tab-pane fade" id="v-pills-Vaccine" role="tabpanel"
                                        aria-labelledby="v-pills-Vaccine-tab"
                                        data-url="{{ route('owner.hospitals.tab.data', ['id' => encrypt_id($hospital->id), 'tab' => 'patients']) }}">
                                        <div class="text-center py-5">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p>Loading patients data...</p>
                                        </div>
                                    </div>

                                    <!-- Appointments Tab -->
                                    <div class="tab-pane fade" id="v-pills-Allergies" role="tabpanel"
                                        aria-labelledby="v-pills-Allergies-tab"
                                        data-url="{{ route('owner.hospitals.tab.data', ['id' => encrypt_id($hospital->id), 'tab' => 'appointments']) }}">
                                        <div class="text-center py-5">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p>Loading appointments data...</p>
                                        </div>
                                    </div>

                                    <!-- Pharmacies Tab -->
                                    <div class="tab-pane fade" id="v-pills-Diagnosis" role="tabpanel"
                                        aria-labelledby="v-pills-Diagnosis-tab"
                                        data-url="{{ route('owner.hospitals.tab.data', ['id' => encrypt_id($hospital->id), 'tab' => 'pharmacies']) }}">
                                        <div class="text-center py-5">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p>Loading pharmacies data...</p>
                                        </div>
                                    </div>

                                    <!-- Labs Tab -->
                                    <div class="tab-pane fade" id="v-pills-PastSurgeries" role="tabpanel"
                                        aria-labelledby="v-pills-PastSurgeries-tab"
                                        data-url="{{ route('owner.hospitals.tab.data', ['id' => encrypt_id($hospital->id), 'tab' => 'labs']) }}">
                                        <div class="text-center py-5">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p>Loading labs data...</p>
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
@section('script')
    <script>
        // on delete-doctor click
        $(document).on('click', '.delete-doctor', function() {
            var doctorId = $(this).data('id');
            var url = "{{ route('owner.hospitals.doctors.delete', ':id') }}";
            url = url.replace(':id', doctorId);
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
                                Swal.fire(
                                    'Deleted!',
                                    'Doctor has been deleted.',
                                    'success'
                                )
                                window.location =
                                    "{{ route('owner.hospitals.index') }}";
                            } else {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong.',
                                    'error'
                                )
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

    <script>
        $(document).ready(function() {
            // Load first tab immediately
            loadTabContent($('#v-pills-home'));

            // Handle tab changes
            $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function(e) {
                const target = $(e.target).attr('data-bs-target');
                loadTabContent($(target));
            });

            function loadTabContent(tabPane) {
                const url = tabPane.data('url');
                const isLoaded = tabPane.data('loaded');

                if (!isLoaded && url) {
                    $.ajax({
                        url: url,
                        method: 'GET',
                        beforeSend: function() {
                            tabPane.html(`
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p>Loading data...</p>
                        </div>
                    `);
                        },
                        success: function(response) {
                            tabPane.html(response);
                            tabPane.data('loaded', true);

                            initializeDataTables();
                        },
                        error: function() {
                            tabPane.html(`
                        <div class="alert alert-danger">
                            Failed to load data. Please try again.
                        </div>
                    `);
                        }
                    });
                }
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            let isLoading = false;
            let currentSearch = '';
            let currentPage = 1;
            let currentFilterType = '';
            let currentFilterId = '';

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let currentPage = $(this).data('page');
                loadAppointments(currentPage);
            });

            $(document).on('keyup', '#appointment-search', function() {
                currentSearch = $(this).val();
                currentPage = 1;
                clearTimeout($(this).data('timer'));
                $(this).data('timer', setTimeout(loadAppointments, 500)); // Debounce 500ms
            });
            $(document).on('click', '.filter-sub-option', function(e) {
                e.preventDefault();
                currentFilterType = $(this).data('type');
                currentFilterId = $(this).data('id');
                currentPage = 1;
                loadAppointments();
            });

            function loadAppointments(currentPage = 1) {
                let container = $('#appointments-container');
                let paginationContainer = $('.pagination').parent();

                // Show loading state
                container.html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p>Loading appointments...</p>
            </div>
        `);

                // Disable pagination during load
                $('.pagination-link').addClass('disabled');
                $('#appointment-search').prop('disabled', true);

                $.ajax({
                    url: '{{ route('owner.hospitals.appointments', encrypt_id($hospital->id)) }}',
                    data: {
                        page: currentPage,
                        search: currentSearch,
                        filter_type: currentFilterType,
                        filter_id: currentFilterId
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response && response.html) {
                            // Create a temporary div to parse the HTML
                            const tempDiv = document.createElement('div');
                            tempDiv.innerHTML = response.html;

                            // Update appointments container
                            const newAppointments = tempDiv.querySelector('#appointments-container');
                            if (newAppointments) {
                                container.replaceWith(newAppointments);
                            }

                            // Update pagination
                            const newPagination = tempDiv.querySelector('.pagination');
                            // console.log(newPagination);
                            if (newPagination) {
                                paginationContainer.show();
                                paginationContainer.replaceWith(newPagination.parentElement);
                            } else {
                                // display none
                                paginationContainer.hide();
                            }
                        }
                    },
                    error: function() {
                        container.html(`
                    <div class="alert alert-danger">
                        Failed to load appointments. Please try again.
                    </div>
                `);
                    },
                    complete: function() {
                        $('.pagination-link').addClass('disabled');
                        $('#appointment-search').prop('disabled', false);
                    }
                });
            }


        });
    </script>
@endsection
